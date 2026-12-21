@extends('layouts.app')

@section('title', 'Developer Dashboard — DevMarket Lite')
@section('body_class', 'dm-page-developer-dashboard')

@push('styles')
{{-- Bootstrap Icons CDN for developer control center --}}
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
{{-- Dedicated Developer Dashboard Stylesheet --}}
<link rel="stylesheet" href="{{ asset('assets/css/developer-dashboard.css') }}">
@endpush

@push('scripts')
{{-- Dedicated Developer Dashboard Interactive Script --}}
<script src="{{ asset('assets/js/developer-dashboard.js') }}"></script>
@endpush

@push('styles')
<link rel="stylesheet" href="{{ asset('assets/css/developer/dashboard-extras.css') }}">
@endpush
@section('content')
<div class="dm-developer-dashboard-page">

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
                        <a href="{{ route('home.index') }}" class="dm-dev-breadcrumb-link">
                            <i class="bi bi-house-door"></i>
                            <span>Home</span>
                        </a>
                    </li>
                    <li class="dm-dev-breadcrumb-separator" aria-hidden="true">
                        <i class="bi bi-chevron-right"></i>
                    </li>
                    <li class="dm-dev-breadcrumb-item">
                        <span class="text-muted">Workspace</span>
                    </li>
                    <li class="dm-dev-breadcrumb-separator" aria-hidden="true">
                        <i class="bi bi-chevron-right"></i>
                    </li>
                    <li class="dm-dev-breadcrumb-item dm-dev-breadcrumb-current" aria-current="page">
                        <span>Developer Dashboard</span>
                    </li>
                </ol>
            </nav>
        </div>
    </div>

    {{-- ======================================================================
         2. WELCOME HEADER HERO BANNER (With Authenticated Developer Name)
         ====================================================================== --}}
    <section class="dm-dev-header-hero">
        <div class="container-xl">
            <div class="dm-dev-hero-card">
                <div class="dm-dev-hero-flex">
                    <div class="dm-dev-hero-main">
                        <div class="dm-dev-avatar-wrap">
                            @php
                            $devAvatarUrl = null;
                            if (!empty($developer->image)) {
                            if (str_starts_with($developer->image, 'http://') || str_starts_with($developer->image, 'https://')) {
                            $devAvatarUrl = $developer->image;
                            } elseif (file_exists(public_path('uploads/' . $developer->image))) {
                            $devAvatarUrl = asset('uploads/' . $developer->image);
                            } elseif (file_exists(public_path($developer->image))) {
                            $devAvatarUrl = asset($developer->image);
                            }
                            }
                            @endphp

                            @if($devAvatarUrl)
                            <img src="{{ $devAvatarUrl }}" alt="{{ $developer->name ?? 'Developer' }}" class="dm-dev-avatar-img">
                            @else
                            <div class="dm-dev-avatar-initials">
                                {{ strtoupper(substr($developer->name ?? 'D', 0, 1)) }}
                            </div>
                            @endif
                            <span class="dm-dev-avatar-online" title="Active Developer"></span>
                        </div>

                        <div class="dm-dev-hero-text">
                            <div class="dm-dev-badge-eyebrow">
                                <span class="dm-dev-badge-dot"></span>
                                <span>DEVELOPER CONTROL CENTER</span>
                            </div>
                            <h1 class="dm-dev-hero-title">
                                Welcome back, <span class="dm-gradient-text">{{ $developer->name ?? 'Developer' }}</span>!
                            </h1>
                            <p class="dm-dev-hero-desc">
                                Monitor your software publishing lifecycle, approval statuses, and catalog monetization.
                            </p>
                        </div>
                    </div>

                    <div class="dm-dev-hero-actions">
                        <a href="{{ route('projects.create') }}" class="dm-btn-primary" id="btnHeroAddProject">
                            <i class="bi bi-plus-circle"></i>
                            <span>Add New Project</span>
                        </a>
                        <a href="{{ route('profile') }}" class="dm-btn-secondary" id="btnHeroEditProfile">
                            <i class="bi bi-person-gear"></i>
                            <span>Profile Settings</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ======================================================================
         3. REAL-DATA SUMMARY METRIC CARDS (5 Cards)
         ====================================================================== --}}
    <div class="container-xl">
        <div class="dm-dev-stats-grid">
            {{-- Card 1: My Projects --}}
            <div class="dm-stat-card stat-projects">
                <div class="dm-stat-head">
                    <span class="dm-stat-label">My Projects</span>
                    <div class="dm-stat-icon">
                        <i class="bi bi-collection-fill"></i>
                    </div>
                </div>
                <div class="dm-stat-body">
                    <div class="dm-stat-value">{{ number_format($totalProjectsCount) }}</div>
                </div>
                <div class="dm-stat-footer">
                    <i class="bi bi-code-square text-primary"></i>
                    <span>Total uploaded items</span>
                </div>
            </div>

            {{-- Card 2: Approved Projects --}}
            <div class="dm-stat-card stat-approved">
                <div class="dm-stat-head">
                    <span class="dm-stat-label">Approved</span>
                    <div class="dm-stat-icon">
                        <i class="bi bi-patch-check-fill"></i>
                    </div>
                </div>
                <div class="dm-stat-body">
                    <div class="dm-stat-value">{{ number_format($approvedProjectsCount) }}</div>
                </div>
                <div class="dm-stat-footer">
                    <i class="bi bi-globe-americas text-success"></i>
                    <span>Live in marketplace</span>
                </div>
            </div>

            {{-- Card 3: Pending Projects --}}
            <div class="dm-stat-card stat-pending">
                <div class="dm-stat-head">
                    <span class="dm-stat-label">Pending</span>
                    <div class="dm-stat-icon">
                        <i class="bi bi-hourglass-split"></i>
                    </div>
                </div>
                <div class="dm-stat-body">
                    <div class="dm-stat-value">{{ number_format($pendingProjectsCount) }}</div>
                </div>
                <div class="dm-stat-footer">
                    <i class="bi bi-shield-check text-warning"></i>
                    <span>In review pipeline</span>
                </div>
            </div>

            {{-- Card 4: Total Sales --}}
            <div class="dm-stat-card stat-sales">
                <div class="dm-stat-head">
                    <span class="dm-stat-label">Total Sales</span>
                    <div class="dm-stat-icon">
                        <i class="bi bi-cart-check-fill"></i>
                    </div>
                </div>
                <div class="dm-stat-body">
                    <div class="dm-stat-value">
                        @if($hasSalesSystem)
                        {{ number_format($totalSalesCount) }}
                        @else
                        —
                        @endif
                    </div>
                </div>
                <div class="dm-stat-footer">
                    @if($hasSalesSystem)
                    <i class="bi bi-bag-check text-info"></i>
                    <span>Confirmed purchases</span>
                    @else
                    <span class="dm-stat-badge-tag"><i class="bi bi-clock-history"></i> Upcoming module</span>
                    @endif
                </div>
            </div>

            {{-- Card 5: Earnings --}}
            <div class="dm-stat-card stat-earnings">
                <div class="dm-stat-head">
                    <span class="dm-stat-label">Earnings</span>
                    <div class="dm-stat-icon">
                        <i class="bi bi-wallet2"></i>
                    </div>
                </div>
                <div class="dm-stat-body">
                    <div class="dm-stat-value">
                        @if($hasSalesSystem)
                        ₹{{ number_format($totalEarnings, 2) }}
                        @else
                        —
                        @endif
                    </div>
                </div>
                <div class="dm-stat-footer">
                    @if($hasSalesSystem)
                    <i class="bi bi-graph-up-arrow text-primary"></i>
                    <span>Gross sales revenue · <a href="{{ route('developer.sales.index') }}" class="text-decoration-none fw-semibold">View Sales →</a></span>
                    @else
                    <span class="dm-stat-badge-tag"><i class="bi bi-shield-lock"></i> Payout engine pending</span>
                    @endif
                </div>
            </div>
        </div>

        {{-- ======================================================================
             4. MAIN WORKSPACE: RECENT PROJECTS TABLE & QUICK ACTIONS
             ====================================================================== --}}
        <div class="dm-dev-workspace-grid">

            {{-- LEFT COLUMN: Recent Projects Table --}}
            <div class="dm-dev-card">
                <div class="dm-dev-card-header">
                    <div class="dm-dev-card-title-wrap">
                        <h2 class="dm-dev-card-title">
                            <i class="bi bi-grid-1x2-fill"></i>
                            <span>Recent Projects</span>
                        </h2>
                        <p class="dm-dev-card-subtitle">
                            All software listings authored by your developer account.
                        </p>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <span class="dm-dev-card-badge">
                            {{ $totalProjectsCount }} {{ \Illuminate\Support\Str::plural('Project', $totalProjectsCount) }}
                        </span>
                    </div>
                </div>

                @if($myProjects->isNotEmpty())
                <div class="dm-dev-table-responsive dm-dev-table-scroll">
                    <table class="dm-dev-table" aria-label="Author Projects Listing">
                        <thead>
                            <tr>
                                <th scope="col">Project Title</th>
                                <th scope="col">Category</th>
                                <th scope="col">Price</th>
                                <th scope="col">Status</th>
                                <th scope="col" class="text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($myProjects as $project)
                            <tr>
                                {{-- Project Title & Thumbnail --}}
                                <td>
                                    <div class="dm-proj-cell">
                                        <div class="dm-proj-thumb-wrap">
                                            @php
                                                $thumbFile = $project->thumbnail ?? null;
                                                $thumbUrl = null;
                                                if (!empty($thumbFile)) {
                                                    $thumbUrl = str_starts_with($thumbFile, 'http') ? $thumbFile : (file_exists(public_path('uploads/projects/' . $thumbFile)) ? asset('uploads/projects/' . $thumbFile) : asset($thumbFile));
                                                }
                                            @endphp
                                            @if(!empty($thumbUrl))
                                            <img src="{{ $thumbUrl }}" alt="{{ $project->title }}" class="dm-proj-thumb" onerror="this.onerror=null;this.parentElement.innerHTML='<div class=\'dm-proj-thumb-placeholder\'><i class=\'bi bi-file-earmark-code\'></i></div>';">
                                            @else
                                            <div class="dm-proj-thumb-placeholder">
                                                <i class="bi bi-file-earmark-code"></i>
                                            </div>
                                            @endif
                                        </div>
                                        <div class="dm-proj-details">
                                            @if($project->status === 'approved')
                                            <a href="{{ route('project.show', $project->slug) }}" class="dm-proj-title" title="{{ $project->title }}">
                                                {{ $project->title }}
                                            </a>
                                            @else
                                            <span class="dm-proj-title" title="{{ $project->title }}">
                                                {{ $project->title }}
                                            </span>
                                            @endif
                                            <span class="dm-proj-slug">/{{ $project->slug }}</span>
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
                                        @php
                                        $currencySymbols = [
                                        'INR' => '₹',
                                        'USD' => '$',
                                        'EUR' => '€',
                                        'GBP' => '£',
                                        'AUD' => 'A$',
                                        'CAD' => 'CA$'
                                        ];
                                        $symbol = $currencySymbols[strtoupper($project->currency ?? 'INR')] ?? ($project->currency . ' ');
                                        @endphp
                                        <span>{{ $symbol }}{{ number_format($project->price, 2) }}</span>
                                        <span class="dm-currency-tag">{{ strtoupper($project->currency ?? 'INR') }}</span>
                                    </div>
                                </td>

                                {{-- Approval Status --}}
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
                                    <span class="dm-status-badge status-rejected">
                                        <span class="status-dot"></span>
                                        <span>Rejected</span>
                                    </span>
                                    @else
                                    <span class="dm-status-badge status-inactive">
                                        <span class="status-dot"></span>
                                        <span>{{ ucfirst($project->status) }}</span>
                                    </span>
                                    @endif
                                </td>

                                {{-- Actions --}}
                                <td class="text-end">
                                    <div class="dm-table-actions justify-content-end">
                                        @if($project->status === 'approved')
                                        <a href="{{ route('project.show', $project->slug) }}" class="dm-tbl-btn" title="View Public Page" target="_blank">
                                            <i class="bi bi-box-arrow-up-right"></i>
                                        </a>
                                        @endif
                                        @if(!empty($project->demo_url))
                                        <a href="{{ $project->demo_url }}" class="dm-tbl-btn" title="Live Demo" target="_blank" rel="noopener noreferrer">
                                            <i class="bi bi-display"></i>
                                        </a>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @else
                {{-- Empty State when no projects authored yet --}}
                <div class="dm-dev-empty-box">
                    <div class="dm-dev-empty-icon">
                        <i class="bi bi-code-slash"></i>
                    </div>
                    <h3 class="dm-dev-empty-title">No Projects Published Yet</h3>
                    <p class="dm-dev-empty-desc">
                        You haven't uploaded any projects yet. Start monetizing your web applications, scripts, or templates today.
                    </p>
                    <a href="{{ route('projects.create') }}" class="dm-btn-primary">
                        <i class="bi bi-plus-lg"></i>
                        <span>Create Your First Project</span>
                    </a>
                </div>
                @endif
            </div>

            {{-- Recent Sales Card (Latest 5 Paid Sales) --}}
            <div class="dm-dev-card dm-dev-recent-sales-card">
                <div class="dm-dev-card-header">
                    <div class="dm-dev-card-title-wrap">
                        <h2 class="dm-dev-card-title">
                            <i class="bi bi-cash-coin"></i>
                            <span>Recent Sales</span>
                        </h2>
                        <p class="dm-dev-card-subtitle">Latest verified paid purchases of your projects</p>
                    </div>
                    <a href="{{ route('developer.sales.index') }}" class="btn btn-sm btn-outline-primary rounded-pill px-3 fw-semibold d-inline-flex align-items-center gap-1 text-decoration-none">
                        <span>View All Sales</span>
                        <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
                <div style="padding: 1.2rem 1.4rem;">
                    @if(isset($recentSales) && $recentSales->count() > 0)
                        <div class="table-responsive dm-dev-table-scroll">
                            <table class="table table-hover align-middle mb-0">
                                <thead>
                                    <tr class="text-uppercase small text-muted">
                                        <th class="py-2 ps-0 border-bottom">Order #</th>
                                        <th class="py-2 border-bottom">Project</th>
                                        <th class="py-2 border-bottom">Date</th>
                                        <th class="py-2 pe-0 border-bottom text-end">Amount</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($recentSales as $sale)
                                        <tr>
                                            <td class="py-3 ps-0 fw-semibold {{ $loop->last ? 'border-bottom-0' : '' }}">{{ $sale->order?->order_number ?? '—' }}</td>
                                            <td class="py-3 {{ $loop->last ? 'border-bottom-0' : '' }}">{{ $sale->project_title_snapshot }}</td>
                                            <td class="py-3 small text-secondary {{ $loop->last ? 'border-bottom-0' : '' }}">{{ $sale->order?->paid_at?->format('M d, Y') ?? $sale->created_at?->format('M d, Y') }}</td>
                                            <td class="py-3 pe-0 text-end fw-bold {{ $loop->last ? 'border-bottom-0' : '' }}">{{ strtoupper($sale->currency) }} {{ number_format((float) $sale->unit_price, 2) }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <p class="text-secondary small mb-0">You haven't made any sales yet.</p>
                    @endif
                </div>
            </div>

            {{-- RIGHT COLUMN: Quick Actions Panel --}}
            <aside class="dm-dev-card dm-dev-quick-actions-card" aria-label="Quick Actions">
                <div class="dm-dev-card-header">
                    <div class="dm-dev-card-title-wrap">
                        <h2 class="dm-dev-card-title">
                            <i class="bi bi-lightning-charge-fill text-warning"></i>
                            <span>Quick Actions</span>
                        </h2>
                        <p class="dm-dev-card-subtitle">Fast links to authoring tools and profile controls</p>
                    </div>
                </div>

                <div class="dm-quick-actions-list">
                    {{-- 1. Add Project --}}
                    <a href="{{ route('projects.create') }}" class="dm-action-item" title="Publish New Project">
                        <div class="dm-action-icon act-indigo">
                            <i class="bi bi-cloud-arrow-up-fill"></i>
                        </div>
                        <div class="dm-action-text">
                            <span class="dm-action-title">Add Project</span>
                            <span class="dm-action-desc">Upload source &amp; set pricing</span>
                        </div>
                        <i class="bi bi-arrow-right dm-action-arrow"></i>
                    </a>

                    {{-- 2. My Projects (Anchor scroll or view existing catalog) --}}
                    <a href="{{ route('developer.projects.index') }}" id="recentProjectsTable" class="dm-action-item" title="View authored projects list">
                        <div class="dm-action-icon act-purple">
                            <i class="bi bi-folder-fill"></i>
                        </div>
                        <div class="dm-action-text">
                            <span class="dm-action-title">My Projects</span>
                            <span class="dm-action-desc">{{ $totalProjectsCount }} listing{{ $totalProjectsCount === 1 ? '' : 's' }} on record</span>
                        </div>
                        <i class="bi bi-arrow-right dm-action-arrow"></i>
                    </a>

                    {{-- Earnings & Withdrawals --}}
                    <a href="{{ route('developer.earnings') }}" class="dm-action-item" title="View earnings & available balance">
                        <div class="dm-action-icon act-emerald">
                            <i class="bi bi-wallet2"></i>
                        </div>
                        <div class="dm-action-text">
                            <span class="dm-action-title">Earnings</span>
                            <span class="dm-action-desc">
                                Available: {{ $balanceSummary['currency'] ?? 'INR' }} {{ number_format((float) ($balanceSummary['available_balance'] ?? 0), 2) }}
                            </span>
                        </div>
                        <i class="bi bi-arrow-right dm-action-arrow"></i>
                    </a>

                    <a href="{{ route('developer.withdrawals.index') }}" class="dm-action-item" title="View withdrawal requests">
                        <div class="dm-action-icon act-indigo">
                            <i class="bi bi-bank"></i>
                        </div>
                        <div class="dm-action-text">
                            <span class="dm-action-title">Withdrawals</span>
                            <span class="dm-action-desc">Payout history &amp; status</span>
                        </div>
                        <i class="bi bi-arrow-right dm-action-arrow"></i>
                    </a>

                    <a href="{{ route('developer.withdrawals.create') }}" class="dm-action-item" title="Request a new payout">
                        <div class="dm-action-icon act-amber">
                            <i class="bi bi-cash-stack"></i>
                        </div>
                        <div class="dm-action-text">
                            <span class="dm-action-title">Request Withdrawal</span>
                            <span class="dm-action-desc">Withdraw available balance</span>
                        </div>
                        <i class="bi bi-arrow-right dm-action-arrow"></i>
                    </a>
                    {{-- 3. Suggest Category (Interactive Proposal Modal) --}}
                    <button type="button"
                        class="dm-action-item text-start border-0 w-100"
                        id="btnSuggestCategory"
                        onclick="window.openSuggestCategoryModal(event)"
                        title="Suggest a missing category taxonomy">
                        <div class="dm-action-icon act-amber">
                            <i class="bi bi-lightbulb-fill"></i>
                        </div>
                        <div class="dm-action-text">
                            <span class="dm-action-title">Suggest Category</span>
                            <span class="dm-action-desc">Propose a new niche for approval</span>
                        </div>
                        <i class="bi bi-arrow-right dm-action-arrow"></i>
                    </button>

                    {{-- 4. Edit Profile --}}
                    <a href="{{ route('profile') }}" class="dm-action-item" title="Modify account, bio & region preferences">
                        <div class="dm-action-icon act-cyan">
                            <i class="bi bi-person-gear"></i>
                        </div>
                        <div class="dm-action-text">
                            <span class="dm-action-title">Edit Profile</span>
                            <span class="dm-action-desc">Avatar, currency &amp; contact info</span>
                        </div>
                        <i class="bi bi-arrow-right dm-action-arrow"></i>
                    </a>
                </div>

                {{-- Information Callout --}}
                <div class="dm-action-callout">
                    <i class="bi bi-info-circle-fill"></i>
                    <div class="dm-action-callout-text">
                        Projects submitted undergo administrative quality verification before going live to marketplace buyers.
                    </div>
                </div>
            </aside>

        </div>
    </div>

</div>

{{-- ==========================================================================
     5. SUGGEST CATEGORY INTERACTIVE PROPOSAL MODAL
     ========================================================================== --}}
<div class="dm-modal-backdrop" id="suggestCategoryModal" aria-hidden="true" role="dialog" aria-modal="true" aria-labelledby="modalCatTitle">
    <div class="dm-modal-card">
        <div class="dm-modal-head">
            <h3 class="dm-modal-title" id="modalCatTitle">
                <i class="bi bi-lightbulb-fill text-warning"></i>
                <span>Suggest Category</span>
            </h3>
            <button type="button" class="dm-modal-close-btn" id="btnCloseCategoryModal" aria-label="Close dialog">
                <i class="bi bi-x-lg"></i>
            </button>
        </div>
        <form action="{{ route('developer.categories.suggest.store') }}" id="suggestCategoryForm" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="dm-modal-body">
                <div class="dm-modal-notice-banner">
                    <i class="bi bi-info-circle-fill flex-shrink-0"></i>
                    <div class="text-start">
                        Missing a niche taxonomy? Suggest here for administrator review and marketplace publishing.
                    </div>
                </div>

                <div class="mb-2 text-start">
                    <label for="suggestCatName" class="form-label fw-bold small text-secondary">
                        Proposed Category Name <span class="text-danger">*</span>
                    </label>
                    <input type="text" class="form-control" id="suggestCatName" name="name" value="{{ old('name') }}" placeholder="e.g. AI Prompt Toolkits, Chrome Extensions" maxlength="100" required>
                </div>
                @error('name')
                <div class="dm-error-feedback" id="nameError" role="alert">
                    <i class="bi bi-exclamation-circle-fill"></i>
                    <span>{{ $message }}</span>
                </div>
                @enderror

                {{-- Optional Category Image --}}
                <div class="mb-2 text-start">
                    <label for="suggestCatImage" class="form-label fw-bold small text-secondary d-flex justify-content-between align-items-center mb-1">
                        <span>Category Image <span class="text-muted fw-normal">(Optional)</span></span>
                        <span class="text-muted" style="font-size: 0.72rem;">Max 2MB</span>
                    </label>
                    <div class="dm-modal-image-dropzone" id="modalCatImageDropzone">
                        <input type="file" name="image" id="suggestCatImage" class="dm-modal-file-input @error('image') is-invalid @enderror" accept="image/png,image/jpeg,image/jpg,image/webp,image/svg+xml">
                        <div class="dm-modal-dropzone-content">
                            <div class="dm-modal-image-preview" id="modalCatImagePreview">
                                <i class="bi bi-image" id="modalCatPlaceholderIcon"></i>
                                <img src="" alt="Preview" id="modalCatPreviewImg" style="display: none;">
                            </div>
                            <div class="dm-modal-dropzone-text">
                                <div class="fw-semibold text-dark"><span class="text-primary">Click to upload</span> or drag image</div>
                                <div class="text-muted" id="modalCatFileName" style="font-size: 0.72rem;">PNG, JPG, WebP, SVG (Square icon)</div>
                            </div>
                        </div>
                    </div>
                    <button type="button" class="dm-modal-remove-img-btn" id="modalCatRemoveImgBtn" style="display: none;">
                        <i class="bi bi-trash3"></i>
                        <span>Remove image</span>
                    </button>
                    @error('image')
                    <div class="dm-error-feedback" id="modalImageError" role="alert">
                        <i class="bi bi-exclamation-circle-fill"></i>
                        <span>{{ $message }}</span>
                    </div>
                    @enderror
                </div>

                <div class="mb-2 text-start">
                    <label for="suggestCatDesc" class="form-label fw-bold small text-secondary mb-1">
                        Rationale / Description <span class="text-muted fw-normal">(Optional)</span>
                    </label>
                    <textarea class="form-control" id="suggestCatDesc" name="description" rows="2" maxlength="1000" placeholder="Why would developers benefit from this category?">{{ old('description') }}</textarea>
                </div>
                @error('description')
                <div class="dm-error-feedback" id="descError" role="alert">
                    <i class="bi bi-exclamation-circle-fill"></i>
                    <span>{{ $message }}</span>
                </div>
                @enderror
            </div>
            <div class="dm-modal-foot">
                <button type="button" class="dm-btn-secondary" id="btnCancelCategoryModal">Cancel</button>
                <button type="submit" class="dm-btn-primary">
                    <i class="bi bi-send-fill"></i>
                    <span>Submit Proposal</span>
                </button>
            </div>
            <div class="dm-modal-subfoot">
                <a href="{{ route('developer.categories.suggest') }}" class="dm-modal-subfoot-link" id="linkViewMySuggestions">
                    <i class="bi bi-clipboard-check"></i>
                    <span>View My Suggestions</span>
                </a>
                <span class="dm-modal-subfoot-text">Track your submitted category proposals.</span>
            </div>
        </form>
    </div>
</div>

@if(session('success'))
<div class="alert alert-success alert-dismissible fade show" role="alert">
    {{ session('success') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
@endif

@endsection