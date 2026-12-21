@extends('admin.layouts.app')

@section('title', 'Payment Details — Admin Panel')

@section('content')
<div class="container-fluid py-4">
    <a href="{{ route('admin.payments.index') }}" class="btn btn-sm btn-outline-secondary mb-3">&larr; Back to Payments</a>
    <div class="card border-0 shadow-sm p-4">
        <h1 class="h5 fw-bold mb-3">Payment #{{ $payment->id }}</h1>
        <div class="row g-3 small">
            <div class="col-md-4"><strong>Provider:</strong> {{ ucfirst((string) $payment->provider) }}</div>
            <div class="col-md-4"><strong>Status:</strong> {{ strtoupper((string) $payment->status) }}</div>
            <div class="col-md-4"><strong>Amount:</strong> {{ strtoupper((string) $payment->currency) }} {{ number_format((float) $payment->amount, 2) }}</div>
            <div class="col-md-4"><strong>Provider Order ID:</strong> {{ $payment->provider_order_id ?? '—' }}</div>
            <div class="col-md-4"><strong>Provider Payment ID:</strong> {{ $payment->provider_payment_id ?? '—' }}</div>
            <div class="col-md-4"><strong>Verified At:</strong> {{ $payment->verified_at?->toDateTimeString() ?? '—' }}</div>
            <div class="col-md-6"><strong>Order Number:</strong> {{ $payment->order?->order_number ?? '—' }}</div>
            <div class="col-md-6"><strong>Buyer:</strong> {{ $payment->order?->buyer?->name ?? '—' }} ({{ $payment->order?->buyer?->email ?? '—' }})</div>
        </div>
    </div>
</div>
@endsection
