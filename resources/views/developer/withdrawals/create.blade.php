@extends('layouts.app')

@section('title', 'Request Withdrawal — DevMarket Lite')

@section('content')
<div class="container-xl py-5" style="max-width: 760px;">
    <div class="mb-4">
        <a href="{{ route('developer.withdrawals.index') }}" class="text-decoration-none small">&larr; Back to Withdrawals</a>
        <h1 class="h3 fw-bold mt-2 mb-1">Request Withdrawal</h1>
        <p class="text-muted small mb-0">Available Balance: <strong class="text-success">{{ $summary['currency'] }} {{ number_format($summary['available_balance'], 2) }}</strong></p>
    </div>

    @if($payoutAccounts->isEmpty())
        <div class="card border shadow-sm rounded-4 mb-4">
            <div class="card-body p-4">
                <h5 class="fw-bold mb-2">Add Payout Account</h5>
                <form method="POST" action="{{ route('developer.payout-accounts.store') }}" class="row g-3">
                    @csrf
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Account Holder Name</label>
                        <input type="text" name="account_holder_name" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Account Type</label>
                        <select name="account_type" class="form-select">
                            <option value="bank_account">Bank Account</option>
                            <option value="vpa">UPI / VPA</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Account Number or VPA</label>
                        <input type="text" name="account_number_or_vpa" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">IFSC / Routing (Optional)</label>
                        <input type="text" name="ifsc_or_routing" class="form-control">
                    </div>
                    <div class="col-12">
                        <button type="submit" class="btn btn-dark rounded-pill px-4">Save Payout Account</button>
                    </div>
                </form>
            </div>
        </div>
    @else
        <div class="card border shadow-sm rounded-4">
            <div class="card-body p-4">
                <form method="POST" action="{{ route('developer.withdrawals.store') }}" class="row g-3">
                    @csrf
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Amount ({{ $summary['currency'] }})</label>
                        <input type="number" step="0.01" min="1" max="{{ $summary['available_balance'] }}" name="amount" value="{{ old('amount') }}" class="form-control" required>
                        @error('amount')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Currency</label>
                        <input type="text" name="currency" value="{{ $summary['currency'] }}" class="form-control" readonly>
                    </div>
                    <div class="col-12">
                        <label class="form-label small fw-semibold">Payout Account</label>
                        <select name="payout_account_id" class="form-select" required>
                            @foreach($payoutAccounts as $acc)
                                <option value="{{ $acc->id }}">{{ $acc->account_holder_name }} ({{ $acc->masked_account_reference }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-12">
                        <button type="submit" class="btn btn-primary rounded-pill px-4 fw-semibold">Submit Withdrawal Request</button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>
@endsection
