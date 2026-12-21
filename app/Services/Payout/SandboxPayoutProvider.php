<?php

namespace App\Services\Payout;

use App\Models\WithdrawalRequest;
use Illuminate\Support\Str;

class SandboxPayoutProvider implements PayoutProviderInterface
{
    public function getProviderName(): string
    {
        return 'sandbox';
    }

    public function initiatePayout(WithdrawalRequest $withdrawal, string $idempotencyKey): array
    {
        return [
            'provider_payout_id' => 'pout_sbx_' . Str::random(14),
            'status' => 'processing',
            'provider_reference' => 'SBX-' . $withdrawal->withdrawal_number,
        ];
    }
}
