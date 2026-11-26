@extends('admin.layouts.app')

@section('title', $technology->name . ' — Technology Details | Admin Control Center')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/adminCSS/admin-technologies.css') }}">
@endpush

@section('content')
<div class="dm-admin-technologies-wrapper">

    {{-- Breadcrumb --}}
    <nav class="dm-admin-technologies-breadcrumb" aria-label="Breadcrumb navigation">
        <a href="{{ route('admin.dashboard') }}" title="Back to Admin Dashboard">
            <i class="fa-solid fa-house"></i>
            <span>Admin</span>
        </a>
        <span class="separator" aria-hidden="true"><i class="fa-solid fa-chevron-right"></i></span>
        <a href="{{ route('admin.technologies.index') }}">Technologies</a>
        <span class="separator" aria-hidden="true"><i class="fa-solid fa-chevron-right"></i></span>
        <span class="current">{{ $technology->name }}</span>
    </nav>

    {{-- Header --}}
    <div class="d-flex align-items-center justify-content-between flex-wrap gap-3 mb-4">
        <div class="d-flex align-items-center gap-3">
            <div class="dm-tech-icon-box" style="width: 52px; height: 52px; font-size: 1.5rem;">
                <i class="{{ $technology->icon ?: 'fa-solid fa-code' }}"></i>
            </div>
            <div>
                <h3 class="fw-bold mb-1">{{ $technology->name }}</h3>
                <div class="text-muted small">
                    <span class="badge bg-light text-dark border me-2">{{ $technology->category ?: 'General' }}</span>
                    <code>slug: {{ $technology->slug }}</code>
                </div>
            </div>
        </div>
        <div class="d-flex align-items-center gap-2">
            <a href="{{ route('admin.technologies.index') }}" class="btn btn-sm btn-outline-secondary px-3">
                <i class="fa-solid fa-arrow-left me-1"></i> Back to Catalog
            </a>
            @if($technology->status === 'active')
                <span class="badge bg-success-subtle text-success border border-success-subtle px-3 py-2">
                    <i class="fa-solid fa-check-circle me-1"></i> Active
                </span>
            @else
                <span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle px-3 py-2">
                    <i class="fa-solid fa-circle-pause me-1"></i> Inactive
                </span>
            @endif
        </div>
    </div>

    {{-- Summary Stats --}}
    <div class="row g-3 mb-4">
        <div class="col-sm-6 col-md-3">
            <div class="card border-0 shadow-sm p-3 h-100" style="border-radius: 14px;">
                <div class="text-muted small fw-semibold text-uppercase">Total Projects</div>
                <div class="fs-4 fw-bold mt-1 text-primary">{{ $technology->projects_count }}</div>
                <div class="text-muted small">Assigned by developers</div>
            </div>
        </div>
        <div class="col-sm-6 col-md-3">
            <div class="card border-0 shadow-sm p-3 h-100" style="border-radius: 14px;">
                <div class="text-muted small fw-semibold text-uppercase">Approved Projects</div>
                <div class="fs-4 fw-bold mt-1 text-success">{{ $technology->approved_projects_count }}</div>
                <div class="text-muted small">Live in marketplace</div>
            </div>
        </div>
        <div class="col-sm-12 col-md-6">
            <div class="card border-0 shadow-sm p-3 h-100" style="border-radius: 14px;">
                <div class="text-muted small fw-semibold text-uppercase">Description</div>
                <p class="mb-0 mt-1 text-secondary small">
                    {{ $technology->description ?: 'No description provided for this technology.' }}
                </p>
            </div>
        </div>
    </div>

    {{-- Associated Projects Table --}}
    <div class="card border-0 shadow-sm" style="border-radius: 16px; overflow: hidden;">
        <div class="card-header bg-white border-bottom p-3 px-4 d-flex align-items-center justify-content-between">
            <h5 class="fw-bold mb-0">Associated Projects ({{ $technology->projects->count() }})</h5>
            <span class="text-muted small">Projects built with {{ $technology->name }}</span>
        </div>
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">Project</th>
                        <th>Category</th>
                        <th>Developer</th>
                        <th>Price</th>
                        <th>Status</th>
                        <th class="text-end pe-4">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($technology->projects as $project)
                        <tr>
                            <td class="ps-4">
                                <div class="fw-semibold text-dark">{{ $project->title }}</div>
                                <small class="text-muted">{{ Str::limit($project->description, 60) }}</small>
                            </td>
                            <td>
                                <span class="badge bg-light text-dark border">{{ $project->category->name ?? '—' }}</span>
                            </td>
                            <td>
                                <span class="small fw-semibold">{{ $project->developer->name ?? 'Unknown' }}</span>
                            </td>
                            <td>
                                <span class="fw-semibold">{{ $project->currency }} {{ number_format($project->price, 2) }}</span>
                            </td>
                            <td>
                                @if($project->status === 'approved')
                                    <span class="badge bg-success-subtle text-success">Approved</span>
                                @elseif($project->status === 'pending')
                                    <span class="badge bg-warning-subtle text-warning">Pending</span>
                                @else
                                    <span class="badge bg-danger-subtle text-danger">{{ ucfirst($project->status) }}</span>
                                @endif
                            </td>
                            <td class="text-end pe-4">
                                <a href="{{ route('project.show', $project->slug) }}" target="_blank" class="btn btn-sm btn-outline-primary" title="View Public Project">
                                    <i class="fa-solid fa-arrow-up-right-from-square"></i>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-5 text-muted">
                                <i class="fa-solid fa-boxes-stacked mb-2" style="font-size: 2rem; opacity: 0.4;"></i>
                                <p class="mb-0">No projects currently associated with this technology.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection
