@extends('admin.layouts.app')

@section('title', 'Technologies | Admin Control Center')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/adminCSS/admin-technologies.css') }}">
@endpush

@push('scripts')
    <script src="{{ asset('assets/js/adminJS/admin-technologies.js') }}"></script>
@endpush

@section('content')
<div class="dm-admin-technologies-wrapper">

    {{-- ======================================================================
         1. BREADCRUMB
         ====================================================================== --}}
    <nav class="dm-admin-technologies-breadcrumb" aria-label="Breadcrumb navigation">
        <a href="{{ route('admin.dashboard') }}" title="Back to Admin Dashboard">
            <i class="fa-solid fa-house"></i>
            <span>Admin</span>
        </a>
        <span class="separator" aria-hidden="true">
            <i class="fa-solid fa-chevron-right"></i>
        </span>
        <span class="current" aria-current="page">Technologies</span>
    </nav>

    {{-- ======================================================================
         2. PAGE HEADER
         ====================================================================== --}}
    <header class="dm-admin-technologies-header">
        <div class="dm-admin-technologies-header-text">
            <div class="dm-admin-technologies-eyebrow">
                <span class="dm-admin-technologies-eyebrow-dot"></span>
                <span>MARKETPLACE CATALOG</span>
            </div>
            <h1 class="dm-admin-technologies-title">Technology Management</h1>
            <p class="dm-admin-technologies-subtitle">
                Manage the standardized catalog of programming languages, frameworks, databases, and development tools.
            </p>
        </div>

        <div class="dm-admin-technologies-header-actions">
            <button type="button" class="dm-admin-technologies-add-btn" id="dmAddTechBtn">
                <i class="fa-solid fa-plus"></i>
                <span>Add Technology</span>
            </button>
        </div>
    </header>

    {{-- ======================================================================
         3. STATISTICS SUMMARY CARDS (DB-Driven)
         ====================================================================== --}}
    <div class="dm-admin-technologies-stats-grid">
        {{-- Card 1: Total Technologies --}}
        <a href="{{ route('admin.technologies.index') }}" class="dm-tech-stat-card card-total" title="View all technologies">
            <div class="dm-tech-stat-watermark" aria-hidden="true">
                <i class="fa-solid fa-microchip"></i>
            </div>
            <div class="dm-tech-stat-top">
                <span class="dm-tech-stat-label">Total Technologies</span>
                <div class="dm-tech-stat-icon">
                    <i class="fa-solid fa-layer-group"></i>
                </div>
            </div>
            <div class="dm-tech-stat-number">{{ number_format($totalTechnologies) }}</div>
            <div class="dm-tech-stat-meta">
                <i class="fa-solid fa-code"></i>
                <span>Standardized catalog</span>
            </div>
        </a>

        {{-- Card 2: Active Technologies --}}
        <a href="{{ route('admin.technologies.index', ['status' => 'active']) }}" class="dm-tech-stat-card card-active" title="Filter active technologies">
            <div class="dm-tech-stat-watermark" aria-hidden="true">
                <i class="fa-solid fa-circle-check"></i>
            </div>
            <div class="dm-tech-stat-top">
                <span class="dm-tech-stat-label">Active & Selectable</span>
                <div class="dm-tech-stat-icon">
                    <i class="fa-solid fa-check"></i>
                </div>
            </div>
            <div class="dm-tech-stat-number">{{ number_format($totalActive) }}</div>
            <div class="dm-tech-stat-meta text-success">
                <i class="fa-solid fa-circle-dot"></i>
                <span>Available to developers</span>
            </div>
        </a>

        {{-- Card 3: Inactive Technologies --}}
        <a href="{{ route('admin.technologies.index', ['status' => 'inactive']) }}" class="dm-tech-stat-card card-inactive" title="Filter inactive technologies">
            <div class="dm-tech-stat-watermark" aria-hidden="true">
                <i class="fa-solid fa-ban"></i>
            </div>
            <div class="dm-tech-stat-top">
                <span class="dm-tech-stat-label">Inactive</span>
                <div class="dm-tech-stat-icon">
                    <i class="fa-solid fa-power-off"></i>
                </div>
            </div>
            <div class="dm-tech-stat-number">{{ number_format($totalInactive) }}</div>
            <div class="dm-tech-stat-meta text-danger">
                <i class="fa-solid fa-lock"></i>
                <span>Hidden from uploads</span>
            </div>
        </a>

        {{-- Card 4: Used in Projects --}}
        <div class="dm-tech-stat-card card-used">
            <div class="dm-tech-stat-watermark" aria-hidden="true">
                <i class="fa-solid fa-cubes"></i>
            </div>
            <div class="dm-tech-stat-top">
                <span class="dm-tech-stat-label">Used In Projects</span>
                <div class="dm-tech-stat-icon">
                    <i class="fa-solid fa-diagram-project"></i>
                </div>
            </div>
            <div class="dm-tech-stat-number">{{ number_format($totalUsedInProjects) }}</div>
            <div class="dm-tech-stat-meta text-primary">
                <i class="fa-solid fa-chart-simple"></i>
                <span>Active integrations</span>
            </div>
        </div>
    </div>

    {{-- ======================================================================
         4. TOOLBAR, SEARCH & FILTERS
         ====================================================================== --}}
    <div class="dm-tech-management-card">
        <div class="dm-tech-management-toolbar">
            <form action="{{ route('admin.technologies.index') }}" method="GET" class="dm-tech-filter-form">
                {{-- Search Box --}}
                <div class="dm-tech-search-box">
                    <i class="fa-solid fa-magnifying-glass dm-tech-search-icon" aria-hidden="true"></i>
                    <input
                        type="search"
                        name="search"
                        id="dmTechSearchInput"
                        class="dm-tech-search-input"
                        placeholder="Search by name, slug, or category..."
                        value="{{ request('search') }}"
                        autocomplete="off">
                    <button type="button" class="dm-tech-search-clear" id="dmTechSearchClear" title="Clear search">
                        <i class="fa-solid fa-xmark"></i>
                    </button>
                </div>

                {{-- Filter Group --}}
                <div class="dm-tech-filter-group">
                    {{-- Status Filter --}}
                    <select name="status" class="dm-tech-filter-select" aria-label="Filter by status">
                        <option value="">All Statuses</option>
                        <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Active</option>
                        <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Inactive</option>
                    </select>

                    {{-- Category / Domain Filter --}}
                    @if($availableCategories->count() > 0)
                        <select name="category" class="dm-tech-filter-select" aria-label="Filter by category">
                            <option value="">All Categories</option>
                            @foreach($availableCategories as $cat)
                                <option value="{{ $cat }}" {{ request('category') === $cat ? 'selected' : '' }}>{{ $cat }}</option>
                            @endforeach
                        </select>
                    @endif

                    {{-- Sort Dropdown --}}
                    <select name="sort" class="dm-tech-filter-select" aria-label="Sort technologies">
                        <option value="name_asc" {{ request('sort') === 'name_asc' ? 'selected' : '' }}>Name (A &rarr; Z)</option>
                        <option value="name_desc" {{ request('sort') === 'name_desc' ? 'selected' : '' }}>Name (Z &rarr; A)</option>
                        <option value="projects_desc" {{ request('sort') === 'projects_desc' ? 'selected' : '' }}>Most Projects</option>
                        <option value="newest" {{ request('sort') === 'newest' ? 'selected' : '' }}>Newest</option>
                    </select>

                    {{-- Submit Filter --}}
                    <button type="submit" class="dm-tech-filter-btn" title="Apply filters">
                        <i class="fa-solid fa-filter"></i>
                        <span>Filter</span>
                    </button>

                    {{-- Reset --}}
                    @if(request()->hasAny(['search', 'status', 'category', 'sort']))
                        <a href="{{ route('admin.technologies.index') }}" class="dm-tech-reset-btn" title="Reset all filters">
                            <i class="fa-solid fa-rotate-left"></i>
                            <span>Reset</span>
                        </a>
                    @endif

                    <span class="badge bg-light text-dark border px-3 py-2">
                        Showing {{ $technologies->count() }} of {{ $technologies->total() }}
                    </span>
                </div>
            </form>
        </div>

        {{-- ==================================================================
             5. TECHNOLOGIES TABLE
             ================================================================== --}}
        <div class="dm-tech-table-wrapper">
            <table class="dm-tech-table" id="dmTechTable">
                <thead>
                    <tr>
                        <th scope="col" style="min-width: 240px;">Technology</th>
                        <th scope="col" style="min-width: 140px;">Category</th>
                        <th scope="col" style="min-width: 240px;">Description</th>
                        <th scope="col" style="min-width: 130px;">Projects</th>
                        <th scope="col" style="min-width: 120px;">Status</th>
                        <th scope="col" class="text-end" style="min-width: 140px;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($technologies as $tech)
                        <tr id="techRow_{{ $tech->id }}">
                            {{-- Technology (Icon + Name + Slug) --}}
                            <td>
                                <div class="dm-tech-cell">
                                    <div class="dm-tech-icon-box">
                                        <i class="{{ $tech->icon ?: 'fa-solid fa-code' }}"></i>
                                    </div>
                                    <div>
                                        <div class="dm-tech-name">{{ $tech->name }}</div>
                                        <div class="dm-tech-slug">slug: {{ $tech->slug }}</div>
                                    </div>
                                </div>
                            </td>

                            {{-- Category Group --}}
                            <td>
                                @if($tech->category)
                                    <span class="dm-tech-badge-category">{{ $tech->category }}</span>
                                @else
                                    <span class="text-muted">—</span>
                                @endif
                            </td>

                            {{-- Description --}}
                            <td>
                                <div class="text-truncate text-muted" style="max-width: 280px;" title="{{ $tech->description }}">
                                    {{ $tech->description ?: 'No description provided.' }}
                                </div>
                            </td>

                            {{-- Associated Projects Count --}}
                            <td>
                                <span class="dm-tech-project-count" title="{{ $tech->approved_projects_count }} approved / {{ $tech->projects_count }} total">
                                    <i class="fa-solid fa-boxes-stacked"></i>
                                    <span>{{ $tech->projects_count }}</span>
                                </span>
                            </td>

                            {{-- Status Pill --}}
                            <td class="dm-tech-status-container">
                                @if($tech->status === 'active')
                                    <span class="dm-tech-status-pill dm-tech-status-active">
                                        <span class="dm-tech-status-dot"></span>
                                        <span>Active</span>
                                    </span>
                                @else
                                    <span class="dm-tech-status-pill dm-tech-status-inactive">
                                        <span class="dm-tech-status-dot"></span>
                                        <span>Inactive</span>
                                    </span>
                                @endif
                            </td>

                            {{-- Actions --}}
                            <td class="text-end">
                                <div class="dm-tech-actions">
                                    {{-- Edit button --}}
                                    <button
                                        type="button"
                                        class="dm-tech-action-btn btn-edit"
                                        data-action="edit-tech"
                                        data-id="{{ $tech->id }}"
                                        data-name="{{ $tech->name }}"
                                        data-category="{{ $tech->category }}"
                                        data-icon="{{ $tech->icon }}"
                                        data-description="{{ $tech->description }}"
                                        data-status="{{ $tech->status }}"
                                        title="Edit technology">
                                        <i class="fa-solid fa-pen"></i>
                                    </button>

                                    {{-- Fast Toggle Status --}}
                                    <button
                                        type="button"
                                        class="dm-tech-action-btn btn-status-toggle"
                                        data-action="toggle-tech-status"
                                        data-id="{{ $tech->id }}"
                                        data-name="{{ $tech->name }}"
                                        data-current-status="{{ $tech->status }}"
                                        title="{{ $tech->status === 'active' ? 'Deactivate' : 'Activate' }}">
                                        <i class="fa-solid {{ $tech->status === 'active' ? 'fa-toggle-on text-success' : 'fa-toggle-off text-muted' }}"></i>
                                    </button>

                                    {{-- Delete Form (Protected) --}}
                                    <form action="{{ route('admin.technologies.destroy', $tech->id) }}" method="POST" class="d-inline dm-tech-delete-form" data-name="{{ $tech->name }}" data-projects-count="{{ $tech->projects_count }}">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="dm-tech-action-btn btn-delete" title="Delete technology">
                                            <i class="fa-solid fa-trash-can"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-5">
                                <div class="py-4">
                                    <i class="fa-solid fa-microchip text-muted mb-3" style="font-size: 2.5rem;"></i>
                                    <h5 class="fw-bold">No technologies found</h5>
                                    <p class="text-muted mb-3">No technology records matched your criteria.</p>
                                    <a href="{{ route('admin.technologies.index') }}" class="btn btn-sm btn-outline-primary">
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
        @if($technologies->hasPages())
            <div class="dm-tech-pagination-wrapper">
                <div class="dm-tech-pagination-info">
                    Showing <strong>{{ $technologies->firstItem() }}</strong> to <strong>{{ $technologies->lastItem() }}</strong> of <strong>{{ $technologies->total() }}</strong> technologies
                </div>
                <div class="dm-tech-pagination-links">
                    {{ $technologies->links('pagination::bootstrap-4') }}
                </div>
            </div>
        @endif
    </div>

</div>

{{-- ======================================================================
     7. ADD TECHNOLOGY MODAL
     ====================================================================== --}}
<div class="modal fade" id="dmAddTechModal" tabindex="-1" aria-labelledby="dmAddTechModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 18px;">
            <form action="{{ route('admin.technologies.store') }}" method="POST">
                @csrf
                <div class="modal-header border-bottom-0 pb-0 pt-4 px-4">
                    <div>
                        <h5 class="modal-title fw-bold" id="dmAddTechModalLabel">Add New Technology</h5>
                        <p class="text-muted small mb-0">Register a new technology to the global marketplace catalog.</p>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body px-4 py-3">
                    <div class="mb-3">
                        <label for="dmTechNameInput" class="form-label fw-semibold small">Technology Name <span class="text-danger">*</span></label>
                        <input type="text" name="name" id="dmTechNameInput" class="form-control" placeholder="e.g. Next.js, Django, Redis" required maxlength="100">
                    </div>

                    <div class="row g-2 mb-3">
                        <div class="col-md-6">
                            <label for="dmTechCategoryInput" class="form-label fw-semibold small">Category / Domain</label>
                            <input type="text" name="category" id="dmTechCategoryInput" class="form-control" placeholder="e.g. Frontend, Backend, Database" maxlength="50">
                        </div>
                        <div class="col-md-6">
                            <label for="dmTechStatusInput" class="form-label fw-semibold small">Status <span class="text-danger">*</span></label>
                            <select name="status" id="dmTechStatusInput" class="form-select" required>
                                <option value="active" selected>Active (Selectable)</option>
                                <option value="inactive">Inactive</option>
                            </select>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="dmTechIconInput" class="form-label fw-semibold small">FontAwesome Icon Class</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light dm-tech-modal-icon-preview">
                                <i class="fa-solid fa-code"></i>
                            </span>
                            <input type="text" name="icon" id="dmTechIconInput" class="form-control" placeholder="fa-brands fa-react" value="fa-solid fa-code" maxlength="100">
                        </div>
                        <div class="mt-2 d-flex flex-wrap gap-1">
                            <span class="badge bg-light text-secondary border dm-icon-preset-pill cursor-pointer" data-icon="fa-brands fa-php" style="cursor: pointer;">PHP</span>
                            <span class="badge bg-light text-secondary border dm-icon-preset-pill cursor-pointer" data-icon="fa-brands fa-laravel" style="cursor: pointer;">Laravel</span>
                            <span class="badge bg-light text-secondary border dm-icon-preset-pill cursor-pointer" data-icon="fa-brands fa-react" style="cursor: pointer;">React</span>
                            <span class="badge bg-light text-secondary border dm-icon-preset-pill cursor-pointer" data-icon="fa-brands fa-vuejs" style="cursor: pointer;">Vue</span>
                            <span class="badge bg-light text-secondary border dm-icon-preset-pill cursor-pointer" data-icon="fa-brands fa-node-js" style="cursor: pointer;">Node</span>
                            <span class="badge bg-light text-secondary border dm-icon-preset-pill cursor-pointer" data-icon="fa-brands fa-python" style="cursor: pointer;">Python</span>
                            <span class="badge bg-light text-secondary border dm-icon-preset-pill cursor-pointer" data-icon="fa-solid fa-database" style="cursor: pointer;">Database</span>
                        </div>
                    </div>

                    <div class="mb-2">
                        <label for="dmTechDescInput" class="form-label fw-semibold small">Description</label>
                        <textarea name="description" id="dmTechDescInput" class="form-control" rows="2" placeholder="Brief technical summary or documentation link..." maxlength="500"></textarea>
                    </div>
                </div>

                <div class="modal-footer border-top-0 pt-0 pb-4 px-4">
                    <button type="button" class="btn btn-light px-3" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary px-4 fw-semibold" style="border-radius: 10px;">
                        <i class="fa-solid fa-plus me-1"></i> Add Technology
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- ======================================================================
     8. EDIT TECHNOLOGY MODAL
     ====================================================================== --}}
<div class="modal fade" id="dmEditTechModal" tabindex="-1" aria-labelledby="dmEditTechModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 18px;">
            <form id="dmEditTechForm" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-header border-bottom-0 pb-0 pt-4 px-4">
                    <div>
                        <h5 class="modal-title fw-bold" id="dmEditTechModalLabel">Edit Technology</h5>
                        <p class="text-muted small mb-0">Update technical taxonomy and catalog attributes.</p>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body px-4 py-3">
                    <div class="mb-3">
                        <label for="dmEditTechName" class="form-label fw-semibold small">Technology Name <span class="text-danger">*</span></label>
                        <input type="text" name="name" id="dmEditTechName" class="form-control" required maxlength="100">
                    </div>

                    <div class="row g-2 mb-3">
                        <div class="col-md-6">
                            <label for="dmEditTechCategory" class="form-label fw-semibold small">Category / Domain</label>
                            <input type="text" name="category" id="dmEditTechCategory" class="form-control" maxlength="50">
                        </div>
                        <div class="col-md-6">
                            <label for="dmEditTechStatus" class="form-label fw-semibold small">Status <span class="text-danger">*</span></label>
                            <select name="status" id="dmEditTechStatus" class="form-select" required>
                                <option value="active">Active (Selectable)</option>
                                <option value="inactive">Inactive</option>
                            </select>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="dmEditTechIcon" class="form-label fw-semibold small">FontAwesome Icon Class</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light dm-tech-modal-icon-preview">
                                <i class="fa-solid fa-code"></i>
                            </span>
                            <input type="text" name="icon" id="dmEditTechIcon" class="form-control" maxlength="100">
                        </div>
                        <div class="mt-2 d-flex flex-wrap gap-1">
                            <span class="badge bg-light text-secondary border dm-icon-preset-pill cursor-pointer" data-icon="fa-brands fa-php" style="cursor: pointer;">PHP</span>
                            <span class="badge bg-light text-secondary border dm-icon-preset-pill cursor-pointer" data-icon="fa-brands fa-laravel" style="cursor: pointer;">Laravel</span>
                            <span class="badge bg-light text-secondary border dm-icon-preset-pill cursor-pointer" data-icon="fa-brands fa-react" style="cursor: pointer;">React</span>
                            <span class="badge bg-light text-secondary border dm-icon-preset-pill cursor-pointer" data-icon="fa-brands fa-vuejs" style="cursor: pointer;">Vue</span>
                            <span class="badge bg-light text-secondary border dm-icon-preset-pill cursor-pointer" data-icon="fa-brands fa-node-js" style="cursor: pointer;">Node</span>
                            <span class="badge bg-light text-secondary border dm-icon-preset-pill cursor-pointer" data-icon="fa-brands fa-python" style="cursor: pointer;">Python</span>
                            <span class="badge bg-light text-secondary border dm-icon-preset-pill cursor-pointer" data-icon="fa-solid fa-database" style="cursor: pointer;">Database</span>
                        </div>
                    </div>

                    <div class="mb-2">
                        <label for="dmEditTechDesc" class="form-label fw-semibold small">Description</label>
                        <textarea name="description" id="dmEditTechDesc" class="form-control" rows="2" maxlength="500"></textarea>
                    </div>
                </div>

                <div class="modal-footer border-top-0 pt-0 pb-4 px-4">
                    <button type="button" class="btn btn-light px-3" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary px-4 fw-semibold" style="border-radius: 10px;">
                        <i class="fa-solid fa-check me-1"></i> Save Changes
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
