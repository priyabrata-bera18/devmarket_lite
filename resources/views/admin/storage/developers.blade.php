@extends('admin.layouts.app')

@section('title', 'Developer Storage Usage | Admin Control Center')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/adminCSS/admin-storage.css') }}">
@endpush

@section('content')
<div class="dm-admin-storage-wrapper">

    {{-- Breadcrumbs --}}
    <nav class="dm-admin-storage-breadcrumb" aria-label="Breadcrumb navigation">
        <a href="{{ route('admin.dashboard') }}">
            <i class="fa-solid fa-house"></i>
            <span>Dashboard</span>
        </a>
        <span class="separator"><i class="fa-solid fa-chevron-right"></i></span>
        <a href="{{ route('admin.storage.index') }}">
            <span>Cloud Storage</span>
        </a>
        <span class="separator"><i class="fa-solid fa-chevron-right"></i></span>
        <span class="current">Developer Usage</span>
    </nav>

    {{-- Header --}}
    <header class="dm-admin-storage-header">
        <div>
            <h1 class="dm-admin-storage-title">Developer Storage Usage Breakdown</h1>
            <p class="dm-admin-storage-subtitle">
                Inspect aggregated archive counts and total storage consumption grouped by developer account.
            </p>
        </div>
        <div class="d-flex align-items-center gap-2">
            <a href="{{ route('admin.storage.index') }}" class="btn btn-outline-secondary rounded-pill px-3 py-2 fw-semibold" style="font-size: 0.86rem;">
                <i class="fa-solid fa-chart-pie me-1.5"></i> Overview & Health
            </a>
            <a href="{{ route('admin.storage.projects') }}" class="btn btn-outline-primary rounded-pill px-3 py-2 fw-semibold" style="font-size: 0.86rem;">
                <i class="fa-solid fa-boxes-stacked me-1.5"></i> Project Catalog
            </a>
        </div>
    </header>

    {{-- Navigation Tabs --}}
    <div class="dm-storage-nav-tabs">
        <a href="{{ route('admin.storage.index') }}" class="dm-storage-nav-tab">
            <i class="fa-solid fa-chart-pie"></i>
            <span>Overview & Health</span>
        </a>
        <a href="{{ route('admin.storage.projects') }}" class="dm-storage-nav-tab">
            <i class="fa-solid fa-boxes-stacked"></i>
            <span>Project Archives</span>
        </a>
        <a href="{{ route('admin.storage.developers') }}" class="dm-storage-nav-tab active">
            <i class="fa-solid fa-users-gear"></i>
            <span>Developer Breakdown</span>
        </a>
    </div>

    {{-- Toolbar / Filters --}}
    <div class="dm-storage-card">
        <div class="p-3 border-bottom bg-light">
            <form action="{{ route('admin.storage.developers') }}" method="GET" class="d-flex align-items-center flex-wrap gap-2">
                {{-- Search Box --}}
                <div class="flex-grow-1" style="min-width: 240px;">
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0"><i class="fa-solid fa-magnifying-glass text-muted"></i></span>
                        <input type="search" name="search" class="form-control border-start-0" placeholder="Search developer by name or email..." value="{{ request('search') }}">
                    </div>
                </div>

                {{-- Sort Dropdown --}}
                <select name="sort" class="form-select w-auto" style="min-width: 170px;">
                    <option value="storage_desc" {{ request('sort') === 'storage_desc' ? 'selected' : '' }}>Storage: Highest First</option>
                    <option value="storage_asc" {{ request('sort') === 'storage_asc' ? 'selected' : '' }}>Storage: Lowest First</option>
                    <option value="archives_desc" {{ request('sort') === 'archives_desc' ? 'selected' : '' }}>Most Archives</option>
                    <option value="name_asc" {{ request('sort') === 'name_asc' ? 'selected' : '' }}>Developer Name (A-Z)</option>
                </select>

                <button type="submit" class="btn btn-primary px-3 rounded-3">
                    <i class="fa-solid fa-filter me-1"></i> Filter
                </button>

                @if(request()->hasAny(['search', 'sort']))
                    <a href="{{ route('admin.storage.developers') }}" class="btn btn-outline-secondary px-3 rounded-3" title="Reset Filters">
                        <i class="fa-solid fa-rotate-left"></i>
                    </a>
                @endif
            </form>
        </div>

        {{-- Table --}}
        <div class="dm-storage-table-wrapper">
            <table class="dm-storage-table">
                <thead>
                    <tr>
                        <th style="min-width: 240px;">Developer Profile</th>
                        <th style="min-width: 140px;">Archive Count</th>
                        <th style="min-width: 170px;">Total Storage Consumed</th>
                        <th style="min-width: 160px;">Largest Project Archive</th>
                        <th class="text-end" style="min-width: 120px;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($developers as $dev)
                        <tr>
                            <td>
                                <div class="fw-bold text-dark">{{ $dev->name }}</div>
                                <div class="small text-muted">{{ $dev->email }}</div>
                            </td>
                            <td>
                                <span class="badge bg-light text-dark border px-2.5 py-1.5 fw-bold fs-6">
                                    <i class="fa-solid fa-file-zipper text-primary me-1"></i>
                                    {{ number_format($dev->archives_count) }} {{ \Illuminate\Support\Str::plural('archive', $dev->archives_count) }}
                                </span>
                            </td>
                            <td>
                                <div class="fw-bold text-dark fs-6">
                                    {{ \App\Http\Controllers\Admin\StorageController::formatBytes((int)$dev->total_storage_bytes) }}
                                </div>
                                <div class="small text-muted">
                                    ({{ number_format((int)$dev->total_storage_bytes) }} bytes)
                                </div>
                            </td>
                            <td>
                                @if($dev->largest_archive_bytes)
                                    <span class="badge bg-light text-secondary border px-2 py-1">
                                        {{ \App\Http\Controllers\Admin\StorageController::formatBytes((int)$dev->largest_archive_bytes) }}
                                    </span>
                                @else
                                    <span class="text-muted small">—</span>
                                @endif
                            </td>
                            <td class="text-end">
                                <div class="d-flex align-items-center justify-content-end gap-1">
                                    <a href="{{ route('admin.storage.projects', ['search' => $dev->email]) }}" class="btn btn-sm btn-outline-primary rounded-pill px-3" title="View all archives by this developer">
                                        <i class="fa-solid fa-list me-1"></i> Archives
                                    </a>
                                    <a href="{{ route('admin.users.show', $dev->id) }}" class="dm-storage-action-btn" title="View User Profile">
                                        <i class="fa-solid fa-arrow-up-right-from-square"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-5">
                                <i class="fa-solid fa-users text-muted mb-2" style="font-size: 2.2rem;"></i>
                                <h6 class="fw-bold mb-1">No Developers Found</h6>
                                <p class="text-muted small mb-0">No developer accounts currently have uploaded project archives matching your filter.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        @if($developers->hasPages())
            <div class="p-3 border-top d-flex align-items-center justify-content-between flex-wrap gap-2">
                <span class="small text-muted">
                    Showing <strong>{{ $developers->firstItem() }}</strong> to <strong>{{ $developers->lastItem() }}</strong> of <strong>{{ $developers->total() }}</strong> developers
                </span>
                <div>
                    {{ $developers->links('pagination::bootstrap-4') }}
                </div>
            </div>
        @endif
    </div>

</div>
@endsection
