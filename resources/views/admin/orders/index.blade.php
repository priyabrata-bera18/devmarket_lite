@extends('admin.layouts.app')

@section('title', 'Orders | Admin Control Center')

@section('content')
<div class="container-fluid py-4">
    <div class="d-flex align-items-center justify-content-between flex-wrap gap-3 mb-4">
        <div>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-1 small">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Orders</li>
                </ol>
            </nav>
            <h1 class="h3 fw-bold mb-0">Order Management</h1>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="row g-3 mb-4">
        <div class="col-6 col-md-4 col-xl-2">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body">
                    <div class="text-secondary small fw-semibold">Total Orders</div>
                    <div class="h4 fw-bold mb-0 mt-1">{{ number_format($totalOrders) }}</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-4 col-xl-2">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body">
                    <div class="text-success small fw-semibold">Paid Orders</div>
                    <div class="h4 fw-bold text-success mb-0 mt-1">{{ number_format($paidOrders) }}</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-4 col-xl-2">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body">
                    <div class="text-warning small fw-semibold">Pending</div>
                    <div class="h4 fw-bold text-warning mb-0 mt-1">{{ number_format($pendingOrders) }}</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-4 col-xl-2">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body">
                    <div class="text-danger small fw-semibold">Failed</div>
                    <div class="h4 fw-bold text-danger mb-0 mt-1">{{ number_format($failedOrders) }}</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-4 col-xl-2">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body">
                    <div class="text-secondary small fw-semibold">Refunded</div>
                    <div class="h4 fw-bold mb-0 mt-1">{{ number_format($refundedOrders) }}</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-4 col-xl-2">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body">
                    <div class="text-primary small fw-semibold">Paid Revenue</div>
                    @if($revenueByCurrency->count() > 0)
                        @foreach($revenueByCurrency as $rev)
                            <div class="fw-bold text-dark mt-1" style="font-size: 1rem;">
                                {{ strtoupper($rev->currency) }} {{ number_format((float) $rev->total, 2) }}
                            </div>
                        @endforeach
                    @else
                        <div class="h5 fw-bold mb-0 mt-1">0.00</div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Search & Filters -->
    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('admin.orders.index') }}" class="row g-3 align-items-end">
                <div class="col-12 col-md-4 col-lg-3">
                    <label class="form-label small fw-semibold">Search</label>
                    <input type="text" name="search" value="{{ $search }}" class="form-control" placeholder="Order #, buyer, or project...">
                </div>
                <div class="col-6 col-md-4 col-lg-2">
                    <label class="form-label small fw-semibold">Order Status</label>
                    <select name="status" class="form-select">
                        @foreach(['all' => 'All', 'pending' => 'Pending', 'paid' => 'Paid', 'failed' => 'Failed', 'refunded' => 'Refunded', 'cancelled' => 'Cancelled'] as $k => $v)
                            <option value="{{ $k }}" {{ $status === $k ? 'selected' : '' }}>{{ $v }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-6 col-md-4 col-lg-2">
                    <label class="form-label small fw-semibold">Payment Status</label>
                    <select name="payment_status" class="form-select">
                        @foreach(['all' => 'All', 'initiated' => 'Initiated', 'verified' => 'Verified', 'failed' => 'Failed'] as $k => $v)
                            <option value="{{ $k }}" {{ $paymentStatus === $k ? 'selected' : '' }}>{{ $v }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-6 col-md-3 col-lg-1">
                    <label class="form-label small fw-semibold">Provider</label>
                    <select name="provider" class="form-select">
                        <option value="all" {{ $provider === 'all' ? 'selected' : '' }}>All</option>
                        <option value="razorpay" {{ $provider === 'razorpay' ? 'selected' : '' }}>Razorpay</option>
                        <option value="sandbox" {{ $provider === 'sandbox' ? 'selected' : '' }}>Sandbox</option>
                    </select>
                </div>
                <div class="col-6 col-md-3 col-lg-1">
                    <label class="form-label small fw-semibold">From</label>
                    <input type="date" name="date_from" value="{{ $dateFrom }}" class="form-control">
                </div>
                <div class="col-6 col-md-3 col-lg-1">
                    <label class="form-label small fw-semibold">To</label>
                    <input type="date" name="date_to" value="{{ $dateTo }}" class="form-control">
                </div>
                <div class="col-6 col-md-3 col-lg-2 d-flex gap-2">
                    <button type="submit" class="btn btn-dark w-100 fw-semibold">Filter</button>
                    <a href="{{ route('admin.orders.index') }}" class="btn btn-outline-secondary">Reset</a>
                </div>
            </form>
        </div>
    </div>

    <!-- Orders Table -->
    <div class="card border-0 shadow-sm rounded-4">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Order #</th>
                        <th>Buyer</th>
                        <th>Project &amp; Developer</th>
                        <th>Amount</th>
                        <th>Order Status</th>
                        <th>Payment</th>
                        <th>Order Date</th>
                        <th>Paid Date</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($orders as $order)
                        @php
                            $firstItem = $order->items->first();
                            $latestPayment = $order->payments->first();
                            $badgeClass = match($order->status) {
                                'paid' => 'bg-success-subtle text-success-emphasis',
                                'pending' => 'bg-warning-subtle text-warning-emphasis',
                                'failed' => 'bg-danger-subtle text-danger-emphasis',
                                default => 'bg-secondary-subtle text-secondary-emphasis',
                            };
                        @endphp
                        <tr>
                            <td class="fw-bold">{{ $order->order_number }}</td>
                            <td>
                                <div class="fw-semibold">{{ $order->buyer?->name ?? 'Unknown' }}</div>
                                <div class="text-secondary small">{{ $order->buyer?->email ?? '' }}</div>
                            </td>
                            <td>
                                <div class="fw-semibold">
                                    {{ $firstItem?->project_title_snapshot ?? '—' }}
                                    @if($order->items->count() > 1)
                                        <span class="badge bg-light text-dark border">+{{ $order->items->count() - 1 }}</span>
                                    @endif
                                </div>
                                <div class="text-secondary small">{{ $firstItem?->developer?->name ?? '—' }}</div>
                            </td>
                            <td class="fw-bold">{{ strtoupper($order->currency) }} {{ number_format((float) $order->subtotal_amount, 2) }}</td>
                            <td>
                                <span class="badge rounded-pill px-3 py-1 {{ $badgeClass }}">{{ ucfirst($order->status) }}</span>
                            </td>
                            <td>
                                @if($latestPayment)
                                    <div class="small fw-semibold">{{ ucfirst($latestPayment->provider) }}</div>
                                    <div class="small text-secondary">{{ ucfirst($latestPayment->status) }}</div>
                                @else
                                    <span class="text-secondary small">—</span>
                                @endif
                            </td>
                            <td class="small text-secondary">{{ $order->created_at?->format('M d, Y') }}</td>
                            <td class="small text-secondary">{{ $order->paid_at?->format('M d, Y') ?? '—' }}</td>
                            <td class="text-end">
                                <a href="{{ route('admin.orders.show', $order->order_number) }}" class="btn btn-sm btn-outline-dark rounded-pill px-3">
                                    View
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center py-5 text-secondary">No orders found matching your criteria.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($orders->hasPages())
            <div class="card-footer bg-white border-0 py-3">
                {{ $orders->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
