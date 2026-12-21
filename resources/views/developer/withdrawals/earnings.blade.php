@extends('layouts.app')

@section('title', 'My Earnings — DevMarket Lite')

@section('content')
<div class="container-xl py-5">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <h1 class="h3 fw-bold mb-1">Developer Earnings</h1>
            <p class="text-muted small mb-0">Platform commission rate: {{ config('services.marketplace.commission_rate', 15) }}%</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('developer.withdrawals.index') }}" class="btn btn-outline-primary rounded-pill px-4">Withdrawals</a>
            <a href="{{ route('developer.withdrawals.create') }}" class="btn btn-primary rounded-pill px-4">Request Withdrawal</a>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-6 col-lg-3">
            <div class="card border shadow-sm rounded-4 h-100"><div class="card-body">
                <div class="small text-muted fw-semibold">Total Earnings</div>
                <div class="h4 fw-bold mb-0 mt-1">{{ $summary['currency'] }} {{ number_format($summary['total_earnings'], 2) }}</div>
            </div></div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="card border shadow-sm rounded-4 h-100"><div class="card-body">
                <div class="small text-success fw-semibold">Available Balance</div>
                <div class="h4 fw-bold text-success mb-0 mt-1">{{ $summary['currency'] }} {{ number_format($summary['available_balance'], 2) }}</div>
            </div></div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="card border shadow-sm rounded-4 h-100"><div class="card-body">
                <div class="small text-warning fw-semibold">Reserved Balance</div>
                <div class="h4 fw-bold text-warning mb-0 mt-1">{{ $summary['currency'] }} {{ number_format($summary['reserved_balance'], 2) }}</div>
            </div></div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="card border shadow-sm rounded-4 h-100"><div class="card-body">
                <div class="small text-primary fw-semibold">Total Withdrawn</div>
                <div class="h4 fw-bold text-primary mb-0 mt-1">{{ $summary['currency'] }} {{ number_format($summary['completed_payouts'], 2) }}</div>
            </div></div>
        </div>
    </div>

    <div class="card border shadow-sm rounded-4 overflow-hidden">
        <div class="card-header bg-white py-3 px-4 fw-bold">Earnings Ledger</div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">Reference</th>
                        <th>Project</th>
                        <th>Type</th>
                        <th>Gross</th>
                        <th>Commission</th>
                        <th>Net</th>
                        <th class="pe-4">Date</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($earnings as $entry)
                        <tr>
                            <td class="ps-4 fw-semibold">{{ $entry->reference ?? '—' }}</td>
                            <td>{{ $entry->orderItem?->project?->title ?? 'Project' }}</td>
                            <td><span class="badge bg-light text-dark border">{{ ucfirst($entry->entry_type) }}</span></td>
                            <td>{{ $entry->currency }} {{ number_format((float) $entry->gross_amount, 2) }}</td>
                            <td class="text-muted">{{ $entry->currency }} {{ number_format((float) $entry->commission_amount, 2) }}</td>
                            <td class="fw-bold text-success">{{ $entry->currency }} {{ number_format((float) $entry->net_amount, 2) }}</td>
                            <td class="pe-4 small text-muted">{{ $entry->created_at?->format('M d, Y') }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="text-center py-4 text-muted">No earnings recorded yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($earnings->hasPages())
            <div class="card-footer bg-white">{{ $earnings->links() }}</div>
        @endif
    </div>
</div>
@endsection
