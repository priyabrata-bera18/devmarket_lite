<?php

namespace App\Services\Payout;

use App\Models\DeveloperEarning;
use App\Models\PayoutTransaction;
use App\Models\WithdrawalRequest;
use Exception;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PayoutService
{
    public function resolveProvider(): PayoutProviderInterface
    {
        $mode = config('services.razorpay_payout.mode', 'sandbox');
        if ($mode === 'live' && config('services.razorpay_payout.enabled', false)) {
            return new RazorpayPayoutProvider();
        }

        return new SandboxPayoutProvider();
    }

    public function initiateApprovedWithdrawal(WithdrawalRequest $withdrawal): PayoutTransaction
    {
        return DB::transaction(function () use ($withdrawal) {
            $locked = WithdrawalRequest::where('id', $withdrawal->id)->lockForUpdate()->firstOrFail();

            if ($locked->status !== 'approved') {
                throw new Exception('Only approved withdrawal requests can be processed.');
            }

            $existingTx = PayoutTransaction::where('withdrawal_request_id', $locked->id)
                ->whereIn('status', ['initiated', 'processing', 'completed'])
                ->first();

            if ($existingTx) {
                throw new Exception('A payout transaction has already been initiated for this withdrawal.');
            }

            $provider = $this->resolveProvider();
            $idempotencyKey = 'wdr_' . $locked->id . '_' . $locked->withdrawal_number;

            $result = $provider->initiatePayout($locked, $idempotencyKey);

            $tx = PayoutTransaction::create([
                'withdrawal_request_id' => $locked->id,
                'provider' => $provider->getProviderName(),
                'provider_payout_id' => $result['provider_payout_id'],
                'idempotency_key' => $idempotencyKey,
                'amount' => $locked->amount,
                'currency' => $locked->currency,
                'status' => $result['status'],
                'provider_reference' => $result['provider_reference'],
                'initiated_at' => now(),
            ]);

            $locked->update([
                'status' => 'processing',
                'processed_at' => now(),
            ]);

            return $tx;
        });
    }

    /**
     * Handle verified payout webhook event idempotently.
     */
    public function handleWebhookEvent(
        string $providerPayoutId,
        string $eventStatus,
        ?string $failureReason = null,
        ?int $amountSubunits = null,
        ?string $currency = null
    ): void {
        DB::transaction(function () use ($providerPayoutId, $eventStatus, $failureReason, $amountSubunits, $currency) {
            $tx = PayoutTransaction::where('provider_payout_id', $providerPayoutId)->lockForUpdate()->first();
            if (!$tx) {
                return;
            }

            if ($amountSubunits !== null) {
                $expectedSubunits = (int) round((float) $tx->amount * 100);
                if ($amountSubunits !== $expectedSubunits) {
                    throw new \InvalidArgumentException('Webhook payout amount mismatch.');
                }
            }

            if ($currency !== null && strtoupper($currency) !== strtoupper((string) $tx->currency)) {
                throw new \InvalidArgumentException('Webhook payout currency mismatch.');
            }

            $withdrawal = WithdrawalRequest::where('id', $tx->withdrawal_request_id)->lockForUpdate()->firstOrFail();

            if ($eventStatus === 'completed') {
                if ($tx->status === 'completed' && $withdrawal->status === 'completed') {
                    return; // Idempotent
                }
                $tx->update(['status' => 'completed', 'completed_at' => now()]);
                $withdrawal->update(['status' => 'completed']);
            } elseif ($eventStatus === 'failed') {
                if ($tx->status === 'failed' && $withdrawal->status === 'failed') {
                    return; // Idempotent
                }
                $tx->update([
                    'status' => 'failed',
                    'failure_reason' => Str::limit((string) ($failureReason ?: 'Provider payout failed'), 250),
                ]);
                // Marking withdrawal failed automatically releases reserved balance
                $withdrawal->update(['status' => 'failed']);
            } elseif ($eventStatus === 'reversed') {
                if ($tx->status === 'reversed' && $withdrawal->status === 'reversed') {
                    return; // Idempotent
                }
                $tx->update([
                    'status' => 'reversed',
                    'failure_reason' => Str::limit((string) ($failureReason ?: 'Payout reversed by bank/provider'), 250),
                ]);
                $withdrawal->update(['status' => 'reversed']);
            }
        });
    }
}
