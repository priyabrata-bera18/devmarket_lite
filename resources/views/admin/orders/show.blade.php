@extends('admin.layouts.app')

@section('title', 'Order ' . $order->order_number . ' | Admin Control Center')

@section('content')
<div class="container-fluid py-4">
    <div class="d-flex align-items-center justify-content-between flex-wrap gap-3 mb-4">
        <div>
            <a href="{{ route('admin.orders.index') }}" class="text-decoration-none text-secondary small fw-semibold">
                &larr; Back to Orders
            </a>
            <h1 class="h3 fw-bold mb-0 mt-1">Order {{ $order->order_number }}</h1>
        </div>
        <span class="badge bg-dark rounded-pill px-3 py-2">{{ ucfirst($order->status) }}</span>
    </div>

    <div class="row g-4">
        <div class="col-lg-8">
            <!-- Purchased Projects (Historical Snapshots) -->
            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-header bg-white border-0 pt-4 px-4">
                    <h2 class="h6 fw-bold text-uppercase text-secondary mb-0">Purchased Projects</h2>
                </div>
                <div class="card-body px-4 pb-4">
                    @foreach($order->items as $item)
                        <div class="d-flex justify-content-between align-items-start flex-wrap gap-3 py-3 border-bottom">
                            <div>
                                <div class="fw-bold text-dark">{{ $item->project_title_snapshot }}</div>
                                <div class="small text-secondary">
                                    Project ID: #{{ $item->project_id }}
                                    @if($item->project)
                                        &middot; Current Title: {{ $item->project->title }} ({{ ucfirst($item->project->status) }})
                                    @endif
                                </div>
                                <div class="small text-secondary">
                                    Developer: {{ $item->developer?->name ?? 'Unknown' }} (#{{ $item->developer_id }})
                                </div>
                            </div>
                            <div class="text-end">
                                <div class="fw-bold">{{ strtoupper($item->currency) }} {{ number_format((float) $item->unit_price, 2) }}</div>
                                @if($item->project)
                                    <a href="{{ route('admin.projects.show', $item->project_id) }}" class="btn btn-sm btn-outline-primary rounded-pill mt-1">
                                        Inspect Project
                                    </a>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Payment Information (No Secrets Exposed) -->
            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-header bg-white border-0 pt-4 px-4">
                    <h2 class="h6 fw-bold text-uppercase text-secondary mb-0">Payment Records</h2>
                </div>
                <div class="card-body px-4 pb-4">
                    @forelse($order->payments as $payment)
                        <dl class="row small mb-3 pb-3 border-bottom">
                            <dt class="col-sm-4 text-secondary">Provider</dt>
                            <dd class="col-sm-8 fw-semibold">{{ ucfirst($payment->provider) }}</dd>

                            <dt class="col-sm-4 text-secondary">Provider Order ID</dt>
                            <dd class="col-sm-8"><code>{{ $payment->provider_order_id }}</code></dd>

                            <dt class="col-sm-4 text-secondary">Provider Payment ID</dt>
                            <dd class="col-sm-8"><code>{{ $payment->provider_payment_id ?? '—' }}</code></dd>

                            <dt class="col-sm-4 text-secondary">Amount</dt>
                            <dd class="col-sm-8 fw-bold">{{ strtoupper($payment->currency) }} {{ number_format((float) $payment->amount, 2) }}</dd>

                            <dt class="col-sm-4 text-secondary">Status</dt>
                            <dd class="col-sm-8 fw-semibold">{{ ucfirst($payment->status) }}</dd>

                            <dt class="col-sm-4 text-secondary">Verified At</dt>
                            <dd class="col-sm-8 mb-0">{{ $payment->verified_at?->format('M d, Y h:i A') ?? '—' }}</dd>
                        </dl>
                    @empty
                        <p class="text-secondary small mb-0">No payment records initiated for this order yet.</p>
                    @endforelse
                </div>
            </div>

            <!-- Download History -->
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-header bg-white border-0 pt-4 px-4 d-flex justify-content-between align-items-center">
                    <h2 class="h6 fw-bold text-uppercase text-secondary mb-0">Download History</h2>
                    <span class="badge bg-light text-dark border">{{ $order->downloads->count() }} {{ Str::plural('download', $order->downloads->count()) }}</span>
                </div>
                <div class="card-body px-4 pb-4">
                    @forelse($order->downloads as $dl)
                        <div class="d-flex justify-content-between align-items-center py-2 border-bottom small">
                            <div>
                                <strong>{{ $dl->buyer?->name ?? 'Buyer' }}</strong> downloaded
                                <strong>{{ $dl->project?->title ?? 'Project #' . $dl->project_id }}</strong>
                            </div>
                            <div class="text-secondary">
                                {{ $dl->downloaded_at?->format('M d, Y h:i A') }} &middot; {{ $dl->ip_address ?? '—' }}
                            </div>
                        </div>
                    @empty
                        <p class="text-secondary small mb-0">No downloads recorded for this order.</p>
                    @endforelse
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <!-- Order Summary -->
            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-body p-4">
                    <h2 class="h6 fw-bold text-uppercase text-secondary mb-3">Order Information</h2>
                    <dl class="row small mb-0">
                        <dt class="col-5 text-secondary">Order Number</dt>
                        <dd class="col-7 fw-bold">{{ $order->order_number }}</dd>

                        <dt class="col-5 text-secondary">Status</dt>
                        <dd class="col-7 fw-bold">{{ ucfirst($order->status) }}</dd>

                        <dt class="col-5 text-secondary">Subtotal</dt>
                        <dd class="col-7 fw-bold">{{ strtoupper($order->currency) }} {{ number_format((float) $order->subtotal_amount, 2) }}</dd>

                        <dt class="col-5 text-secondary">Created</dt>
                        <dd class="col-7">{{ $order->created_at?->format('M d, Y h:i A') }}</dd>

                        <dt class="col-5 text-secondary">Paid Date</dt>
                        <dd class="col-7 mb-0">{{ $order->paid_at?->format('M d, Y h:i A') ?? '—' }}</dd>
                    </dl>
                </div>
            </div>

            <!-- Buyer Information -->
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4">
                    <h2 class="h6 fw-bold text-uppercase text-secondary mb-3">Buyer Information</h2>
                    @if($order->buyer)
                        <div class="fw-bold text-dark">{{ $order->buyer->name }}</div>
                        <div class="small text-secondary mb-1">{{ $order->buyer->email }}</div>
                        <div class="small text-secondary mb-3">Buyer ID: #{{ $order->buyer->id }}</div>
                        <a href="{{ route('admin.users.show', $order->buyer->id) }}" class="btn btn-sm btn-outline-dark rounded-pill w-100">
                            View Buyer Profile
                        </a>
                    @else
                        <p class="text-secondary small mb-0">Buyer record unavailable.</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
