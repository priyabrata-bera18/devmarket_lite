<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\Project;
use App\Models\ProjectDownload;
use App\Models\ProjectReview;
use App\Models\Registration;
use App\Models\Technology;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    private function resolveDateRange(Request $request): array
    {
        $days = in_array((int) $request->query('days', 30), [7, 30, 90, 365], true)
            ? (int) $request->query('days', 30)
            : 30;

        $fromInput = $request->query('from');
        $toInput = $request->query('to');

        if ($fromInput && $toInput) {
            try {
                $from = Carbon::parse($fromInput)->startOfDay();
                $to = Carbon::parse($toInput)->endOfDay();
                if ($from->lte($to) && $from->diffInDays($to) <= 366) {
                    return [$from, $to, $days, true];
                }
            } catch (\Throwable $e) {
                // Fall back to preset window
            }
        }

        return [now()->subDays($days)->startOfDay(), now()->endOfDay(), $days, false];
    }

    public function index(Request $request): View
    {
        [$from, $to, $days, $isCustom] = $this->resolveDateRange($request);

        $totalUsers = Registration::count();
        $totalDevelopers = Registration::where('role', 'developer')->count();
        $totalBuyers = Registration::where('role', 'buyer')->count();
        $totalProjects = Project::count();
        $totalPaidOrders = Order::where('status', 'paid')->whereBetween('created_at', [$from, $to])->count();
        $totalDownloads = ProjectDownload::whereBetween('created_at', [$from, $to])->count();
        $avgRating = round((float) (ProjectReview::avg('rating') ?? 0), 2);

        $revenueByCurrency = Payment::where('status', Payment::STATUS_VERIFIED)
            ->whereBetween('created_at', [$from, $to])
            ->selectRaw('UPPER(currency) as curr, SUM(amount) as total')
            ->groupBy('curr')
            ->pluck('total', 'curr');

        $projectStatusDist = Project::selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $paymentStatusDist = Payment::whereBetween('created_at', [$from, $to])
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        // Time-series trends (grouped by date)
        $revTrend = Payment::where('status', Payment::STATUS_VERIFIED)
            ->whereBetween('created_at', [$from, $to])
            ->selectRaw('DATE(created_at) as dt, UPPER(currency) as curr, SUM(amount) as total')
            ->groupBy('dt', 'curr')
            ->orderBy('dt')
            ->get();

        $ordersTrend = Order::whereBetween('created_at', [$from, $to])
            ->selectRaw('DATE(created_at) as dt, status, COUNT(*) as total')
            ->groupBy('dt', 'status')
            ->orderBy('dt')
            ->get();

        $usersTrend = Registration::whereBetween('created_at', [$from, $to])
            ->selectRaw('DATE(created_at) as dt, role, COUNT(*) as total')
            ->groupBy('dt', 'role')
            ->orderBy('dt')
            ->get();

        $topDownloaded = ProjectDownload::whereBetween('created_at', [$from, $to])
            ->selectRaw('project_id, COUNT(*) as downloads_count')
            ->groupBy('project_id')
            ->orderByDesc('downloads_count')
            ->limit(8)
            ->with('project:id,title,slug')
            ->get();

        $topTechnologies = Technology::withCount(['projects' => fn ($q) => $q->where('status', 'approved')])
            ->orderByDesc('projects_count')
            ->limit(8)
            ->get(['id', 'name']);

        // Top Selling Projects (grouped by currency)
        $topSellingProjects = OrderItem::whereHas('order', fn ($q) => $q->where('status', 'paid')->whereBetween('created_at', [$from, $to]))
            ->selectRaw('project_id, MAX(project_title_snapshot) as title, UPPER(currency) as curr, COUNT(*) as sales_count, SUM(unit_price) as gross_total')
            ->groupBy('project_id', 'curr')
            ->orderByDesc('gross_total')
            ->limit(10)
            ->get();

        // Top Developers (grouped by currency)
        $topDevelopers = OrderItem::whereHas('order', fn ($q) => $q->where('status', 'paid')->whereBetween('created_at', [$from, $to]))
            ->with('developer:id,name')
            ->selectRaw('developer_id, UPPER(currency) as curr, COUNT(*) as sales_count, COUNT(DISTINCT project_id) as projects_sold, SUM(unit_price) as gross_total')
            ->groupBy('developer_id', 'curr')
            ->orderByDesc('gross_total')
            ->limit(10)
            ->get();

        $recentTransactions = Payment::with('order:id,order_number')
            ->whereBetween('created_at', [$from, $to])
            ->latest()
            ->limit(10)
            ->get(['id', 'order_id', 'provider_payment_id', 'provider_order_id', 'amount', 'currency', 'status', 'created_at']);

        // Note: Payment mode is currently environment-based (test vs live) — not stored per historical row
        $paymentModeLabel = str_starts_with((string) config('services.razorpay.key', ''), 'rzp_live_') ? 'Live Mode' : 'Test Mode';

        return view('admin.reports.index', compact(
            'days',
            'from',
            'to',
            'isCustom',
            'paymentModeLabel',
            'totalUsers',
            'totalDevelopers',
            'totalBuyers',
            'totalProjects',
            'totalPaidOrders',
            'totalDownloads',
            'avgRating',
            'revenueByCurrency',
            'projectStatusDist',
            'paymentStatusDist',
            'revTrend',
            'ordersTrend',
            'usersTrend',
            'topDownloaded',
            'topTechnologies',
            'topSellingProjects',
            'topDevelopers',
            'recentTransactions'
        ));
    }

    public function exportCsv(Request $request): StreamedResponse
    {
        [$from, $to, $days] = $this->resolveDateRange($request);

        $orders = Order::with('buyer:id,name,email')
            ->whereBetween('created_at', [$from, $to])
            ->latest()
            ->get(['id', 'order_number', 'buyer_id', 'subtotal_amount', 'currency', 'status', 'created_at']);

        return response()->streamDownload(function () use ($orders) {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['Order Number', 'Buyer Name', 'Buyer Email', 'Amount', 'Currency', 'Status', 'Date']);
            foreach ($orders as $order) {
                fputcsv($out, [
                    $order->order_number,
                    $order->buyer?->name ?? '',
                    $order->buyer?->email ?? '',
                    $order->subtotal_amount,
                    strtoupper((string) $order->currency),
                    $order->status,
                    $order->created_at?->toDateTimeString(),
                ]);
            }
            fclose($out);
        }, 'devmarket-orders-' . $days . 'd.csv', ['Content-Type' => 'text/csv']);
    }
}
