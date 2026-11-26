<?php

namespace App\Services;

use App\Models\Order;
use Razorpay\Api\Api;

class RazorpayPaymentService
{
    protected ?string $keyId;
    protected ?string $keySecret;
    protected ?string $webhookSecret;

    public function __construct()
    {
        $this->keyId = config('services.razorpay.key');
        $this->keySecret = config('services.razorpay.secret');
        $this->webhookSecret = config('services.razorpay.webhook_secret');
    }

    /**
     * Create a Razorpay order using server-side order amount and currency.
     *
     * @return array{id: string, amount: int, currency: string}
     */
    public function createOrder(Order $order): array
    {
        $api = new Api($this->keyId, $this->keySecret);
        $amountInSubunits = (int) round((float) $order->subtotal_amount * 100);

        $rzpOrder = $api->order->create([
            'receipt' => $order->order_number,
            'amount' => $amountInSubunits,
            'currency' => strtoupper($order->currency),
            'payment_capture' => 1,
        ]);

        return [
            'id' => (string) $rzpOrder['id'],
            'amount' => (int) $rzpOrder['amount'],
            'currency' => (string) $rzpOrder['currency'],
        ];
    }

    /**
     * Verify Razorpay checkout payment signature using HMAC-SHA256.
     */
    public function verifyPaymentSignature(string $razorpayOrderId, string $razorpayPaymentId, string $razorpaySignature): bool
    {
        if (empty($this->keySecret) || empty($razorpayOrderId) || empty($razorpayPaymentId) || empty($razorpaySignature)) {
            return false;
        }

        $expected = hash_hmac('sha256', $razorpayOrderId . '|' . $razorpayPaymentId, $this->keySecret);

        return hash_equals($expected, $razorpaySignature);
    }

    /**
     * Verify Razorpay webhook signature using RAZORPAY_WEBHOOK_SECRET.
     */
    public function verifyWebhookSignature(string $rawPayload, string $webhookSignature): bool
    {
        if (empty($this->webhookSecret) || empty($webhookSignature)) {
            return false;
        }

        $expected = hash_hmac('sha256', $rawPayload, $this->webhookSecret);

        return hash_equals($expected, $webhookSignature);
    }
}
