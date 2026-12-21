<?php

namespace App\Services\Payout;

use App\Models\WithdrawalRequest;

interface PayoutProviderInterface
{
    public function getProviderName(): string;

    /**
     * Initiate a payout for an approved withdrawal request.
     *
     * @return array{provider_payout_id: string, status: string, provider_reference: string}
     */
    public function initiatePayout(WithdrawalRequest $withdrawal, string $idempotencyKey): array;
}
