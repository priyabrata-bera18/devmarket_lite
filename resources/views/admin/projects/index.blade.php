@extends('admin.layouts.app')

@section('title', 'Projects | Admin Control Center')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/adminCSS/admin-projects.css') }}">
@endpush

@push('scripts')
    <script src="{{ asset('assets/js/adminJS/admin-projects.js') }}"></script>
@endpush

@section('content')
<div class="dm-admin-projects-wrapper">

    {{-- ======================================================================
         1. BREADCRUMB
         ====================================================================== --}}
    <nav class="dm-admin-projects-breadcrumb" aria-label="Breadcrumb navigation">
        <a href="{{ route('admin.dashboard') }}" title="Back to Admin Dashboard">
            <i class="fa-solid fa-house"></i>
            <span>Admin</span>
        </a>
        <span class="separator" aria-hidden="true">
            <i class="fa-solid fa-chevron-right"></i>
        </span>
        <span class="current" aria-current="page">Projects</span>
    </nav>

    {{-- ======================================================================
         2. PAGE HEADER
         ====================================================================== --}}
    <header class="dm-admin-projects-header">
        <div class="dm-admin-projects-header-text">
            <div class="dm-admin-projects-eyebrow">
                <span class="dm-admin-projects-eyebrow-dot"></span>
                <span>MARKETPLACE CATALOG</span>
            </div>
            <h1 class="dm-admin-projects-title">Project Management</h1>
            <p class="dm-admin-projects-subtitle">
                Review, moderate, and monitor software projects submitted by developers.
            </p>
        </div>

        <div class="dm-admin-projects-header-actions">
            <span class="dm-admin-projects-badge-total">
                <i class="fa-solid fa-layer-group text-primary"></i>
                <span>{{ number_format($totalProjects) }} Total Projects</span>
            </span>
        </div>
    </header>

    {{-- ======================================================================
         3. STATISTICS SUMMARY CARDS (DB-Driven)
         ====================================================================== --}}
    <div class="dm-admin-projects-stats-grid">
        {{-- Total --}}
        <a href="{{ route('admin.projects.index') }}" class="dm-project-stat-card card-total" title="View all projects">
            <div class="dm-project-stat-watermark" aria-hidden="true">
                <i class="fa-solid fa-boxes-stacked"></i>
            </div>
            <div class="dm-project-stat-top">
                <span class="dm-project-stat-label">Total Projects</span>
                <div class="dm-project-stat-icon">
                    <i class="fa-solid fa-layer-group"></i>
                </div>
            </div>
            <div class="dm-project-stat-number">{{ number_format($totalProjects) }}</div>
            <div class="dm-project-stat-meta text-primary">
                <i class="fa-solid fa-database"></i>
                <span>All submissions</span>
            </div>
        </a>

        {{-- Pending --}}
        <a href="{{ route('admin.projects.index', ['status' => 'pending']) }}" class="dm-project-stat-card card-pending" title="Filter pending projects">
            <div class="dm-project-stat-watermark" aria-hidden="true">
                <i class="fa-solid fa-clock"></i>
            </div>
            <div class="dm-project-stat-top">
                <span class="dm-project-stat-label">Pending</span>
                <div class="dm-project-stat-icon">
                    <i class="fa-solid fa-hourglass-half"></i>
                </div>
            </div>
            <div class="dm-project-stat-number">{{ number_format($totalPending) }}</div>
            <div class="dm-project-stat-meta text-warning">
                <i class="fa-solid fa-shield-halved"></i>
                <span>Requires moderation</span>
            </div>
        </a>

        {{-- Approved --}}
        <a href="{{ route('admin.projects.index', ['status' => 'approved']) }}" class="dm-project-stat-card card-approved" title="Filter approved projects">
            <div class="dm-project-stat-watermark" aria-hidden="true">
                <i class="fa-solid fa-circle-check"></i>
            </div>
            <div class="dm-project-stat-top">
                <span class="dm-project-stat-label">Approved</span>
                <div class="dm-project-stat-icon">
                    <i class="fa-solid fa-check-double"></i>
                </div>
            </div>
            <div class="dm-project-stat-number">{{ number_format($totalApproved) }}</div>
            <div class="dm-project-stat-meta text-success">
                <i class="fa-solid fa-globe"></i>
                <span>Live in marketplace</span>
            </div>
        </a>

        {{-- Rejected --}}
        <a href="{{ route('admin.projects.index', ['status' => 'rejected']) }}" class="dm-project-stat-card card-rejected" title="Filter rejected projects">
            <div class="dm-project-stat-watermark" aria-hidden="true">
                <i class="fa-solid fa-circle-xmark"></i>
            </div>
            <div class="dm-project-stat-top">
                <span class="dm-project-stat-label">Rejected</span>
                <div class="dm-project-stat-icon">
                    <i class="fa-solid fa-ban"></i>
                </div>
            </div>
            <div class="dm-project-stat-number">{{ number_format($totalRejected) }}</div>
            <div class="dm-project-stat-meta text-danger">
                <i class="fa-solid fa-triangle-exclamation"></i>
                <span>Changes requested</span>
            </div>
        </a>

        {{-- Inactive --}}
        <a href="{{ route('admin.projects.index', ['status' => 'inactive']) }}" class="dm-project-stat-card card-inactive" title="Filter inactive projects">
            <div class="dm-project-stat-watermark" aria-hidden="true">
                <i class="fa-solid fa-power-off"></i>
            </div>
            <div class="dm-project-stat-top">
                <span class="dm-project-stat-label">Inactive</span>
                <div class="dm-project-stat-icon">
                    <i class="fa-solid fa-eye-slash"></i>
                </div>
            </div>
            <div class="dm-project-stat-number">{{ number_format($totalInactive) }}</div>
            <div class="dm-project-stat-meta text-secondary">
                <i class="fa-solid fa-lock"></i>
                <span>Hidden from store</span>
            </div>
        </a>
    </div>

    {{-- ======================================================================
         4. TOOLBAR, SEARCH & FILTERS
         ====================================================================== --}}
    <div class="dm-project-management-card">
        <div class="dm-project-management-toolbar">
            <form action="{{ route('admin.projects.index') }}" method="GET" class="dm-project-filter-form">
                {{-- Search Box --}}
                <div class="dm-project-search-box">
                    <i class="fa-solid fa-magnifying-glass dm-project-search-icon" aria-hidden="true"></i>
                    <input
                        type="search"
                        name="search"
                        id="dmProjectSearchInput"
                        class="dm-project-search-input"
                        placeholder="Search title, slug, developer..."
                        value="{{ request('search') }}"
                        autocomplete="off">
                </div>

                {{-- Filter Group --}}
                <div class="dm-project-filter-group">
                    {{-- Status Filter --}}
                    <select name="status" class="dm-project-filter-select" aria-label="Filter by status">
                        <option value="">All Statuses</option>
                        <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="approved" {{ request('status') === 'approved' ? 'selected' : '' }}>Approved</option>
                        <option value="rejected" {{ request('status') === 'rejected' ? 'selected' : '' }}>Rejected</option>
                        <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Inactive</option>
                    </select>

                    {{-- Category Filter --}}
                    <select name="category_id" class="dm-project-filter-select" aria-label="Filter by category">
                        <option value="">All Categories</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ (string)request('category_id') === (string)$cat->id ? 'selected' : '' }}>
                                {{ $cat->name }}
                            </option>
                        @endforeach
                    </select>

                    {{-- Technology Filter --}}
                    <select name="technology_id" class="dm-project-filter-select" aria-label="Filter by technology">
                        <option value="">All Technologies</option>
                        @foreach($technologies as $tech)
                            <option value="{{ $tech->id }}" {{ (string)request('technology_id') === (string)$tech->id ? 'selected' : '' }}>
                                {{ $tech->name }}
                            </option>
                        @endforeach
                    </select>

                    {{-- Developer Filter --}}
                    <select name="developer_id" class="dm-project-filter-select" aria-label="Filter by developer">
                        <option value="">All Developers</option>
                        @foreach($developers as $dev)
                            <option value="{{ $dev->id }}" {{ (string)request('developer_id') === (string)$dev->id ? 'selected' : '' }}>
                                {{ $dev->name }}
                            </option>
                        @endforeach
                    </select>

                    {{-- Sort Dropdown --}}
                    <select name="sort" class="dm-project-filter-select" aria-label="Sort projects">
                        <option value="newest" {{ request('sort') === 'newest' ? 'selected' : '' }}>Newest</option>
                        <option value="oldest" {{ request('sort') === 'oldest' ? 'selected' : '' }}>Oldest</option>
                        <option value="price_high" {{ request('sort') === 'price_high' ? 'selected' : '' }}>Price: High &rarr; Low</option>
                        <option value="price_low" {{ request('sort') === 'price_low' ? 'selected' : '' }}>Price: Low &rarr; High</option>
                        <option value="title_asc" {{ request('sort') === 'title_asc' ? 'selected' : '' }}>Title: A &rarr; Z</option>
                    </select>

                    {{-- Submit Filter --}}
                    <button type="submit" class="dm-project-filter-btn" title="Apply filters">
                        <i class="fa-solid fa-filter"></i>
                        <span>Filter</span>
                    </button>

                    {{-- Reset --}}
                    @if(request()->hasAny(['search', 'status', 'category_id', 'technology_id', 'developer_id', 'sort']))
                        <a href="{{ route('admin.projects.index') }}" class="dm-project-reset-btn" title="Reset all filters">
                            <i class="fa-solid fa-rotate-left"></i>
                            <span>Reset</span>
                        </a>
                    @endif

                    <span class="badge bg-light text-dark border px-3 py-2 ms-auto">
                        Showing {{ $projects->count() }} of {{ $projects->total() }}
                    </span>
                </div>
            </form>
        </div>

        {{-- ==================================================================
             5. PROJECTS TABLE
             ================================================================== --}}
        <div class="dm-project-table-wrapper">
            <table class="dm-project-table" id="dmProjectTable">
                <thead>
                    <tr>
                        <th scope="col" style="min-width: 280px;">Project</th>
                        <th scope="col" style="min-width: 170px;">Developer</th>
                        <th scope="col" style="min-width: 140px;">Category</th>
                        <th scope="col" style="min-width: 110px;">Price</th>
                        <th scope="col" style="min-width: 190px;">Technologies</th>
                        <th scope="col" style="min-width: 120px;">Status</th>
                        <th scope="col" style="min-width: 120px;">Submitted</th>
                        <th scope="col" class="text-end" style="min-width: 80px;">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($projects as $project)
                        <tr id="projectRow_{{ $project->id }}">
                            {{-- Project (Thumbnail + Title + Slug) --}}
                            <td>
                                <div class="dm-project-cell">
                                    @if($project->thumbnail_url)
                                        <img src="{{ $project->thumbnail_url }}" alt="{{ $project->title }}" class="dm-project-thumb" loading="lazy">
                                    @else
                                        <div class="dm-project-thumb-placeholder">
                                            <i class="fa-solid fa-cube"></i>
                                        </div>
                                    @endif
                                    <div>
                                        <a href="{{ route('admin.projects.show', $project->id) }}" class="dm-project-title d-block text-truncate" style="max-width: 230px;" title="{{ $project->title }}">
                                            {{ $project->title }}
                                        </a>
                                        <span class="dm-project-slug text-truncate d-block" style="max-width: 230px;" title="{{ $project->slug }}">
                                            {{ $project->slug }}
                                        </span>
                                    </div>
                                </div>
                            </td>

                            {{-- Developer --}}
                            <td>
                                <div class="dm-dev-cell">
                                    <span class="dm-dev-name text-truncate" style="max-width: 160px;" title="{{ $project->developer->name ?? 'Unknown Developer' }}">
                                        {{ $project->developer->name ?? 'Unknown' }}
                                    </span>
                                    <span class="dm-dev-email text-truncate" style="max-width: 160px;" title="{{ $project->developer->email ?? '' }}">
                                        {{ $project->developer->email ?? '—' }}
                                    </span>
                                </div>
                            </td>

                            {{-- Category --}}
                            <td>
                                @if($project->category)
                                    <span class="badge bg-light text-dark border px-2.5 py-1.5 fw-semibold" style="font-size: 0.76rem;">
                                        {{ $project->category->name }}
                                    </span>
                                @else
                                    <span class="text-muted">—</span>
                                @endif
                            </td>

                            {{-- Price --}}
                            <td>
                                <span class="fw-bold text-dark">
                                    {{ $project->currency ?: 'INR' }} {{ number_format($project->price, 2) }}
                                </span>
                            </td>

                            {{-- Technologies --}}
                            <td>
                                <div class="dm-tech-pill-list">
                                    @forelse($project->technologies->take(3) as $tech)
                                        <span class="dm-tech-pill" title="{{ $tech->name }}">
                                            @if($tech->icon)
                                                <i class="{{ $tech->icon }}"></i>
                                            @endif
                                            <span>{{ $tech->name }}</span>
                                        </span>
                                    @empty
                                        <span class="text-muted small">None</span>
                                    @endforelse
                                    @if($project->technologies->count() > 3)
                                        <span class="badge bg-light text-secondary border px-1.5 py-1" style="font-size: 0.68rem;" title="{{ $project->technologies->pluck('name')->implode(', ') }}">
                                            +{{ $project->technologies->count() - 3 }}
                                        </span>
                                    @endif
                                </div>
                            </td>

                            {{-- Status Pill --}}
                            <td>
                                <span class="dm-status-badge dm-status-{{ $project->status }}">
                                    <span class="dm-status-dot"></span>
                                    <span>{{ ucfirst($project->status) }}</span>
                                </span>
                            </td>

                            {{-- Submission Date --}}
                            <td>
                                <span class="text-muted small">
                                    {{ $project->created_at ? $project->created_at->format('M d, Y') : '—' }}
                                </span>
                            </td>

                            {{-- Actions --}}
                            <td class="text-end">
                                <div class="d-flex align-items-center justify-content-end gap-1.5">
                                    {{-- Inspect Show Details --}}
                                    <a href="{{ route('admin.projects.show', $project->id) }}" class="dm-project-action-btn" title="View Project Details">
                                        <i class="fa-solid fa-eye"></i>
                                    </a>

                                    {{-- Quick Approve Action (for pending, rejected, or inactive) --}}
                                    @if($project->status !== 'approved')
                                        <form action="{{ route('admin.projects.update-status', $project->id) }}" method="POST" class="d-inline" onsubmit="return openAdminActionConfirmModal(event, this, 'Approve Project', 'Approve project &ldquo;{{ addslashes($project->title) }}&rdquo; and make it live in the marketplace?', 'Approve', 'btn-success');">
                                            @csrf
                                            <input type="hidden" name="status" value="approved">
                                            <button type="submit" class="dm-project-action-btn btn-action-approve" title="Approve Project">
                                                <i class="fa-solid fa-check text-success"></i>
                                            </button>
                                        </form>
                                    @endif

                                    {{-- Quick Reject Action (Triggers Rejection Modal) --}}
                                    @if($project->status !== 'rejected')
                                        <button type="button" class="dm-project-action-btn btn-action-reject" title="Reject Project" data-bs-toggle="modal" data-bs-target="#dmRejectProjectModal" data-project-id="{{ $project->id }}" data-project-title="{{ $project->title }}" data-action-url="{{ route('admin.projects.update-status', $project->id) }}">
                                            <i class="fa-solid fa-xmark text-danger"></i>
                                        </button>
                                    @endif

                                    {{-- Deactivate / Reactivate Action --}}
                                    @if($project->status === 'approved')
                                        <form action="{{ route('admin.projects.update-status', $project->id) }}" method="POST" class="d-inline" onsubmit="return openAdminActionConfirmModal(event, this, 'Deactivate Project', 'Deactivate project &ldquo;{{ addslashes($project->title) }}&rdquo;? It will be hidden from the public marketplace.', 'Deactivate', 'btn-secondary');">
                                            @csrf
                                            <input type="hidden" name="status" value="inactive">
                                            <button type="submit" class="dm-project-action-btn btn-action-deactivate" title="Deactivate Project">
                                                <i class="fa-solid fa-power-off text-muted"></i>
                                            </button>
                                        </form>
                                    @elseif($project->status === 'inactive')
                                        <form action="{{ route('admin.projects.update-status', $project->id) }}" method="POST" class="d-inline" onsubmit="return openAdminActionConfirmModal(event, this, 'Reactivate Project', 'Reactivate project &ldquo;{{ addslashes($project->title) }}&rdquo;? It will be restored to live status.', 'Reactivate', 'btn-success');">
                                            @csrf
                                            <input type="hidden" name="status" value="approved">
                                            <button type="submit" class="dm-project-action-btn btn-action-activate" title="Reactivate to Approved">
                                                <i class="fa-solid fa-play text-success"></i>
                                            </button>
                                        </form>
                                    @endif

                                    {{-- Delete Project Action (Phase 4 Modal Trigger) --}}
                                    <button type="button" class="dm-project-action-btn btn-action-delete" title="Delete Project Permanently" data-bs-toggle="modal" data-bs-target="#dmDeleteProjectModal" data-project-id="{{ $project->id }}" data-project-title="{{ $project->title }}" data-action-url="{{ route('admin.projects.destroy', $project->id) }}">
                                        <i class="fa-solid fa-trash-can text-danger"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-5">
                                <div class="py-4">
                                    <i class="fa-solid fa-folder-open text-muted mb-3" style="font-size: 2.5rem;"></i>
                                    <h5 class="fw-bold">No projects found</h5>
                                    <p class="text-muted mb-3">No project submissions matched your active search or filters.</p>
                                    <a href="{{ route('admin.projects.index') }}" class="btn btn-sm btn-outline-primary">
                                        Clear all filters
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- ==================================================================
             6. PAGINATION
             ================================================================== --}}
        @if($projects->hasPages())
            <div class="dm-project-pagination-wrapper">
                <div class="dm-project-pagination-info">
                    Showing <strong>{{ $projects->firstItem() }}</strong> to <strong>{{ $projects->lastItem() }}</strong> of <strong>{{ $projects->total() }}</strong> projects
                </div>
                <div class="dm-project-pagination-links">
                    {{ $projects->links('pagination::bootstrap-4') }}
                </div>
            </div>
        @endif
    </div>

</div>

{{-- ======================================================================
     7. REJECTION REASON MODAL
     ====================================================================== --}}
<div class="modal fade" id="dmRejectProjectModal" tabindex="-1" aria-labelledby="dmRejectProjectModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 18px;">
            <form action="" method="POST" id="dmRejectProjectForm">
                @csrf
                <input type="hidden" name="status" value="rejected">

                <div class="modal-header border-bottom-0 pb-0 pt-4 px-4">
                    <div>
                        <h5 class="modal-title fw-bold text-danger" id="dmRejectProjectModalLabel">
                            <i class="fa-solid fa-triangle-exclamation me-1.5"></i> Reject Project
                        </h5>
                        <p class="text-muted small mb-0">
                            Rejecting <strong id="dmRejectModalProjectTitle" class="text-dark"></strong>. Please provide a clear feedback reason for the developer.
                        </p>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body px-4 py-3">
                    <div class="mb-3">
                        <label for="dmRejectionReasonInput" class="form-label fw-semibold small">
                            Rejection Reason / Feedback <span class="text-danger">*</span>
                        </label>
                        <textarea
                            name="rejection_reason"
                            id="dmRejectionReasonInput"
                            class="form-control"
                            rows="4"
                            maxlength="500"
                            placeholder="Specify clearly what issues need to be resolved (e.g. Broken live demo link, missing setup documentation, copyright/licensing issue)..."
                            required></textarea>
                        <div class="d-flex justify-content-between mt-1.5">
                            <span class="small text-muted">Sent directly to developer notification center.</span>
                            <span class="small text-muted" id="dmRejectionCharCount">0 / 500</span>
                        </div>
                    </div>
                </div>

                <div class="modal-footer border-top-0 pt-0 pb-4 px-4 gap-2">
                    <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-danger rounded-pill px-4 fw-semibold" id="dmSubmitRejectBtn">
                        <i class="fa-solid fa-ban me-1.5"></i> Confirm Rejection
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- ======================================================================
     8. DELETE PROJECT CONFIRMATION MODAL (Phase 4)
     ====================================================================== --}}
<div class="modal fade" id="dmDeleteProjectModal" tabindex="-1" aria-labelledby="dmDeleteProjectModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 18px;">
            <form action="" method="POST" id="dmDeleteProjectForm" onsubmit="const btn = document.getElementById('dmSubmitDeleteBtn'); if(btn){ btn.disabled = true; btn.innerHTML = '<i class=\'fa-solid fa-spinner fa-spin me-1.5\'></i> Deleting...'; }">
                @csrf
                @method('DELETE')

                <div class="modal-header border-bottom-0 pb-0 pt-4 px-4">
                    <div>
                        <h5 class="modal-title fw-bold text-danger" id="dmDeleteProjectModalLabel">
                            <i class="fa-solid fa-triangle-exclamation me-1.5"></i> Permanent Project Deletion
                        </h5>
                        <p class="text-muted small mb-0">
                            You are about to permanently delete <strong id="dmDeleteModalProjectTitle" class="text-dark"></strong>.
                        </p>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body px-4 py-3">
                    <div class="alert alert-warning border-0 rounded-3 p-3 mb-0">
                        <div class="d-flex align-items-start gap-2">
                            <i class="fa-solid fa-circle-exclamation text-warning mt-1"></i>
                            <div class="small">
                                <strong class="d-block text-dark mb-1">Warning: This action cannot be undone!</strong>
                                <span class="text-secondary d-block mb-1">&bull; Associated gallery images and thumbnails will be permanently unlinked.</span>
                                <span class="text-secondary d-block mb-1">&bull; The source code ZIP archive will be purged from physical/cloud storage.</span>
                                <span class="text-secondary d-block">&bull; Automated code analysis and technology associations will be removed.</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="modal-footer border-top-0 pt-0 pb-4 px-4 gap-2">
                    <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-danger rounded-pill px-4 fw-semibold" id="dmSubmitDeleteBtn">
                        <i class="fa-solid fa-trash-can me-1.5"></i> Permanently Delete
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Reusable Action Confirmation Modal --}}
<div class="modal fade" id="dmAdminActionConfirmModal" tabindex="-1" aria-labelledby="dmAdminActionConfirmTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 18px;">
            <div class="modal-header border-bottom-0 pb-0 pt-4 px-4">
                <h5 class="modal-title fw-bold" id="dmAdminActionConfirmTitle">Confirm Action</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body px-4 py-3">
                <p class="text-secondary mb-0" id="dmAdminActionConfirmMessage"></p>
            </div>
            <div class="modal-footer border-top-0 pt-0 pb-4 px-4 gap-2">
                <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary rounded-pill px-4 fw-semibold" id="dmAdminActionConfirmBtn">Confirm</button>
            </div>
        </div>
    </div>
</div>
<script>
    let _dmPendingActionForm = null;
    function openAdminActionConfirmModal(event, formEl, title, message, btnText, btnClass) {
        event.preventDefault();
        _dmPendingActionForm = formEl;
        document.getElementById('dmAdminActionConfirmTitle').textContent = title;
        document.getElementById('dmAdminActionConfirmMessage').innerHTML = message;
        const confirmBtn = document.getElementById('dmAdminActionConfirmBtn');
        confirmBtn.textContent = btnText || 'Confirm';
        confirmBtn.className = 'btn rounded-pill px-4 fw-semibold ' + (btnClass || 'btn-primary');
        const modalEl = document.getElementById('dmAdminActionConfirmModal');
        bootstrap.Modal.getOrCreateInstance(modalEl).show();
        return false;
    }
    document.getElementById('dmAdminActionConfirmBtn')?.addEventListener('click', function () {
        if (_dmPendingActionForm) {
            const formToSubmit = _dmPendingActionForm;
            _dmPendingActionForm = null;
            formToSubmit.onsubmit = null;
            formToSubmit.submit();
        }
    });
</script>
@endsection
