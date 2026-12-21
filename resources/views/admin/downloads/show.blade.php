@extends('admin.layouts.app')

@section('title', 'Download #' . $download->id . ' — DevMarket Lite Admin')
@section('page_title', 'Download Details')

@section('content')
<div class="container-fluid px-0">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h4 fw-bold mb-1">Download #{{ $download->id }}</h1>
            <p class="text-muted small mb-0">
                Recorded {{ optional($download->downloaded_at)->format('M d, Y h:i:s A') ?? '—' }}
            </p>
        </div>
        <a href="{{ route('admin.downloads.index') }}" class="btn btn-outline-secondary btn-sm">
            &larr; Back to Downloads
        </a>
    </div>

    <div class="row g-3">
        {{-- Buyer Details --}}
        <div class="col-12 col-lg-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white fw-semibold">Buyer Details</div>
                <div class="card-body">
                    <dl class="row mb-0 small">
                        <dt class="col-4 text-muted">Name</dt>
                        <dd class="col-8 fw-semibold">{{ $download->buyer->name ?? 'Unknown' }}</dd>

                        <dt class="col-4 text-muted">Email</dt>
                        <dd class="col-8">{{ $download->buyer->email ?? '—' }}</dd>

                        <dt class="col-4 text-muted">Role</dt>
                        <dd class="col-8 text-capitalize">{{ $download->buyer->role ?? '—' }}</dd>
                    </dl>
                </div>
            </div>
        </div>

        {{-- Project & Developer Details --}}
        <div class="col-12 col-lg-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white fw-semibold">Project &amp; Developer</div>
                <div class="card-body">
                    @php
                        $disk = $download->project->source_zip_disk ?? 'local';
                    @endphp
                    <dl class="row mb-0 small">
                        <dt class="col-4 text-muted">Project Title</dt>
                        <dd class="col-8 fw-semibold">{{ $download->project->title ?? 'Deleted Project' }}</dd>

                        <dt class="col-4 text-muted">Developer</dt>
                        <dd class="col-8">{{ $download->project->developer->name ?? 'Unknown' }} ({{ $download->project->developer->email ?? '—' }})</dd>

                        <dt class="col-4 text-muted">Storage Disk</dt>
                        <dd class="col-8">
                            <span class="badge {{ $disk === 'b2' ? 'bg-info text-dark' : 'bg-secondary' }}">
                                {{ strtoupper($disk) }}
                            </span>
                        </dd>
                    </dl>
                </div>
            </div>
        </div>

        {{-- Order & Payment Info --}}
        <div class="col-12 col-lg-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white fw-semibold">Order &amp; Payment</div>
                <div class="card-body">
                    <dl class="row mb-0 small">
                        <dt class="col-4 text-muted">Order Number</dt>
                        <dd class="col-8 fw-semibold">
                            @if($download->order)
                                <a href="{{ route('admin.orders.show', $download->order->order_number) }}" class="text-decoration-none">
                                    {{ $download->order->order_number }}
                                </a>
                            @else
                                —
                            @endif
                        </dd>

                        <dt class="col-4 text-muted">Order Status</dt>
                        <dd class="col-8 text-uppercase">{{ $download->order->status ?? '—' }}</dd>

                        <dt class="col-4 text-muted">Payment Status</dt>
                        <dd class="col-8 text-uppercase">
                            {{ optional($download->order?->payments?->first())->status ?? '—' }}
                        </dd>

                        <dt class="col-4 text-muted">Item Total</dt>
                        <dd class="col-8">
                            @if($download->orderItem)
                                ₹{{ number_format((float) $download->orderItem->total_price, 2) }}
                            @else
                                —
                            @endif
                        </dd>
                    </dl>
                </div>
            </div>
        </div>

        {{-- Request Metadata --}}
        <div class="col-12 col-lg-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white fw-semibold">Download Telemetry</div>
                <div class="card-body">
                    <dl class="row mb-0 small">
                        <dt class="col-4 text-muted">Downloaded At</dt>
                        <dd class="col-8">{{ optional($download->downloaded_at)->format('M d, Y h:i:s A') ?? '—' }}</dd>

                        <dt class="col-4 text-muted">IP Address</dt>
                        <dd class="col-8 font-monospace">{{ $download->ip_address ?? '—' }}</dd>

                        <dt class="col-4 text-muted">User Agent</dt>
                        <dd class="col-8 text-break">{{ $download->user_agent ?? '—' }}</dd>
                    </dl>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
