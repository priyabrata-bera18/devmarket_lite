@extends('layouts.app')

@section('title', 'Categories — Explore Software Solutions | DevMarket Lite')
@section('body_class', 'dm-page-category')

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
<div class="dm-category-page">

    <!-- Ambient Glowing Background Elements & Subtle Grid -->
    <div class="dm-category-ambient-mesh" aria-hidden="true">
        <div class="dm-cat-glow-orb glow-purple"></div>
        <div class="dm-cat-glow-orb glow-blue"></div>
        <div class="dm-cat-glow-orb glow-cyan"></div>
        <div class="dm-category-grid-overlay"></div>
        <div class="dm-category-code-glyphs">
            <span class="dm-cat-glyph" style="top: 12%; left: 6%;">&lt;/&gt;</span>
            <span class="dm-cat-glyph" style="top: 22%; right: 8%;">{ }</span>
            <span class="dm-cat-glyph" style="top: 48%; left: 4%;">$()</span>
            <span class="dm-cat-glyph" style="top: 68%; right: 6%;">//</span>
            <span class="dm-cat-glyph" style="top: 85%; left: 8%;">#dev</span>
        </div>
    </div>

    <!-- ==========================================================================
         BREADCRUMB
         ========================================================================== -->
    <div class="dm-category-breadcrumb-wrap">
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
                    <li class="dm-breadcrumb-item dm-breadcrumb-current" aria-current="page">
                        <span>Categories</span>
                    </li>
                </ol>
            </nav>
        </div>
    </div>

    <!-- ==========================================================================
         HERO SECTION: FIND YOUR NEXT PROJECT BY CATEGORY
         ========================================================================== -->
    <header class="dm-category-hero" aria-label="Category Explorer Hero">
        <div class="container-xl position-relative z-2">
            <div class="row align-items-center gy-5">

                <!-- Left Column: Eyebrow, Headings, Subtitle & Fast Stats -->
                <div class="col-lg-6">
                    <div class="dm-hero-eyebrow-wrap mb-3">
                        <div class="dm-hero-eyebrow-pill">
                            <span class="dm-eyebrow-radar-dot"></span>
                            <span>EXPLORE THE MARKETPLACE</span>
                        </div>
                    </div>

                    <h1 class="dm-category-hero-title">
                        Find Your <span class="dm-gradient-text">Next Project</span> by Category
                    </h1>

                    <p class="dm-category-hero-subtitle">
                        Explore software projects across different categories and find the right solution for your next idea.
                    </p>

                    <!-- Subtle Marketplace Quick Stats -->
                    <div class="dm-category-hero-stats">
                        <div class="dm-cat-stat-chip">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                <rect x="3" y="3" width="7" height="7"></rect>
                                <rect x="14" y="3" width="7" height="7"></rect>
                                <rect x="14" y="14" width="7" height="7"></rect>
                                <rect x="3" y="14" width="7" height="7"></rect>
                            </svg>
                            <span>Curated <strong>Solutions</strong></span>
                        </div>
                        <div class="dm-cat-stat-chip">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path>
                            </svg>
                            <span>Verified <strong>Source Code</strong></span>
                        </div>
                    </div>
                </div>

                <!-- Right Column: Subtle Marketplace Floating Developer Mockup -->
                <div class="col-lg-6 dm-category-hero-visual-wrap">
                    <!-- Floating Developer Symbols -->
                    <div class="dm-floating-code-chip chip-top-left">&lt;/&gt;</div>
                    <div class="dm-floating-code-chip chip-bottom-right">{ }</div>
                    <div class="dm-floating-code-chip chip-top-right">$</div>

                    <!-- Floating Browser Window Mockup -->
                    <div class="dm-floating-browser-window">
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
                                <span>devmarket.lite/categories</span>
                            </div>
                            <span class="dm-browser-badge">v2.4</span>
                        </div>

                        <!-- Browser Body Preview -->
                        <div class="dm-browser-body">
                            <div class="dm-mock-search">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                                    <circle cx="11" cy="11" r="8"></circle>
                                    <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                                </svg>
                                <span>Filter by tech stacks...</span>
                            </div>

                            <div class="dm-mock-tags">
                                <span class="dm-mock-tag active">Projects</span>
                                <span class="dm-mock-tag">Laravel</span>
                                <span class="dm-mock-tag">SaaS</span>
                                <span class="dm-mock-tag">E-Commerce</span>
                                <span class="dm-mock-tag">Mobile Apps</span>
                            </div>

                            <div class="dm-mock-card-list">
                                <div class="dm-mock-card-item">
                                    <div class="dm-mock-card-left">
                                        <div class="dm-mock-card-icon icon-purple">
                                            <i class="bi bi-window-stack"></i>
                                        </div>
                                        <div>
                                            <div class="dm-mock-card-name">SaaS Platforms</div>
                                            <div class="dm-mock-card-sub">Multi-tenant boilerplates</div>
                                        </div>
                                    </div>
                                    <span class="dm-mock-card-arrow">→</span>
                                </div>

                                <div class="dm-mock-card-item">
                                    <div class="dm-mock-card-left">
                                        <div class="dm-mock-card-icon icon-blue">
                                            <i class="bi bi-cart3"></i>
                                        </div>
                                        <div>
                                            <div class="dm-mock-card-name">E-Commerce Kits</div>
                                            <div class="dm-mock-card-sub">Modern headless storefronts</div>
                                        </div>
                                    </div>
                                    <span class="dm-mock-card-arrow">→</span>
                                </div>

                                <div class="dm-mock-card-item">
                                    <div class="dm-mock-card-left">
                                        <div class="dm-mock-card-icon icon-emerald">
                                            <i class="bi bi-phone"></i>
                                        </div>
                                        <div>
                                            <div class="dm-mock-card-name">Mobile Frameworks</div>
                                            <div class="dm-mock-card-sub">React Native &amp; Flutter apps</div>
                                        </div>
                                    </div>
                                    <span class="dm-mock-card-arrow">→</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </header>

    <!-- ==========================================================================
         SEARCH & FILTER TOOLBAR
         ========================================================================== -->
    <section class="dm-category-toolbar-section" aria-label="Category Search and Filters">
        <div class="container-xl position-relative z-3">
            <div class="dm-category-toolbar-box">
                <div class="row align-items-center g-3">

                    <!-- Search Input Box -->
                    <div class="col-lg-7 col-md-6">
                        <div class="dm-category-search-wrap">
                            <span class="dm-category-search-icon" aria-hidden="true">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                    <circle cx="11" cy="11" r="8"></circle>
                                    <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                                </svg>
                            </span>
                            <input 
                                type="search" 
                                id="dmCategorySearchInput" 
                                class="dm-category-search-input" 
                                placeholder="Search categories by name or keyword…" 
                                aria-label="Search categories">
                            <button type="button" class="dm-category-search-clear-btn" id="dmCategorySearchClear" title="Clear Search" aria-label="Clear Search">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                    <line x1="18" y1="6" x2="6" y2="18"></line>
                                    <line x1="6" y1="6" x2="18" y2="18"></line>
                                </svg>
                            </button>
                        </div>
                    </div>

                    <!-- Filter & Sort Control Area -->
                    <div class="col-lg-5 col-md-6">
                        <div class="dm-category-filter-group">
                            <button type="button" class="dm-filter-pill-btn active" data-filter="all">
                                <span>All Categories</span>
                            </button>

                            <!-- Sort Selector -->
                            <div class="dm-filter-select-wrap">
                                <select class="dm-filter-select" id="dmCategorySortSelect" aria-label="Sort categories">
                                    <option value="default">Sort by: Default</option>
                                    <option value="az">Name: A to Z</option>
                                    <option value="za">Name: Z to A</option>
                                    <option value="newest">Newest First</option>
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
            </div>
        </div>
    </section>

    <!-- ==========================================================================
         CATEGORY GRID SECTION
         ========================================================================== -->
    <section class="dm-category-grid-section" id="categoriesGrid" aria-label="Category Listings">
        <div class="container-xl position-relative z-2">

            <!-- Section Heading & Counter -->
            @php
                $categoryItems = $categories ?? ($mainCategories ?? collect());
            @endphp
            <div class="dm-category-section-header">
                <div>
                    <h2 class="dm-category-section-title">Explore Categories</h2>
                    <p class="dm-category-section-subtitle">
                        Browse software projects based on the type of solution you’re looking for.
                    </p>
                </div>

                @if($categoryItems instanceof \Illuminate\Support\Collection || is_countable($categoryItems))
                <div class="dm-category-count-badge">
                    <span id="dmVisibleCategoryCount"><strong>{{ count($categoryItems) }}</strong></span>
                    <span>Approved Categories</span>
                </div>
                @endif
            </div>

            <!-- Dynamic Category Grid -->
            <div class="row dm-category-grid-row" id="dmCategoryGridRow">

                @forelse($categoryItems as $category)
                @php
                    $categoryRoute = \Illuminate\Support\Facades\Route::has('categories.show') 
                        ? route('categories.show', $category->slug) 
                        : (\Illuminate\Support\Facades\Route::has('home.index') ? route('home.index') . '?category=' . urlencode($category->slug) : '#');
                    
                    $catNameLower = strtolower($category->name);
                    $fallbackIcon = 'bi bi-folder2-open';
                    if (str_contains($catNameLower, 'laravel')) {
                        $fallbackIcon = 'bi bi-fire';
                    } elseif (str_contains($catNameLower, 'php')) {
                        $fallbackIcon = 'bi bi-filetype-php';
                    } elseif (str_contains($catNameLower, 'flutter') || str_contains($catNameLower, 'app') || str_contains($catNameLower, 'android') || str_contains($catNameLower, 'ios')) {
                        $fallbackIcon = 'bi bi-phone-fill';
                    } elseif (str_contains($catNameLower, 'java')) {
                        $fallbackIcon = 'bi bi-cup-hot-fill';
                    } elseif (str_contains($catNameLower, 'python')) {
                        $fallbackIcon = 'bi bi-filetype-py';
                    } elseif (str_contains($catNameLower, 'react') || str_contains($catNameLower, 'vue') || str_contains($catNameLower, 'web') || str_contains($catNameLower, 'full-stack')) {
                        $fallbackIcon = 'bi bi-code-slash';
                    } elseif (str_contains($catNameLower, 'ai') || str_contains($catNameLower, 'intelligence') || str_contains($catNameLower, 'bot')) {
                        $fallbackIcon = 'bi bi-cpu-fill';
                    } elseif (str_contains($catNameLower, 'api') || str_contains($catNameLower, 'cloud') || str_contains($catNameLower, 'devops')) {
                        $fallbackIcon = 'bi bi-cloud-arrow-up-fill';
                    }
                    $projectsCount = $category->projects_count ?? 0;
                @endphp
                <div class="col-xl-3 col-lg-4 col-md-6 col-12 dm-category-card-col"
                     data-category-name="{{ strtolower($category->name) }}"
                     data-category-description="{{ strtolower($category->description ?? '') }}"
                     data-category-created="{{ isset($category->created_at) ? $category->created_at->timestamp : 0 }}">

                    <a href="{{ $categoryRoute }}" class="dm-category-card" title="Explore {{ $category->name }} Projects">
                        <!-- Top glowing accent bar -->
                        <div class="dm-category-card-topbar" aria-hidden="true"></div>

                        <!-- Subtle decorative ambient gradient blob -->
                        <div class="dm-category-card-blob" aria-hidden="true"></div>

                        <!-- Background Watermark Icon -->
                        <div class="dm-category-card-watermark" aria-hidden="true">
                            <i class="{{ $fallbackIcon }}"></i>
                        </div>

                        <!-- Card Top: Header with Icon and Count Badge -->
                        <div class="dm-category-card-head">
                            <div class="dm-category-icon-box">
                                @if(!empty($category->image_url))
                                    <img src="{{ $category->image_url }}" alt="{{ $category->name }}" loading="lazy">
                                @elseif(!empty($category->icon))
                                    @if(str_contains($category->icon, '<svg'))
                                        {!! $category->icon !!}
                                    @else
                                        <i class="{{ $category->icon }}"></i>
                                    @endif
                                @else
                                    <i class="{{ $fallbackIcon }}"></i>
                                @endif
                            </div>

                            <span class="dm-category-count-pill" title="{{ $projectsCount }} live projects">
                                <i class="bi bi-layers"></i>
                                <span>{{ $projectsCount }} {{ \Illuminate\Support\Str::plural('Project', $projectsCount) }}</span>
                            </span>
                        </div>

                        <!-- Card Middle: Dynamic Content -->
                        <div class="dm-category-content">
                            <h3 class="dm-category-title">
                                <span>{{ $category->name }}</span>
                            </h3>

                            <p class="dm-category-description" title="{{ $category->description }}">
                                {{ $category->description ?: 'Discover vetted, high-quality developer projects and ready-to-deploy codebases.' }}
                            </p>
                        </div>

                        <!-- Card Bottom: Interactive Button Action -->
                        <div class="dm-category-footer">
                            <div class="dm-category-action-link">
                                <span class="dm-action-label">Explore Projects</span>
                                <span class="dm-action-icon-circle">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <line x1="5" y1="12" x2="19" y2="12"></line>
                                        <polyline points="12 5 19 12 12 19"></polyline>
                                    </svg>
                                </span>
                            </div>
                        </div>
                    </a>

                </div>
                @empty
                <!-- Database Empty State -->
                <div class="col-12">
                    <div class="dm-category-empty-state">
                        <div class="dm-empty-state-icon-wrap" aria-hidden="true">
                            <svg width="34" height="34" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <rect x="3" y="3" width="7" height="7"></rect>
                                <rect x="14" y="3" width="7" height="7"></rect>
                                <rect x="14" y="14" width="7" height="7"></rect>
                                <rect x="3" y="14" width="7" height="7"></rect>
                            </svg>
                        </div>
                        <h3 class="dm-category-empty-title">Categories are coming soon.</h3>
                        <p class="dm-category-empty-desc">
                            New project categories will appear here as the marketplace grows. Explore all live projects or submit your work today.
                        </p>
                        <a href="{{ route('home.index') }}" class="dm-empty-action-btn">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                                <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
                                <polyline points="9 22 9 12 15 12 15 22"></polyline>
                            </svg>
                            <span>Browse Homepage Projects</span>
                        </a>
                    </div>
                </div>
                @endforelse

            </div>

            <!-- Frontend Search Empty State (Hidden by default, triggered by JS if no matches) -->
            <div id="dmCategoryEmptySearch" style="display: none;">
                <div class="dm-category-empty-state">
                    <div class="dm-empty-state-icon-wrap" aria-hidden="true">
                        <svg width="34" height="34" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="11" cy="11" r="8"></circle>
                            <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                        </svg>
                    </div>
                    <h3 class="dm-category-empty-title">No categories found</h3>
                    <p class="dm-category-empty-desc">
                        Try searching for another category keyword or clear your active filter.
                    </p>
                    <button type="button" class="dm-empty-action-btn" id="dmEmptyStateClearSearch">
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
         BOTTOM CTA SECTION
         ========================================================================== -->
    <section class="dm-category-cta-section" aria-label="Marketplace Call to Action">
        <div class="container-xl position-relative z-2">
            <div class="dm-category-cta-card">
                <div class="dm-cta-content">
                    <div class="dm-cta-eyebrow">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                            <circle cx="12" cy="12" r="10"></circle>
                            <polyline points="12 6 12 12 14 14"></polyline>
                        </svg>
                        <span>CAN’T FIND WHAT YOU’RE LOOKING FOR?</span>
                    </div>

                    <h2 class="dm-cta-title">
                        Can’t Find What You’re Looking For?
                    </h2>

                    <p class="dm-cta-description">
                        Explore the full marketplace and discover projects across different technologies and solutions.
                    </p>

                    <div class="dm-cta-buttons-group">
                        <a href="{{ route('home.index') }}" class="dm-cta-btn-primary">
                            <span>Browse All Projects</span>
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                <line x1="5" y1="12" x2="19" y2="12"></line>
                                <polyline points="12 5 19 12 12 19"></polyline>
                            </svg>
                        </a>

                        <a href="{{ route('login') }}" class="dm-cta-btn-secondary">
                            <span>Start Selling</span>
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                <polyline points="9 18 15 12 9 6"></polyline>
                            </svg>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

</div>
@endsection
