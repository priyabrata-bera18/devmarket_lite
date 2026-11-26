@extends('layouts.app')

@section('title', 'My Orders — DevMarket Lite')

@push('styles')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
<style>
    .dm-orders-page {
        background: #f8fafc;
        min-height: 75vh;
        padding: 32px 0 64px 0;
        font-family: "Plus Jakarta Sans", -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
    }
    .dm-orders-filter-bar {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        margin-bottom: 24px;
    }
    .dm-orders-filter-pill {
        padding: 7px 16px;
        border-radius: 9999px;
        font-size: 0.84rem;
        font-weight: 700;
        text-decoration: none;
        border: 1px solid #e2e8f0;
        background: #ffffff;
        color: #475569;
        transition: all 0.18s ease;
    }
    .dm-orders-filter-pill:hover {
        border-color: #cbd5e1;
        color: #0f172a;
    }
    .dm-orders-filter-pill.active {
        background: #09090b;
        border-color: #09090b;
        color: #ffffff;
    }
    .dm-order-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 20px 22px;
        box-shadow: 0 6px 20px -8px rgba(15, 23, 42, 0.06);
    }
    .dm-order-thumb {
        width: 88px;
        aspect-ratio: 16 / 9;
        border-radius: 10px;
        overflow: hidden;
        background: #0f172a;
        flex-shrink: 0;
    }
    .dm-order-thumb img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        object-position: top center;
        display: block;
    }
</style>
@endpush

@section('content')
<div class="dm-orders-page">
    <div class="container-xl">
        <div class="d-flex align-items-center justify-content-between flex-wrap gap-3 mb-4">
            <div>
                <h1 class="h3 fw-bold text-dark mb-1">My Orders</h1>
                <p class="text-secondary small mb-0">Track your software purchases, payment status, and source code downloads.</p>
            </div>
            <a href="{{ route('projects.index') }}" class="btn btn-outline-dark rounded-pill px-4 fw-semibold btn-sm">
                Browse Marketplace
            </a>
        </div>

        <!-- Status Filter Pills -->
        <div class="dm-orders-filter-bar" role="navigation" aria-label="Filter orders by status">
            @foreach(['all' => 'All', 'pending' => 'Pending', 'paid' => 'Paid', 'failed' => 'Failed', 'refunded' => 'Refunded', 'cancelled' => 'Cancelled'] as $key => $label)
                <a href="{{ route('orders.index', $key === 'all' ? [] : ['status' => $key]) }}"
                   class="dm-orders-filter-pill {{ $statusFilter === $key ? 'active' : '' }}">
                    {{ $label }}
                </a>
            @endforeach
        </div>

        @if($orders->count() > 0)
            <div class="d-flex flex-column gap-3">
                @foreach($orders as $order)
                    @php
                        $item = $order->items->first();
                        $project = $item?->project;
                        $latestPayment = $order->payments->first();
                        $curr = strtoupper($order->currency ?? 'INR');
                        $symbol = match($curr) {
                            'INR' => '₹', 'USD' => '$', 'EUR' => '€', 'GBP' => '£', default => $curr . ' '
                        };
                        $statusBadge = match($order->status) {
                            'paid' => 'bg-success-subtle text-success-emphasis border-success-subtle',
                            'pending' => 'bg-warning-subtle text-warning-emphasis border-warning-subtle',
                            'failed' => 'bg-danger-subtle text-danger-emphasis border-danger-subtle',
                            default => 'bg-secondary-subtle text-secondary-emphasis border-secondary-subtle',
                        };
                    @endphp

                    <article class="dm-order-card">
                        <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 pb-3 mb-3 border-bottom">
                            <div class="d-flex align-items-center flex-wrap gap-3">
                                <span class="fw-bold text-dark">{{ $order->order_number }}</span>
                                <span class="text-secondary small">{{ $order->created_at?->format('M d, Y h:i A') }}</span>
                            </div>
                            <div class="d-flex align-items-center gap-2">
                                <span class="badge border rounded-pill px-3 py-1 {{ $statusBadge }}">
                                    {{ ucfirst($order->status) }}
                                </span>
                                @if($latestPayment)
                                    <span class="badge bg-light text-secondary border rounded-pill px-3 py-1">
                                        {{ ucfirst($latestPayment->provider) }}: {{ ucfirst($latestPayment->status) }}
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
                            <div class="d-flex align-items-center gap-3 min-w-0">
                                <div class="dm-order-thumb">
                                    @if($project && $project->thumbnail_url)
                                        <img src="{{ $project->thumbnail_url }}" alt="{{ $item?->project_title_snapshot ?? 'Project' }}">
                                    @else
                                        <div class="w-100 h-100 d-flex align-items-center justify-content-center text-white-50 small fw-bold">&lt;/&gt;</div>
                                    @endif
                                </div>
                                <div class="min-w-0">
                                    <h2 class="h6 fw-bold text-dark mb-1 text-truncate">
                                        {{ $item?->project_title_snapshot ?? $project?->title ?? 'Software Project' }}
                                    </h2>
                                    <p class="text-secondary small mb-1">
                                        Developer: <strong>{{ $item?->developer?->name ?? 'Developer' }}</strong>
                                    </p>
                                    @if($order->paid_at)
                                        <p class="text-success small mb-0">
                                            Paid on {{ $order->paid_at->format('M d, Y h:i A') }}
                                        </p>
                                    @elseif($order->status === 'pending')
                                        <p class="text-warning-emphasis small mb-0">
                                            Payment pending verification
                                        </p>
                                    @endif
                                </div>
                            </div>

                            <div class="d-flex align-items-center flex-wrap gap-2">
                                <div class="text-end me-2">
                                    <div class="text-secondary small">Total</div>
                                    <div class="h5 fw-bold text-dark mb-0">
                                        {{ $symbol }}{{ number_format((float) $order->subtotal_amount, 2) }}
                                    </div>
                                </div>

                                <a href="{{ route('orders.show', $order->order_number) }}" class="btn btn-outline-secondary btn-sm rounded-pill px-3 fw-semibold">
                                    Order Details
                                </a>

                                @if($order->isPaid() && $project)
                                    <a href="{{ route('orders.download', [$order->order_number, $project->id]) }}" class="btn btn-dark btn-sm rounded-pill px-3 fw-semibold">
                                        <i class="bi bi-download me-1" aria-hidden="true"></i> Download ZIP
                                    </a>
                                    @if(in_array($project->id, $reviewedProjectIds ?? [], true))
                                        <span class="badge bg-success-subtle text-success-emphasis border border-success-subtle rounded-pill px-3 py-2">
                                            Reviewed
                                        </span>
                                    @else
                                        <a href="{{ route('project.show', $project->slug) }}#reviews" class="btn btn-outline-primary btn-sm rounded-pill px-3 fw-semibold">
                                            Review Project
                                        </a>
                                    @endif
                                @elseif($order->status === 'pending' && $project)
                                    <a href="{{ route('checkout.show', $project->slug) }}" class="btn btn-primary btn-sm rounded-pill px-3 fw-semibold">
                                        Complete Payment
                                    </a>
                                @endif
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>

            <div class="mt-4">
                {{ $orders->links() }}
            </div>
        @else
            <div class="dm-order-card text-center py-5">
                <i class="bi bi-bag-x fs-1 text-secondary mb-3 d-block" aria-hidden="true"></i>
                <h2 class="h5 fw-bold text-dark">No orders found</h2>
                <p class="text-secondary small mb-3">
                    {{ $statusFilter === 'all' ? 'You have not placed any orders yet.' : 'No ' . $statusFilter . ' orders found.' }}
                </p>
                <a href="{{ route('projects.index') }}" class="btn btn-dark rounded-pill px-4 fw-semibold">
                    Explore Projects
                </a>
            </div>
        @endif
    </div>
</div>
@endsection
