@extends('admin.layouts.app')

@section('title', 'Categories | Admin Panel')

@push('styles')
{{-- Dedicated Admin Category Management Stylesheet --}}
<link rel="stylesheet" href="{{ asset('assets/css/adminCSS/admin-categories.css') }}">
@endpush

@push('scripts')
{{-- Dedicated Admin Category Management Script (Search, Filter, Dropdowns, Modal) --}}
<script src="{{ asset('assets/js/adminJS/admin-categories.js') }}"></script>
@endpush

@section('content')
<div class="dm-admin-categories-wrapper">

    {{-- ======================================================================
         1. BREADCRUMB
         ====================================================================== --}}
    <nav class="dm-admin-categories-breadcrumb" aria-label="Breadcrumb navigation">
        <a href="{{ \Illuminate\Support\Facades\Route::has('admin.dashboard') ? route('admin.dashboard') : url('/admin/dashboard') }}" title="Back to Admin Dashboard">
            <i class="fa-solid fa-house"></i>
            <span>Admin</span>
        </a>
        <span class="separator" aria-hidden="true">
            <i class="fa-solid fa-chevron-right"></i>
        </span>
        <span class="current" aria-current="page">Categories</span>
    </nav>

    {{-- ======================================================================
         2. PAGE HEADER
         ====================================================================== --}}
    <header class="dm-admin-categories-header">
        <div class="dm-admin-categories-header-text">
            <div class="dm-admin-categories-eyebrow">
                <span class="dm-admin-categories-eyebrow-dot"></span>
                <span>MARKETPLACE MANAGEMENT</span>
            </div>
            <h1 class="dm-admin-categories-title">Categories</h1>
            <p class="dm-admin-categories-subtitle">
                Organize and manage the categories used across the DevMarket Lite marketplace.
            </p>
        </div>

        <div class="dm-admin-categories-header-actions">
            {{-- Primary Action: Open Add Category Modal --}}
            <button type="button" class="dm-admin-categories-add-btn" id="dmAddCategoryBtn" data-action="open-add-category-modal">
                <i class="fa-solid fa-plus"></i>
                <span>Add Category</span>
            </button>
        </div>
    </header>



    {{-- ======================================================================
         4. CATEGORY OVERVIEW SUMMARY CARDS
         ====================================================================== --}}
    @php
    $categoriesList = $categories ?? collect();
    $isPaginated = $categoriesList instanceof \Illuminate\Pagination\AbstractPaginator;
    $totalCategoriesCount = isset($totalCategories)
        ? $totalCategories
        : ($isPaginated ? $categoriesList->total() : $categoriesList->count());

    // Dynamic status counts: prioritized from controller, fallback to Eloquent query
    $countApproved = isset($totalApproved)
        ? $totalApproved
        : (!$isPaginated ? $categoriesList->where('status', 'approved')->count() : \App\Models\Category::where('status', 'approved')->count());

    $countPending = isset($totalPending)
        ? $totalPending
        : (!$isPaginated ? $categoriesList->where('status', 'pending')->count() : \App\Models\Category::where('status', 'pending')->count());

    $countRejected = isset($totalRejected)
        ? $totalRejected
        : (!$isPaginated ? $categoriesList->where('status', 'rejected')->count() : \App\Models\Category::where('status', 'rejected')->count());
    @endphp

    <div class="dm-admin-categories-stats-grid">
        {{-- Card 1: Total Categories --}}
        <div class="dm-category-stat-card card-total" data-status-filter="all" title="Click to view all categories">
            <div class="dm-category-stat-watermark" aria-hidden="true">
                <i class="fa-solid fa-folder-tree"></i>
            </div>
            <div class="dm-category-stat-top">
                <span class="dm-category-stat-label">Total Categories</span>
                <div class="dm-category-stat-icon">
                    <i class="fa-solid fa-layer-group"></i>
                </div>
            </div>
            <div class="dm-category-stat-number">
                {{ number_format((int) $totalCategoriesCount) }}
            </div>
            <div class="dm-category-stat-meta">
                <i class="fa-solid fa-boxes-stacked"></i>
                <span>Marketplace taxonomies</span>
            </div>
        </div>

        {{-- Card 2: Approved --}}
        <div class="dm-category-stat-card card-approved" data-status-filter="approved" title="Click to filter approved categories">
            <div class="dm-category-stat-watermark" aria-hidden="true">
                <i class="fa-solid fa-circle-check"></i>
            </div>
            <div class="dm-category-stat-top">
                <span class="dm-category-stat-label">Approved</span>
                <div class="dm-category-stat-icon">
                    <i class="fa-solid fa-check"></i>
                </div>
            </div>
            <div class="dm-category-stat-number">
                {{ number_format((int) $countApproved) }}
            </div>
            <div class="dm-category-stat-meta text-success">
                <i class="fa-solid fa-globe"></i>
                <span>Live in marketplace</span>
            </div>
        </div>

        {{-- Card 3: Pending --}}
        <div class="dm-category-stat-card card-pending" data-status-filter="pending" title="Click to filter pending categories">
            <div class="dm-category-stat-watermark" aria-hidden="true">
                <i class="fa-solid fa-clock"></i>
            </div>
            <div class="dm-category-stat-top">
                <span class="dm-category-stat-label">Pending</span>
                <div class="dm-category-stat-icon">
                    <i class="fa-solid fa-hourglass-half"></i>
                </div>
            </div>
            <div class="dm-category-stat-number">
                {{ number_format((int) $countPending) }}
            </div>
            <div class="dm-category-stat-meta text-warning">
                <i class="fa-solid fa-bell"></i>
                <span>Awaiting admin review</span>
            </div>
        </div>

        {{-- Card 4: Rejected --}}
        <div class="dm-category-stat-card card-rejected" data-status-filter="rejected" title="Click to filter rejected categories">
            <div class="dm-category-stat-watermark" aria-hidden="true">
                <i class="fa-solid fa-ban"></i>
            </div>
            <div class="dm-category-stat-top">
                <span class="dm-category-stat-label">Rejected</span>
                <div class="dm-category-stat-icon">
                    <i class="fa-solid fa-xmark"></i>
                </div>
            </div>
            <div class="dm-category-stat-number">
                {{ number_format((int) $countRejected) }}
            </div>
            <div class="dm-category-stat-meta text-danger">
                <i class="fa-solid fa-shield-halved"></i>
                <span>Declined requests</span>
            </div>
        </div>
    </div>

    {{-- ======================================================================
         5. CATEGORY MANAGEMENT CONTAINER & TOOLBAR
         ====================================================================== --}}
    <div class="dm-category-management-card">

        {{-- Toolbar: Search, Status Filter, Sort --}}
        <div class="dm-category-management-toolbar">
            {{-- Search Box --}}
            <div class="dm-category-search-box">
                <i class="fa-solid fa-magnifying-glass dm-category-search-icon" aria-hidden="true"></i>
                <input
                    type="search"
                    id="dmCategorySearchInput"
                    class="dm-category-search-input"
                    placeholder="Search categories by name, slug, or description..."
                    aria-label="Search categories"
                    autocomplete="off">
                <button type="button" class="dm-category-search-clear" id="dmCategorySearchClear" title="Clear search">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>

            {{-- Filter & Sort Options --}}
            <div class="dm-category-filter-group">
                {{-- Status Filter --}}
                <select id="dmCategoryStatusFilter" class="dm-category-filter-select" aria-label="Filter by status">
                    <option value="all">All Status</option>
                    <option value="approved">Approved</option>
                    <option value="pending">Pending</option>
                    <option value="rejected">Rejected</option>
                    <option value="inactive">Inactive</option>
                </select>

                {{-- Hierarchy Type Filter --}}
                <select id="dmCategoryTypeFilter" class="dm-category-filter-select" aria-label="Filter by taxonomy level">
                    <option value="all">All Levels</option>
                    <option value="main">Main Categories Only</option>
                    <option value="subcategory">Subcategories Only</option>
                </select>

                {{-- Sort Filter --}}
                <select id="dmCategorySortSelect" class="dm-category-filter-select" aria-label="Sort categories">
                    <option value="default">Default Sort</option>
                    <option value="name-asc">Name (A &rarr; Z)</option>
                    <option value="name-desc">Name (Z &rarr; A)</option>
                    <option value="newest">Newest First</option>
                    <option value="oldest">Oldest First</option>
                </select>

                {{-- Row Counter Badge --}}
                <span class="dm-category-counter-badge" id="dmCategoryVisibleCount">
                    {{ count($categoriesList) }} {{ \Illuminate\Support\Str::plural('category', count($categoriesList)) }}
                </span>
            </div>
        </div>

        {{-- ==================================================================
             6. CATEGORY TABLE
             ================================================================== --}}
        <div class="dm-category-table-wrapper">
            <table class="dm-category-table" id="dmCategoryTable">
                <thead>
                    <tr>
                        <th scope="col" style="min-width: 260px;">Category</th>
                        <th scope="col" style="min-width: 140px;">Hierarchy Type</th>
                        <th scope="col" style="min-width: 240px;">Description</th>
                        <th scope="col" style="min-width: 140px;">Status</th>
                        <th scope="col" style="min-width: 140px;">Created</th>
                        <th scope="col" class="text-end" style="width: 80px;">Actions</th>
                    </tr>
                </thead>
                <tbody id="dmCategoryTableBody">
                    @forelse($categoriesList as $category)
                    @php
                    $status = strtolower($category->status ?? 'pending');
                    $createdTimestamp = $category->created_at ? $category->created_at->timestamp : 0;
                    $viewRoute = \Illuminate\Support\Facades\Route::has('categories.show')
                    ? route('categories.show', $category->slug)
                    : '#';
                    $editRoute = \Illuminate\Support\Facades\Route::has('admin.categories.edit')
                    ? route('admin.categories.edit', $category->id)
                    : '#';
                    $deleteRoute = \Illuminate\Support\Facades\Route::has('admin.categories.destroy')
                    ? route('admin.categories.destroy', $category->id)
                    : '#';
                    @endphp
                    <tr
                        data-category-row
                        data-id="{{ $category->id }}"
                        data-name="{{ $category->name }}"
                        data-slug="{{ $category->slug }}"
                        data-desc="{{ $category->description ?? '' }}"
                        data-status="{{ $status }}"
                        data-type="{{ $category->parent_id ? 'subcategory' : 'main' }}"
                        data-timestamp="{{ $createdTimestamp }}">
                        {{-- 1. Category Column: Image, Name, Slug --}}
                        <td data-col="category">
                            <div class="dm-category-info-cell">
                                <div class="dm-category-avatar">
                                    @if($category->image_url)
                                    <img src="{{ $category->image_url }}" alt="{{ $category->name }} image">
                                    @else
                                    <i class="fa-solid fa-folder-open"></i>
                                    @endif
                                </div>
                                <div class="dm-category-details">
                                    @if(\Illuminate\Support\Facades\Route::has('categories.show'))
                                    <a href="{{ $viewRoute }}" class="dm-category-name" target="_blank" title="View category in marketplace">
                                        {{ $category->name }}
                                    </a>
                                    @else
                                    <span class="dm-category-name">{{ $category->name }}</span>
                                    @endif
                                    <span class="dm-category-slug">{{ $category->slug }}</span>
                                </div>
                            </div>
                        </td>

                        {{-- 1.5 Hierarchy Column --}}
                        <td data-col="type">
                            @if($category->parent_id && $category->parent)
                                <span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle px-2 py-1 rounded-pill" title="Child of {{ $category->parent->name }}">
                                    <i class="fa-solid fa-turn-up fa-rotate-90 me-1"></i> Sub of {{ $category->parent->name }}
                                </span>
                            @else
                                <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-2 py-1 rounded-pill">
                                    <i class="fa-solid fa-crown me-1"></i> Main Domain
                                </span>
                            @endif
                        </td>

                        {{-- 2. Description Column --}}
                        <td data-col="description">
                            @if(!empty($category->description))
                            <div class="dm-category-desc-cell" title="{{ $category->description }}">
                                {{ $category->description }}
                            </div>
                            @else
                            <span class="dm-category-desc-empty">No description</span>
                            @endif
                        </td>

                        {{-- 3. Status Column --}}
                        <td data-col="status">
                            @if($status === 'approved')
                            <span class="dm-category-status-badge status-approved">
                                <span class="dm-status-dot"></span>
                                <span>Approved</span>
                            </span>
                            @elseif($status === 'pending')
                            <span class="dm-category-status-badge status-pending">
                                <span class="dm-status-dot"></span>
                                <span>Pending</span>
                            </span>
                            @elseif($status === 'rejected')
                            <span class="dm-category-status-badge status-rejected">
                                <span class="dm-status-dot"></span>
                                <span>Rejected</span>
                            </span>
                            @else
                            <span class="dm-category-status-badge status-inactive">
                                <span class="dm-status-dot"></span>
                                <span>Inactive</span>
                            </span>
                            @endif
                        </td>

                        {{-- 4. Created Date Column --}}
                        <td data-col="created">
                            <div class="dm-category-date-cell">
                                <i class="fa-regular fa-calendar me-1 text-muted"></i>
                                {{ $category->created_at ? $category->created_at->format('M d, Y') : '—' }}
                            </div>
                        </td>

                        {{-- 5. Actions Column (Compact Three-Dot Menu) --}}
                        <td data-col="actions" class="text-end">
                            <div class="dm-category-actions-wrap">
                                <button
                                    type="button"
                                    class="dm-category-actions-btn"
                                    aria-label="Actions for {{ $category->name }}"
                                    aria-haspopup="true">
                                    <i class="fa-solid fa-ellipsis-vertical"></i>
                                </button>

                                {{-- Floating Dropdown Menu --}}
                                <div class="dm-category-actions-dropdown" role="menu">
                                    {{-- View Option --}}
                                    @if(\Illuminate\Support\Facades\Route::has('categories.show'))
                                    <a href="{{ $viewRoute }}" class="dm-category-action-item" target="_blank" role="menuitem">
                                        <i class="fa-solid fa-arrow-up-right-from-square"></i>
                                        <span>View Public</span>
                                    </a>
                                    @endif

                                    {{-- Edit Option --}}
                                    <a href="{{ $editRoute }}" class="dm-category-action-item" role="menuitem">
                                        <i class="fa-solid fa-pen-to-square"></i>
                                        <span>Edit Details</span>
                                    </a>

                                    <div class="dm-category-actions-divider"></div>

                                    {{-- Change Status Option (Triggers Status Modal) --}}
                                    <button
                                        type="button"
                                        class="dm-category-action-item action-status"
                                        data-action="change-status"
                                        data-id="{{ $category->id }}"
                                        data-name="{{ $category->name }}"
                                        data-status="{{ $status }}"
                                        data-url="{{ route('admin.categories.update-status', $category->id) }}"
                                        role="menuitem">
                                        <i class="fa-solid fa-arrows-rotate"></i>
                                        <span>Change Status</span>
                                    </button>

                                    <div class="dm-category-actions-divider"></div>

                                    {{-- Delete Option (Triggers Confirmation Modal) --}}
                                    <button
                                        type="button"
                                        class="dm-category-action-item action-delete"
                                        data-action="delete-category"
                                        data-id="{{ $category->id }}"
                                        data-name="{{ $category->name }}"
                                        data-url="{{ $deleteRoute }}"
                                        role="menuitem">
                                        <i class="fa-solid fa-trash-can"></i>
                                        <span>Delete</span>
                                    </button>
                                </div>
                            </div>
                        </td>
                    </tr>
                    @empty
                    {{-- Empty State when no categories exist --}}
                    <tr>
                        <td colspan="5" class="p-0">
                            <div class="dm-category-empty-state">
                                <div class="dm-category-empty-icon-wrap">
                                    <i class="fa-solid fa-folder-plus"></i>
                                </div>
                                <h3 class="dm-category-empty-title">No categories yet</h3>
                                <p class="dm-category-empty-desc">
                                    Create your first marketplace category to start organizing software projects and developer solutions.
                                </p>
                                <button type="button" class="dm-admin-categories-add-btn" data-action="open-add-category-modal">
                                    <i class="fa-solid fa-plus"></i>
                                    <span>Add Category</span>
                                </button>
                            </div>
                        </td>
                    </tr>
                    @endforelse

                    {{-- Dynamic Row when Search/Filter returns 0 visible rows --}}
                    <tr id="dmCategoryNoResultsRow" style="display: none;">
                        <td colspan="5" class="p-0">
                            <div class="dm-category-empty-state py-5">
                                <div class="dm-category-empty-icon-wrap" style="width: 54px; height: 54px; font-size: 1.35rem;">
                                    <i class="fa-solid fa-magnifying-glass"></i>
                                </div>
                                <h4 class="dm-category-empty-title" style="font-size: 1.1rem;">No matching categories</h4>
                                <p class="dm-category-empty-desc mb-0" style="font-size: 0.85rem;">
                                    Try adjusting your search query or status filter to find what you're looking for.
                                </p>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        {{-- ==================================================================
             7. PAGINATION (Preserves Laravel Paginator if provided)
             ================================================================== --}}
        @if($isPaginated && $categoriesList->hasPages())
        <div class="dm-category-pagination-wrapper">
            <div class="dm-category-pagination-info">
                Showing <strong>{{ $categoriesList->firstItem() }}</strong> to <strong>{{ $categoriesList->lastItem() }}</strong> of <strong>{{ $categoriesList->total() }}</strong> categories
            </div>
            <div class="dm-category-pagination-links">
                {{ $categoriesList->links() }}
            </div>
        </div>
        @endif

    </div>

    {{-- ======================================================================
         8. DELETE CONFIRMATION MODAL
         ====================================================================== --}}
    <div class="dm-category-modal-backdrop" id="dmCategoryDeleteModal" role="dialog" aria-modal="true" aria-labelledby="dmDeleteModalTitle" style="display: none;">
        <div class="dm-category-modal-dialog">
            <button type="button" class="dm-category-modal-close-btn" id="dmDeleteCloseBtn" aria-label="Close modal">
                <i class="fa-solid fa-xmark"></i>
            </button>
            <div class="dm-category-modal-icon">
                <i class="fa-solid fa-triangle-exclamation"></i>
            </div>
            <h3 class="dm-category-modal-title" id="dmDeleteModalTitle">Delete Category?</h3>
            <p class="dm-category-modal-text">
                Are you sure you want to delete this category? This action cannot be undone and may affect associated marketplace projects.
            </p>

            <div>
                <span class="dm-category-modal-target-badge" id="dmDeleteTargetName">Category Name</span>
            </div>

            <form id="dmCategoryDeleteForm" method="POST" action="#">
                @csrf
                @method('DELETE')

                <div class="dm-category-modal-actions">
                    <button type="button" class="dm-category-modal-btn-cancel" id="dmDeleteCancelBtn">
                        Cancel
                    </button>
                    <button type="submit" class="dm-category-modal-btn-confirm" id="dmDeleteConfirmBtn">
                        Delete Category
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- ======================================================================
         8.1 CHANGE STATUS MODAL
         ====================================================================== --}}
    <div class="dm-category-modal-backdrop" id="dmCategoryStatusModal" role="dialog" aria-modal="true" aria-labelledby="dmStatusModalTitle" style="display: none;">
        <div class="dm-category-status-modal-dialog">
            {{-- Modal Header --}}
            <div class="dm-category-status-modal-header">
                <div class="dm-category-status-modal-icon">
                    <i class="fa-solid fa-arrows-rotate"></i>
                </div>
                <div>
                    <h3 class="dm-category-status-modal-title" id="dmStatusModalTitle">Change Category Status</h3>
                    <p class="dm-category-status-modal-subtitle">
                        Select a new lifecycle status for <strong id="dmStatusTargetName">this category</strong>.
                    </p>
                </div>
                <button type="button" class="dm-category-modal-close-btn" id="dmStatusCloseBtn" aria-label="Close modal">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>

            <form id="dmCategoryStatusForm" method="POST" action="#">
                @csrf

                <div class="dm-category-status-options-grid">
                    {{-- Option 1: Approved --}}
                    <label class="dm-status-radio-card" data-status-val="approved">
                        <input type="radio" name="status" value="approved" class="dm-status-radio-input">
                        <div class="dm-status-card-inner">
                            <div class="dm-status-card-left">
                                <span class="dm-status-badge-pill approved">
                                    <span class="dm-status-dot"></span> Approved
                                </span>
                                <span class="dm-status-card-desc">Visible to public, projects can be categorized here.</span>
                            </div>
                            <span class="dm-status-current-tag">Current</span>
                            <div class="dm-status-card-check">
                                <i class="fa-solid fa-circle-check"></i>
                            </div>
                        </div>
                    </label>

                    {{-- Option 2: Pending --}}
                    <label class="dm-status-radio-card" data-status-val="pending">
                        <input type="radio" name="status" value="pending" class="dm-status-radio-input">
                        <div class="dm-status-card-inner">
                            <div class="dm-status-card-left">
                                <span class="dm-status-badge-pill pending">
                                    <span class="dm-status-dot"></span> Pending
                                </span>
                                <span class="dm-status-card-desc">Under admin review, hidden from main browse list.</span>
                            </div>
                            <span class="dm-status-current-tag">Current</span>
                            <div class="dm-status-card-check">
                                <i class="fa-solid fa-circle-check"></i>
                            </div>
                        </div>
                    </label>

                    {{-- Option 3: Rejected --}}
                    <label class="dm-status-radio-card" data-status-val="rejected">
                        <input type="radio" name="status" value="rejected" class="dm-status-radio-input">
                        <div class="dm-status-card-inner">
                            <div class="dm-status-card-left">
                                <span class="dm-status-badge-pill rejected">
                                    <span class="dm-status-dot"></span> Rejected
                                </span>
                                <span class="dm-status-card-desc">Declined taxonomy request, inactive in marketplace.</span>
                            </div>
                            <span class="dm-status-current-tag">Current</span>
                            <div class="dm-status-card-check">
                                <i class="fa-solid fa-circle-check"></i>
                            </div>
                        </div>
                    </label>

                    {{-- Option 4: Inactive --}}
                    <label class="dm-status-radio-card" data-status-val="inactive">
                        <input type="radio" name="status" value="inactive" class="dm-status-radio-input">
                        <div class="dm-status-card-inner">
                            <div class="dm-status-card-left">
                                <span class="dm-status-badge-pill inactive">
                                    <span class="dm-status-dot"></span> Inactive
                                </span>
                                <span class="dm-status-card-desc">Archived or disabled category, preserved for records.</span>
                            </div>
                            <span class="dm-status-current-tag">Current</span>
                            <div class="dm-status-card-check">
                                <i class="fa-solid fa-circle-check"></i>
                            </div>
                        </div>
                    </label>
                </div>

                <div class="dm-category-status-modal-footer">
                    <button type="button" class="dm-category-btn-secondary" id="dmStatusCancelBtn">
                        Cancel
                    </button>
                    <button type="submit" class="dm-category-btn-primary" id="dmStatusSubmitBtn">
                        <i class="fa-solid fa-check"></i>
                        <span>Apply Status</span>
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- ======================================================================
         9. ADD CATEGORY MODAL (ENTERPRISE SAAS DESIGN)
         ====================================================================== --}}
    <div class="dm-category-modal-backdrop {{ $errors->any() ? 'show' : '' }}"
        id="dmCategoryAddModal"
        role="dialog"
        aria-modal="true"
        aria-labelledby="dmAddCategoryModalTitle"
        tabindex="-1" style="{{ $errors->any() ? 'display: flex;' : 'display: none;' }}">
        <div class="dm-category-form-modal-dialog" role="document">
            {{-- Modal Header --}}
            <div class="dm-category-modal-header">
                <div class="dm-category-modal-header-icon">
                    <i class="fa-solid fa-folder-plus"></i>
                </div>
                <div class="dm-category-modal-header-text">
                    <h2 class="dm-category-form-modal-title" id="dmAddCategoryModalTitle">Add New Category</h2>
                    <p class="dm-category-form-modal-subtitle">
                        Create a taxonomy for developers to list and organize digital products.
                    </p>
                </div>
                <button type="button" class="dm-category-modal-close-btn" id="dmAddCategoryModalCloseBtn" aria-label="Close modal">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>

            {{-- Form Body --}}
            <form id="dmAddCategoryForm" action="{{ route('admin.categories.store') }}" method="POST" enctype="multipart/form-data" novalidate>
                @csrf

                <div class="dm-category-modal-body">
                    {{-- General error summary alert if multiple errors --}}
                    @if($errors->any())
                    <div class="dm-category-form-alert" role="alert">
                        <i class="fa-solid fa-circle-exclamation me-2"></i>
                        <span>Please correct the errors indicated below.</span>
                    </div>
                    @endif

                    {{-- Row 0: Hierarchy / Parent Category --}}
                    <div class="dm-category-form-group">
                        <label for="dmCategoryParentSelect" class="dm-category-form-label">
                            <span>Parent Category (Domain)</span>
                            <span class="dm-optional-tag">(Leave empty for Main Domain)</span>
                        </label>
                        <div class="dm-category-input-wrap">
                            <i class="fa-solid fa-diagram-project dm-category-input-icon" aria-hidden="true"></i>
                            <select 
                                name="parent_id" 
                                id="dmCategoryParentSelect" 
                                class="dm-category-form-input {{ $errors->has('parent_id') ? 'is-invalid' : '' }}"
                            >
                                <option value="">-- None (Top-Level Main Category) --</option>
                                @if(isset($mainCategories))
                                    @foreach($mainCategories as $mainCat)
                                        <option value="{{ $mainCat->id }}" {{ old('parent_id') == $mainCat->id ? 'selected' : '' }}>
                                            Subcategory under: {{ $mainCat->name }}
                                        </option>
                                    @endforeach
                                @endif
                            </select>
                        </div>
                        <span class="dm-category-form-hint">
                            Select a parent to establish a subcategory hierarchy. Keep empty to create a primary domain category.
                        </span>
                        @error('parent_id')
                        <div class="dm-category-form-error" role="alert">
                            <i class="fa-solid fa-circle-exclamation"></i>
                            <span>{{ $message }}</span>
                        </div>
                        @enderror
                    </div>

                    {{-- Row 1: Category Name --}}
                    <div class="dm-category-form-group">
                        <label for="dmCategoryNameInput" class="dm-category-form-label">
                            <span>Category Name</span>
                            <span class="dm-required-indicator" aria-hidden="true">*</span>
                        </label>
                        <div class="dm-category-input-wrap">
                            <i class="fa-solid fa-tag dm-category-input-icon" aria-hidden="true"></i>
                            <input
                                type="text"
                                name="name"
                                id="dmCategoryNameInput"
                                class="dm-category-form-input {{ $errors->has('name') ? 'is-invalid' : '' }}"
                                placeholder="e.g. Full-Stack Web Templates"
                                value="{{ old('name') }}"
                                required
                                maxlength="100"
                                autocomplete="off">
                        </div>
                        @error('name')
                        <div class="dm-category-form-error" role="alert">
                            <i class="fa-solid fa-circle-exclamation"></i>
                            <span>{{ $message }}</span>
                        </div>
                        @enderror
                    </div>

                    {{-- Row 2: Slug Preview & Edit --}}
                    <div class="dm-category-form-group">
                        <div class="dm-category-label-with-hint">
                            <label for="dmCategorySlugInput" class="dm-category-form-label mb-0">
                                <span>URL Slug</span>
                                <span class="dm-category-badge-auto">Auto-generated</span>
                            </label>
                            <button type="button" class="dm-category-slug-toggle-btn" id="dmCategorySlugToggleBtn">
                                <i class="fa-solid fa-pencil"></i>
                                <span>Edit Slug</span>
                            </button>
                        </div>
                        <div class="dm-category-input-wrap dm-category-slug-wrap">
                            <span class="dm-category-slug-prefix">/categories/</span>
                            <input
                                type="text"
                                id="dmCategorySlugInput"
                                class="dm-category-form-input dm-category-slug-input"
                                placeholder="full-stack-web-templates"
                                readonly
                                tabindex="-1"
                                aria-label="URL slug preview">
                        </div>
                        <span class="dm-category-form-hint">
                            Generated automatically from the category name. Used in public marketplace URLs.
                        </span>
                    </div>

                    {{-- Row 3: Category Image Upload --}}
                    <div class="dm-category-form-group">
                        <div class="dm-category-label-with-hint">
                            <label for="dmCategoryImageInput" class="dm-category-form-label mb-0">
                                <span>Category Image</span>
                                <span class="dm-optional-tag">(Optional)</span>
                            </label>
                            <span class="dm-category-form-hint mb-0">PNG, JPG, WebP or SVG up to 2MB</span>
                        </div>

                        <div class="dm-category-image-dropzone" id="dmCategoryImageDropzone">
                            <input
                                type="file"
                                name="image"
                                id="dmCategoryImageInput"
                                class="dm-category-file-input-hidden {{ $errors->has('image') ? 'is-invalid' : '' }}"
                                accept="image/png,image/jpeg,image/jpg,image/webp,image/svg+xml">
                            
                            <div class="dm-category-image-dropzone-content">
                                <div class="dm-category-image-preview-box" id="dmCategoryImagePreviewBox">
                                    <i class="fa-solid fa-cloud-arrow-up" id="dmCategoryImagePlaceholderIcon"></i>
                                    <img src="" alt="Category preview" id="dmCategoryImagePreviewImg" style="display: none;">
                                </div>
                                <div class="dm-category-image-dropzone-text">
                                    <div class="dm-category-image-prompt">
                                        <span class="dm-highlight">Click to upload</span> or drag and drop
                                    </div>
                                    <div class="dm-category-image-hint" id="dmCategoryImageFileName">
                                        Recommended square aspect ratio (e.g. 128x128px or 256x256px)
                                    </div>
                                </div>
                            </div>
                        </div>

                        <button type="button" class="dm-category-remove-image-btn" id="dmCategoryRemoveImageBtn" style="display: none;">
                            <i class="fa-solid fa-trash-can"></i>
                            <span>Remove selected image</span>
                        </button>

                        @error('image')
                        <div class="dm-category-form-error" role="alert">
                            <i class="fa-solid fa-circle-exclamation"></i>
                            <span>{{ $message }}</span>
                        </div>
                        @enderror
                    </div>

                    {{-- Row 4: Description --}}
                    <div class="dm-category-form-group mb-1">
                        <div class="dm-category-label-with-hint">
                            <label for="dmCategoryDescInput" class="dm-category-form-label mb-0">
                                <span>Description</span>
                                <span class="dm-optional-tag">(Optional)</span>
                            </label>
                            <span class="dm-category-char-counter" id="dmCategoryDescCounter">
                                <span id="dmCategoryDescCount">0</span>/500
                            </span>
                        </div>
                        <textarea
                            name="description"
                            id="dmCategoryDescInput"
                            class="dm-category-form-textarea {{ $errors->has('description') ? 'is-invalid' : '' }}"
                            rows="3"
                            maxlength="500"
                            placeholder="Briefly describe what kind of software or templates belong in this category...">{{ old('description') }}</textarea>
                        @error('description')
                        <div class="dm-category-form-error" role="alert">
                            <i class="fa-solid fa-circle-exclamation"></i>
                            <span>{{ $message }}</span>
                        </div>
                        @enderror
                    </div>
                </div>

                {{-- Modal Footer --}}
                <div class="dm-category-modal-footer">
                    <button type="button" class="dm-category-btn-secondary" id="dmAddCategoryModalCancelBtn">
                        Cancel
                    </button>
                    <button type="submit" class="dm-category-btn-primary" id="dmAddCategorySubmitBtn">
                        <i class="fa-solid fa-check"></i>
                        <span>Save Category</span>
                    </button>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection