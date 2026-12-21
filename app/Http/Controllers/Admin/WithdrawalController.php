<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\WithdrawalRequest;
use App\Services\Payout\PayoutService;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class WithdrawalController extends Controller
{
    public function __construct(protected PayoutService $payoutService) {}

    public function index(Request $request)
    {
        $query = WithdrawalRequest::with(['developer', 'payoutAccount', 'latestTransaction'])->latest();

        if ($request->filled('status') && $request->status !== 'all') {
            $query->where('status', $request->status);
        }
        if ($request->filled('currency') && $request->currency !== 'all') {
            $query->where('currency', strtoupper($request->currency));
        }
        if ($request->filled('search')) {
            $s = trim($request->search);
            $query->where(function ($q) use ($s) {
                $q->where('withdrawal_number', 'like', "%{$s}%")
                    ->orWhereHas('developer', fn ($dq) => $dq->where('name', 'like', "%{$s}%")->orWhere('email', 'like', "%{$s}%"));
            });
        }
        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        $withdrawals = $query->paginate(15)->withQueryString();

        $counts = [
            'total' => WithdrawalRequest::count(),
            'pending' => WithdrawalRequest::where('status', 'pending')->count(),
            'approved' => WithdrawalRequest::where('status', 'approved')->count(),
            'processing' => WithdrawalRequest::where('status', 'processing')->count(),
            'completed' => WithdrawalRequest::where('status', 'completed')->count(),
            'rejected' => WithdrawalRequest::where('status', 'rejected')->count(),
            'failed' => WithdrawalRequest::where('status', 'failed')->count(),
        ];

        return view('admin.withdrawals.index', compact('withdrawals', 'counts'));
    }

    public function show($id)
    {
        $withdrawal = WithdrawalRequest::with(['developer', 'payoutAccount', 'admin', 'payoutTransactions'])
            ->findOrFail($id);

        return view('admin.withdrawals.show', compact('withdrawal'));
    }

    public function approve(Request $request, $id)
    {
        $admin = Auth::guard('admin')->user();

        DB::transaction(function () use ($id, $admin, $request) {
            $withdrawal = WithdrawalRequest::where('id', $id)->lockForUpdate()->firstOrFail();

            if ($withdrawal->status !== 'pending') {
                abort(422, 'Only pending withdrawal requests can be approved.');
            }

            $withdrawal->update([
                'status' => 'approved',
                'admin_id' => $admin->id,
                'admin_note' => $request->input('admin_note'),
                'reviewed_at' => now(),
            ]);
        });

        return back()->with('success', 'Withdrawal request approved. You may now initiate the payout.');
    }

    public function reject(Request $request, $id)
    {
        $request->validate([
            'rejection_reason' => 'required|string|max:500',
        ]);

        $admin = Auth::guard('admin')->user();

        DB::transaction(function () use ($id, $admin, $request) {
            $withdrawal = WithdrawalRequest::where('id', $id)->lockForUpdate()->firstOrFail();

            if ($withdrawal->status !== 'pending') {
                abort(422, 'Only pending withdrawal requests can be rejected.');
            }

            $withdrawal->update([
                'status' => 'rejected',
                'admin_id' => $admin->id,
                'rejection_reason' => $request->rejection_reason,
                'reviewed_at' => now(),
            ]);
        });

        return back()->with('success', 'Withdrawal request rejected and reserved balance released.');
    }

    public function process($id)
    {
        $withdrawal = WithdrawalRequest::findOrFail($id);

        try {
            $tx = $this->payoutService->initiateApprovedWithdrawal($withdrawal);
            return back()->with('success', "Payout initiated ({$tx->provider_payout_id}). Awaiting provider confirmation.");
        } catch (Exception $e) {
            return back()->with('failed', $e->getMessage());
        }
    }

    /**
     * Admin-only Sandbox Payout Webhook Simulation (processed / failed).
     */
    public function simulateSandbox(Request $request, $id)
    {
        if (
            config('services.razorpay_payout.mode', 'sandbox') !== 'sandbox' ||
            !($this->payoutService->resolveProvider() instanceof \App\Services\Payout\SandboxPayoutProvider)
        ) {
            return back()->with('failed', 'Sandbox payout simulation is disabled in live mode.');
        }

        $validated = $request->validate([
            'outcome' => ['required', 'in:processed,failed'],
        ]);

        $withdrawal = WithdrawalRequest::with('payoutTransactions')->findOrFail($id);

        if ($withdrawal->status !== 'processing') {
            return back()->with('failed', 'Only processing withdrawals can be simulated.');
        }

        $tx = $withdrawal->payoutTransactions()
            ->where('provider', 'sandbox')
            ->latest('id')
            ->first();

        if (!$tx || !str_starts_with((string) $tx->provider_payout_id, 'pout_sbx_')) {
            return back()->with('failed', 'No valid sandbox payout transaction found for this withdrawal.');
        }

        $amountSubunits = (int) round((float) $tx->amount * 100);
        $event = $validated['outcome'] === 'processed' ? 'completed' : 'failed';
        $failureReason = $validated['outcome'] === 'failed' ? 'Simulated sandbox payout failure.' : null;

        try {
            $this->payoutService->handleWebhookEvent(
                $tx->provider_payout_id,
                $event,
                $failureReason,
                $amountSubunits,
                $tx->currency
            );

            $label = $validated['outcome'] === 'processed' ? 'completed' : 'failed';
            return back()->with('success', "Sandbox payout simulated as {$label} ({$tx->provider_payout_id}).");
        } catch (Exception $e) {
            return back()->with('failed', $e->getMessage());
        }
    }

    /**
     * RazorpayX / Sandbox Payout Webhook Handler.
     */
    public function payoutWebhook(Request $request)
    {
        $secret = (string) config('services.razorpay_payout.webhook_secret');
        $signature = (string) $request->header('X-Razorpay-Signature', '');
        $payload = $request->getContent();

        $expected = hash_hmac('sha256', $payload, $secret);
        if (empty($signature) || !hash_equals($expected, $signature)) {
            return response()->json(['success' => false, 'message' => 'Invalid webhook signature.'], 403);
        }

        $data = json_decode($payload, true) ?: [];
        $entity = $data['payload']['payout']['entity'] ?? [];
        $providerPayoutId = $entity['id'] ?? ($data['provider_payout_id'] ?? null);
        $event = $data['event'] ?? '';

        $statusMap = [
            'payout.processed' => 'completed',
            'payout.failed' => 'failed',
            'payout.reversed' => 'reversed',
        ];

        if ($providerPayoutId && isset($statusMap[$event])) {
            $failureReason = $entity['failure_reason'] ?? ($data['failure_reason'] ?? null);
            $amountSubunits = isset($entity['amount']) ? (int) $entity['amount'] : (isset($data['amount']) ? (int) $data['amount'] : null);
            $currency = $entity['currency'] ?? ($data['currency'] ?? null);

            try {
                $this->payoutService->handleWebhookEvent(
                    $providerPayoutId,
                    $statusMap[$event],
                    $failureReason,
                    $amountSubunits,
                    $currency ? strtoupper((string) $currency) : null
                );
            } catch (\InvalidArgumentException $e) {
                return response()->json(['success' => false, 'message' => $e->getMessage()], 422);
            }
        }

        return response()->json(['success' => true]);
    }
}