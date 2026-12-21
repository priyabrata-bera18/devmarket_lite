@extends('admin.layouts.app')

@section('title', 'Orders | Admin Control Center')

@section('content')
<div class="container-fluid py-4 px-lg-4">
    {{-- Header & Breadcrumb --}}
    <div class="d-flex align-items-center justify-content-between flex-wrap gap-3 mb-4">
        <div>
            <nav aria-label="breadcrumb" class="mb-2">
                <ol class="breadcrumb mb-0 align-items-center" style="font-size: 0.82rem;">
                    <li class="breadcrumb-item">
                        <a href="{{ route('admin.dashboard') }}" class="text-decoration-none text-primary fw-semibold d-inline-flex align-items-center gap-1">
                            <i class="fa-solid fa-house" style="font-size: 0.75rem;"></i>
                            <span>Dashboard</span>
                        </a>
                    </li>
                    <li class="breadcrumb-item active text-secondary fw-medium" aria-current="page">Orders</li>
                </ol>
            </nav>
            <h1 class="h3 fw-bold text-dark mb-1" style="letter-spacing: -0.02em;">Order Management</h1>
            <p class="text-secondary small mb-0">Monitor marketplace transactions, payment verifications, and order statuses.</p>
        </div>
    </div>

    {{-- Statistics Cards --}}
    <link rel="stylesheet" href="{{ asset('assets/css/adminCSS/admin-orders.css') }}">
    <div class="row g-3 mb-4">
        <div class="col-6 col-md-4 col-xl-2">
            <div class="card border shadow-sm rounded-4 h-100 dm-order-stat-card" style="border-top: 3px solid #64748b !important;">
                <div class="card-body p-3">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <span class="text-secondary fw-semibold text-uppercase" style="font-size: 0.7rem; letter-spacing: 0.04em;">Total Orders</span>
                        <span class="d-inline-flex align-items-center justify-content-center rounded-3 bg-light text-secondary" style="width: 34px; height: 34px;">
                            <i class="fa-solid fa-bag-shopping" style="font-size: 0.85rem;"></i>
                        </span>
                    </div>
                    <div class="h4 fw-bold text-dark mb-0 dm-order-stat-num">{{ number_format($totalOrders) }}</div>
                </div>
            </div>
        </div>

        <div class="col-6 col-md-4 col-xl-2">
            <div class="card border shadow-sm rounded-4 h-100 dm-order-stat-card" style="border-top: 3px solid #16a34a !important;">
                <div class="card-body p-3">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <span class="text-success fw-semibold text-uppercase" style="font-size: 0.7rem; letter-spacing: 0.04em;">Paid Orders</span>
                        <span class="d-inline-flex align-items-center justify-content-center rounded-3 bg-success-subtle text-success" style="width: 34px; height: 34px;">
                            <i class="fa-solid fa-circle-check" style="font-size: 0.85rem;"></i>
                        </span>
                    </div>
                    <div class="h4 fw-bold text-success mb-0 dm-order-stat-num">{{ number_format($paidOrders) }}</div>
                </div>
            </div>
        </div>

        <div class="col-6 col-md-4 col-xl-2">
            <div class="card border shadow-sm rounded-4 h-100 dm-order-stat-card" style="border-top: 3px solid #f59e0b !important;">
                <div class="card-body p-3">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <span class="text-warning fw-semibold text-uppercase" style="font-size: 0.7rem; letter-spacing: 0.04em;">Pending</span>
                        <span class="d-inline-flex align-items-center justify-content-center rounded-3 bg-warning-subtle text-warning-emphasis" style="width: 34px; height: 34px;">
                            <i class="fa-solid fa-clock" style="font-size: 0.85rem;"></i>
                        </span>
                    </div>
                    <div class="h4 fw-bold text-warning mb-0 dm-order-stat-num">{{ number_format($pendingOrders) }}</div>
                </div>
            </div>
        </div>

        <div class="col-6 col-md-4 col-xl-2">
            <div class="card border shadow-sm rounded-4 h-100 dm-order-stat-card" style="border-top: 3px solid #dc2626 !important;">
                <div class="card-body p-3">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <span class="text-danger fw-semibold text-uppercase" style="font-size: 0.7rem; letter-spacing: 0.04em;">Failed</span>
                        <span class="d-inline-flex align-items-center justify-content-center rounded-3 bg-danger-subtle text-danger" style="width: 34px; height: 34px;">
                            <i class="fa-solid fa-circle-xmark" style="font-size: 0.85rem;"></i>
                        </span>
                    </div>
                    <div class="h4 fw-bold text-danger mb-0 dm-order-stat-num">{{ number_format($failedOrders) }}</div>
                </div>
            </div>
        </div>

        <div class="col-6 col-md-4 col-xl-2">
            <div class="card border shadow-sm rounded-4 h-100 dm-order-stat-card" style="border-top: 3px solid #94a3b8 !important;">
                <div class="card-body p-3">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <span class="text-secondary fw-semibold text-uppercase" style="font-size: 0.7rem; letter-spacing: 0.04em;">Refunded</span>
                        <span class="d-inline-flex align-items-center justify-content-center rounded-3 bg-secondary-subtle text-secondary" style="width: 34px; height: 34px;">
                            <i class="fa-solid fa-rotate-left" style="font-size: 0.85rem;"></i>
                        </span>
                    </div>
                    <div class="h4 fw-bold text-dark mb-0 dm-order-stat-num">{{ number_format($refundedOrders) }}</div>
                </div>
            </div>
        </div>

        <div class="col-6 col-md-4 col-xl-2">
            <div class="card border shadow-sm rounded-4 h-100 dm-order-stat-card" style="border-top: 3px solid #2563eb !important;">
                <div class="card-body p-3">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <span class="text-primary fw-semibold text-uppercase" style="font-size: 0.7rem; letter-spacing: 0.04em;">Paid Revenue</span>
                        <span class="d-inline-flex align-items-center justify-content-center rounded-3 bg-primary-subtle text-primary" style="width: 34px; height: 34px;">
                            <i class="fa-solid fa-indian-rupee-sign" style="font-size: 0.85rem;"></i>
                        </span>
                    </div>
                    @if($revenueByCurrency->count() > 0)
                        @foreach($revenueByCurrency as $rev)
                            <div class="fw-bold text-dark" style="font-size: 1.05rem;">
                                {{ strtoupper($rev->currency) }} {{ number_format((float) $rev->total, 2) }}
                            </div>
                        @endforeach
                    @else
                        <div class="h5 fw-bold text-dark mb-0">0.00</div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- Search & Filters --}}
    <div class="card border shadow-sm rounded-4 mb-4" style="border-color: #e2e8f0 !important;">
        <div class="card-body p-3 p-lg-4">
            <form method="GET" action="{{ route('admin.orders.index') }}" class="row g-3 align-items-end">
                <div class="col-12 col-md-4 col-lg-3">
                    <label class="form-label text-uppercase text-secondary fw-semibold mb-1" style="font-size: 0.72rem; letter-spacing: 0.04em;">Search</label>
                    <input type="text" name="search" value="{{ $search }}" class="form-control form-control-sm py-2 px-3 rounded-3" placeholder="Order #, buyer, or project...">
                </div>
                <div class="col-6 col-md-4 col-lg-2">
                    <label class="form-label text-uppercase text-secondary fw-semibold mb-1" style="font-size: 0.72rem; letter-spacing: 0.04em;">Order Status</label>
                    <select name="status" class="form-select form-select-sm py-2 px-3 rounded-3">
                        @foreach(['all' => 'All', 'pending' => 'Pending', 'paid' => 'Paid', 'failed' => 'Failed', 'refunded' => 'Refunded', 'cancelled' => 'Cancelled'] as $k => $v)
                            <option value="{{ $k }}" {{ $status === $k ? 'selected' : '' }}>{{ $v }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-6 col-md-4 col-lg-2">
                    <label class="form-label text-uppercase text-secondary fw-semibold mb-1" style="font-size: 0.72rem; letter-spacing: 0.04em;">Payment Status</label>
                    <select name="payment_status" class="form-select form-select-sm py-2 px-3 rounded-3">
                        @foreach(['all' => 'All', 'initiated' => 'Initiated', 'verified' => 'Verified', 'failed' => 'Failed'] as $k => $v)
                            <option value="{{ $k }}" {{ $paymentStatus === $k ? 'selected' : '' }}>{{ $v }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-6 col-md-3 col-lg-1">
                    <label class="form-label text-uppercase text-secondary fw-semibold mb-1" style="font-size: 0.72rem; letter-spacing: 0.04em;">Provider</label>
                    <select name="provider" class="form-select form-select-sm py-2 px-2 rounded-3">
                        <option value="all" {{ $provider === 'all' ? 'selected' : '' }}>All</option>
                        <option value="razorpay" {{ $provider === 'razorpay' ? 'selected' : '' }}>Razorpay</option>
                        <option value="sandbox" {{ $provider === 'sandbox' ? 'selected' : '' }}>Sandbox</option>
                    </select>
                </div>
                <div class="col-6 col-md-3 col-lg-1">
                    <label class="form-label text-uppercase text-secondary fw-semibold mb-1" style="font-size: 0.72rem; letter-spacing: 0.04em;">From</label>
                    <input type="date" name="date_from" value="{{ $dateFrom }}" class="form-control form-control-sm py-2 px-2 rounded-3">
                </div>
                <div class="col-6 col-md-3 col-lg-1">
                    <label class="form-label text-uppercase text-secondary fw-semibold mb-1" style="font-size: 0.72rem; letter-spacing: 0.04em;">To</label>
                    <input type="date" name="date_to" value="{{ $dateTo }}" class="form-control form-control-sm py-2 px-2 rounded-3">
                </div>
                <div class="col-6 col-md-3 col-lg-2 d-flex gap-2">
                    <button type="submit" class="btn btn-primary btn-sm py-2 px-3 w-100 fw-semibold rounded-pill shadow-sm d-inline-flex align-items-center justify-content-center gap-1">
                        <i class="fa-solid fa-filter" style="font-size: 0.75rem;"></i>
                        <span>Filter</span>
                    </button>
                    <a href="{{ route('admin.orders.index') }}" class="btn btn-outline-secondary btn-sm py-2 px-3 fw-semibold rounded-pill d-inline-flex align-items-center justify-content-center gap-1">
                        <i class="fa-solid fa-rotate-left" style="font-size: 0.75rem;"></i>
                        <span>Reset</span>
                    </a>
                </div>
            </form>
        </div>
    </div>

    {{-- Orders Table --}}
    <div class="card border shadow-sm rounded-4 overflow-hidden" style="border-color: #e2e8f0 !important;">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" style="font-size: 0.875rem;">
                <thead class="table-light">
                    <tr class="text-uppercase text-secondary" style="font-size: 0.73rem; letter-spacing: 0.04em;">
                        <th class="py-3 ps-4">Order #</th>
                        <th class="py-3">Buyer</th>
                        <th class="py-3">Project &amp; Developer</th>
                        <th class="py-3">Amount</th>
                        <th class="py-3">Order Status</th>
                        <th class="py-3">Payment</th>
                        <th class="py-3">Order Date</th>
                        <th class="py-3">Paid Date</th>
                        <th class="py-3 pe-4 text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($orders as $order)
                        @php
                            $firstItem = $order->items->first();
                            $latestPayment = $order->payments->first();
                            $badgeClass = match($order->status) {
                                'paid' => 'bg-success-subtle text-success-emphasis border border-success-subtle',
                                'pending' => 'bg-warning-subtle text-warning-emphasis border border-warning-subtle',
                                'failed' => 'bg-danger-subtle text-danger-emphasis border border-danger-subtle',
                                default => 'bg-secondary-subtle text-secondary-emphasis border border-secondary-subtle',
                            };
                        @endphp
                        <tr>
                            <td class="ps-4 fw-bold text-primary text-nowrap" style="font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace; font-size: 0.82rem;">
                                {{ $order->order_number }}
                            </td>
                            <td>
                                <div class="fw-semibold text-dark">{{ $order->buyer?->name ?? 'Unknown' }}</div>
                                <div class="text-secondary" style="font-size: 0.78rem;">{{ $order->buyer?->email ?? '' }}</div>
                            </td>
                            <td>
                                <div class="fw-semibold text-dark">
                                    {{ $firstItem?->project_title_snapshot ?? '—' }}
                                    @if($order->items->count() > 1)
                                        <span class="badge bg-light text-dark border ms-1">+{{ $order->items->count() - 1 }}</span>
                                    @endif
                                </div>
                                <div class="text-secondary" style="font-size: 0.78rem;">{{ $firstItem?->developer?->name ?? '—' }}</div>
                            </td>
                            <td class="fw-bold text-dark text-nowrap">
                                {{ strtoupper($order->currency) }} {{ number_format((float) $order->subtotal_amount, 2) }}
                            </td>
                            <td>
                                <span class="badge rounded-pill px-3 py-1 fw-semibold {{ $badgeClass }}" style="font-size: 0.75rem;">
                                    {{ ucfirst($order->status) }}
                                </span>
                            </td>
                            <td>
                                @if($latestPayment)
                                    <div class="fw-semibold text-dark" style="font-size: 0.82rem;">{{ ucfirst($latestPayment->provider) }}</div>
                                    <div class="text-secondary" style="font-size: 0.75rem;">{{ ucfirst($latestPayment->status) }}</div>
                                @else
                                    <span class="text-secondary small">—</span>
                                @endif
                            </td>
                            <td class="text-secondary text-nowrap" style="font-size: 0.82rem;">{{ $order->created_at?->format('M d, Y') }}</td>
                            <td class="text-secondary text-nowrap" style="font-size: 0.82rem;">{{ $order->paid_at?->format('M d, Y') ?? '—' }}</td>
                            <td class="pe-4 text-end text-nowrap">
                                <a href="{{ route('admin.orders.show', $order->order_number) }}" class="btn btn-sm btn-outline-primary rounded-pill px-3 fw-semibold d-inline-flex align-items-center gap-1" style="font-size: 0.78rem;">
                                    <i class="fa-regular fa-eye"></i>
                                    <span>View</span>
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
            <div class="card-footer bg-white border-top py-3 px-4">
                {{ $orders->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
