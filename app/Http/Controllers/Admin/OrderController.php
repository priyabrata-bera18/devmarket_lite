<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Payment;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    /**
     * Display the Admin Orders dashboard, statistics, and filtered order listing.
     */
    public function index(Request $request)
    {
        $validated = $request->validate([
            'search' => 'nullable|string|max:120',
            'status' => 'nullable|string|in:all,pending,paid,failed,refunded,cancelled',
            'payment_status' => 'nullable|string|in:all,initiated,verified,failed',
            'provider' => 'nullable|string|in:all,razorpay,sandbox',
            'date_from' => 'nullable|date',
            'date_to' => 'nullable|date',
            'sort' => 'nullable|string|in:latest,amount_desc,amount_asc',
        ]);

        $search = trim((string) ($validated['search'] ?? ''));
        $status = $validated['status'] ?? 'all';
        $paymentStatus = $validated['payment_status'] ?? 'all';
        $provider = $validated['provider'] ?? 'all';
        $dateFrom = $validated['date_from'] ?? null;
        $dateTo = $validated['date_to'] ?? null;
        $sort = $validated['sort'] ?? 'latest';

        // Real database-driven statistics
        $totalOrders = Order::count();
        $paidOrders = Order::where('status', Order::STATUS_PAID)->count();
        $pendingOrders = Order::where('status', Order::STATUS_PENDING)->count();
        $failedOrders = Order::where('status', Order::STATUS_FAILED)->count();
        $refundedOrders = Order::where('status', Order::STATUS_REFUNDED)->count();

        // Currency-wise paid revenue (never combine distinct currencies, never count pending/failed)
        $revenueByCurrency = Order::where('status', Order::STATUS_PAID)
            ->selectRaw('currency, SUM(subtotal_amount) as total')
            ->groupBy('currency')
            ->orderBy('currency')
            ->get();

        $query = Order::with([
            'buyer',
            'items.project',
            'items.developer',
            'payments' => fn ($q) => $q->latest(),
        ])->withCount('downloads');

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('order_number', 'like', "%{$search}%")
                    ->orWhereHas('buyer', function ($bq) use ($search) {
                        $bq->where('name', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%");
                    })
                    ->orWhereHas('items', function ($iq) use ($search) {
                        $iq->where('project_title_snapshot', 'like', "%{$search}%");
                    });
            });
        }

        if ($status !== 'all' && in_array($status, Order::VALID_STATUSES, true)) {
            $query->where('status', $status);
        }

        if ($paymentStatus !== 'all' && in_array($paymentStatus, Payment::VALID_STATUSES, true)) {
            $query->whereHas('payments', fn ($pq) => $pq->where('status', $paymentStatus));
        }

        if ($provider !== 'all') {
            $query->whereHas('payments', fn ($pq) => $pq->where('provider', $provider));
        }

        if (!empty($dateFrom)) {
            $query->whereDate('created_at', '>=', $dateFrom);
        }

        if (!empty($dateTo)) {
            $query->whereDate('created_at', '<=', $dateTo);
        }

        if ($sort === 'amount_desc') {
            $query->orderBy('subtotal_amount', 'desc');
        } elseif ($sort === 'amount_asc') {
            $query->orderBy('subtotal_amount', 'asc');
        } else {
            $query->latest();
        }

        $orders = $query->paginate(15)->withQueryString();

        return view('admin.orders.index', compact(
            'orders',
            'totalOrders',
            'paidOrders',
            'pendingOrders',
            'failedOrders',
            'refundedOrders',
            'revenueByCurrency',
            'search',
            'status',
            'paymentStatus',
            'provider',
            'dateFrom',
            'dateTo',
            'sort'
        ));
    }

    /**
     * Display detailed read-only order, payment, and download audit information.
     */
    public function show(string $orderNumber)
    {
        $order = Order::where('order_number', $orderNumber)
            ->with([
                'buyer',
                'items.project',
                'items.developer',
                'payments' => fn ($q) => $q->latest(),
                'downloads' => fn ($q) => $q->with(['buyer', 'project'])->latest('downloaded_at'),
            ])
            ->firstOrFail();

        return view('admin.orders.show', compact('order'));
    }
}
