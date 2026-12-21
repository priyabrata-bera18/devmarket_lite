@extends('admin.layouts.app')

@section('title', 'Downloads Management — DevMarket Lite Admin')
@section('page_title', 'Downloads Management')

@section('content')
<div class="container-fluid py-4 px-lg-4">
    {{-- Page Header & Breadcrumb --}}
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end gap-2 mb-4">
        <div>
            <nav aria-label="breadcrumb" class="mb-2">
                <ol class="breadcrumb mb-0 align-items-center" style="font-size: 0.82rem;">
                    <li class="breadcrumb-item">
                        <a href="{{ route('admin.dashboard') }}" class="text-decoration-none text-primary fw-semibold d-inline-flex align-items-center gap-1">
                            <i class="fa-solid fa-house" style="font-size: 0.75rem;"></i>
                            <span>Dashboard</span>
                        </a>
                    </li>
                    <li class="breadcrumb-item active text-secondary fw-medium" aria-current="page">Downloads</li>
                </ol>
            </nav>
            <h1 class="h3 fw-bold text-dark mb-1" style="letter-spacing: -0.02em;">Buyer Downloads</h1>
            <p class="text-secondary small mb-0">
                Monitor verified buyer downloads across local and private Backblaze B2 storage.
            </p>
        </div>
        <div class="text-secondary small fw-medium">
            Showing {{ $downloads->firstItem() ?? 0 }}–{{ $downloads->lastItem() ?? 0 }} of {{ $downloads->total() }} records
        </div>
    </div>

    {{-- Part A — Summary Cards --}}
    <div class="row g-3 mb-4">
        <div class="col-6 col-xl-3">
            <div class="card border shadow-sm rounded-4 h-100" style="border-color: #e2e8f0 !important;">
                <div class="card-body p-3">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <span class="text-secondary fw-semibold text-uppercase" style="font-size: 0.72rem; letter-spacing: 0.04em;">Total Downloads</span>
                        <span class="d-inline-flex align-items-center justify-content-center rounded-3 bg-primary-subtle text-primary" style="width: 30px; height: 30px;">
                            <i class="fa-solid fa-download" style="font-size: 0.8rem;"></i>
                        </span>
                    </div>
                    <div class="h3 fw-bold text-primary mb-1">{{ number_format($totalDownloads) }}</div>
                    <div class="small text-secondary">All-time successful downloads</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="card border shadow-sm rounded-4 h-100" style="border-color: #e2e8f0 !important;">
                <div class="card-body p-3">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <span class="text-secondary fw-semibold text-uppercase" style="font-size: 0.72rem; letter-spacing: 0.04em;">Today's Downloads</span>
                        <span class="d-inline-flex align-items-center justify-content-center rounded-3 bg-success-subtle text-success" style="width: 30px; height: 30px;">
                            <i class="fa-solid fa-calendar-day" style="font-size: 0.8rem;"></i>
                        </span>
                    </div>
                    <div class="h3 fw-bold text-success mb-1">{{ number_format($todayDownloads) }}</div>
                    <div class="small text-secondary">{{ now()->format('M d, Y') }}</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="card border shadow-sm rounded-4 h-100" style="border-color: #e2e8f0 !important;">
                <div class="card-body p-3">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <span class="text-secondary fw-semibold text-uppercase" style="font-size: 0.72rem; letter-spacing: 0.04em;">This Month</span>
                        <span class="d-inline-flex align-items-center justify-content-center rounded-3 bg-info-subtle text-info-emphasis" style="width: 30px; height: 30px;">
                            <i class="fa-solid fa-calendar" style="font-size: 0.8rem;"></i>
                        </span>
                    </div>
                    <div class="h3 fw-bold text-info-emphasis mb-1">{{ number_format($monthDownloads) }}</div>
                    <div class="small text-secondary">{{ now()->format('F Y') }}</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="card border shadow-sm rounded-4 h-100" style="border-color: #e2e8f0 !important;">
                <div class="card-body p-3">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <span class="text-secondary fw-semibold text-uppercase" style="font-size: 0.72rem; letter-spacing: 0.04em;">Unique Buyers</span>
                        <span class="d-inline-flex align-items-center justify-content-center rounded-3 bg-light text-dark border" style="width: 30px; height: 30px;">
                            <i class="fa-solid fa-users" style="font-size: 0.8rem;"></i>
                        </span>
                    </div>
                    <div class="h3 fw-bold text-dark mb-1">{{ number_format($uniqueBuyers) }}</div>
                    <div class="small text-secondary">Distinct downloading accounts</div>
                </div>
            </div>
        </div>
    </div>

    {{-- Most Downloaded Projects --}}
    @if($mostDownloadedProjects->isNotEmpty())
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white border-bottom py-2 px-3 d-flex justify-content-between align-items-center">
                <span class="fw-semibold small text-uppercase text-muted">Most Downloaded Projects</span>
                <span class="badge bg-light text-dark border">Top {{ $mostDownloadedProjects->count() }}</span>
            </div>
            <div class="card-body py-2 px-3">
                <div class="d-flex flex-wrap gap-2">
                    @foreach($mostDownloadedProjects as $item)
                        <span class="badge bg-light text-dark border py-2 px-3 fw-normal">
                            <span class="fw-semibold">{{ $item->project->title ?? 'Deleted Project' }}</span>
                            <span class="ms-1 text-primary fw-bold">({{ number_format($item->downloads_count) }})</span>
                        </span>
                    @endforeach
                </div>
            </div>
        </div>
    @endif

    {{-- Part C — Search & Filters --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('admin.downloads.index') }}" class="row g-2 align-items-end">
                <div class="col-12 col-sm-6 col-lg-2">
                    <label for="filter-buyer" class="form-label small fw-semibold mb-1">Buyer</label>
                    <input type="text" id="filter-buyer" name="buyer" value="{{ $filters['buyer'] ?? '' }}"
                           class="form-control form-control-sm" placeholder="Name or email">
                </div>
                <div class="col-12 col-sm-6 col-lg-2">
                    <label for="filter-project" class="form-label small fw-semibold mb-1">Project</label>
                    <input type="text" id="filter-project" name="project" value="{{ $filters['project'] ?? '' }}"
                           class="form-control form-control-sm" placeholder="Project title">
                </div>
                <div class="col-12 col-sm-6 col-lg-2">
                    <label for="filter-developer" class="form-label small fw-semibold mb-1">Developer</label>
                    <input type="text" id="filter-developer" name="developer" value="{{ $filters['developer'] ?? '' }}"
                           class="form-control form-control-sm" placeholder="Developer name">
                </div>
                <div class="col-12 col-sm-6 col-lg-2">
                    <label for="filter-order" class="form-label small fw-semibold mb-1">Order Number</label>
                    <input type="text" id="filter-order" name="order_number" value="{{ $filters['order_number'] ?? '' }}"
                           class="form-control form-control-sm" placeholder="DM-...">
                </div>
                <div class="col-6 col-lg-1">
                    <label for="filter-disk" class="form-label small fw-semibold mb-1">Disk</label>
                    <select id="filter-disk" name="disk" class="form-select form-select-sm">
                        <option value="">All</option>
                        <option value="local" @selected(($filters['disk'] ?? '') === 'local')>Local</option>
                        <option value="b2" @selected(($filters['disk'] ?? '') === 'b2')>B2</option>
                    </select>
                </div>
                <div class="col-6 col-lg-1">
                    <label for="filter-from" class="form-label small fw-semibold mb-1">From</label>
                    <input type="date" id="filter-from" name="date_from" value="{{ $filters['date_from'] ?? '' }}"
                           class="form-control form-control-sm">
                </div>
                <div class="col-6 col-lg-1">
                    <label for="filter-to" class="form-label small fw-semibold mb-1">To</label>
                    <input type="date" id="filter-to" name="date_to" value="{{ $filters['date_to'] ?? '' }}"
                           class="form-control form-control-sm">
                </div>
                <div class="col-12 col-lg-2 d-flex gap-2">
                    <button type="submit" class="btn btn-primary btn-sm w-100 fw-semibold">Filter</button>
                    <a href="{{ route('admin.downloads.index') }}" class="btn btn-outline-secondary btn-sm fw-semibold">Reset</a>
                </div>
            </form>
        </div>
    </div>

    {{-- Part B — Downloads Table (Desktop) & Cards (Mobile) --}}
    <div class="card border shadow-sm rounded-4 overflow-hidden" style="border-color: #e2e8f0 !important;">
        @if($downloads->isEmpty())
            <div class="card-body text-center py-5">
                <h5 class="fw-semibold mb-1">No download records found</h5>
                <p class="text-muted small mb-0">Try adjusting your filters or wait for buyers to download purchased projects.</p>
            </div>
        @else
            {{-- Desktop Table --}}
            <div class="table-responsive d-none d-lg-block">
                <table class="table table-hover align-middle mb-0" style="font-size: 0.875rem;">
                    <thead class="table-light">
                        <tr class="text-uppercase text-secondary" style="font-size: 0.73rem; letter-spacing: 0.04em;">
                            <th class="py-3 ps-4">ID</th>
                            <th class="py-3">Buyer</th>
                            <th class="py-3">Project</th>
                            <th class="py-3">Developer</th>
                            <th class="py-3">Order #</th>
                            <th class="py-3">Disk</th>
                            <th class="py-3">Downloaded At</th>
                            <th class="py-3">IP Address</th>
                            <th class="py-3 pe-4 text-end">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($downloads as $download)
                            @php
                                $disk = $download->project->source_zip_disk ?? 'local';
                            @endphp
                            <tr>
                                <td class="ps-4 fw-bold text-secondary text-nowrap">#{{ $download->id }}</td>
                                <td>
                                    <div class="fw-semibold text-dark">{{ $download->buyer->name ?? 'Unknown' }}</div>
                                    <div class="text-secondary" style="font-size: 0.78rem;">{{ $download->buyer->email ?? '—' }}</div>
                                </td>
                                <td class="fw-semibold text-dark">{{ $download->project->title ?? 'Deleted Project' }}</td>
                                <td class="text-secondary">{{ $download->project->developer->name ?? 'Unknown' }}</td>
                                <td class="text-nowrap">
                                    @if($download->order)
                                        <a href="{{ route('admin.orders.show', $download->order->order_number) }}" class="text-decoration-none fw-bold text-primary" style="font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace; font-size: 0.82rem;">
                                            {{ $download->order->order_number }}
                                        </a>
                                    @else
                                        <span class="text-muted">—</span>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge rounded-pill px-2 py-1 fw-semibold {{ $disk === 'b2' ? 'bg-info-subtle text-info-emphasis border border-info-subtle' : 'bg-secondary-subtle text-secondary-emphasis border border-secondary-subtle' }}" style="font-size: 0.72rem;">
                                        {{ strtoupper($disk) }}
                                    </span>
                                </td>
                                <td class="text-secondary text-nowrap" style="font-size: 0.82rem;">
                                    {{ optional($download->downloaded_at)->format('M d, Y h:i A') ?? '—' }}
                                </td>
                                <td class="text-secondary text-nowrap font-monospace" style="font-size: 0.8rem;">{{ $download->ip_address ?? '—' }}</td>
                                <td class="pe-4 text-end text-nowrap">
                                    <a href="{{ route('admin.downloads.show', $download->id) }}" class="btn btn-sm btn-outline-primary rounded-pill px-3 fw-semibold d-inline-flex align-items-center gap-1" style="font-size: 0.78rem;">
                                        <i class="fa-regular fa-eye"></i>
                                        <span>Details</span>
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- Mobile Cards --}}
            <div class="d-lg-none p-3">
                <div class="d-flex flex-column gap-3">
                    @foreach($downloads as $download)
                        @php
                            $disk = $download->project->source_zip_disk ?? 'local';
                        @endphp
                        <div class="border rounded p-3 bg-white">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <div>
                                    <span class="fw-bold">#{{ $download->id }}</span>
                                    <span class="badge ms-1 {{ $disk === 'b2' ? 'bg-info text-dark' : 'bg-secondary' }}">{{ strtoupper($disk) }}</span>
                                </div>
                                <span class="small text-muted">{{ optional($download->downloaded_at)->format('M d, Y h:i A') ?? '—' }}</span>
                            </div>
                            <div class="fw-semibold mb-1">{{ $download->project->title ?? 'Deleted Project' }}</div>
                            <div class="small text-muted mb-1">
                                Buyer: <span class="text-dark">{{ $download->buyer->name ?? 'Unknown' }}</span> ({{ $download->buyer->email ?? '—' }})
                            </div>
                            <div class="small text-muted mb-1">
                                Developer: <span class="text-dark">{{ $download->project->developer->name ?? 'Unknown' }}</span>
                            </div>
                            <div class="small text-muted mb-2">
                                Order: <span class="text-dark">{{ $download->order->order_number ?? '—' }}</span> · IP: <span class="font-monospace">{{ $download->ip_address ?? '—' }}</span>
                            </div>
                            <a href="{{ route('admin.downloads.show', $download->id) }}" class="btn btn-sm btn-outline-primary w-100">
                                View Details
                            </a>
                        </div>
                    @endforeach
                </div>
            </div>

            @if($downloads->hasPages())
                <div class="card-footer bg-white border-top py-3">
                    {{ $downloads->links() }}
                </div>
            @endif
        @endif
    </div>
</div>
@endsection
