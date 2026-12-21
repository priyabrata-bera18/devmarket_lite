<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Project;
use App\Models\Registration;
use Illuminate\Support\Carbon;

class AdminDashboardAnalyticsService
{
    public const VALID_PERIODS = ['7D', '30D', '90D', '1Y'];
    public const VALID_CURRENCIES = ['INR', 'USD'];

    public function normalizePeriod(?string $period): string
    {
        $p = strtoupper(trim((string) $period));
        return in_array($p, self::VALID_PERIODS, true) ? $p : '30D';
    }

    public function normalizeCurrency(?string $currency): string
    {
        $c = strtoupper(trim((string) $currency));
        return in_array($c, self::VALID_CURRENCIES, true) ? $c : 'INR';
    }

    protected function getPeriodWindow(string $period): array
    {
        $now = Carbon::now();

        return match ($period) {
            '7D' => [
                'current_start' => $now->copy()->subDays(6)->startOfDay(),
                'current_end' => $now->copy()->endOfDay(),
                'prev_start' => $now->copy()->subDays(13)->startOfDay(),
                'prev_end' => $now->copy()->subDays(7)->endOfDay(),
                'label' => 'from previous 7 days',
            ],
            '90D' => [
                'current_start' => $now->copy()->subDays(89)->startOfDay(),
                'current_end' => $now->copy()->endOfDay(),
                'prev_start' => $now->copy()->subDays(179)->startOfDay(),
                'prev_end' => $now->copy()->subDays(90)->endOfDay(),
                'label' => 'from previous 90 days',
            ],
            '1Y' => [
                'current_start' => $now->copy()->subMonths(11)->startOfMonth(),
                'current_end' => $now->copy()->endOfDay(),
                'prev_start' => $now->copy()->subMonths(23)->startOfMonth(),
                'prev_end' => $now->copy()->subMonths(12)->endOfMonth(),
                'label' => 'from previous year',
            ],
            default => [
                'current_start' => $now->copy()->subDays(29)->startOfDay(),
                'current_end' => $now->copy()->endOfDay(),
                'prev_start' => $now->copy()->subDays(59)->startOfDay(),
                'prev_end' => $now->copy()->subDays(30)->endOfDay(),
                'label' => 'from previous 30 days',
            ],
        };
    }

    public function calculateTrend(float|int $current, float|int $previous, string $periodLabel): array
    {
        if ($previous == 0 && $current > 0) {
            return [
                'percentage' => null,
                'direction' => 'up',
                'text' => 'New ' . $periodLabel,
            ];
        }

        if ($previous == 0 && $current == 0) {
            return [
                'percentage' => 0.0,
                'direction' => 'neutral',
                'text' => 'No change ' . $periodLabel,
            ];
        }

        $pct = round((($current - $previous) / $previous) * 100, 1);
        $direction = $pct > 0 ? 'up' : ($pct < 0 ? 'down' : 'neutral');
        $prefix = $pct > 0 ? '+' : '';

        return [
            'percentage' => $pct,
            'direction' => $direction,
            'text' => "{$prefix}{$pct}% {$periodLabel}",
        ];
    }

    public function getOverviewStatistics(string $period = '30D', string $currency = 'INR'): array
    {
        $period = $this->normalizePeriod($period);
        $currency = $this->normalizeCurrency($currency);
        $w = $this->getPeriodWindow($period);

        // Totals (all-time)
        $totalUsers = Registration::count();
        $totalDevelopers = Registration::where('role', 'developer')->count();
        $totalBuyers = Registration::where('role', 'buyer')->count();
        $totalProjects = Project::count();
        $totalOrders = Order::count();
        $paidOrdersCount = Order::where('status', 'paid')->count();
        $totalRevenue = (float) Order::where('status', 'paid')
            ->where('currency', $currency)
            ->sum('subtotal_amount');

        // Period comparisons
        $curUsers = Registration::whereBetween('created_at', [$w['current_start'], $w['current_end']])->count();
        $prevUsers = Registration::whereBetween('created_at', [$w['prev_start'], $w['prev_end']])->count();

        $curDevs = Registration::where('role', 'developer')->whereBetween('created_at', [$w['current_start'], $w['current_end']])->count();
        $prevDevs = Registration::where('role', 'developer')->whereBetween('created_at', [$w['prev_start'], $w['prev_end']])->count();

        $curBuyers = Registration::where('role', 'buyer')->whereBetween('created_at', [$w['current_start'], $w['current_end']])->count();
        $prevBuyers = Registration::where('role', 'buyer')->whereBetween('created_at', [$w['prev_start'], $w['prev_end']])->count();

        $curProjects = Project::whereBetween('created_at', [$w['current_start'], $w['current_end']])->count();
        $prevProjects = Project::whereBetween('created_at', [$w['prev_start'], $w['prev_end']])->count();

        $curOrders = Order::whereBetween('created_at', [$w['current_start'], $w['current_end']])->count();
        $prevOrders = Order::whereBetween('created_at', [$w['prev_start'], $w['prev_end']])->count();

        $curRevenue = (float) Order::where('status', 'paid')
            ->where('currency', $currency)
            ->whereRaw('COALESCE(paid_at, created_at) BETWEEN ? AND ?', [$w['current_start'], $w['current_end']])
            ->sum('subtotal_amount');
        $prevRevenue = (float) Order::where('status', 'paid')
            ->where('currency', $currency)
            ->whereRaw('COALESCE(paid_at, created_at) BETWEEN ? AND ?', [$w['prev_start'], $w['prev_end']])
            ->sum('subtotal_amount');

        return [
            'period' => $period,
            'currency' => $currency,
            'total_users' => $totalUsers,
            'total_developers' => $totalDevelopers,
            'total_buyers' => $totalBuyers,
            'total_projects' => $totalProjects,
            'total_orders' => $totalOrders,
            'paid_orders_count' => $paidOrdersCount,
            'total_revenue' => round($totalRevenue, 2),
            'trends' => [
                'users' => $this->calculateTrend($curUsers, $prevUsers, $w['label']),
                'developers' => $this->calculateTrend($curDevs, $prevDevs, $w['label']),
                'buyers' => $this->calculateTrend($curBuyers, $prevBuyers, $w['label']),
                'projects' => $this->calculateTrend($curProjects, $prevProjects, $w['label']),
                'orders' => $this->calculateTrend($curOrders, $prevOrders, $w['label']),
                'revenue' => $this->calculateTrend($curRevenue, $prevRevenue, $w['label']),
            ],
        ];
    }

    public function getRevenueChartData(string $period = '30D', string $currency = 'INR'): array
    {
        $period = $this->normalizePeriod($period);
        $currency = $this->normalizeCurrency($currency);
        $now = Carbon::now();

        $labels = [];
        $bucketKeys = [];

        if ($period === '1Y') {
            $start = $now->copy()->subMonths(11)->startOfMonth();
            for ($i = 0; $i < 12; $i++) {
                $m = $start->copy()->addMonths($i);
                $bucketKeys[] = $m->format('Y-m');
                $labels[] = $m->format('M Y');
            }
        } else {
            $days = match ($period) {
                '7D' => 7,
                '90D' => 90,
                default => 30,
            };
            $start = $now->copy()->subDays($days - 1)->startOfDay();
            for ($i = 0; $i < $days; $i++) {
                $d = $start->copy()->addDays($i);
                $bucketKeys[] = $d->format('Y-m-d');
                $labels[] = $d->format('M d');
            }
        }

        $paidOrders = Order::where('status', 'paid')
            ->whereRaw('COALESCE(paid_at, created_at) >= ?', [$start])
            ->get(['id', 'currency', 'subtotal_amount', 'paid_at', 'created_at']);

        $revenueMap = array_fill_keys($bucketKeys, 0.0);
        $ordersMap = array_fill_keys($bucketKeys, 0);

        foreach ($paidOrders as $order) {
            $ts = $order->paid_at ?? $order->created_at;
            if (!$ts) continue;
            $key = $period === '1Y' ? Carbon::parse($ts)->format('Y-m') : Carbon::parse($ts)->format('Y-m-d');
            if (!array_key_exists($key, $ordersMap)) continue;

            $ordersMap[$key]++;
            if (strtoupper((string) $order->currency) === $currency) {
                $revenueMap[$key] += (float) $order->subtotal_amount;
            }
        }

        return [
            'period' => $period,
            'currency' => $currency,
            'labels' => $labels,
            'revenue' => array_map(fn ($v) => round($v, 2), array_values($revenueMap)),
            'orders' => array_values($ordersMap),
        ];
    }

    public function getProjectStatusDistribution(): array
    {
        $raw = Project::selectRaw('status, COUNT(*) as count')
            ->groupBy('status')
            ->pluck('count', 'status')
            ->toArray();

        $total = array_sum($raw);
        $statuses = ['approved', 'pending', 'rejected', 'draft'];
        foreach (array_keys($raw) as $st) {
            if (!in_array($st, $statuses, true)) {
                $statuses[] = $st;
            }
        }

        $distribution = [];
        foreach ($statuses as $st) {
            $count = (int) ($raw[$st] ?? 0);
            $distribution[$st] = [
                'label' => ucfirst($st),
                'count' => $count,
                'percentage' => $total > 0 ? round(($count / $total) * 100, 1) : 0.0,
            ];
        }

        return [
            'total' => $total,
            'distribution' => $distribution,
        ];
    }
}
