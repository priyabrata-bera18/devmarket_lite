<?php

namespace App\Services\Payout;

use App\Models\WithdrawalRequest;
use Exception;

class RazorpayPayoutProvider implements PayoutProviderInterface
{
    public function getProviderName(): string
    {
        return 'razorpayx';
    }

    public function initiatePayout(WithdrawalRequest $withdrawal, string $idempotencyKey): array
    {
        $enabled = (bool) config('services.razorpay_payout.enabled', false);
        $keyId = config('services.razorpay_payout.key_id');
        $keySecret = config('services.razorpay_payout.key_secret');
        $accountNumber = config('services.razorpay_payout.account_number');

        if (!$enabled || empty($keyId) || empty($keySecret) || empty($accountNumber)) {
            throw new Exception('RazorpayX Payouts is not activated in this environment. Configure RAZORPAY_PAYOUT_ENABLED and RazorpayX credentials or use sandbox mode.');
        }

        throw new Exception('Live RazorpayX Payout API calls are disabled in local development.');
    }
}
