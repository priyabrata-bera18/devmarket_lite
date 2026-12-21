<?php

namespace App\Services;

use App\Models\DeveloperEarning;
use App\Models\DeveloperPayoutAccount;
use App\Models\Order;
use App\Models\Registration;
use App\Models\WithdrawalRequest;
use Exception;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class DeveloperBalanceService
{
    /**
     * Record developer earnings for a verified paid order.
     */
    public function recordSaleEarningsForOrder(Order $order): void
    {
        if ($order->status !== 'paid') {
            return;
        }

        $order->loadMissing('items');
        $commissionRate = (float) config('services.marketplace.commission_rate', 15.00);

        DB::transaction(function () use ($order, $commissionRate) {
            foreach ($order->items as $item) {
                if (!$item->developer_id || (int) $item->developer_id === (int) $order->buyer_id) {
                    continue; // Never generate withdrawable earnings from self-purchases
                }

                $gross = (float) $item->unit_price;
                $commission = round($gross * ($commissionRate / 100), 2);
                $net = round($gross - $commission, 2);

                DeveloperEarning::firstOrCreate(
                    [
                        'order_item_id' => $item->id,
                        'entry_type' => 'sale',
                    ],
                    [
                        'developer_id' => $item->developer_id,
                        'order_id' => $order->id,
                        'gross_amount' => $gross,
                        'commission_rate' => $commissionRate,
                        'commission_amount' => $commission,
                        'net_amount' => $net,
                        'currency' => strtoupper($item->currency ?: $order->currency ?: 'INR'),
                        'reference' => $order->order_number,
                    ]
                );
            }
        });
    }

    /**
     * Calculate complete balance summary for a developer in a given currency.
     */
    public function getBalanceSummary(int $developerId, string $currency = 'INR'): array
    {
        $currency = strtoupper($currency);

        $sales = DeveloperEarning::where('developer_id', $developerId)
            ->where('currency', $currency)
            ->where('entry_type', 'sale')
            ->selectRaw('COALESCE(SUM(gross_amount), 0) as gross, COALESCE(SUM(commission_amount), 0) as commission, COALESCE(SUM(net_amount), 0) as net')
            ->first();

        $reversed = (float) DeveloperEarning::where('developer_id', $developerId)
            ->where('currency', $currency)
            ->whereIn('entry_type', ['refund', 'reversal'])
            ->sum('net_amount');

        $reserved = (float) WithdrawalRequest::where('developer_id', $developerId)
            ->where('currency', $currency)
            ->whereIn('status', ['pending', 'approved', 'processing'])
            ->sum('amount');

        $completed = (float) WithdrawalRequest::where('developer_id', $developerId)
            ->where('currency', $currency)
            ->where('status', 'completed')
            ->sum('amount');

        $grossSales = (float) ($sales->gross ?? 0);
        $totalCommission = (float) ($sales->commission ?? 0);
        $totalEarnings = (float) ($sales->net ?? 0);
        $availableBalance = max(0.00, round($totalEarnings - abs($reversed) - $reserved - $completed, 2));

        return [
            'currency' => $currency,
            'gross_sales' => round($grossSales, 2),
            'total_commission' => round($totalCommission, 2),
            'total_earnings' => round($totalEarnings, 2),
            'reversed_amount' => round(abs($reversed), 2),
            'reserved_balance' => round($reserved, 2),
            'completed_payouts' => round($completed, 2),
            'available_balance' => $availableBalance,
        ];
    }

    /**
     * Reserve balance and create a pending withdrawal request atomically.
     */
    public function createWithdrawalRequest(
        Registration $developer,
        float $amount,
        string $currency,
        int $payoutAccountId
    ): WithdrawalRequest {
        $currency = strtoupper($currency);
        $amount = round($amount, 2);

        if ($amount <= 0) {
            throw new Exception('Withdrawal amount must be greater than zero.');
        }

        return DB::transaction(function () use ($developer, $amount, $currency, $payoutAccountId) {
            // Lock developer's withdrawal rows to prevent concurrent double-spend
            WithdrawalRequest::where('developer_id', $developer->id)->lockForUpdate()->get();

            $account = DeveloperPayoutAccount::where('id', $payoutAccountId)
                ->where('developer_id', $developer->id)
                ->first();

            if (!$account) {
                throw new Exception('Selected payout account does not belong to your developer account.');
            }

            if ($account->verification_status !== 'verified') {
                throw new Exception('Selected payout account is not verified.');
            }

            $summary = $this->getBalanceSummary($developer->id, $currency);

            if ($amount > $summary['available_balance']) {
                throw new Exception('Insufficient available balance for this withdrawal request.');
            }

            return WithdrawalRequest::create([
                'withdrawal_number' => 'WDR-' . now()->format('Ymd') . '-' . strtoupper(Str::random(6)),
                'developer_id' => $developer->id,
                'amount' => $amount,
                'currency' => $currency,
                'status' => 'pending',
                'payout_account_id' => $account->id,
                'available_balance_snapshot' => $summary['available_balance'],
                'requested_at' => now(),
            ]);
        });
    }
}
