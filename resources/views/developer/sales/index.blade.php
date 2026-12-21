@extends('layouts.app')

@section('title', 'Sales & Gross Revenue — Developer | DevMarket Lite')

@push('styles')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
@endpush

@section('content')
<div class="py-5" style="background: #f8fafc; min-height: 80vh;">
    <div class="container-xl">
        <div class="d-flex align-items-center justify-content-between flex-wrap gap-3 mb-4">
            <div>
                <a href="{{ route('developer.dashboard') }}" class="text-decoration-none text-secondary small fw-semibold">
                    <i class="bi bi-arrow-left me-1"></i> Back to Developer Dashboard
                </a>
                <h1 class="h3 fw-bold text-dark mt-2 mb-1">Sales &amp; Gross Revenue</h1>
                <p class="text-secondary small mb-0">Verified paid purchases of your software projects.</p>
            </div>
            <a href="{{ route('developer.projects.index') }}" class="btn btn-outline-dark rounded-pill px-4 btn-sm fw-semibold">
                Manage My Projects
            </a>
        </div>

        <!-- Sales Overview Cards -->
        <div class="row g-3 mb-4">
            <div class="col-md-4">
                <div class="bg-white border rounded-4 p-4 shadow-sm h-100">
                    <div class="text-secondary small fw-semibold">Total Paid Sales</div>
                    <div class="h3 fw-bold text-dark mb-0 mt-1">{{ number_format($totalSalesCount) }}</div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="bg-white border rounded-4 p-4 shadow-sm h-100">
                    <div class="text-secondary small fw-semibold">Gross Sales Revenue</div>
                    @if($revenueByCurrency->count() > 0)
                        @foreach($revenueByCurrency as $rev)
                            <div class="h5 fw-bold text-success mb-0 mt-1">
                                {{ strtoupper($rev->currency) }} {{ number_format((float) $rev->total, 2) }}
                            </div>
                        @endforeach
                    @else
                        <div class="h3 fw-bold text-dark mb-0 mt-1">0.00</div>
                    @endif
                </div>
            </div>
            <div class="col-md-4">
                <div class="bg-white border rounded-4 p-4 shadow-sm h-100">
                    <div class="text-secondary small fw-semibold">Distinct Projects Sold</div>
                    <div class="h3 fw-bold text-primary mb-0 mt-1">{{ number_format($distinctProjectsSoldCount) }}</div>
                </div>
            </div>
        </div>

        <!-- Filter Bar -->
        <div class="bg-white border rounded-4 p-3 shadow-sm mb-4">
            <form method="GET" action="{{ route('developer.sales.index') }}" class="row g-3 align-items-end">
                <div class="col-md-4">
                    <label class="form-label small fw-semibold">Search</label>
                    <input type="text" name="search" value="{{ $search }}" class="form-control form-control-sm" placeholder="Order # or project name...">
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-semibold">Project</label>
                    <select name="project_id" class="form-select form-select-sm">
                        <option value="">All Projects</option>
                        @foreach($developerProjects as $proj)
                            <option value="{{ $proj->id }}" {{ (string) $projectId === (string) $proj->id ? 'selected' : '' }}>
                                {{ $proj->title }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label small fw-semibold">From</label>
                    <input type="date" name="date_from" value="{{ $dateFrom }}" class="form-control form-control-sm">
                </div>
                <div class="col-md-2">
                    <label class="form-label small fw-semibold">To</label>
                    <input type="date" name="date_to" value="{{ $dateTo }}" class="form-control form-control-sm">
                </div>
                <div class="col-md-1 d-flex gap-1">
                    <button type="submit" class="btn btn-dark btn-sm w-100 fw-semibold">Go</button>
                </div>
            </form>
        </div>

        <!-- Sales History Table -->
        <div class="bg-white border rounded-4 shadow-sm overflow-hidden">
            @if($sales->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Order Number</th>
                                <th>Project Name</th>
                                <th>Sale Date</th>
                                <th>Sale Price</th>
                                <th>Currency</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($sales as $item)
                                <tr>
                                    <td class="fw-bold">{{ $item->order?->order_number ?? '—' }}</td>
                                    <td class="fw-semibold">{{ $item->project_title_snapshot }}</td>
                                    <td class="small text-secondary">{{ $item->order?->paid_at?->format('M d, Y h:i A') ?? $item->created_at?->format('M d, Y') }}</td>
                                    <td class="fw-bold">{{ number_format((float) $item->unit_price, 2) }}</td>
                                    <td>{{ strtoupper($item->currency) }}</td>
                                    <td><span class="badge bg-success-subtle text-success-emphasis border border-success-subtle rounded-pill px-3">Paid</span></td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @if($sales->hasPages())
                    <div class="p-3 border-top">
                        {{ $sales->links() }}
                    </div>
                @endif
            @else
                <div class="text-center py-5 px-3">
                    <i class="bi bi-receipt fs-1 text-secondary d-block mb-3"></i>
                    <h2 class="h5 fw-bold text-dark">No Sales Yet</h2>
                    <p class="text-secondary small mb-3">You haven't made any sales yet. Once buyers purchase your projects, your sales history will appear here.</p>
                    <a href="{{ route('developer.projects.index') }}" class="btn btn-dark btn-sm rounded-pill px-4 fw-semibold">Manage Projects</a>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
