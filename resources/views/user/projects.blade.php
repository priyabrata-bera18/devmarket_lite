@extends('layouts.app')

@section('title', 'Marketplace — Discover Ready-to-Build Software Projects | DevMarket Lite')
@section('body_class', 'dm-page-projects')

@push('styles')
{{-- Bootstrap Icons CDN for rich developer category & marketplace icons --}}
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
{{-- Dedicated Public Projects Marketplace CSS --}}
<link rel="stylesheet" href="{{ asset('assets/css/projects.css') }}">
@endpush

@push('scripts')
{{-- Dedicated Public Projects Marketplace JS (GSAP Animations, Instant Search, Sorting) --}}
<script src="{{ asset('assets/js/projects.js') }}"></script>
@endpush

@section('content')
<div class="dm-projects-page">

    <!-- Ambient Glowing Background Elements & Subtle Grid -->
    <div class="dm-projects-ambient-mesh" aria-hidden="true">
        <div class="dm-proj-glow-orb glow-purple"></div>
        <div class="dm-proj-glow-orb glow-blue"></div>
        <div class="dm-proj-glow-orb glow-cyan"></div>
        <div class="dm-projects-grid-overlay"></div>
        <div class="dm-projects-code-glyphs">
            <span class="dm-proj-glyph" style="top: 14%; left: 5%;">&lt;/&gt;</span>
            <span class="dm-proj-glyph" style="top: 26%; right: 7%;">{ }</span>
            <span class="dm-proj-glyph" style="top: 48%; left: 3%;">$()</span>
            <span class="dm-proj-glyph" style="top: 68%; right: 6%;">//</span>
            <span class="dm-proj-glyph" style="top: 86%; left: 6%;">#marketplace</span>
        </div>
    </div>

    <!-- ==========================================================================
         1. MARKETPLACE HERO SECTION
         ========================================================================== -->
    <header class="dm-projects-hero" aria-label="Marketplace Header">
        <div class="container-xl position-relative z-2">
            <div class="row align-items-center gy-5">

                <!-- Left Column: Eyebrow, Headings, Subtitle & Quick Stats -->
                <div class="col-lg-6">
                    <div class="dm-projects-eyebrow-wrap mb-3">
                        <div class="dm-projects-eyebrow">
                            <span class="dm-eyebrow-radar-dot"></span>
                            <span>DEVMARKET MARKETPLACE</span>
                        </div>
                    </div>

                    <h1 class="dm-projects-hero-title">
                        Discover Your Next <br>
                        <span class="dm-gradient-text">Ready-to-Build</span> Project
                    </h1>

                    <p class="dm-projects-hero-subtitle">
                        Explore ready-to-use software projects built by developers and find the perfect foundation for your next idea.
                    </p>

                    <!-- Marketplace Quick Stats -->
                    <div class="dm-projects-hero-stats">
                        <div class="dm-proj-stat-chip">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path>
                            </svg>
                            <span>Verified <strong>Source Code</strong></span>
                        </div>
                        <div class="dm-proj-stat-chip">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="12" r="10"></circle>
                                <polyline points="12 6 12 12 14 14"></polyline>
                            </svg>
                            <span>Instant <strong>Downloads</strong></span>
                        </div>
                    </div>
                </div>

                <!-- Right Column: Developer Code Window Mockup (CSS/HTML only) -->
                <div class="col-lg-6 dm-projects-hero-visual-wrap">
                    <!-- Floating Developer Symbols -->
                    <div class="dm-floating-code-chip chip-top-left">&lt;/&gt;</div>
                    <div class="dm-floating-code-chip chip-bottom-right">{ }</div>
                    <div class="dm-floating-code-chip chip-top-right">$</div>

                    <div class="dm-projects-code-window">
                        <!-- Code Window Header -->
                        <div class="dm-code-window-header">
                            <div class="dm-code-window-dots" aria-hidden="true">
                                <span class="dm-code-dot dot-red"></span>
                                <span class="dm-code-dot dot-yellow"></span>
                                <span class="dm-code-dot dot-green"></span>
                            </div>
                            <div class="dm-code-window-file">App\Http\Controllers\Marketplace.php</div>
                            <div class="dm-code-window-branch">
                                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                                    <line x1="6" y1="3" x2="6" y2="15"></line>
                                    <circle cx="18" cy="6" r="3"></circle>
                                    <circle cx="6" cy="18" r="3"></circle>
                                    <path d="M18 9a9 9 0 0 1-9 9"></path>
                                </svg>
                                <span>main</span>
                            </div>
                        </div>

                        <!-- Code Window Body -->
                        <div class="dm-code-window-body">
                            <div class="dm-code-snippet">
                                <div class="dm-code-line">
                                    <span class="dm-code-num">1</span>
                                    <span><span class="dm-code-kw">use</span> <span class="dm-code-cls">App\Models\Project</span>;</span>
                                </div>
                                <div class="dm-code-line">
                                    <span class="dm-code-num">2</span>
                                    <span><span class="dm-code-kw">public function</span> <span class="dm-code-fn">explore</span>() {</span>
                                </div>
                                <div class="dm-code-line">
                                    <span class="dm-code-num">3</span>
                                    <span>&nbsp;&nbsp;<span class="dm-code-kw">return</span> <span class="dm-code-cls">Project</span>::<span class="dm-code-fn">where</span>(<span class="dm-code-str">'status'</span>, <span class="dm-code-str">'approved'</span>)</span>
                                </div>
                                <div class="dm-code-line">
                                    <span class="dm-code-num">4</span>
                                    <span>&nbsp;&nbsp;&nbsp;&nbsp;-&gt;<span class="dm-code-fn">with</span>(<span class="dm-code-str">'category'</span>)-&gt;<span class="dm-code-fn">latest</span>();</span>
                                </div>
                                <div class="dm-code-line">
                                    <span class="dm-code-num">5</span>
                                    <span>}</span>
                                </div>
                            </div>

                            <!-- Built With Tech Stack Tags -->
                            <div class="dm-code-stack-strip">
                                <span class="dm-code-tech-tag tag-laravel">Laravel 11</span>
                                <span class="dm-code-tech-tag tag-php">PHP 8.2+</span>
                                <span class="dm-code-tech-tag tag-mysql">MySQL</span>
                                <span class="dm-code-tech-tag tag-bootstrap">Bootstrap 5.3</span>
                            </div>

                            <!-- Status Footer -->
                            <div class="dm-code-status-row">
                                <span>Architecture: Production-Ready</span>
                                <span class="dm-code-status-ready">
                                    <span class="dm-code-status-dot"></span>
                                    <span>Active Marketplace</span>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </header>

    <!-- ==========================================================================
         2. SEARCH + FILTER TOOLBAR
         ========================================================================== -->
    <section class="dm-projects-toolbar-section" aria-label="Marketplace Search and Filters">
        <div class="container-xl position-relative z-3">
            <div class="dm-projects-toolbar-box">
                <div class="row align-items-center g-3">

                    <!-- Left: Large Search Input -->
                    <div class="col-lg-6 col-md-5">
                        <div class="dm-projects-search-wrap">
                            <span class="dm-projects-search-icon" aria-hidden="true">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                    <circle cx="11" cy="11" r="8"></circle>
                                    <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                                </svg>
                            </span>
                            <input 
                                type="search" 
                                id="dmProjectsSearchInput" 
                                class="dm-projects-search-input" 
                                placeholder="Search projects by title or description…" 
                                aria-label="Search projects">
                            <button type="button" class="dm-projects-search-clear-btn" id="dmProjectsSearchClear" title="Clear Search" aria-label="Clear Search">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                    <line x1="18" y1="6" x2="6" y2="18"></line>
                                    <line x1="6" y1="6" x2="18" y2="18"></line>
                                </svg>
                            </button>
                        </div>
                    </div>

                    <!-- Right: Category Dropdown & Sort Dropdown -->
                    <div class="col-lg-6 col-md-7">
                        <div class="dm-projects-filter-group">
                            
                            <!-- Category Filter Dropdown (Dynamically Populated by JS from loaded cards) -->
                            <div class="dm-select-wrap">
                                <select class="dm-projects-select" id="dmProjectsCategorySelect" aria-label="Filter by Category">
                                    <option value="all">All Categories</option>
                                </select>
                                <span class="dm-select-chevron" aria-hidden="true">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                                        <polyline points="6 9 12 15 18 9"></polyline>
                                    </svg>
                                </span>
                            </div>

                            <!-- Sort Dropdown -->
                            <div class="dm-select-wrap">
                                <select class="dm-projects-select" id="dmProjectsSortSelect" aria-label="Sort Projects">
                                    <option value="newest">Newest</option>
                                    <option value="price-low">Price: Low to High</option>
                                    <option value="price-high">Price: High to Low</option>
                                </select>
                                <span class="dm-select-chevron" aria-hidden="true">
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
         3. PROJECT GRID SECTION
         ========================================================================== -->
    <section class="dm-projects-grid-section" id="projectsGridSection" aria-label="Projects Listing">
        <div class="container-xl position-relative z-2">

            <!-- Section Header & Count -->
            <div class="dm-projects-section-header">
                <div>
                    <h2 class="dm-projects-section-title">Explore Projects</h2>
                    <p class="dm-projects-section-subtitle">
                        Discover verified source code, scalable templates, and production systems ready to build upon.
                    </p>
                </div>

                <div class="dm-projects-count-badge">
                    <span id="dmVisibleProjectsCount"><strong>{{ $projects->total() ?? count($projects) }}</strong></span>
                    <span>Projects Available</span>
                </div>
            </div>

            <!-- Dynamic Project Grid (Desktop: 3-4 cols, Tablet: 2 cols, Mobile: 1 col) -->
            <div class="row g-4 dm-projects-grid-row" id="dmProjectsGridRow">

                @forelse($projects as $project)
                <div class="col-xl-4 col-lg-4 col-md-6 col-12 dm-project-card-col"
                     data-project-title="{{ strtolower($project->title ?? '') }}"
                     data-project-desc="{{ strtolower($project->description ?? '') }}"
                     data-project-category="{{ strtolower($project->category->name ?? '') }}"
                     data-project-price="{{ floatval($project->price ?? 0) }}"
                     data-project-date="{{ isset($project->created_at) ? $project->created_at->timestamp : 0 }}">

                    <div class="dm-project-card">
                        
                        <!-- Thumbnail Area -->
                        <div class="dm-project-image-wrap">
                            @php
                                $thumbPath = $project->thumbnail ?? null;
                            @endphp

                            @if(!empty($thumbPath))
                                @php
                                    $imgUrl = str_starts_with($thumbPath, 'http') ? $thumbPath : (file_exists(public_path('uploads/projects/' . $thumbPath)) ? asset('uploads/projects/' . $thumbPath) : asset($thumbPath));
                                @endphp
                                <img src="{{ $imgUrl }}" alt="{{ $project->title }}" class="dm-project-thumb-img" loading="lazy">
                            @else
                                <!-- High-quality CSS Fallback Project Preview -->
                                <div class="dm-project-fallback-preview">
                                    <div class="dm-project-fallback-mesh" aria-hidden="true"></div>
                                    <div class="dm-project-fallback-content">
                                        <div class="dm-project-fallback-symbol">&lt;/&gt;</div>
                                        <span class="dm-project-fallback-cat">{{ $project->category->name ?? 'Software Project' }}</span>
                                    </div>
                                </div>
                            @endif

                            <!-- Category Badge on Thumbnail -->
                            @if(isset($project->category->name))
                                @php
                                    $catSlug = $project->category->slug ?? null;
                                    $catUrl = $catSlug && \Illuminate\Support\Facades\Route::has('categories.show') ? route('categories.show', $catSlug) : '#';
                                @endphp
                                <a href="{{ $catUrl }}" class="dm-project-category-badge" title="View {{ $project->category->name }} category">
                                    <svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                                        <rect x="3" y="3" width="7" height="7"></rect>
                                        <rect x="14" y="3" width="7" height="7"></rect>
                                        <rect x="14" y="14" width="7" height="7"></rect>
                                        <rect x="3" y="14" width="7" height="7"></rect>
                                    </svg>
                                    <span>{{ $project->category->name }}</span>
                                </a>
                            @endif

                            <!-- Demo URL (if available) -->
                            @if(!empty($project->demo_url))
                                <a href="{{ $project->demo_url }}" target="_blank" rel="noopener noreferrer" class="dm-project-demo-link" title="Open Live Demo">
                                    <span>Live Demo ↗</span>
                                </a>
                            @endif
                        </div>

                        <!-- Content Area -->
                        <div class="dm-project-content-wrap">
                            
                            <!-- Title -->
                            <h3 class="dm-project-title">
                                {{ $project->title }}
                            </h3>

                            <!-- Short Description Preview -->
                            <p class="dm-project-desc">
                                {{ Str::limit($project->description ?? 'Production-ready software project with clean architecture and documentation.', 120) }}
                            </p>

                            <!-- Technology / Metadata Row -->
                            <div class="dm-project-meta-row">
                                <span class="dm-project-tech-chip">Verified Code</span>
                                <span class="dm-project-tech-chip">Clean Docs</span>
                                @if(isset($project->category->name))
                                    <span class="dm-project-tech-chip">{{ $project->category->name }}</span>
                                @endif
                            </div>

                            <!-- Footer Row: Price & CTA -->
                            <div class="dm-project-footer-row">
                                <div class="dm-project-price-box">
                                    <span class="dm-price-caption">Price</span>
                                    <span class="dm-price-amount">
                                        @php
                                            $curr = strtoupper($project->currency ?? 'INR');
                                            $symbol = match($curr) {
                                                'INR' => '₹',
                                                'USD' => '$',
                                                'EUR' => '€',
                                                'GBP' => '£',
                                                'AED' => 'AED ',
                                                'AUD' => 'A$',
                                                'CAD' => 'CA$',
                                                default => $curr . ' '
                                            };
                                        @endphp
                                        {{ $symbol }}{{ number_format((float)$project->price, 2) }}
                                    </span>
                                </div>

                                {{-- View Project CTA (Using safe route check or prepared anchor for future details route) --}}
                                @php
                                    $projectDetailsUrl = '#';
                                    if (\Illuminate\Support\Facades\Route::has('projects.show')) {
                                        $projectDetailsUrl = route('projects.show', $project->slug ?? $project->id);
                                    } elseif (\Illuminate\Support\Facades\Route::has('project.show')) {
                                        $projectDetailsUrl = route('project.show', $project->slug ?? $project->id);
                                    }
                                @endphp
                                <a href="{{ $projectDetailsUrl }}" class="dm-project-cta-btn" title="View details for {{ $project->title }}">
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
                <!-- 4. EMPTY STATE (When no approved projects exist) -->
                <div class="col-12">
                    <div class="dm-projects-empty-state">
                        <div class="dm-projects-empty-icon-wrap" aria-hidden="true">
                            <svg width="34" height="34" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <rect x="2" y="3" width="20" height="14" rx="2" ry="2"></rect>
                                <line x1="8" y1="21" x2="16" y2="21"></line>
                                <line x1="12" y1="17" x2="12" y2="21"></line>
                            </svg>
                        </div>
                        <h3 class="dm-projects-empty-title">No Projects Found</h3>
                        <p class="dm-projects-empty-desc">
                            New projects are being added regularly. Check back soon or explore another category.
                        </p>
                        @if(\Illuminate\Support\Facades\Route::has('categories'))
                        <a href="{{ route('categories') }}" class="dm-projects-empty-btn">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                                <rect x="3" y="3" width="7" height="7"></rect>
                                <rect x="14" y="3" width="7" height="7"></rect>
                                <rect x="14" y="14" width="7" height="7"></rect>
                                <rect x="3" y="14" width="7" height="7"></rect>
                            </svg>
                            <span>Explore Categories</span>
                        </a>
                        @elseif(\Illuminate\Support\Facades\Route::has('categories.index'))
                        <a href="{{ route('categories.index') }}" class="dm-projects-empty-btn">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                                <rect x="3" y="3" width="7" height="7"></rect>
                                <rect x="14" y="3" width="7" height="7"></rect>
                                <rect x="14" y="14" width="7" height="7"></rect>
                                <rect x="3" y="14" width="7" height="7"></rect>
                            </svg>
                            <span>Explore Categories</span>
                        </a>
                        @endif
                    </div>
                </div>
                @endforelse

            </div>

            <!-- Frontend Search Empty State (Hidden by default, shown when query filters all cards) -->
            <div id="dmProjectsEmptySearch" style="display: none;">
                <div class="dm-projects-empty-state">
                    <div class="dm-projects-empty-icon-wrap" aria-hidden="true">
                        <svg width="34" height="34" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="11" cy="11" r="8"></circle>
                            <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                        </svg>
                    </div>
                    <h3 class="dm-projects-empty-title">No Matching Projects</h3>
                    <p class="dm-projects-empty-desc">
                        No projects match your current search or category filter. Try clearing your filters.
                    </p>
                    <button type="button" class="dm-projects-empty-btn" id="dmEmptyStateClearSearch">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                            <line x1="18" y1="6" x2="6" y2="18"></line>
                            <line x1="6" y1="6" x2="18" y2="18"></line>
                        </svg>
                        <span>Clear Filters</span>
                    </button>
                </div>
            </div>

            <!-- ======================================================================
                 5. PAGINATION
                 ====================================================================== -->
            @if(method_exists($projects, 'hasPages') && $projects->hasPages())
            <div class="dm-projects-pagination-wrap">
                {{ $projects->links() }}
            </div>
            @endif

        </div>
    </section>

    <!-- ==========================================================================
         6. BOTTOM CTA
         ========================================================================== -->
    <section class="dm-projects-cta-section" aria-label="Sell Projects Call to Action">
        <div class="container-xl position-relative z-2">
            <div class="dm-projects-cta-card">
                <div class="dm-cta-content">
                    <div class="dm-cta-eyebrow">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                            <circle cx="12" cy="12" r="10"></circle>
                            <line x1="12" y1="8" x2="12" y2="12"></line>
                            <line x1="12" y1="16" x2="12.01" y2="16"></line>
                        </svg>
                        <span>MONETIZE YOUR CODE</span>
                    </div>

                    <h2 class="dm-cta-title">
                        Have Something Worth Selling?
                    </h2>

                    <p class="dm-cta-description">
                        Turn your software project into a product and reach developers looking for their next solution.
                    </p>

                    @php
                        // Start Selling button links to developer project creation route if available
                        $startSellingUrl = \Illuminate\Support\Facades\Route::has('projects.create') 
                            ? route('projects.create') 
                            : (\Illuminate\Support\Facades\Route::has('login') ? route('login') : '#');
                    @endphp
                    <a href="{{ $startSellingUrl }}" class="dm-cta-btn-primary">
                        <span>Start Selling</span>
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="5" y1="12" x2="19" y2="12"></line>
                            <polyline points="12 5 19 12 12 19"></polyline>
                        </svg>
                    </a>
                </div>
            </div>
        </div>
    </section>

</div>
@endsection
