@extends('admin.layouts.app')

@section('title', 'Project Storage Catalog | Admin Control Center')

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
        <span class="current">Project Archives</span>
    </nav>

    {{-- Header --}}
    <header class="dm-admin-storage-header">
        <div>
            <h1 class="dm-admin-storage-title">Project Storage Catalog</h1>
            <p class="dm-admin-storage-subtitle">
                Explore project source code archives, verified sizes, storage adapters, and perform individual metadata refreshes.
            </p>
        </div>
        <div class="d-flex align-items-center gap-2">
            <a href="{{ route('admin.storage.index') }}" class="btn btn-outline-secondary rounded-pill px-3 py-2 fw-semibold" style="font-size: 0.86rem;">
                <i class="fa-solid fa-chart-pie me-1.5"></i> Storage Overview
            </a>
            <a href="{{ route('admin.storage.developers') }}" class="btn btn-primary rounded-pill px-3 py-2 fw-semibold" style="font-size: 0.86rem;">
                <i class="fa-solid fa-users-gear me-1.5"></i> Developer Usage
            </a>
        </div>
    </header>

    {{-- Navigation Tabs --}}
    <div class="dm-storage-nav-tabs">
        <a href="{{ route('admin.storage.index') }}" class="dm-storage-nav-tab">
            <i class="fa-solid fa-chart-pie"></i>
            <span>Overview & Health</span>
        </a>
        <a href="{{ route('admin.storage.projects') }}" class="dm-storage-nav-tab active">
            <i class="fa-solid fa-boxes-stacked"></i>
            <span>Project Archives</span>
        </a>
        <a href="{{ route('admin.storage.developers') }}" class="dm-storage-nav-tab">
            <i class="fa-solid fa-users-gear"></i>
            <span>Developer Breakdown</span>
        </a>
    </div>

    {{-- Toolbar / Filters --}}
    <div class="dm-storage-card">
        <div class="p-3 border-bottom bg-light">
            <form action="{{ route('admin.storage.projects') }}" method="GET" class="d-flex align-items-center flex-wrap gap-2">
                {{-- Search Box --}}
                <div class="flex-grow-1" style="min-width: 240px;">
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0"><i class="fa-solid fa-magnifying-glass text-muted"></i></span>
                        <input type="search" name="search" class="form-control border-start-0" placeholder="Search by title, developer, or slug..." value="{{ request('search') }}">
                    </div>
                </div>

                {{-- Disk Filter --}}
                <select name="disk" class="form-select w-auto" style="min-width: 130px;">
                    <option value="">All Disks</option>
                    <option value="b2" {{ request('disk') === 'b2' ? 'selected' : '' }}>Backblaze B2</option>
                    <option value="local" {{ request('disk') === 'local' ? 'selected' : '' }}>Local Private</option>
                </select>

                {{-- Metadata Status Filter --}}
                <select name="status" class="form-select w-auto" style="min-width: 160px;">
                    <option value="">All Metadata States</option>
                    <option value="has_metadata" {{ request('status') === 'has_metadata' ? 'selected' : '' }}>Size Verified</option>
                    <option value="missing_metadata" {{ request('status') === 'missing_metadata' ? 'selected' : '' }}>Missing Size Metadata</option>
                </select>

                {{-- Sort Dropdown --}}
                <select name="sort" class="form-select w-auto" style="min-width: 140px;">
                    <option value="newest" {{ request('sort') === 'newest' ? 'selected' : '' }}>Newest Uploads</option>
                    <option value="oldest" {{ request('sort') === 'oldest' ? 'selected' : '' }}>Oldest Uploads</option>
                    <option value="size_desc" {{ request('sort') === 'size_desc' ? 'selected' : '' }}>Size: Largest First</option>
                    <option value="size_asc" {{ request('sort') === 'size_asc' ? 'selected' : '' }}>Size: Smallest First</option>
                    <option value="title_asc" {{ request('sort') === 'title_asc' ? 'selected' : '' }}>Title: A &rarr; Z</option>
                </select>

                <button type="submit" class="btn btn-primary px-3 rounded-3">
                    <i class="fa-solid fa-filter me-1"></i> Filter
                </button>

                @if(request()->hasAny(['search', 'disk', 'status', 'sort']))
                    <a href="{{ route('admin.storage.projects') }}" class="btn btn-outline-secondary px-3 rounded-3" title="Reset Filters">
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
                        <th style="min-width: 250px;">Project Title</th>
                        <th style="min-width: 160px;">Developer</th>
                        <th style="min-width: 150px;">Storage Disk</th>
                        <th style="min-width: 140px;">ZIP Archive Size</th>
                        <th style="min-width: 120px;">Upload Date</th>
                        <th class="text-end" style="min-width: 120px;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($projects as $p)
                        <tr>
                            <td>
                                <div class="fw-bold text-dark">{{ $p->title }}</div>
                                <div class="small text-muted font-monospace text-truncate" style="max-width: 220px;">
                                    {{ basename($p->source_zip) }}
                                </div>
                            </td>
                            <td>
                                <span class="fw-semibold text-dark">{{ $p->developer->name ?? 'Unknown' }}</span>
                                <div class="small text-muted">{{ $p->developer->email ?? '—' }}</div>
                            </td>
                            <td>
                                @if($p->source_zip_disk === 'b2')
                                    <span class="badge bg-primary px-2.5 py-1.5"><i class="fa-solid fa-cloud me-1"></i> Backblaze B2</span>
                                @else
                                    <span class="badge bg-secondary px-2.5 py-1.5"><i class="fa-solid fa-server me-1"></i> Local Storage</span>
                                @endif
                            </td>
                            <td>
                                @if($p->source_zip_size_bytes)
                                    <span class="fw-bold text-dark fs-6">{{ \App\Http\Controllers\Admin\StorageController::formatBytes($p->source_zip_size_bytes) }}</span>
                                    <div class="small text-muted">({{ number_format($p->source_zip_size_bytes) }} B)</div>
                                @else
                                    <span class="badge bg-warning text-dark border border-warning px-2 py-1">
                                        <i class="fa-solid fa-clock me-1"></i> Missing Metadata
                                    </span>
                                @endif
                            </td>
                            <td class="small text-muted">
                                {{ $p->created_at ? $p->created_at->format('M d, Y') : '—' }}
                            </td>
                            <td class="text-end">
                                <div class="d-flex align-items-center justify-content-end gap-1">
                                    {{-- Refresh Metadata Button (HEAD check) --}}
                                    <form action="{{ route('admin.storage.refresh', $p->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        <button type="submit" class="dm-storage-action-btn" title="Refresh storage metadata (HEAD)">
                                            <i class="fa-solid fa-rotate text-primary"></i>
                                        </button>
                                    </form>

                                    {{-- Download ZIP Button --}}
                                    <a href="{{ route('admin.projects.download-zip', $p->id) }}" class="dm-storage-action-btn" title="Download Source Archive">
                                        <i class="fa-solid fa-cloud-arrow-down text-secondary"></i>
                                    </a>

                                    {{-- Inspect Details --}}
                                    <a href="{{ route('admin.projects.show', $p->id) }}" class="dm-storage-action-btn" title="View Project Details">
                                        <i class="fa-solid fa-eye text-secondary"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-5">
                                <i class="fa-solid fa-box-open text-muted mb-2" style="font-size: 2.2rem;"></i>
                                <h6 class="fw-bold mb-1">No Project Archives Found</h6>
                                <p class="text-muted small mb-0">No projects matched your storage search or disk filters.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        @if($projects->hasPages())
            <div class="p-3 border-top d-flex align-items-center justify-content-between flex-wrap gap-2">
                <span class="small text-muted">
                    Showing <strong>{{ $projects->firstItem() }}</strong> to <strong>{{ $projects->lastItem() }}</strong> of <strong>{{ $projects->total() }}</strong> archives
                </span>
                <div>
                    {{ $projects->links('pagination::bootstrap-4') }}
                </div>
            </div>
        @endif
    </div>

</div>
@endsection
