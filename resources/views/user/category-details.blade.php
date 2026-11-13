@extends('layouts.app')

@section('title', ($category->name ?? 'Category') . ' — Software Projects & Codebases | DevMarket Lite')
@section('body_class', 'dm-page-category-details')

@push('styles')
{{-- Bootstrap Icons CDN for rich developer category icons --}}
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
{{-- Dedicated User Category Page CSS --}}
<link rel="stylesheet" href="{{ asset('assets/css/category.css') }}">
@endpush

@push('scripts')
{{-- Dedicated User Category Page JS (GSAP Animations, Instant Search, Sorting) --}}
<script src="{{ asset('assets/js/category.js') }}"></script>
@endpush

@section('content')
<div class="dm-category-page dm-category-details">

    <!-- Ambient Glowing Background Elements & Subtle Grid -->
    <div class="dm-category-ambient-mesh" aria-hidden="true">
        <div class="dm-cat-glow-orb glow-purple"></div>
        <div class="dm-cat-glow-orb glow-blue"></div>
        <div class="dm-cat-glow-orb glow-cyan"></div>
        <div class="dm-category-grid-overlay"></div>
        <div class="dm-category-code-glyphs">
            <span class="dm-cat-glyph" style="top: 10%; left: 5%;">&lt;/&gt;</span>
            <span class="dm-cat-glyph" style="top: 24%; right: 7%;">{ }</span>
            <span class="dm-cat-glyph" style="top: 45%; left: 3%;">$()</span>
            <span class="dm-cat-glyph" style="top: 65%; right: 5%;">//</span>
            <span class="dm-cat-glyph" style="top: 88%; left: 7%;">#stack</span>
        </div>
    </div>

    <!-- ==========================================================================
         BREADCRUMB
         ========================================================================== -->
    <div class="dm-category-breadcrumb-wrap dm-category-details-breadcrumb">
        <div class="container-xl">
            <nav aria-label="Breadcrumb navigation">
                <ol class="dm-category-breadcrumb m-0 p-0 list-unstyled">
                    <li class="dm-breadcrumb-item">
                        <a href="{{ route('home.index') }}" class="dm-breadcrumb-link">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
                                <polyline points="9 22 9 12 15 12 15 22"></polyline>
                            </svg>
                            <span>Home</span>
                        </a>
                    </li>
                    <li class="dm-breadcrumb-separator" aria-hidden="true">
                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="9 18 15 12 9 6"></polyline>
                        </svg>
                    </li>
                    <li class="dm-breadcrumb-item">
                        @if(\Illuminate\Support\Facades\Route::has('categories.index'))
                        <a href="{{ route('categories.index') }}" class="dm-breadcrumb-link">
                            <span>Categories</span>
                        </a>
                        @else
                        <span class="dm-breadcrumb-link">Categories</span>
                        @endif
                    </li>
                    <li class="dm-breadcrumb-separator" aria-hidden="true">
                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="9 18 15 12 9 6"></polyline>
                        </svg>
                    </li>
                    <li class="dm-breadcrumb-item dm-breadcrumb-current" aria-current="page">
                        <span>{{ $category->name ?? 'Category Details' }}</span>
                    </li>
                </ol>
            </nav>
        </div>
    </div>

    <!-- ==========================================================================
         HERO SECTION: SINGLE CATEGORY DETAILS
         ========================================================================== -->
    <header class="dm-category-hero dm-category-details-hero" aria-label="Category Hero Section">
        <div class="container-xl position-relative z-2">
            <div class="row align-items-center gy-5">

                <!-- Left Column: Category Info, Icon, Headline, Description & Metadata -->
                <div class="col-lg-6 dm-category-details-info">
                    
                    <!-- Eyebrow Badge & Quick Back Link -->
                    <div class="d-flex align-items-center gap-2 mb-3 flex-wrap">
                        <div class="dm-hero-eyebrow-pill">
                            <span class="dm-eyebrow-radar-dot"></span>
                            <span>EXPLORE CATEGORY</span>
                        </div>

                        @if(\Illuminate\Support\Facades\Route::has('categories.index'))
                        <a href="{{ route('categories.index') }}" class="dm-category-details-back-btn" title="Back to All Categories">
                            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                <line x1="19" y1="12" x2="5" y2="12"></line>
                                <polyline points="12 19 5 12 12 5"></polyline>
                            </svg>
                            <span>All Categories</span>
                        </a>
                        @endif
                    </div>

                    <!-- Category Image / Icon with Animated Glow Container -->
                    <div class="dm-category-details-icon-container mb-3">
                        <div class="dm-category-details-icon-glow" aria-hidden="true"></div>
                        <div class="dm-category-details-icon-box">
                            @if(!empty($category->image_url))
                                <img src="{{ $category->image_url }}" alt="{{ $category->name }}">
                            @elseif(!empty($category->icon))
                                @if(str_contains($category->icon, '<svg'))
                                    {!! $category->icon !!}
                                @else
                                    <i class="{{ $category->icon }}"></i>
                                @endif
                            @else
                                <i class="bi bi-grid"></i>
                            @endif
                        </div>
                        <div class="dm-category-details-icon-tag">
                            <span class="dm-cat-verified-dot"></span>
                            <span>Approved Category</span>
                        </div>
                    </div>

                    <!-- Category Main Title -->
                    <h1 class="dm-category-hero-title dm-category-details-title">
                        {{ $category->name ?? 'Category' }}
                    </h1>

                    <!-- Category Description (with safe fallback) -->
                    <p class="dm-category-hero-subtitle dm-category-details-desc">
                        {{ $category->description ?? 'Explore ready-to-use software projects built for modern development and verified for production standards.' }}
                    </p>

                    <!-- Category Metadata Strip -->
                    @php
                        $projectsCollection = $category->projects ?? ($projects ?? collect());
                        $projectCount = is_countable($projectsCollection) ? count($projectsCollection) : null;
                    @endphp
                    <div class="dm-category-hero-stats dm-category-details-meta">
                        <div class="dm-cat-stat-chip">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path>
                            </svg>
                            <span>Status: <strong>Approved Category</strong></span>
                        </div>

                        @if(!is_null($projectCount))
                        <div class="dm-cat-stat-chip">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                <rect x="3" y="3" width="7" height="7"></rect>
                                <rect x="14" y="3" width="7" height="7"></rect>
                                <rect x="14" y="14" width="7" height="7"></rect>
                                <rect x="3" y="14" width="7" height="7"></rect>
                            </svg>
                            <span>Projects Available: <strong>{{ $projectCount }}</strong></span>
                        </div>
                        @else
                        <div class="dm-cat-stat-chip">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                <polyline points="20 6 9 17 4 12"></polyline>
                            </svg>
                            <span>Projects: <strong>Ready to Deploy</strong></span>
                        </div>
                        @endif
                    </div>

                </div>

                <!-- Right Column: Interactive Developer Marketplace Visual / Ecosystem Mockup -->
                <div class="col-lg-6 dm-category-hero-visual-wrap dm-category-details-visual">
                    <!-- Floating Developer Symbols -->
                    <div class="dm-floating-code-chip chip-top-left">&lt;/&gt;</div>
                    <div class="dm-floating-code-chip chip-bottom-right">{ }</div>
                    <div class="dm-floating-code-chip chip-top-right">$</div>

                    <!-- Floating Browser Window Mockup -->
                    <div class="dm-floating-browser-window dm-category-details-browser">
                        <!-- Browser Header -->
                        <div class="dm-browser-header">
                            <div class="dm-browser-dots" aria-hidden="true">
                                <span class="dm-browser-dot dot-red"></span>
                                <span class="dm-browser-dot dot-yellow"></span>
                                <span class="dm-browser-dot dot-green"></span>
                            </div>
                            <div class="dm-browser-address-bar">
                                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                                    <rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect>
                                    <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
                                </svg>
                                <span>devmarket.lite/c/{{ $category->slug ?? 'category' }}</span>
                            </div>
                            <span class="dm-browser-badge">Ecosystem</span>
                        </div>

                        <!-- Browser Body Preview -->
                        <div class="dm-browser-body">
                            <!-- Category Hero Card Inside Mockup -->
                            <div class="dm-mock-details-header">
                                <div class="dm-mock-details-title-row">
                                    <div class="dm-mock-details-icon">
                                        @if(!empty($category->image_url))
                                            <img src="{{ $category->image_url }}" alt="{{ $category->name }}">
                                        @elseif(!empty($category->icon))
                                            @if(str_contains($category->icon, '<svg'))
                                                {!! $category->icon !!}
                                            @else
                                                <i class="{{ $category->icon }}"></i>
                                            @endif
                                        @else
                                            <i class="bi bi-grid"></i>
                                        @endif
                                    </div>
                                    <div>
                                        <div class="dm-mock-card-name">{{ $category->name ?? 'Category Hub' }}</div>
                                        <div class="dm-mock-card-sub">Curated Developer Solutions</div>
                                    </div>
                                </div>

                                <div class="dm-mock-tags mt-2 mb-2">
                                    <span class="dm-mock-tag active">Ready-to-Use</span>
                                    <span class="dm-mock-tag">Verified Code</span>
                                    <span class="dm-mock-tag">Clean Docs</span>
                                </div>
                            </div>

                            <div class="dm-mock-card-list mt-3">
                                <div class="dm-mock-card-item">
                                    <div class="dm-mock-card-left">
                                        <div class="dm-mock-card-icon icon-purple">
                                            <i class="bi bi-lightning-charge"></i>
                                        </div>
                                        <div>
                                            <div class="dm-mock-card-name">Production Architectures</div>
                                            <div class="dm-mock-card-sub">Tested and scalable foundations</div>
                                        </div>
                                    </div>
                                    <span class="dm-mock-card-arrow">✓</span>
                                </div>

                                <div class="dm-mock-card-item">
                                    <div class="dm-mock-card-left">
                                        <div class="dm-mock-card-icon icon-blue">
                                            <i class="bi bi-shield-check"></i>
                                        </div>
                                        <div>
                                            <div class="dm-mock-card-name">Commercial License</div>
                                            <div class="dm-mock-card-sub">Instant rights &amp; clean repository</div>
                                        </div>
                                    </div>
                                    <span class="dm-mock-card-arrow">✓</span>
                                </div>
                            </div>

                            <!-- Mock CTA Button -->
                            <a href="#projectsSection" class="dm-mock-details-cta mt-3">
                                <span>View Projects in {{ $category->name ?? 'Category' }}</span>
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                                    <line x1="5" y1="12" x2="19" y2="12"></line>
                                    <polyline points="12 5 19 12 12 19"></polyline>
                                </svg>
                            </a>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </header>

    <!-- ==========================================================================
         PROJECT SECTION: PROJECTS IN THIS CATEGORY
         ========================================================================== -->
    <section class="dm-category-grid-section dm-category-projects" id="projectsSection" aria-label="Projects in this Category">
        <div class="container-xl position-relative z-2">

            <!-- Section Eyebrow, Title & Subtitle -->
            <div class="dm-category-section-header mb-4">
                <div>
                    <div class="dm-category-details-eyebrow mb-2">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="3" y="3" width="7" height="7"></rect>
                            <rect x="14" y="3" width="7" height="7"></rect>
                            <rect x="14" y="14" width="7" height="7"></rect>
                            <rect x="3" y="14" width="7" height="7"></rect>
                        </svg>
                        <span>PROJECTS IN THIS CATEGORY</span>
                    </div>

                    <h2 class="dm-category-section-title">
                        Explore <span class="dm-gradient-text">{{ $category->name ?? 'Category' }}</span> Projects
                    </h2>

                    <p class="dm-category-section-subtitle">
                        Discover ready-to-use projects from developers and find the right foundation for your next idea.
                    </p>
                </div>

                <!-- Navigation Quick Links -->
                <div class="dm-category-nav-quick d-flex align-items-center gap-2 flex-wrap">
                    @if(\Illuminate\Support\Facades\Route::has('categories.index'))
                    <a href="{{ route('categories.index') }}" class="dm-category-nav-link" title="Browse All Categories">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="19" y1="12" x2="5" y2="12"></line>
                            <polyline points="12 19 5 12 12 5"></polyline>
                        </svg>
                        <span>All Categories</span>
                    </a>
                    @endif

                    <a href="{{ route('home.index') }}" class="dm-category-nav-link" title="Explore All Projects on DevMarket Lite">
                        <span>Explore All Projects</span>
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="5" y1="12" x2="19" y2="12"></line>
                            <polyline points="12 5 19 12 12 19"></polyline>
                        </svg>
                    </a>
                </div>
            </div>

            <!-- ======================================================================
                 COMPACT MARKETPLACE TOOLBAR (SEARCH + SORT)
                 ====================================================================== -->
            <div class="dm-category-toolbar-box mb-4 dm-category-project-toolbar">
                <div class="row align-items-center g-3">
                    
                    <!-- Left: Count Badge -->
                    <div class="col-lg-3 col-md-4">
                        <div class="dm-category-count-badge">
                            <span id="dmProjectCountDisplay"><strong>{{ !is_null($projectCount) ? $projectCount : 0 }}</strong></span>
                            <span>Projects Available</span>
                        </div>
                    </div>

                    <!-- Middle: Search Input -->
                    <div class="col-lg-6 col-md-5">
                        <div class="dm-category-search-wrap">
                            <span class="dm-category-search-icon" aria-hidden="true">
                                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                    <circle cx="11" cy="11" r="8"></circle>
                                    <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                                </svg>
                            </span>
                            <input 
                                type="search" 
                                id="dmProjectSearchInput" 
                                class="dm-category-search-input" 
                                placeholder="Search projects in {{ $category->name ?? 'this category' }}…" 
                                aria-label="Search projects in this category">
                            <button type="button" class="dm-category-search-clear-btn" id="dmProjectSearchClear" title="Clear Search" aria-label="Clear Search">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                    <line x1="18" y1="6" x2="6" y2="18"></line>
                                    <line x1="6" y1="6" x2="18" y2="18"></line>
                                </svg>
                            </button>
                        </div>
                    </div>

                    <!-- Right: Sorting Selector -->
                    <div class="col-lg-3 col-md-3">
                        <div class="dm-filter-select-wrap">
                            <select class="dm-filter-select w-100" id="dmProjectSortSelect" aria-label="Sort projects">
                                <option value="default">Sort: Default</option>
                                <option value="newest">Newest First</option>
                                <option value="price-low">Price: Low to High</option>
                                <option value="price-high">Price: High to Low</option>
                                <option value="title">Title: A to Z</option>
                            </select>
                            <span class="dm-filter-select-chevron" aria-hidden="true">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                                    <polyline points="6 9 12 15 18 9"></polyline>
                                </svg>
                            </span>
                        </div>
                    </div>

                </div>
            </div>

            <!-- ======================================================================
                 PROJECT GRID (3 Columns Desktop, 2 Tablet, 1 Mobile)
                 ====================================================================== -->
            <div class="row g-4 dm-category-project-grid" id="dmProjectGridRow">

                @forelse($projectsCollection as $project)
                <div class="col-xl-4 col-md-6 col-12 dm-category-project-card-col"
                     data-project-title="{{ strtolower($project->title ?? $project->name ?? '') }}"
                     data-project-desc="{{ strtolower($project->description ?? '') }}"
                     data-project-price="{{ floatval($project->price ?? 0) }}"
                     data-project-date="{{ isset($project->created_at) ? $project->created_at->timestamp : 0 }}">

                    <div class="dm-category-project-card">
                        
                        <!-- Project Card Thumbnail / Visual Area -->
                        <div class="dm-category-project-image">
                            @if(!empty($project->thumbnail))
                                @php
                                    $thumbPath = $project->thumbnail;
                                    $thumbUrl = str_starts_with($thumbPath, 'http') ? $thumbPath : (file_exists(public_path('uploads/projects/' . $thumbPath)) ? asset('uploads/projects/' . $thumbPath) : asset($thumbPath));
                                @endphp
                                <img src="{{ $thumbUrl }}" alt="{{ $project->title ?? 'Project' }}" class="dm-project-thumbnail-img" loading="lazy">
                            @else
                                <!-- Premium Fallback Developer Workspace Graphic -->
                                <div class="dm-project-placeholder-visual">
                                    <div class="dm-project-placeholder-mesh" aria-hidden="true"></div>
                                    <div class="dm-project-placeholder-content">
                                        <div class="dm-project-placeholder-symbol">&lt;/&gt;</div>
                                        <span class="dm-project-placeholder-cat">{{ $category->name ?? 'DevMarket Project' }}</span>
                                    </div>
                                </div>
                            @endif

                            <!-- Dynamic Badges (Only displayed when real data exists) -->
                            <div class="dm-project-badges-wrap">
                                @if(!empty($project->is_featured) || (isset($project->featured) && $project->featured))
                                    <span class="dm-project-badge badge-featured">Featured</span>
                                @endif
                                @if(!empty($project->is_verified) || (isset($project->verified) && $project->verified))
                                    <span class="dm-project-badge badge-verified">Verified</span>
                                @endif
                                @if(!empty($project->is_new) || (isset($project->created_at) && $project->created_at->diffInDays() < 14))
                                    <span class="dm-project-badge badge-new">New</span>
                                @endif
                            </div>

                            @if(!empty($project->demo_url))
                            <a href="{{ $project->demo_url }}" target="_blank" rel="noopener noreferrer" class="dm-project-live-demo-btn" title="View Live Demo">
                                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                                    <path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"></path>
                                    <polyline points="15 3 21 3 21 9"></polyline>
                                    <line x1="10" y1="14" x2="21" y2="3"></line>
                                </svg>
                                <span>Demo</span>
                            </a>
                            @endif
                        </div>

                        <!-- Project Card Content -->
                        <div class="dm-category-project-content">
                            
                            <!-- Project Title -->
                            <h3 class="dm-category-project-title">
                                {{ $project->title ?? $project->name ?? 'Untitled Project' }}
                            </h3>

                            <!-- Short Project Description -->
                            @if(!empty($project->description))
                            <p class="dm-category-project-desc">
                                {{ Str::limit($project->description, 110) }}
                            </p>
                            @else
                            <p class="dm-category-project-desc">
                                Clean, scalable source code built with modern development standards.
                            </p>
                            @endif

                            <!-- Technology Badges (Only rendered dynamically if available) -->
                            @if(!empty($project->technologies))
                            <div class="dm-category-project-tech">
                                @if(is_iterable($project->technologies))
                                    @foreach($project->technologies as $tech)
                                        <span class="dm-project-tech-pill">{{ is_object($tech) ? ($tech->name ?? '') : $tech }}</span>
                                    @endforeach
                                @elseif(is_string($project->technologies))
                                    @foreach(explode(',', $project->technologies) as $tech)
                                        @if(trim($tech))
                                            <span class="dm-project-tech-pill">{{ trim($tech) }}</span>
                                        @endif
                                    @endforeach
                                @endif
                            </div>
                            @endif

                            <!-- Rating & Sales Row (Gracefully hidden if unavailable) -->
                            @if(!empty($project->rating) || !empty($project->sales_count))
                            <div class="dm-category-project-meta">
                                @if(!empty($project->rating))
                                <div class="dm-project-rating">
                                    <span class="dm-rating-star">★</span>
                                    <strong>{{ number_format((float)$project->rating, 1) }}</strong>
                                </div>
                                @endif

                                @if(!empty($project->rating) && !empty($project->sales_count))
                                <span class="dm-meta-bullet" aria-hidden="true">•</span>
                                @endif

                                @if(!empty($project->sales_count))
                                <div class="dm-project-sales">
                                    <span>{{ $project->sales_count }} Sales</span>
                                </div>
                                @endif
                            </div>
                            @endif

                            <!-- Card Footer: Price & CTA Action -->
                            <div class="dm-category-project-footer">
                                <div class="dm-category-project-price">
                                    @if(isset($project->price))
                                        <span class="dm-price-label">Price</span>
                                        <span class="dm-price-value">₹{{ number_format((float)$project->price, 0) }}</span>
                                    @else
                                        <span class="dm-price-value">View Pricing</span>
                                    @endif
                                </div>

                                @php
                                    $projectRoute = '#';
                                    if (\Illuminate\Support\Facades\Route::has('projects.show')) {
                                        $projectRoute = route('projects.show', $project->slug ?? $project->id);
                                    } elseif (\Illuminate\Support\Facades\Route::has('project.show')) {
                                        $projectRoute = route('project.show', $project->slug ?? $project->id);
                                    }
                                @endphp
                                <a href="{{ $projectRoute }}" class="dm-category-project-cta" title="View Project Details">
                                    <span>View Project</span>
                                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <line x1="5" y1="12" x2="19" y2="12"></line>
                                        <polyline points="12 5 19 12 12 19"></polyline>
                                    </svg>
                                </a>
                            </div>

                        </div>
                    </div>

                </div>
                @empty
                <!-- Empty State: Category Has Zero Projects -->
                <div class="col-12">
                    <div class="dm-category-empty-state">
                        <div class="dm-empty-state-icon-wrap" aria-hidden="true">
                            <svg width="34" height="34" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <rect x="2" y="3" width="20" height="14" rx="2" ry="2"></rect>
                                <line x1="8" y1="21" x2="16" y2="21"></line>
                                <line x1="12" y1="17" x2="12" y2="21"></line>
                            </svg>
                        </div>
                        <h3 class="dm-category-empty-title">No projects in this category yet.</h3>
                        <p class="dm-category-empty-desc">
                            Developers are working on new {{ $category->name ?? '' }} projects. Check back soon or explore other categories.
                        </p>
                        <div class="d-flex align-items-center justify-content-center gap-2 flex-wrap">
                            @if(\Illuminate\Support\Facades\Route::has('categories.index'))
                            <a href="{{ route('categories.index') }}" class="dm-empty-action-btn">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                                    <rect x="3" y="3" width="7" height="7"></rect>
                                    <rect x="14" y="3" width="7" height="7"></rect>
                                    <rect x="14" y="14" width="7" height="7"></rect>
                                    <rect x="3" y="14" width="7" height="7"></rect>
                                </svg>
                                <span>Browse Other Categories</span>
                            </a>
                            @endif

                            <a href="{{ route('home.index') }}" class="dm-empty-action-btn btn-secondary-empty">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                                    <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
                                    <polyline points="9 22 9 12 15 12 15 22"></polyline>
                                </svg>
                                <span>Explore All Projects</span>
                            </a>
                        </div>
                    </div>
                </div>
                @endforelse

            </div>

            <!-- Frontend Search Empty State (Hidden by default, shown when query filters all cards) -->
            <div id="dmProjectEmptySearch" style="display: none;">
                <div class="dm-category-empty-state">
                    <div class="dm-empty-state-icon-wrap" aria-hidden="true">
                        <svg width="34" height="34" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="11" cy="11" r="8"></circle>
                            <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                        </svg>
                    </div>
                    <h3 class="dm-category-empty-title">No matching projects found.</h3>
                    <p class="dm-category-empty-desc">
                        Try searching with different keywords or clear your active search filter.
                    </p>
                    <button type="button" class="dm-empty-action-btn" id="dmProjectEmptyClearBtn">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                            <line x1="18" y1="6" x2="6" y2="18"></line>
                            <line x1="6" y1="6" x2="18" y2="18"></line>
                        </svg>
                        <span>Clear Search</span>
                    </button>
                </div>
            </div>

        </div>
    </section>

    <!-- ==========================================================================
         RELATED CATEGORIES AREA (Only displayed if provided by controller)
         ========================================================================== -->
    @isset($relatedCategories)
    @if(count($relatedCategories) > 0)
    <section class="dm-category-related-section pb-5" aria-label="Related Categories">
        <div class="container-xl position-relative z-2">
            <div class="dm-category-section-header mb-4">
                <div>
                    <h3 class="dm-category-section-title" style="font-size: 1.6rem;">Explore More Categories</h3>
                    <p class="dm-category-section-subtitle">Discover complementary software architectures and solutions.</p>
                </div>
            </div>

            <div class="row g-3">
                @foreach($relatedCategories as $relCat)
                <div class="col-lg-3 col-md-6 col-12">
                    <a href="{{ \Illuminate\Support\Facades\Route::has('categories.show') ? route('categories.show', $relCat->slug) : '#' }}" class="dm-related-category-card">
                        <div class="dm-related-cat-icon">
                            @if(!empty($relCat->icon))
                                @if(str_contains($relCat->icon, '<svg'))
                                    {!! $relCat->icon !!}
                                @else
                                    <i class="{{ $relCat->icon }}"></i>
                                @endif
                            @else
                                <i class="bi bi-grid"></i>
                            @endif
                        </div>
                        <div>
                            <div class="dm-related-cat-name">{{ $relCat->name }}</div>
                            <div class="dm-related-cat-link">View Category →</div>
                        </div>
                    </a>
                </div>
                @endforeach
            </div>
        </div>
    </section>
    @endif
    @endisset

    <!-- ==========================================================================
         BOTTOM CTA SECTION
         ========================================================================== -->
    <section class="dm-category-cta-section dm-category-bottom-cta" aria-label="Explore DevMarket Lite Marketplace">
        <div class="container-xl position-relative z-2">
            <div class="dm-category-cta-card">
                <div class="dm-cta-content">
                    <div class="dm-cta-eyebrow">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                            <circle cx="12" cy="12" r="10"></circle>
                            <line x1="12" y1="8" x2="12" y2="12"></line>
                            <line x1="12" y1="16" x2="12.01" y2="16"></line>
                        </svg>
                        <span>LOOKING FOR SOMETHING DIFFERENT?</span>
                    </div>

                    <h2 class="dm-cta-title">
                        Looking for something different?
                    </h2>

                    <p class="dm-cta-description">
                        Explore more software projects across the DevMarket Lite marketplace or discover other categories built by developers worldwide.
                    </p>

                    <div class="dm-cta-buttons-group">
                        <a href="{{ route('home.index') }}" class="dm-cta-btn-primary">
                            <span>Browse All Projects</span>
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                <line x1="5" y1="12" x2="19" y2="12"></line>
                                <polyline points="12 5 19 12 12 19"></polyline>
                            </svg>
                        </a>

                        @if(\Illuminate\Support\Facades\Route::has('categories.index'))
                        <a href="{{ route('categories.index') }}" class="dm-cta-btn-secondary">
                            <span>Explore Categories</span>
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                <polyline points="9 18 15 12 9 6"></polyline>
                            </svg>
                        </a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </section>

</div>
@endsection
