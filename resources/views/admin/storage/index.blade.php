@extends('admin.layouts.app')

@section('title', 'Cloud Storage Management | Admin Control Center')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/adminCSS/admin-storage.css') }}">
@endpush

@section('content')
<div class="dm-admin-storage-wrapper">

    {{-- 1. Breadcrumbs --}}
    <nav class="dm-admin-storage-breadcrumb" aria-label="Breadcrumb navigation">
        <a href="{{ route('admin.dashboard') }}">
            <i class="fa-solid fa-house"></i>
            <span>Dashboard</span>
        </a>
        <span class="separator"><i class="fa-solid fa-chevron-right"></i></span>
        <span class="current">Cloud Storage</span>
    </nav>

    {{-- 2. Header --}}
    <header class="dm-admin-storage-header">
        <div>
            <h1 class="dm-admin-storage-title">Cloud Storage Management & Monitoring</h1>
            <p class="dm-admin-storage-subtitle">
                Monitor tracked project source archives, storage disks, aggregate developer consumption, and multipart upload health.
            </p>
        </div>
        <div class="d-flex align-items-center gap-2">
            <a href="{{ route('admin.storage.projects') }}" class="btn btn-outline-primary rounded-pill px-3 py-2 fw-semibold" style="font-size: 0.86rem;">
                <i class="fa-solid fa-boxes-stacked me-1.5"></i> Project Catalog
            </a>
            <a href="{{ route('admin.storage.developers') }}" class="btn btn-primary rounded-pill px-3 py-2 fw-semibold" style="font-size: 0.86rem;">
                <i class="fa-solid fa-users-gear me-1.5"></i> Developer Usage
            </a>
        </div>
    </header>

    {{-- 3. Navigation Tabs --}}
    <div class="dm-storage-nav-tabs">
        <a href="{{ route('admin.storage.index') }}" class="dm-storage-nav-tab active">
            <i class="fa-solid fa-chart-pie"></i>
            <span>Overview & Health</span>
        </a>
        <a href="{{ route('admin.storage.projects') }}" class="dm-storage-nav-tab">
            <i class="fa-solid fa-boxes-stacked"></i>
            <span>Project Archives ({{ number_format($totalProjectsWithZip) }})</span>
        </a>
        <a href="{{ route('admin.storage.developers') }}" class="dm-storage-nav-tab">
            <i class="fa-solid fa-users-gear"></i>
            <span>Developer Breakdown</span>
        </a>
    </div>

    {{-- 4. KPI Cards Grid --}}
    <div class="dm-admin-storage-stats-grid">
        {{-- B2 Storage --}}
        <div class="dm-storage-stat-card card-b2">
            <div class="dm-storage-stat-watermark"><i class="fa-solid fa-cloud"></i></div>
            <div class="dm-storage-stat-top">
                <span class="dm-storage-stat-label">Tracked B2 Cloud Storage</span>
                <div class="dm-storage-stat-icon"><i class="fa-solid fa-cloud"></i></div>
            </div>
            <div class="dm-storage-stat-number">{{ \App\Http\Controllers\Admin\StorageController::formatBytes($b2TrackedBytes) }}</div>
            <div class="dm-storage-stat-meta text-primary">
                <i class="fa-solid fa-server"></i>
                <span>{{ number_format($b2ProjectsCount) }} archives on Backblaze B2</span>
            </div>
        </div>

        {{-- Local Storage --}}
        <div class="dm-storage-stat-card card-local">
            <div class="dm-storage-stat-watermark"><i class="fa-solid fa-hard-drive"></i></div>
            <div class="dm-storage-stat-top">
                <span class="dm-storage-stat-label">Tracked Local Storage</span>
                <div class="dm-storage-stat-icon"><i class="fa-solid fa-hard-drive"></i></div>
            </div>
            <div class="dm-storage-stat-number">{{ \App\Http\Controllers\Admin\StorageController::formatBytes($localTrackedBytes) }}</div>
            <div class="dm-storage-stat-meta text-secondary">
                <i class="fa-solid fa-folder-closed"></i>
                <span>{{ number_format($localProjectsCount) }} archives on private local disk</span>
            </div>
        </div>

        {{-- Combined Tracked Storage --}}
        <div class="dm-storage-stat-card card-total">
            <div class="dm-storage-stat-watermark"><i class="fa-solid fa-database"></i></div>
            <div class="dm-storage-stat-top">
                <span class="dm-storage-stat-label">Total Tracked Archive Storage</span>
                <div class="dm-storage-stat-icon"><i class="fa-solid fa-database"></i></div>
            </div>
            <div class="dm-storage-stat-number">{{ \App\Http\Controllers\Admin\StorageController::formatBytes($combinedTrackedBytes) }}</div>
            <div class="dm-storage-stat-meta text-success">
                <i class="fa-solid fa-check-circle"></i>
                <span>{{ number_format($totalProjectsWithZip) }} total project ZIPs</span>
            </div>
        </div>

        {{-- Average & Largest ZIP --}}
        <div class="dm-storage-stat-card card-warning">
            <div class="dm-storage-stat-watermark"><i class="fa-solid fa-chart-line"></i></div>
            <div class="dm-storage-stat-top">
                <span class="dm-storage-stat-label">Archive Sizing</span>
                <div class="dm-storage-stat-icon"><i class="fa-solid fa-chart-line"></i></div>
            </div>
            <div class="dm-storage-stat-number">{{ \App\Http\Controllers\Admin\StorageController::formatBytes($averageSizeBytes) }}</div>
            <div class="dm-storage-stat-meta text-warning text-dark">
                <i class="fa-solid fa-arrow-up"></i>
                <span>Peak: {{ \App\Http\Controllers\Admin\StorageController::formatBytes($largestSizeBytes) }}</span>
            </div>
        </div>
    </div>

    {{-- Notice regarding Tracked vs Bucket usage --}}
    <div class="alert alert-light border rounded-3 p-3 mb-4 d-flex align-items-center gap-3">
        <div class="text-primary fs-4"><i class="fa-solid fa-circle-info"></i></div>
        <div class="small text-secondary">
            <strong>Note on Cloud Storage Metrics:</strong> Tracked storage figures represent the total size of project source ZIP archives recorded in the marketplace database. They do not represent total bucket usage, billing tiers, or external unreferenced assets.
        </div>
    </div>

    {{-- 5. Storage Health & Anomaly Monitoring --}}
    <div class="row g-4 mb-4">
        {{-- Health Card --}}
        <div class="col-lg-6">
            <div class="dm-storage-card h-100 mb-0">
                <div class="dm-storage-card-header">
                    <h2 class="dm-storage-card-title">
                        <i class="fa-solid fa-heart-pulse text-danger"></i>
                        <span>Storage Health Indicators</span>
                    </h2>
                </div>
                <div class="p-4">
                    <div class="d-flex align-items-center justify-content-between p-3 bg-light rounded-3 border mb-3">
                        <div>
                            <span class="fw-semibold d-block text-dark">Metadata Complete Archives</span>
                            <span class="small text-muted">Projects with verified byte size stored in database</span>
                        </div>
                        <span class="badge bg-success px-3 py-2 fs-6">{{ number_format($totalProjectsWithZip - $missingMetadataCount) }}</span>
                    </div>

                    <div class="d-flex align-items-center justify-content-between p-3 bg-light rounded-3 border mb-3">
                        <div>
                            <span class="fw-semibold d-block text-dark">Missing Size Metadata</span>
                            <span class="small text-muted">Projects with source ZIPs awaiting size calculation</span>
                        </div>
                        <span class="badge {{ $missingMetadataCount > 0 ? 'bg-warning text-dark' : 'bg-secondary' }} px-3 py-2 fs-6">
                            {{ number_format($missingMetadataCount) }}
                        </span>
                    </div>

                    <div class="d-flex align-items-center justify-content-between p-3 bg-light rounded-3 border">
                        <div>
                            <span class="fw-semibold d-block text-dark">Incomplete Multipart Uploads</span>
                            <span class="small text-muted">Active or uncompleted B2 chunk upload sessions</span>
                        </div>
                        <span class="badge {{ $incompleteMultipartCount > 0 ? 'bg-info text-dark' : 'bg-secondary' }} px-3 py-2 fs-6">
                            {{ number_format($incompleteMultipartCount) }}
                        </span>
                    </div>

                    @if($missingMetadataCount > 0)
                        <div class="mt-3 p-3 bg-warning bg-opacity-10 rounded-3 border border-warning border-opacity-25 small text-dark">
                            <i class="fa-solid fa-triangle-exclamation me-1 text-warning"></i>
                            <strong>Action Tip:</strong> Run <code>php artisan devmarket:storage-backfill</code> in your terminal or click Refresh on individual projects to populate missing sizes.
                        </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- Peak Storage Consumer --}}
        <div class="col-lg-6">
            <div class="dm-storage-card h-100 mb-0">
                <div class="dm-storage-card-header">
                    <h2 class="dm-storage-card-title">
                        <i class="fa-solid fa-crown text-warning"></i>
                        <span>Largest Project Archive</span>
                    </h2>
                </div>
                <div class="p-4">
                    @if($largestProject)
                        <div class="d-flex align-items-center gap-3 mb-3">
                            <div class="p-3 bg-primary bg-opacity-10 text-primary rounded-3 fs-3">
                                <i class="fa-solid fa-file-zipper"></i>
                            </div>
                            <div>
                                <h5 class="fw-bold mb-1 text-dark">{{ $largestProject->title }}</h5>
                                <span class="small text-muted">Developer: <strong>{{ $largestProject->developer->name ?? 'Unknown' }}</strong></span>
                            </div>
                        </div>

                        <div class="row g-2 mb-3 small">
                            <div class="col-6 p-2.5 bg-light rounded-2 border">
                                <span class="text-muted d-block">Size</span>
                                <strong class="fs-6 text-dark">{{ \App\Http\Controllers\Admin\StorageController::formatBytes($largestProject->source_zip_size_bytes) }}</strong>
                            </div>
                            <div class="col-6 p-2.5 bg-light rounded-2 border">
                                <span class="text-muted d-block">Storage Disk</span>
                                <span class="badge {{ $largestProject->source_zip_disk === 'b2' ? 'bg-primary' : 'bg-secondary' }} text-white mt-1">
                                    {{ strtoupper($largestProject->source_zip_disk ?: 'LOCAL') }}
                                </span>
                            </div>
                        </div>

                        <div class="d-flex gap-2">
                            <a href="{{ route('admin.projects.show', $largestProject->id) }}" class="btn btn-outline-primary btn-sm rounded-pill w-100">
                                <i class="fa-solid fa-eye me-1"></i> Inspect Project Details
                            </a>
                            <a href="{{ route('admin.projects.download-zip', $largestProject->id) }}" class="btn btn-primary btn-sm rounded-pill w-100">
                                <i class="fa-solid fa-cloud-arrow-down me-1"></i> Download ZIP
                            </a>
                        </div>
                    @else
                        <p class="text-muted small mb-0 text-center py-4">No project archive records available yet.</p>
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- 6. Active / Incomplete Multipart Upload Sessions Table --}}
    @if($activeUploadSessions->count() > 0)
        <div class="dm-storage-card">
            <div class="dm-storage-card-header">
                <h2 class="dm-storage-card-title">
                    <i class="fa-solid fa-clock-rotate-left text-primary"></i>
                    <span>Incomplete Multipart Upload Sessions (Monitoring)</span>
                </h2>
                <span class="badge bg-light text-secondary border px-2.5 py-1.5" style="font-size: 0.75rem;">
                    Non-destructive monitoring only
                </span>
            </div>
            <div class="dm-storage-table-wrapper">
                <table class="dm-storage-table">
                    <thead>
                        <tr>
                            <th>Developer</th>
                            <th>Original Filename</th>
                            <th>Declared Size</th>
                            <th>Chunks</th>
                            <th>Status</th>
                            <th>Expires At</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($activeUploadSessions as $session)
                            <tr>
                                <td>
                                    <strong>{{ $session->developer->name ?? 'Unknown' }}</strong>
                                    <div class="small text-muted">{{ $session->developer->email ?? '—' }}</div>
                                </td>
                                <td>{{ $session->client_filename }}</td>
                                <td>{{ \App\Http\Controllers\Admin\StorageController::formatBytes($session->file_size) }}</td>
                                <td>{{ $session->total_parts }} parts</td>
                                <td>
                                    <span class="badge bg-warning bg-opacity-25 text-dark border border-warning border-opacity-50">
                                        {{ ucfirst($session->status) }}
                                    </span>
                                </td>
                                <td class="small text-muted">
                                    {{ $session->expires_at ? $session->expires_at->diffForHumans() : '—' }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif

</div>
@endsection
