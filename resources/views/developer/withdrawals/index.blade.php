@extends('layouts.app')

@section('title', 'Withdrawals — DevMarket Lite')

@section('content')
<div class="container-xl py-5">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <h1 class="h3 fw-bold mb-1">My Withdrawals</h1>
            <p class="text-muted small mb-0">Available Balance: <strong>{{ $summary['currency'] }} {{ number_format($summary['available_balance'], 2) }}</strong></p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('developer.earnings') }}" class="btn btn-outline-secondary rounded-pill px-4">Earnings</a>
            <a href="{{ route('developer.withdrawals.create') }}" class="btn btn-primary rounded-pill px-4">New Withdrawal</a>
        </div>
    </div>

    <div class="card border shadow-sm rounded-4 overflow-hidden mb-4">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">Withdrawal #</th>
                        <th>Amount</th>
                        <th>Payout Account</th>
                        <th>Status</th>
                        <th>Requested</th>
                        <th class="pe-4 text-end">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($withdrawals as $w)
                        <tr>
                            <td class="ps-4 fw-bold text-primary">{{ $w->withdrawal_number }}</td>
                            <td class="fw-bold">{{ $w->currency }} {{ number_format((float) $w->amount, 2) }}</td>
                            <td>{{ $w->payoutAccount?->account_holder_name }} ({{ $w->payoutAccount?->masked_account_reference }})</td>
                            <td><span class="badge bg-light text-dark border">{{ ucfirst($w->status) }}</span></td>
                            <td class="small text-muted">{{ $w->requested_at?->format('M d, Y h:i A') }}</td>
                            <td class="pe-4 text-end">
                                <a href="{{ route('developer.withdrawals.show', $w->id) }}" class="btn btn-sm btn-outline-primary rounded-pill px-3">Details</a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center py-4 text-muted">No withdrawal requests yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($withdrawals->hasPages())
            <div class="card-footer bg-white">{{ $withdrawals->links() }}</div>
        @endif
    </div>
</div>
@endsection
