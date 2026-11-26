<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CheckoutController extends Controller
{
    /**
     * Display the checkout summary for an approved project.
     */
    public function show(string $slug)
    {
        $project = Project::where('slug', $slug)
            ->where('status', 'approved')
            ->with(['category.parent', 'images', 'developer'])
            ->firstOrFail();

        $buyer = Auth::guard('test')->user();

        if ((int) $project->developer_id === (int) $buyer->id) {
            return redirect()
                ->route('project.show', $project->slug)
                ->with('error', 'You cannot purchase your own project.');
        }

        $existingPendingOrder = Order::where('buyer_id', $buyer->id)
            ->where('status', Order::STATUS_PENDING)
            ->whereHas('items', fn ($q) => $q->where('project_id', $project->id))
            ->with('items')
            ->latest()
            ->first();

        return view('user.checkout', compact('project', 'buyer', 'existingPendingOrder'));
    }

    /**
     * Create a pending Order and OrderItem snapshot using server-side pricing.
     */
    public function store(Request $request, string $slug)
    {
        $project = Project::where('slug', $slug)
            ->where('status', 'approved')
            ->with('developer')
            ->firstOrFail();

        $buyer = Auth::guard('test')->user();

        if ((int) $project->developer_id === (int) $buyer->id) {
            return redirect()
                ->route('project.show', $project->slug)
                ->with('error', 'You cannot purchase your own project.');
        }

        $order = DB::transaction(function () use ($project, $buyer) {
            $existing = Order::where('buyer_id', $buyer->id)
                ->where('status', Order::STATUS_PENDING)
                ->whereHas('items', fn ($q) => $q->where('project_id', $project->id))
                ->lockForUpdate()
                ->first();

            if ($existing) {
                return $existing;
            }

            do {
                $orderNumber = 'DM-' . now()->format('Ymd') . '-' . strtoupper(Str::random(6));
            } while (Order::where('order_number', $orderNumber)->exists());

            $order = Order::create([
                'order_number' => $orderNumber,
                'buyer_id' => $buyer->id,
                'subtotal_amount' => $project->price,
                'currency' => strtoupper($project->currency ?? 'INR'),
                'status' => Order::STATUS_PENDING,
                'paid_at' => null,
            ]);

            OrderItem::create([
                'order_id' => $order->id,
                'project_id' => $project->id,
                'developer_id' => $project->developer_id,
                'project_title_snapshot' => $project->title,
                'unit_price' => $project->price,
                'currency' => strtoupper($project->currency ?? 'INR'),
            ]);

            return $order;
        });

        return redirect()
            ->route('checkout.show', $project->slug)
            ->with('success', 'Pending order ' . $order->order_number . ' created. Payment processing will be available after Razorpay integration.');
    }
}
