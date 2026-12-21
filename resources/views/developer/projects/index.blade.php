@extends('layouts.app')

@section('title', 'My Projects — Developer Management | DevMarket Lite')
@section('body_class', 'dm-page-developer-projects')

@push('styles')
{{-- Bootstrap Icons CDN --}}
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
{{-- Dedicated Developer Projects Stylesheet --}}
<link rel="stylesheet" href="{{ asset('assets/css/developer-projects.css') }}">
@endpush

@push('scripts')
{{-- Dedicated Developer Projects Interactive Script --}}
<script src="{{ asset('assets/js/developer-projects.js') }}"></script>
@endpush

@section('content')
@php
    // Detect currently authenticated developer
    $currentDev = auth()->guard('test')->user() ?? auth()->user();

    // Support both paginated ($projects) and collection ($myProjects / $projects)
    $projectsList = $projects ?? ($myProjects ?? collect());
    $isPaginated = $projectsList instanceof \Illuminate\Pagination\LengthAwarePaginator || $projectsList instanceof \Illuminate\Pagination\Paginator;

    // Filter params
    $currentSearch = request('q', request('search', ''));
    $currentStatus = request('status', 'all');
    $currentCategory = request('category', 'all');

    // Counts computation (dynamic across all developer projects or provided variables)
    $allCount = isset($totalProjectsCount) ? $totalProjectsCount : ($projectsList->count());
    $approvedCount = isset($approvedProjectsCount) ? $approvedProjectsCount : ($projectsList->where('status', 'approved')->count());
    $pendingCount = isset($pendingProjectsCount) ? $pendingProjectsCount : ($projectsList->where('status', 'pending')->count());
    $rejectedCount = isset($rejectedProjectsCount) ? $rejectedProjectsCount : ($projectsList->where('status', 'rejected')->count());

    // Currency symbol mapping
    $currencySymbols = [
        'INR' => '₹',
        'USD' => '$',
        'EUR' => '€',
        'GBP' => '£',
        'AUD' => 'A$',
        'CAD' => 'CA$'
    ];
@endphp

<div class="dm-dev-projects-page">

    {{-- Subtle Ambient Mesh Glows & Coordinate Grid Overlay --}}
    <div class="dm-dev-mesh" aria-hidden="true">
        <div class="dm-dev-glow-orb glow-indigo"></div>
        <div class="dm-dev-glow-orb glow-purple"></div>
        <div class="dm-dev-glow-orb glow-cyan"></div>
        <div class="dm-dev-grid-overlay"></div>
    </div>

    {{-- ======================================================================
         1. BREADCRUMB NAVIGATION
         ====================================================================== --}}
    <div class="dm-dev-breadcrumb-wrap">
        <div class="container-xl">
            <nav aria-label="Breadcrumb navigation">
                <ol class="dm-dev-breadcrumb m-0 p-0 list-unstyled">
                    <li class="dm-dev-breadcrumb-item">
                        <a href="{{ \Illuminate\Support\Facades\Route::has('home.index') ? route('home.index') : url('/') }}" class="dm-dev-breadcrumb-link">
                            <i class="bi bi-house-door"></i>
                            <span>Home</span>
                        </a>
                    </li>
                    <li class="dm-dev-breadcrumb-separator" aria-hidden="true">
                        <i class="bi bi-chevron-right"></i>
                    </li>
                    <li class="dm-dev-breadcrumb-item">
                        <a href="{{ \Illuminate\Support\Facades\Route::has('developer.dashboard') ? route('developer.dashboard') : url('/developer/dashboard') }}" class="dm-dev-breadcrumb-link">
                            <i class="bi bi-speedometer2"></i>
                            <span>Dashboard</span>
                        </a>
                    </li>
                    <li class="dm-dev-breadcrumb-separator" aria-hidden="true">
                        <i class="bi bi-chevron-right"></i>
                    </li>
                    <li class="dm-dev-breadcrumb-item dm-dev-breadcrumb-current" aria-current="page">
                        <span>My Projects</span>
                    </li>
                </ol>
            </nav>
        </div>
    </div>

    {{-- ======================================================================
         2. HEADER HERO BANNER
         ====================================================================== --}}
    <section class="dm-dev-header-hero">
        <div class="container-xl">
            <div class="dm-dev-hero-card">
                <div class="dm-dev-hero-flex">
                    <div class="dm-dev-hero-main">
                        <div class="dm-dev-hero-icon-wrap" aria-hidden="true">
                            <i class="bi bi-collection-fill"></i>
                        </div>

                        <div class="dm-dev-hero-text">
                            <div class="dm-dev-badge-eyebrow">
                                <span class="dm-dev-badge-dot"></span>
                                <span>PROJECT REPOSITORY</span>
                            </div>
                            <h1 class="dm-dev-hero-title">
                                My <span class="dm-gradient-text">Projects</span> Management
                            </h1>
                            <p class="dm-dev-hero-desc">
                                Track, manage, edit and inspect the publication lifecycle and review status of all your developer products.
                            </p>
                        </div>
                    </div>

                    <div class="dm-dev-hero-actions">
                        @if(\Illuminate\Support\Facades\Route::has('projects.create'))
                            <a href="{{ route('projects.create') }}" class="dm-btn-primary" id="btnHeroAddProject">
                                <i class="bi bi-plus-circle"></i>
                                <span>Add New Project</span>
                            </a>
                        @endif

                        @if(\Illuminate\Support\Facades\Route::has('developer.dashboard'))
                            <a href="{{ route('developer.dashboard') }}" class="dm-btn-secondary" id="btnHeroBackDashboard">
                                <i class="bi bi-grid-fill"></i>
                                <span>Dashboard</span>
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ======================================================================
         3. REAL-DATA SUMMARY METRIC CARDS (All, Approved, Pending, Rejected)
         ====================================================================== --}}
    <div class="container-xl">
        <div class="dm-dev-stats-grid">
            {{-- Card 1: All Projects --}}
            <a href="{{ request()->fullUrlWithQuery(['status' => 'all']) }}" class="dm-stat-card stat-all {{ $currentStatus === 'all' || empty($currentStatus) ? 'is-active' : '' }}" title="View all projects">
                <div class="dm-stat-head">
                    <span class="dm-stat-label">All Projects</span>
                    <div class="dm-stat-icon">
                        <i class="bi bi-folder2-open"></i>
                    </div>
                </div>
                <div class="dm-stat-body">
                    <div class="dm-stat-value">{{ number_format($allCount) }}</div>
                </div>
                <div class="dm-stat-footer">
                    <span class="dm-stat-footer-text">
                        <i class="bi bi-layers text-primary"></i>
                        <span>Complete catalog</span>
                    </span>
                    <i class="bi bi-arrow-right dm-stat-arrow"></i>
                </div>
            </a>

            {{-- Card 2: Approved Projects --}}
            <a href="{{ request()->fullUrlWithQuery(['status' => 'approved']) }}" class="dm-stat-card stat-approved {{ $currentStatus === 'approved' ? 'is-active' : '' }}" title="Filter by approved status">
                <div class="dm-stat-head">
                    <span class="dm-stat-label">Approved</span>
                    <div class="dm-stat-icon">
                        <i class="bi bi-check2-circle"></i>
                    </div>
                </div>
                <div class="dm-stat-body">
                    <div class="dm-stat-value">{{ number_format($approvedCount) }}</div>
                </div>
                <div class="dm-stat-footer">
                    <span class="dm-stat-footer-text">
                        <i class="bi bi-globe2 text-success"></i>
                        <span>Live on marketplace</span>
                    </span>
                    <i class="bi bi-arrow-right dm-stat-arrow"></i>
                </div>
            </a>

            {{-- Card 3: Pending Review --}}
            <a href="{{ request()->fullUrlWithQuery(['status' => 'pending']) }}" class="dm-stat-card stat-pending {{ $currentStatus === 'pending' ? 'is-active' : '' }}" title="Filter by pending status">
                <div class="dm-stat-head">
                    <span class="dm-stat-label">Pending Review</span>
                    <div class="dm-stat-icon">
                        <i class="bi bi-hourglass-split"></i>
                    </div>
                </div>
                <div class="dm-stat-body">
                    <div class="dm-stat-value">{{ number_format($pendingCount) }}</div>
                </div>
                <div class="dm-stat-footer">
                    <span class="dm-stat-footer-text">
                        <i class="bi bi-shield-check text-warning"></i>
                        <span>In review pipeline</span>
                    </span>
                    <i class="bi bi-arrow-right dm-stat-arrow"></i>
                </div>
            </a>

            {{-- Card 4: Rejected Projects --}}
            <a href="{{ request()->fullUrlWithQuery(['status' => 'rejected']) }}" class="dm-stat-card stat-rejected {{ $currentStatus === 'rejected' ? 'is-active' : '' }}" title="Filter by rejected status">
                <div class="dm-stat-head">
                    <span class="dm-stat-label">Rejected</span>
                    <div class="dm-stat-icon">
                        <i class="bi bi-x-octagon"></i>
                    </div>
                </div>
                <div class="dm-stat-body">
                    <div class="dm-stat-value">{{ number_format($rejectedCount) }}</div>
                </div>
                <div class="dm-stat-footer">
                    <span class="dm-stat-footer-text">
                        <i class="bi bi-exclamation-triangle text-danger"></i>
                        <span>Requires revision</span>
                    </span>
                    <i class="bi bi-arrow-right dm-stat-arrow"></i>
                </div>
            </a>
        </div>

        {{-- ======================================================================
             4. MAIN PROJECTS CONTAINER: TOOLBAR, TABLE & GRID VIEWS
             ====================================================================== --}}
        <div class="dm-dev-card">
            {{-- Card Header --}}
            <div class="dm-dev-card-header">
                <div class="dm-dev-card-title-wrap">
                    <h2 class="dm-dev-card-title">
                        <i class="bi bi-grid-1x2-fill"></i>
                        <span>Project Listings</span>
                    </h2>
                    <p class="dm-dev-card-subtitle">
                        Showing software submissions published under your developer profile.
                    </p>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <span class="dm-dev-card-badge">
                        <i class="bi bi-database"></i>
                        <span>{{ $projectsList->count() }} @if($isPaginated) of {{ $projectsList->total() }} @endif {{ \Illuminate\Support\Str::plural('Record', $projectsList->count()) }}</span>
                    </span>
                </div>
            </div>

            {{-- Toolbar: Search, Filters & View Toggle --}}
            <div class="dm-projects-toolbar">
                <form action="{{ url()->current() }}" method="GET" class="dm-toolbar-form" id="projectsFilterForm">
                    {{-- Search Input --}}
                    <div class="dm-search-group">
                        <i class="bi bi-search dm-search-icon" aria-hidden="true"></i>
                        <input 
                            type="text" 
                            name="q" 
                            id="projectSearchInput" 
                            class="dm-search-input" 
                            placeholder="Search by title, slug or keyword..." 
                            value="{{ $currentSearch }}"
                            autocomplete="off"
                        >
                        <button type="button" class="dm-search-clear-btn" id="btnClearSearch" title="Clear search">
                            <i class="bi bi-x-lg"></i>
                        </button>
                    </div>

                    {{-- Status Filter --}}
                    <select name="status" class="dm-filter-select" id="selectStatusFilter" onchange="this.form.submit()">
                        <option value="all" {{ $currentStatus === 'all' || empty($currentStatus) ? 'selected' : '' }}>All Statuses ({{ $allCount }})</option>
                        <option value="approved" {{ $currentStatus === 'approved' ? 'selected' : '' }}>Approved ({{ $approvedCount }})</option>
                        <option value="pending" {{ $currentStatus === 'pending' ? 'selected' : '' }}>Pending Review ({{ $pendingCount }})</option>
                        <option value="rejected" {{ $currentStatus === 'rejected' ? 'selected' : '' }}>Rejected ({{ $rejectedCount }})</option>
                    </select>

                    {{-- Category Filter (if categories variable exists) --}}
                    @if(isset($categories) && $categories->isNotEmpty())
                    <select name="category" class="dm-filter-select" id="selectCategoryFilter" onchange="this.form.submit()">
                        <option value="all" {{ $currentCategory === 'all' || empty($currentCategory) ? 'selected' : '' }}>All Categories</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ (string)$currentCategory === (string)$cat->id ? 'selected' : '' }}>
                                {{ $cat->name }}
                            </option>
                        @endforeach
                    </select>
                    @endif

                    {{-- Reset Button if filters applied --}}
                    @if(!empty($currentSearch) || ($currentStatus !== 'all' && !empty($currentStatus)) || ($currentCategory !== 'all' && !empty($currentCategory)))
                    <a href="{{ url()->current() }}" class="dm-btn-reset-filters" title="Reset all filters">
                        <i class="bi bi-arrow-counterclockwise"></i>
                        <span>Reset</span>
                    </a>
                    @endif
                </form>

                {{-- Toolbar Actions: Table/Grid switcher --}}
                <div class="dm-toolbar-actions">
                    <div class="dm-view-toggle" role="group" aria-label="Display View Toggle">
                        <button type="button" class="dm-view-btn active" id="btnTableView" title="Table View" aria-label="Table View">
                            <i class="bi bi-list-ul"></i>
                        </button>
                        <button type="button" class="dm-view-btn" id="btnGridView" title="Grid View" aria-label="Grid View">
                            <i class="bi bi-grid-3x3-gap"></i>
                        </button>
                    </div>
                </div>
            </div>

            {{-- Listing Section --}}
            @if($projectsList->isNotEmpty())

                {{-- A. TABLE VIEW --}}
                <link rel="stylesheet" href="{{ asset('assets/css/developer/projects-extras.css') }}">
                <div class="dm-dev-table-responsive" id="projectsTableView">
                    <table class="dm-dev-table" aria-label="Developer Projects Listing">
                        <thead>
                            <tr>
                                <th scope="col">Thumbnail &amp; Title</th>
                                <th scope="col">Category</th>
                                <th scope="col">Price</th>
                                <th scope="col">Status</th>
                                <th scope="col">Date Created</th>
                                <th scope="col" class="text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($projectsList as $project)
                            @php
                                $thumbFile = $project->thumbnail ?? null;
                                $sym = $currencySymbols[strtoupper($project->currency ?? 'INR')] ?? ($project->currency . ' ');
                                $thumbUrl = null;
                                if (!empty($thumbFile)) {
                                    $thumbUrl = str_starts_with($thumbFile, 'http') ? $thumbFile : (file_exists(public_path('uploads/projects/' . $thumbFile)) ? asset('uploads/projects/' . $thumbFile) : asset($thumbFile));
                                }
                            @endphp
                            <tr>
                                {{-- Thumbnail & Title --}}
                                <td>
                                    <div class="dm-proj-cell">
                                        <div class="dm-proj-thumb-wrap">
                                            @if(!empty($thumbUrl))
                                                <img 
                                                    src="{{ $thumbUrl }}" 
                                                    alt="{{ $project->title }}" 
                                                    class="dm-proj-thumb"
                                                    onerror="this.onerror=null;this.parentElement.innerHTML='<div class=\'dm-proj-thumb-placeholder\'><i class=\'bi bi-file-earmark-code\'></i></div>';"
                                                >
                                            @else
                                                <div class="dm-proj-thumb-placeholder">
                                                    <i class="bi bi-file-earmark-code"></i>
                                                </div>
                                            @endif
                                        </div>

                                        <div class="dm-proj-details">
                                            @if($project->status === 'approved')
                                                <a href="{{ route('project.show', $project->slug) }}" class="dm-proj-title" title="{{ $project->title }}" target="_blank">
                                                    {{ $project->title }}
                                                </a>
                                            @else
                                                <span class="dm-proj-title" title="{{ $project->title }}">
                                                    {{ $project->title }}
                                                </span>
                                            @endif
                                            <div class="dm-proj-meta-sub">
                                                <span class="dm-proj-slug">/{{ $project->slug }}</span>
                                                @if(!empty($project->demo_url))
                                                    <span>&bull;</span>
                                                    <a href="{{ $project->demo_url }}" target="_blank" rel="noopener noreferrer" class="text-primary text-decoration-none" title="Live Preview">
                                                        <i class="bi bi-box-arrow-up-right"></i> demo
                                                    </a>
                                                @endif
                                                @if($project->analysis)
                                                    <span>&bull;</span>
                                                    @if($project->analysis->status === 'completed')
                                                        <span class="badge bg-success bg-opacity-25 text-success" title="Technology detection complete"><i class="bi bi-cpu"></i> {{ count($project->analysis->detected_technologies ?? []) }} Stack</span>
                                                    @elseif($project->analysis->status === 'processing')
                                                        <span class="badge bg-info bg-opacity-25 text-info" title="Analyzing ZIP"><i class="bi bi-gear"></i> Scanning</span>
                                                    @elseif($project->analysis->status === 'failed')
                                                        <span class="badge bg-danger bg-opacity-25 text-danger" title="Analysis failed"><i class="bi bi-x-circle"></i> Scan Failed</span>
                                                    @else
                                                        <span class="badge bg-warning bg-opacity-25 text-warning" title="Analysis pending"><i class="bi bi-clock"></i> Analysis Pending</span>
                                                    @endif
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </td>

                                {{-- Category --}}
                                <td>
                                    @if($project->category)
                                        <span class="dm-cat-pill">
                                            <i class="bi bi-tag-fill text-muted"></i>
                                            <span>{{ $project->category->name }}</span>
                                        </span>
                                    @else
                                        <span class="text-muted small">Uncategorized</span>
                                    @endif
                                </td>

                                {{-- Price & Currency --}}
                                <td>
                                    <div class="dm-price-val">
                                        <span>{{ $sym }}{{ number_format($project->price, 2) }}</span>
                                        <span class="dm-currency-tag">{{ strtoupper($project->currency ?? 'INR') }}</span>
                                    </div>
                                </td>

                                {{-- Status --}}
                                <td>
                                    @if($project->status === 'approved')
                                        <span class="dm-status-badge status-approved">
                                            <span class="status-dot"></span>
                                            <span>Approved</span>
                                        </span>
                                    @elseif($project->status === 'pending')
                                        <span class="dm-status-badge status-pending">
                                            <span class="status-dot"></span>
                                            <span>Pending Review</span>
                                        </span>
                                    @elseif($project->status === 'rejected')
                                        <span class="dm-status-badge status-rejected" @if(!empty($project->rejection_reason)) title="Feedback: {{ $project->rejection_reason }}" data-bs-toggle="tooltip" @endif>
                                            <span class="status-dot"></span>
                                            <span>Rejected</span>
                                        </span>
                                        @if(!empty($project->rejection_reason))
                                            <div class="small text-danger mt-1 text-truncate" style="max-width: 170px; font-size: 0.73rem;" title="{{ $project->rejection_reason }}">
                                                <i class="bi bi-info-circle me-1"></i>{{ $project->rejection_reason }}
                                            </div>
                                        @endif
                                    @else
                                        <span class="dm-status-badge status-inactive">
                                            <span class="status-dot"></span>
                                            <span>{{ ucfirst($project->status) }}</span>
                                        </span>
                                    @endif
                                </td>

                                {{-- Date Created --}}
                                <td>
                                    <span class="text-muted small">
                                        {{ $project->created_at ? $project->created_at->format('M d, Y') : '—' }}
                                    </span>
                                </td>

                                {{-- Actions --}}
                                <td class="text-end">
                                    <div class="dm-table-actions justify-content-end">
                                        {{-- View Public Project --}}
                                        @if($project->status === 'approved' && \Illuminate\Support\Facades\Route::has('project.show'))
                                            <a href="{{ route('project.show', $project->slug) }}" class="dm-tbl-btn" title="View Public Page" target="_blank">
                                                <i class="bi bi-box-arrow-up-right"></i>
                                            </a>
                                        @endif

                                        {{-- Live Demo --}}
                                        @if(!empty($project->demo_url))
                                            <a href="{{ $project->demo_url }}" class="dm-tbl-btn" title="Live Preview" target="_blank" rel="noopener noreferrer">
                                                <i class="bi bi-display"></i>
                                            </a>
                                        @endif

                                        {{-- Custom Dropdown for Edit & Delete --}}
                                        <div class="dm-dropdown-wrap">
                                            <button type="button" class="dm-tbl-btn dm-dropdown-toggle-custom" aria-label="Action Menu">
                                                <i class="bi bi-three-dots-vertical"></i>
                                            </button>
                                            <div class="dm-dropdown-menu-custom" role="menu">
                                                @if(\Illuminate\Support\Facades\Route::has('projects.edit'))
                                                    <a href="{{ route('projects.edit', $project->id) }}" class="dm-dropdown-item-custom">
                                                        <i class="bi bi-pencil-square text-primary"></i>
                                                        <span>Edit Project</span>
                                                    </a>
                                                @endif

                                                @if($project->status === 'approved' && \Illuminate\Support\Facades\Route::has('project.show'))
                                                    <a href="{{ route('project.show', $project->slug) }}" class="dm-dropdown-item-custom" target="_blank">
                                                        <i class="bi bi-eye text-success"></i>
                                                        <span>View Public Page</span>
                                                    </a>
                                                @endif

                                                @if(\Illuminate\Support\Facades\Route::has('projects.destroy'))
                                                    <div class="dm-dropdown-divider-custom"></div>
                                                    <button 
                                                        type="button" 
                                                        class="dm-dropdown-item-custom text-danger btn-trigger-delete" 
                                                        data-project-id="{{ $project->id }}" 
                                                        data-project-title="{{ $project->title }}" 
                                                        data-action-url="{{ route('projects.destroy', $project->id) }}"
                                                    >
                                                        <i class="bi bi-trash3 text-danger"></i>
                                                        <span>Delete Project</span>
                                                    </button>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                {{-- B. GRID VIEW --}}
                <div class="dm-projects-cards-grid" id="projectsGridView" style="display: none;">
                    @foreach($projectsList as $project)
                    @php
                        $thumbFile = $project->thumbnail ?? null;
                        $sym = $currencySymbols[strtoupper($project->currency ?? 'INR')] ?? ($project->currency . ' ');
                        $thumbUrl = null;
                        if (!empty($thumbFile)) {
                            $thumbUrl = str_starts_with($thumbFile, 'http') ? $thumbFile : (file_exists(public_path('uploads/projects/' . $thumbFile)) ? asset('uploads/projects/' . $thumbFile) : asset($thumbFile));
                        }
                    @endphp
                    <div class="dm-proj-card">
                        <div class="dm-proj-card-media">
                            @if(!empty($thumbUrl))
                                <img 
                                    src="{{ $thumbUrl }}" 
                                    alt="{{ $project->title }}" 
                                    class="dm-proj-card-img"
                                    onerror="this.onerror=null;this.parentElement.innerHTML='<div class=\'dm-proj-thumb-placeholder\'><i class=\'bi bi-file-earmark-code\'></i></div>';"
                                >
                            @else
                                <div class="dm-proj-thumb-placeholder">
                                    <i class="bi bi-file-earmark-code"></i>
                                </div>
                            @endif

                            {{-- Status Pill on Media --}}
                            <div class="dm-proj-card-status-pill">
                                @if($project->status === 'approved')
                                    <span class="dm-status-badge status-approved"><span class="status-dot"></span> Approved</span>
                                @elseif($project->status === 'pending')
                                    <span class="dm-status-badge status-pending"><span class="status-dot"></span> Pending</span>
                                @elseif($project->status === 'rejected')
                                    <span class="dm-status-badge status-rejected"><span class="status-dot"></span> Rejected</span>
                                @else
                                    <span class="dm-status-badge status-inactive">{{ ucfirst($project->status) }}</span>
                                @endif
                            </div>

                            {{-- Category Pill on Media --}}
                            @if($project->category)
                                <div class="dm-proj-card-cat-pill">
                                    <i class="bi bi-tag-fill me-1"></i>{{ $project->category->name }}
                                </div>
                            @endif
                        </div>

                        <div class="dm-proj-card-body">
                            <h3 class="dm-proj-card-title">
                                @if($project->status === 'approved' && \Illuminate\Support\Facades\Route::has('project.show'))
                                    <a href="{{ route('project.show', $project->slug) }}" target="_blank">{{ $project->title }}</a>
                                @else
                                    <span>{{ $project->title }}</span>
                                @endif
                            </h3>
                            <p class="dm-proj-card-desc">
                                {{ Str::limit(strip_tags($project->description ?? 'No project summary provided.'), 90) }}
                            </p>
                        </div>

                        <div class="dm-proj-card-footer">
                            <div class="dm-price-val">
                                <span>{{ $sym }}{{ number_format($project->price, 2) }}</span>
                                <span class="dm-currency-tag">{{ strtoupper($project->currency ?? 'INR') }}</span>
                            </div>

                            <div class="dm-table-actions">
                                @if(\Illuminate\Support\Facades\Route::has('projects.edit'))
                                    <a href="{{ route('projects.edit', $project->id) }}" class="dm-tbl-btn" title="Edit Project">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>
                                @endif

                                @if($project->status === 'approved' && \Illuminate\Support\Facades\Route::has('project.show'))
                                    <a href="{{ route('project.show', $project->slug) }}" class="dm-tbl-btn" title="View Public Page" target="_blank">
                                        <i class="bi bi-box-arrow-up-right"></i>
                                    </a>
                                @endif

                                @if(\Illuminate\Support\Facades\Route::has('projects.destroy'))
                                    <button 
                                        type="button" 
                                        class="dm-tbl-btn btn-delete btn-trigger-delete" 
                                        title="Delete Project" 
                                        data-project-id="{{ $project->id }}" 
                                        data-project-title="{{ $project->title }}" 
                                        data-action-url="{{ route('projects.destroy', $project->id) }}"
                                    >
                                        <i class="bi bi-trash3"></i>
                                    </button>
                                @endif
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>

                {{-- Pagination Links (if paginator instance) --}}
                @if($isPaginated)
                <div class="dm-projects-pagination-wrap">
                    <div class="dm-pagination-info">
                        Showing <strong>{{ $projectsList->firstItem() ?? 0 }}</strong> to <strong>{{ $projectsList->lastItem() ?? 0 }}</strong> of <strong>{{ $projectsList->total() }}</strong> projects
                    </div>
                    <div>
                        {{ $projectsList->withQueryString()->links() }}
                    </div>
                </div>
                @endif

            @else
                {{-- Polished Empty State Box --}}
                <div class="dm-dev-empty-box">
                    <div class="dm-dev-empty-icon" aria-hidden="true">
                        <i class="bi bi-folder-x"></i>
                    </div>
                    <h3 class="dm-dev-empty-title">
                        @if(!empty($currentSearch) || $currentStatus !== 'all')
                            No Matching Projects Found
                        @else
                            No Projects Published Yet
                        @endif
                    </h3>
                    <p class="dm-dev-empty-desc">
                        @if(!empty($currentSearch) || $currentStatus !== 'all')
                            We couldn't find any projects matching your current filters. Try resetting your search query or selecting a different status filter.
                        @else
                            You haven't uploaded any projects yet. Start publishing your web apps, APIs, templates, and scripts to monetize them on DevMarket Lite today.
                        @endif
                    </p>

                    <div class="d-flex align-items-center gap-2 flex-wrap justify-content-center">
                        @if(!empty($currentSearch) || $currentStatus !== 'all')
                            <a href="{{ url()->current() }}" class="dm-btn-secondary">
                                <i class="bi bi-arrow-counterclockwise"></i>
                                <span>Clear Filters</span>
                            </a>
                        @endif

                        @if(\Illuminate\Support\Facades\Route::has('projects.create'))
                            <a href="{{ route('projects.create') }}" class="dm-btn-primary">
                                <i class="bi bi-plus-lg"></i>
                                <span>Create Your First Project</span>
                            </a>
                        @endif
                    </div>
                </div>
            @endif
        </div>
    </div>

</div>

{{-- ======================================================================
     5. DELETE PROJECT CONFIRMATION MODAL (CSRF-PROTECTED)
     ====================================================================== --}}
<div class="dm-modal-backdrop" id="deleteProjectModal" aria-hidden="true" role="dialog" aria-modal="true" aria-labelledby="deleteModalTitle">
    <div class="dm-modal-card">
        <div class="dm-modal-head">
            <h3 class="dm-modal-title text-danger" id="deleteModalTitle">
                <i class="bi bi-exclamation-triangle-fill"></i>
                <span>Confirm Project Deletion</span>
            </h3>
            <button type="button" class="dm-modal-close-btn" id="btnCloseDeleteModal" aria-label="Close dialog">
                <i class="bi bi-x-lg"></i>
            </button>
        </div>

        <div class="dm-modal-body text-center">
            <div class="dm-modal-delete-icon-box mx-auto">
                <i class="bi bi-trash3-fill"></i>
            </div>
            <h4 class="fw-bold mb-2 text-dark">Are you sure?</h4>
            <p class="text-muted small mb-0">
                You are about to permanently delete <strong id="deleteProjectTitle" class="text-dark">this project</strong>. This will remove the listing and source assets from DevMarket Lite. This action cannot be undone.
            </p>
        </div>

        <div class="dm-modal-foot">
            <button type="button" class="dm-btn-secondary" id="btnCancelDeleteModal">
                Cancel
            </button>
            <form id="confirmDeleteForm" method="POST" action="" style="display: inline-block; margin: 0;">
                @csrf
                @method('DELETE')
                <button type="submit" class="dm-btn-danger">
                    <i class="bi bi-trash3"></i>
                    <span>Yes, Delete Project</span>
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
