@extends('admin.layouts.app')

@section('title', 'Payments — Admin Panel')

@section('content')
<div class="container-fluid py-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
        <div>
            <h1 class="h4 fw-bold mb-1">Payments Management</h1>
            <p class="text-muted small mb-0">Read-only transaction log verified via Razorpay signatures and webhooks.</p>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-6 col-lg-3"><div class="card border-0 shadow-sm p-3"><div class="small text-muted">Total Transactions</div><div class="h4 fw-bold mb-0">{{ $totalCount }}</div></div></div>
        <div class="col-6 col-lg-3"><div class="card border-0 shadow-sm p-3"><div class="small text-muted">Verified</div><div class="h4 fw-bold text-success mb-0">{{ $verifiedCount }}</div></div></div>
        <div class="col-6 col-lg-3"><div class="card border-0 shadow-sm p-3"><div class="small text-muted">Failed</div><div class="h4 fw-bold text-danger mb-0">{{ $failedCount }}</div></div></div>
        <div class="col-6 col-lg-3"><div class="card border-0 shadow-sm p-3"><div class="small text-muted">Success Rate</div><div class="h4 fw-bold text-primary mb-0">{{ $successRate }}%</div></div></div>
    </div>

    @if($volumeByCurrency->isNotEmpty())
        <div class="alert alert-light border small mb-4">
            <strong>Verified Volume by Currency:</strong>
            @foreach($volumeByCurrency as $curr => $total)
                <span class="badge bg-success-subtle text-success ms-2">{{ $curr }} {{ number_format((float) $total, 2) }}</span>
            @endforeach
        </div>
    @endif

    <form method="GET" class="card border-0 shadow-sm p-3 mb-4">
        <div class="row g-2 align-items-end">
            <div class="col-md-4"><label class="form-label small mb-1">Search</label><input type="text" name="search" value="{{ request('search') }}" class="form-control form-control-sm" placeholder="Payment ID or Order Number"></div>
            <div class="col-md-2"><label class="form-label small mb-1">Status</label><select name="status" class="form-select form-select-sm"><option value="">All</option><option value="verified" @selected(request('status')==='verified')>Verified</option><option value="failed" @selected(request('status')==='failed')>Failed</option><option value="created" @selected(request('status')==='created')>Created</option></select></div>
            <div class="col-md-2"><label class="form-label small mb-1">Currency</label><input type="text" name="currency" value="{{ request('currency') }}" class="form-control form-control-sm" placeholder="INR / USD"></div>
            <div class="col-md-2"><label class="form-label small mb-1">From</label><input type="date" name="from" value="{{ request('from') }}" class="form-control form-control-sm"></div>
            <div class="col-md-2"><button type="submit" class="btn btn-primary btn-sm w-100">Filter</button></div>
        </div>
    </form>

    <div class="card border-0 shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light"><tr><th>Payment ID</th><th>Order</th><th>Buyer</th><th>Amount</th><th>Provider</th><th>Status</th><th>Date</th><th></th></tr></thead>
                <tbody>
                    @forelse($payments as $p)
                        <tr>
                            <td class="small fw-semibold">{{ $p->provider_payment_id ?? $p->provider_order_id ?? ('#' . $p->id) }}</td>
                            <td class="small">{{ $p->order?->order_number ?? '—' }}</td>
                            <td class="small">{{ $p->order?->buyer?->name ?? '—' }}</td>
                            <td class="small fw-semibold">{{ strtoupper((string) $p->currency) }} {{ number_format((float) $p->amount, 2) }}</td>
                            <td class="small">{{ ucfirst((string) $p->provider) }}</td>
                            <td><span class="badge bg-{{ $p->status === 'verified' ? 'success' : ($p->status === 'failed' ? 'danger' : 'secondary') }}-subtle text-{{ $p->status === 'verified' ? 'success' : ($p->status === 'failed' ? 'danger' : 'secondary') }}">{{ ucfirst((string) $p->status) }}</span></td>
                            <td class="small text-muted">{{ $p->created_at?->format('M d, Y H:i') }}</td>
                            <td><a href="{{ route('admin.payments.show', $p->id) }}" class="btn btn-sm btn-outline-primary">View</a></td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="text-center text-muted py-4">No payments found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($payments->hasPages())<div class="card-footer bg-white">{{ $payments->links() }}</div>@endif
    </div>
</div>
@endsection
