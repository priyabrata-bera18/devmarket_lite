@extends('layouts.app')

@section('title', 'Withdrawal Details — DevMarket Lite')

@section('content')
<div class="container-xl py-5" style="max-width: 820px;">
    <a href="{{ route('developer.withdrawals.index') }}" class="text-decoration-none small">&larr; Back to Withdrawals</a>
    <div class="d-flex justify-content-between align-items-center mt-2 mb-4">
        <h1 class="h3 fw-bold mb-0">{{ $withdrawal->withdrawal_number }}</h1>
        <span class="badge bg-primary-subtle text-primary px-3 py-2 rounded-pill">{{ ucfirst($withdrawal->status) }}</span>
    </div>

    <div class="card border shadow-sm rounded-4 mb-4">
        <div class="card-body p-4">
            <div class="row g-3">
                <div class="col-md-4"><div class="small text-muted">Amount</div><div class="fw-bold fs-5">{{ $withdrawal->currency }} {{ number_format((float) $withdrawal->amount, 2) }}</div></div>
                <div class="col-md-4"><div class="small text-muted">Payout Account</div><div class="fw-semibold">{{ $withdrawal->payoutAccount?->account_holder_name }} ({{ $withdrawal->payoutAccount?->masked_account_reference }})</div></div>
                <div class="col-md-4"><div class="small text-muted">Requested At</div><div class="fw-semibold">{{ $withdrawal->requested_at?->format('M d, Y h:i A') }}</div></div>
            </div>
            @if($withdrawal->rejection_reason)
                <div class="alert alert-danger mt-3 mb-0">
                    <strong>Rejection Reason:</strong> {{ $withdrawal->rejection_reason }}
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
