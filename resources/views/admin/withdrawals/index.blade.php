@extends('admin.layouts.app')

@section('title', 'Withdrawals | Admin Control Center')

@section('content')
<div class="container-fluid py-4 px-lg-4">
    <div class="mb-4">
        <h1 class="h3 fw-bold mb-1">Developer Withdrawals</h1>
        <p class="text-secondary small mb-0">Review, approve, reject, and process developer payout requests.</p>
    </div>

    <link rel="stylesheet" href="{{ asset('assets/css/adminCSS/admin-withdrawals.css') }}">

    <div class="row g-3 mb-4">
        <div class="col-6 col-md-4 col-xl">
            <div class="card border shadow-sm rounded-4 h-100 dm-wdr-stat-card" style="border-top: 3px solid #64748b !important;">
                <div class="card-body p-3">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <span class="text-secondary fw-semibold text-uppercase" style="font-size: 0.7rem; letter-spacing: 0.04em;">Total</span>
                        <span class="d-inline-flex align-items-center justify-content-center rounded-3 bg-light text-secondary" style="width: 34px; height: 34px;">
                            <i class="fa-solid fa-money-bill-transfer" style="font-size: 0.85rem;"></i>
                        </span>
                    </div>
                    <div class="h4 fw-bold text-dark mb-0 dm-wdr-stat-num">{{ number_format($counts['total']) }}</div>
                </div>
            </div>
        </div>

        <div class="col-6 col-md-4 col-xl">
            <div class="card border shadow-sm rounded-4 h-100 dm-wdr-stat-card" style="border-top: 3px solid #f59e0b !important;">
                <div class="card-body p-3">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <span class="text-warning fw-semibold text-uppercase" style="font-size: 0.7rem; letter-spacing: 0.04em;">Pending</span>
                        <span class="d-inline-flex align-items-center justify-content-center rounded-3 bg-warning-subtle text-warning-emphasis" style="width: 34px; height: 34px;">
                            <i class="fa-solid fa-clock" style="font-size: 0.85rem;"></i>
                        </span>
                    </div>
                    <div class="h4 fw-bold text-warning mb-0 dm-wdr-stat-num">{{ number_format($counts['pending']) }}</div>
                </div>
            </div>
        </div>

        <div class="col-6 col-md-4 col-xl">
            <div class="card border shadow-sm rounded-4 h-100 dm-wdr-stat-card" style="border-top: 3px solid #2563eb !important;">
                <div class="card-body p-3">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <span class="text-primary fw-semibold text-uppercase" style="font-size: 0.7rem; letter-spacing: 0.04em;">Approved</span>
                        <span class="d-inline-flex align-items-center justify-content-center rounded-3 bg-primary-subtle text-primary" style="width: 34px; height: 34px;">
                            <i class="fa-solid fa-thumbs-up" style="font-size: 0.85rem;"></i>
                        </span>
                    </div>
                    <div class="h4 fw-bold text-primary mb-0 dm-wdr-stat-num">{{ number_format($counts['approved']) }}</div>
                </div>
            </div>
        </div>

        <div class="col-6 col-md-4 col-xl">
            <div class="card border shadow-sm rounded-4 h-100 dm-wdr-stat-card" style="border-top: 3px solid #06b6d4 !important;">
                <div class="card-body p-3">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <span class="text-info fw-semibold text-uppercase" style="font-size: 0.7rem; letter-spacing: 0.04em;">Processing</span>
                        <span class="d-inline-flex align-items-center justify-content-center rounded-3 bg-info-subtle text-info-emphasis" style="width: 34px; height: 34px;">
                            <i class="fa-solid fa-spinner" style="font-size: 0.85rem;"></i>
                        </span>
                    </div>
                    <div class="h4 fw-bold text-info mb-0 dm-wdr-stat-num">{{ number_format($counts['processing']) }}</div>
                </div>
            </div>
        </div>

        <div class="col-6 col-md-4 col-xl">
            <div class="card border shadow-sm rounded-4 h-100 dm-wdr-stat-card" style="border-top: 3px solid #16a34a !important;">
                <div class="card-body p-3">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <span class="text-success fw-semibold text-uppercase" style="font-size: 0.7rem; letter-spacing: 0.04em;">Completed</span>
                        <span class="d-inline-flex align-items-center justify-content-center rounded-3 bg-success-subtle text-success" style="width: 34px; height: 34px;">
                            <i class="fa-solid fa-circle-check" style="font-size: 0.85rem;"></i>
                        </span>
                    </div>
                    <div class="h4 fw-bold text-success mb-0 dm-wdr-stat-num">{{ number_format($counts['completed']) }}</div>
                </div>
            </div>
        </div>

        <div class="col-6 col-md-4 col-xl">
            <div class="card border shadow-sm rounded-4 h-100 dm-wdr-stat-card" style="border-top: 3px solid #dc2626 !important;">
                <div class="card-body p-3">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <span class="text-danger fw-semibold text-uppercase" style="font-size: 0.7rem; letter-spacing: 0.04em;">Rejected/Failed</span>
                        <span class="d-inline-flex align-items-center justify-content-center rounded-3 bg-danger-subtle text-danger" style="width: 34px; height: 34px;">
                            <i class="fa-solid fa-circle-xmark" style="font-size: 0.85rem;"></i>
                        </span>
                    </div>
                    <div class="h4 fw-bold text-danger mb-0 dm-wdr-stat-num">{{ number_format($counts['rejected'] + $counts['failed']) }}</div>
                </div>
            </div>
        </div>
    </div>

    <div class="card border shadow-sm rounded-4 overflow-hidden" style="border-color: #e2e8f0 !important;">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" style="font-size: 0.875rem;">
                <thead class="table-light">
                    <tr class="text-uppercase text-secondary" style="font-size: 0.73rem; letter-spacing: 0.04em;">
                        <th class="py-3 ps-4">Withdrawal #</th>
                        <th class="py-3">Developer</th>
                        <th class="py-3">Amount</th>
                        <th class="py-3">Account</th>
                        <th class="py-3">Status</th>
                        <th class="py-3">Requested</th>
                        <th class="py-3 pe-4 text-end">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($withdrawals as $w)
                        @php
                            $statusBadge = match($w->status) {
                                'completed' => 'bg-success-subtle text-success border-success-subtle',
                                'approved' => 'bg-primary-subtle text-primary border-primary-subtle',
                                'processing' => 'bg-info-subtle text-info-emphasis border-info-subtle',
                                'pending' => 'bg-warning-subtle text-warning-emphasis border-warning-subtle',
                                'rejected', 'failed', 'reversed' => 'bg-danger-subtle text-danger border-danger-subtle',
                                default => 'bg-light text-dark border',
                            };
                        @endphp
                        <tr>
                            <td class="py-3 ps-4 fw-bold text-primary">{{ $w->withdrawal_number }}</td>
                            <td class="py-3">
                                <div class="fw-semibold text-dark">{{ $w->developer?->name ?? 'Unknown' }}</div>
                                <div class="small text-secondary">{{ $w->developer?->email ?? '' }}</div>
                            </td>
                            <td class="py-3 fw-bold text-dark">{{ $w->currency }} {{ number_format((float) $w->amount, 2) }}</td>
                            <td class="py-3 font-monospace small">{{ $w->payoutAccount?->masked_account_reference ?? '—' }}</td>
                            <td class="py-3"><span class="badge rounded-pill border px-2 py-1 {{ $statusBadge }}">{{ ucfirst($w->status) }}</span></td>
                            <td class="py-3 small text-secondary">{{ $w->requested_at?->format('M d, Y') }}</td>
                            <td class="py-3 pe-4 text-end">
                                <a href="{{ route('admin.withdrawals.show', $w->id) }}" class="btn btn-sm btn-outline-primary rounded-pill px-3 fw-semibold d-inline-flex align-items-center gap-1">
                                    <span>Review</span>
                                    <i class="fa-solid fa-arrow-right" style="font-size: 0.7rem;"></i>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="text-center py-4 text-secondary">No withdrawal requests found.</td></tr>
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
