@extends('layouts.app')

@section('title', 'Order ' . $order->order_number . ' — DevMarket Lite')

@push('styles')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
@endpush

@section('content')
@php
    $curr = strtoupper($order->currency ?? 'INR');
    $symbol = match($curr) {
        'INR' => '₹', 'USD' => '$', 'EUR' => '€', 'GBP' => '£', default => $curr . ' '
    };
    $latestPayment = $order->payments->first();
@endphp

<div class="py-5" style="background: #f8fafc; min-height: 75vh;">
    <div class="container-xl">
        <div class="mb-4">
            <a href="{{ route('orders.index') }}" class="text-decoration-none text-secondary small fw-semibold">
                <i class="bi bi-arrow-left me-1" aria-hidden="true"></i> Back to My Orders
            </a>
            <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mt-2">
                <h1 class="h3 fw-bold text-dark mb-0">Order {{ $order->order_number }}</h1>
                <span class="badge bg-dark rounded-pill px-3 py-2">{{ ucfirst($order->status) }}</span>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-lg-8">
                <div class="bg-white border rounded-4 p-4 shadow-sm mb-4">
                    <h2 class="h6 fw-bold text-uppercase text-secondary mb-3">Purchased Items</h2>
                    @foreach($order->items as $item)
                        <div class="d-flex align-items-center justify-content-between flex-wrap gap-3 py-2">
                            <div>
                                <h3 class="h5 fw-bold text-dark mb-1">{{ $item->project_title_snapshot }}</h3>
                                <p class="text-secondary small mb-0">
                                    Developer: <strong>{{ $item->developer?->name ?? 'Developer' }}</strong>
                                </p>
                            </div>
                            <div class="d-flex align-items-center gap-3">
                                <span class="fw-bold text-dark">
                                    {{ $symbol }}{{ number_format((float) $item->unit_price, 2) }} ({{ $item->currency }})
                                </span>
                                @if($order->isPaid() && $item->project)
                                    <a href="{{ route('orders.download', [$order->order_number, $item->project->id]) }}" class="btn btn-dark btn-sm rounded-pill px-3 fw-semibold">
                                        <i class="bi bi-download me-1" aria-hidden="true"></i> Download ZIP
                                    </a>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>

                @if($order->downloads->count() > 0)
                    <div class="bg-white border rounded-4 p-4 shadow-sm">
                        <h2 class="h6 fw-bold text-uppercase text-secondary mb-3">Download History</h2>
                        <ul class="list-unstyled mb-0 small">
                            @foreach($order->downloads as $dl)
                                <li class="py-2 border-bottom d-flex justify-content-between">
                                    <span>Downloaded on {{ $dl->downloaded_at?->format('M d, Y h:i A') }}</span>
                                    <span class="text-secondary">{{ $dl->ip_address }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            </div>

            <div class="col-lg-4">
                <div class="bg-white border rounded-4 p-4 shadow-sm">
                    <h2 class="h6 fw-bold text-uppercase text-secondary mb-3">Order &amp; Payment Summary</h2>
                    <dl class="row small mb-0">
                        <dt class="col-5 text-secondary">Order Status</dt>
                        <dd class="col-7 fw-bold text-dark">{{ ucfirst($order->status) }}</dd>

                        <dt class="col-5 text-secondary">Total</dt>
                        <dd class="col-7 fw-bold text-dark">{{ $symbol }}{{ number_format((float) $order->subtotal_amount, 2) }} ({{ $curr }})</dd>

                        <dt class="col-5 text-secondary">Order Date</dt>
                        <dd class="col-7 text-dark">{{ $order->created_at?->format('M d, Y h:i A') }}</dd>

                        @if($order->paid_at)
                            <dt class="col-5 text-secondary">Paid Date</dt>
                            <dd class="col-7 text-success fw-semibold">{{ $order->paid_at->format('M d, Y h:i A') }}</dd>
                        @endif

                        @if($latestPayment)
                            <dt class="col-5 text-secondary">Provider</dt>
                            <dd class="col-7 text-dark">{{ ucfirst($latestPayment->provider) }}</dd>

                            <dt class="col-5 text-secondary">Payment Status</dt>
                            <dd class="col-7 text-dark mb-0">{{ ucfirst($latestPayment->status) }}</dd>
                        @endif
                    </dl>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
