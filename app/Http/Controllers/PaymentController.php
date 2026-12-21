<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Payment;
use App\Services\RazorpayPaymentService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class PaymentController extends Controller
{
    /**
     * Initiate a Razorpay Test Mode order for an existing pending Order.
     */
    public function initiate(Request $request, string $orderNumber, RazorpayPaymentService $razorpay)
    {
        $buyer = Auth::guard('test')->user();

        $order = Order::where('order_number', $orderNumber)
            ->where('buyer_id', $buyer->id)
            ->firstOrFail();

        if ($order->isPaid()) {
            return response()->json([
                'success' => false,
                'message' => 'This order has already been paid.',
            ], 409);
        }

        $existingPayment = Payment::where('order_id', $order->id)
            ->where('provider', 'razorpay')
            ->where('status', Payment::STATUS_INITIATED)
            ->latest()
            ->first();

        if ($existingPayment) {
            $providerOrderId = $existingPayment->provider_order_id;
        } else {
            $rzpOrder = $razorpay->createOrder($order);
            $providerOrderId = $rzpOrder['id'];

            Payment::create([
                'order_id' => $order->id,
                'provider' => 'razorpay',
                'provider_order_id' => $providerOrderId,
                'provider_payment_id' => null,
                'amount' => $order->subtotal_amount,
                'currency' => strtoupper($order->currency),
                'status' => Payment::STATUS_INITIATED,
                'payload_meta' => [
                    'receipt' => $order->order_number,
                    'mode' => 'test',
                ],
            ]);
        }

        return response()->json([
            'success' => true,
            'key_id' => config('services.razorpay.key'),
            'razorpay_order_id' => $providerOrderId,
            'amount' => (int) round((float) $order->subtotal_amount * 100),
            'currency' => strtoupper($order->currency),
            'order_number' => $order->order_number,
            'prefill' => [
                'name' => $buyer->name,
                'email' => $buyer->email,
            ],
        ]);
    }

    /**
     * Server-side verification of Razorpay Checkout callback.
     */
    public function verify(Request $request, RazorpayPaymentService $razorpay)
    {
        $validated = $request->validate([
            'order_number' => 'required|string|max:40',
            'razorpay_order_id' => 'required|string|max:120',
            'razorpay_payment_id' => 'required|string|max:120',
            'razorpay_signature' => 'required|string|max:255',
        ]);

        $buyerId = (int) Auth::guard('test')->id();

        $result = DB::transaction(function () use ($validated, $buyerId, $razorpay) {
            $order = Order::where('order_number', $validated['order_number'])
                ->lockForUpdate()
                ->firstOrFail();

            if ((int) $order->buyer_id !== $buyerId) {
                return ['code' => 403, 'body' => ['success' => false, 'message' => 'Unauthorized order access.']];
            }

            if ($order->isPaid()) {
                return [
                    'code' => 200,
                    'body' => [
                        'success' => true,
                        'status' => 'already_paid',
                        'order_number' => $order->order_number,
                        'message' => 'Payment already verified for this order.',
                    ],
                ];
            }

            $payment = Payment::where('order_id', $order->id)
                ->where('provider', 'razorpay')
                ->where('provider_order_id', $validated['razorpay_order_id'])
                ->lockForUpdate()
                ->first();

            if (!$payment) {
                return ['code' => 422, 'body' => ['success' => false, 'message' => 'Razorpay order ID does not match this order.']];
            }

            $isValidSignature = $razorpay->verifyPaymentSignature(
                $validated['razorpay_order_id'],
                $validated['razorpay_payment_id'],
                $validated['razorpay_signature']
            );

            if (!$isValidSignature) {
                $payment->update(['status' => Payment::STATUS_FAILED]);
                $order->update(['status' => Order::STATUS_FAILED]);

                Log::warning('Razorpay signature verification failed', [
                    'order_number' => $order->order_number,
                    'provider_order_id' => $validated['razorpay_order_id'],
                ]);

                return ['code' => 422, 'body' => ['success' => false, 'message' => 'Invalid payment signature.']];
            }

            if (
                bccomp((string) $payment->amount, (string) $order->subtotal_amount, 2) !== 0
                || strtoupper($payment->currency) !== strtoupper($order->currency)
            ) {
                $payment->update(['status' => Payment::STATUS_FAILED]);
                $order->update(['status' => Order::STATUS_FAILED]);

                return ['code' => 422, 'body' => ['success' => false, 'message' => 'Payment amount or currency mismatch.']];
            }

            $payment->update([
                'provider_payment_id' => $validated['razorpay_payment_id'],
                'status' => Payment::STATUS_VERIFIED,
                'verified_at' => now(),
            ]);

            $order->update([
                'status' => Order::STATUS_PAID,
                'paid_at' => now(),
            ]);

            app(\App\Services\DeveloperBalanceService::class)->recordSaleEarningsForOrder($order);

            Log::info('Razorpay payment verified', [
                'order_number' => $order->order_number,
                'provider_order_id' => $validated['razorpay_order_id'],
            ]);

            return [
                'code' => 200,
                'body' => [
                    'success' => true,
                    'status' => 'paid',
                    'order_number' => $order->order_number,
                    'message' => 'Payment verified successfully.',
                ],
            ];
        });

        return response()->json($result['body'], $result['code']);
    }

    /**
     * Secure Razorpay webhook endpoint (idempotent, signature-verified).
     */
    public function webhook(Request $request, RazorpayPaymentService $razorpay)
    {
        $rawPayload = $request->getContent();
        $signature = (string) $request->header('X-Razorpay-Signature', '');

        if (!$razorpay->verifyWebhookSignature($rawPayload, $signature)) {
            Log::warning('Razorpay webhook rejected due to invalid signature.');
            return response()->json(['success' => false, 'message' => 'Invalid webhook signature.'], 400);
        }

        $payload = json_decode($rawPayload, true);
        if (!is_array($payload) || empty($payload['event'])) {
            return response()->json(['success' => false, 'message' => 'Malformed webhook payload.'], 400);
        }

        $event = $payload['event'];
        $paymentEntity = $payload['payload']['payment']['entity'] ?? [];
        $providerOrderId = $paymentEntity['order_id'] ?? null;
        $providerPaymentId = $paymentEntity['id'] ?? null;
        $amountInSubunits = isset($paymentEntity['amount']) ? (int) $paymentEntity['amount'] : null;
        $currency = isset($paymentEntity['currency']) ? strtoupper((string) $paymentEntity['currency']) : null;

        if (empty($providerOrderId)) {
            return response()->json(['success' => true, 'message' => 'Event ignored (no order_id).'], 200);
        }

        DB::transaction(function () use ($event, $providerOrderId, $providerPaymentId, $amountInSubunits, $currency) {
            $payment = Payment::where('provider', 'razorpay')
                ->where('provider_order_id', $providerOrderId)
                ->lockForUpdate()
                ->first();

            if (!$payment) {
                return;
            }

            $order = Order::where('id', $payment->order_id)->lockForUpdate()->first();
            if (!$order || $order->isPaid()) {
                return;
            }

            if (in_array($event, ['payment.captured', 'order.paid'], true)) {
                $expectedSubunits = (int) round((float) $order->subtotal_amount * 100);
                if ($amountInSubunits !== $expectedSubunits || $currency !== strtoupper($order->currency)) {
                    $payment->update(['status' => Payment::STATUS_FAILED]);
                    $order->update(['status' => Order::STATUS_FAILED]);
                    return;
                }

                $payment->update([
                    'provider_payment_id' => $providerPaymentId ?: $payment->provider_payment_id,
                    'status' => Payment::STATUS_VERIFIED,
                    'verified_at' => now(),
                ]);

                $order->update([
                    'status' => Order::STATUS_PAID,
                    'paid_at' => now(),
                ]);

                app(\App\Services\DeveloperBalanceService::class)->recordSaleEarningsForOrder($order);
            } elseif ($event === 'payment.failed') {
                $payment->update([
                    'provider_payment_id' => $providerPaymentId ?: $payment->provider_payment_id,
                    'status' => Payment::STATUS_FAILED,
                ]);
                $order->update(['status' => Order::STATUS_FAILED]);
            }
        });

        return response()->json(['success' => true], 200);
    }
}
