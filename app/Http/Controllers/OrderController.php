<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    /**
     * Display the authenticated buyer's order history with status filtering and pagination.
     */
    public function index(Request $request)
    {
        $buyer = Auth::guard('test')->user();
        $statusFilter = strtolower((string) $request->query('status', 'all'));

        $query = Order::where('buyer_id', $buyer->id)
            ->with([
                'items.project.images',
                'items.developer',
                'payments' => fn ($q) => $q->latest(),
            ])
            ->withCount('downloads')
            ->latest();

        if ($statusFilter !== 'all' && in_array($statusFilter, Order::VALID_STATUSES, true)) {
            $query->where('status', $statusFilter);
        } else {
            $statusFilter = 'all';
        }

        $orders = $query->paginate(10)->withQueryString();

        $reviewedProjectIds = \App\Models\ProjectReview::where('buyer_id', $buyer->id)
            ->pluck('project_id')
            ->all();

        return view('user.orders.index', compact('orders', 'statusFilter', 'reviewedProjectIds'));
    }

    /**
     * Display details for a specific order owned by the authenticated buyer.
     */
    public function show(string $orderNumber)
    {
        $buyer = Auth::guard('test')->user();

        $order = Order::where('order_number', $orderNumber)
            ->where('buyer_id', $buyer->id)
            ->with([
                'items.project.images',
                'items.developer',
                'payments' => fn ($q) => $q->latest(),
                'downloads' => fn ($q) => $q->latest('downloaded_at'),
            ])
            ->firstOrFail();

        return view('user.orders.show', compact('order'));
    }
}
