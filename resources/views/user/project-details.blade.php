@extends('layouts.app')

@section('title', ($project->title ?? 'Project Details') . ' — DevMarket Lite')
@section('body_class', 'dm-page-project-details')

@push('styles')
{{-- Bootstrap Icons CDN for rich developer category & marketplace icons --}}
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
{{-- Dedicated Project Details CSS --}}
<link rel="stylesheet" href="{{ asset('assets/css/project-details.css') }}">
@endpush

@push('scripts')
{{-- Dedicated Project Details Interactive JS (GSAP Animations, Smooth Scroll, Actions) --}}
<script src="{{ asset('assets/js/project-details.js') }}"></script>
@endpush

@section('content')
<div class="dm-project-details-page">

    <!-- Ambient Glowing Background Elements & Subtle Grid -->
    <div class="dm-project-details-mesh" aria-hidden="true">
        <div class="dm-proj-glow-orb glow-purple"></div>
        <div class="dm-proj-glow-orb glow-blue"></div>
        <div class="dm-proj-glow-orb glow-cyan"></div>
        <div class="dm-project-details-grid-overlay"></div>
        <div class="dm-project-details-code-glyphs">
            <span class="dm-proj-glyph" style="top: 8%; left: 4%;">&lt;/&gt;</span>
            <span class="dm-proj-glyph" style="top: 22%; right: 6%;">{ }</span>
            <span class="dm-proj-glyph" style="top: 44%; left: 3%;">$()</span>
            <span class="dm-proj-glyph" style="top: 66%; right: 5%;">//</span>
            <span class="dm-proj-glyph" style="top: 85%; left: 5%;">#release</span>
        </div>
    </div>

    <!-- ==========================================================================
         1. BREADCRUMB
         ========================================================================== -->
    <div class="dm-project-details-breadcrumb-wrap">
        <div class="container-xl">
            <nav aria-label="Breadcrumb navigation">
                <ol class="dm-project-details-breadcrumb m-0 p-0 list-unstyled">
                    <li class="dm-project-details-breadcrumb-item">
                        <a href="{{ \Illuminate\Support\Facades\Route::has('home.index') ? route('home.index') : url('/') }}" class="dm-project-details-breadcrumb-link">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
                                <polyline points="9 22 9 12 15 12 15 22"></polyline>
                            </svg>
                            <span>Home</span>
                        </a>
                    </li>
                    <li class="dm-project-details-breadcrumb-separator" aria-hidden="true">
                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="9 18 15 12 9 6"></polyline>
                        </svg>
                    </li>
                    <li class="dm-project-details-breadcrumb-item">
                        <a href="{{ route('projects.index') }}" class="dm-project-details-breadcrumb-link">
                            <span>Projects</span>
                        </a>
                    </li>
                    <li class="dm-project-details-breadcrumb-separator" aria-hidden="true">
                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="9 18 15 12 9 6"></polyline>
                        </svg>
                    </li>
                    <li class="dm-project-details-breadcrumb-item dm-project-details-breadcrumb-current" aria-current="page">
                        <span>{{ $project->title }}</span>
                    </li>
                </ol>
            </nav>
        </div>
    </div>

    <!-- ==========================================================================
         2 & 3. PROJECT HERO & BROWSER PREVIEW
         ========================================================================== -->
    <header class="dm-project-details-hero" aria-label="Project Hero">
        <div class="container-xl position-relative z-2">
            <div class="row align-items-center gy-5">

                <!-- LEFT COLUMN: Project Thumbnail / Browser Preview -->
                <div class="col-lg-6">
                    <div class="dm-project-preview-wrap">
                        <div class="dm-project-preview-window">
                            <!-- Browser Window Chrome Frame -->
                            <div class="dm-project-preview-chrome">
                                <div class="dm-project-preview-dots" aria-hidden="true">
                                    <span class="dm-preview-dot dot-red"></span>
                                    <span class="dm-preview-dot dot-yellow"></span>
                                    <span class="dm-preview-dot dot-green"></span>
                                </div>
                                <div class="dm-project-preview-address">
                                    <span class="dm-project-preview-address-icon" aria-hidden="true">
                                        <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                                            <rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect>
                                            <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
                                        </svg>
                                    </span>
                                    <span>devmarket.lite/projects/{{ $project->slug ?? 'preview' }}</span>
                                </div>
                                <div class="dm-project-preview-badge">
                                    <span>Preview</span>
                                </div>
                            </div>

                            <!-- Preview Viewport -->
                            <div class="dm-project-preview-viewport">
                                @php
                                    $thumbnail = $project->thumbnail ?? null;
                                @endphp

                                @if(!empty($thumbnail))
                                    @php
                                        $thumbnailUrl = str_starts_with($thumbnail, 'http') ? $thumbnail : (file_exists(public_path('uploads/projects/' . $thumbnail)) ? asset('uploads/projects/' . $thumbnail) : asset($thumbnail));
                                    @endphp
                                    <img src="{{ $thumbnailUrl }}" 
                                         alt="{{ $project->title }}" 
                                         class="dm-project-preview-image" 
                                         loading="lazy">
                                @else
                                    <!-- High-grade CSS/HTML Fallback Browser Preview -->
                                    <div class="dm-project-preview-fallback">
                                        <div class="dm-project-fallback-grid" aria-hidden="true"></div>
                                        <div class="dm-project-fallback-top">
                                            <span class="dm-project-fallback-tag">
                                                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                                                    <polyline points="16 18 22 12 16 6"></polyline>
                                                    <polyline points="8 6 2 12 8 18"></polyline>
                                                </svg>
                                                <span>{{ $project->category->name ?? 'Software Architecture' }}</span>
                                            </span>
                                            <span class="dm-fallback-punct">// devmarket-verified</span>
                                        </div>

                                        <div class="dm-project-fallback-code">
                                            <div class="dm-fallback-code-line">
                                                <span class="dm-fallback-code-num">01</span>
                                                <span><span class="dm-fallback-keyword">namespace</span> App\Core;</span>
                                            </div>
                                            <div class="dm-fallback-code-line">
                                                <span class="dm-fallback-code-num">02</span>
                                                <span><span class="dm-fallback-keyword">class</span> <span class="dm-fallback-fn">{{ Str::studly(Str::slug($project->title ?? 'SoftwareProject')) }}</span> <span class="dm-fallback-keyword">implements</span> SystemContract {</span>
                                            </div>
                                            <div class="dm-fallback-code-line">
                                                <span class="dm-fallback-code-num">03</span>
                                                <span>&nbsp;&nbsp;<span class="dm-fallback-keyword">public function</span> <span class="dm-fallback-fn">launch</span>(): <span class="dm-fallback-str">bool</span> {</span>
                                            </div>
                                            <div class="dm-fallback-code-line">
                                                <span class="dm-fallback-code-num">04</span>
                                                <span>&nbsp;&nbsp;&nbsp;&nbsp;<span class="dm-fallback-keyword">return</span> <span class="dm-fallback-var">$status</span> === <span class="dm-fallback-str">'ready'</span>;</span>
                                            </div>
                                            <div class="dm-fallback-code-line">
                                                <span class="dm-fallback-code-num">05</span>
                                                <span>&nbsp;&nbsp;}</span>
                                            </div>
                                            <div class="dm-fallback-code-line">
                                                <span class="dm-fallback-code-num">06</span>
                                                <span>}</span>
                                            </div>
                                        </div>

                                        <div class="dm-project-fallback-footer">
                                            <span><strong>DevMarket Lite</strong> Engine</span>
                                            <span>Production Codebase</span>
                                        </div>
                                    </div>
                                @endif

                                @if(!empty($project->category->name))
                                    <div class="dm-project-preview-chip">
                                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                                            <rect x="3" y="3" width="7" height="7"></rect>
                                            <rect x="14" y="3" width="7" height="7"></rect>
                                            <rect x="14" y="14" width="7" height="7"></rect>
                                            <rect x="3" y="14" width="7" height="7"></rect>
                                        </svg>
                                        <span>{{ $project->category->name }}</span>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                <!-- RIGHT COLUMN: Project Metadata & CTA -->
                <div class="col-lg-6">
                    <div class="dm-project-details-hero-content">
                        
                        <!-- Category Badge -->
                        <div class="dm-project-details-eyebrow-wrap">
                            @php
                                $categorySlug = $project->category->slug ?? null;
                                $categoryUrl = ($categorySlug && \Illuminate\Support\Facades\Route::has('categories.show')) 
                                    ? route('categories.show', $categorySlug) 
                                    : '#';
                            @endphp
                            <a href="{{ $categoryUrl }}" class="dm-project-details-category-badge" title="Browse {{ $project->category->name ?? 'Category' }} Projects">
                                <span class="dm-category-badge-dot"></span>
                                <span>{{ $project->category->name ?? 'Software Project' }}</span>
                            </a>
                        </div>

                        <!-- Project Title -->
                        <h1 class="dm-project-details-title">
                            {{ $project->title }}
                        </h1>

                        <!-- Short Description -->
                        <p class="dm-project-details-short-desc">
                            {{ $project->description ?? 'No description available for this project.' }}
                        </p>

                        <!-- Price Highlight -->
                        <div class="dm-project-details-hero-price-wrap">
                            <span class="dm-project-details-price-label">Price:</span>
                            <div class="dm-project-details-hero-price">
                                <span class="dm-project-details-hero-currency">{{ $project->currency }}</span>
                                <span>{{ $project->price }}</span>
                                <span class="dm-project-details-price-badge">One-time License</span>
                            </div>
                        </div>

                        <!-- Hero Actions -->
                        <div class="dm-project-details-hero-actions">
                            {{-- Primary CTA: Buy This Project --}}
                            <a href="#dmProjectPurchaseCard" id="dmHeroBuyBtn" class="dm-project-details-btn-primary">
                                <span>Buy This Project →</span>
                            </a>

                            {{-- Secondary CTA: Live Demo (Only shown if demo_url exists) --}}
                            @if(!empty($project->demo_url))
                                <a href="{{ $project->demo_url }}" target="_blank" rel="noopener noreferrer" class="dm-project-details-btn-secondary" title="Explore live interactive demo">
                                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3">
                                        <path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"></path>
                                        <polyline points="15 3 21 3 21 9"></polyline>
                                        <line x1="10" y1="14" x2="21" y2="3"></line>
                                    </svg>
                                    <span>Live Demo ↗</span>
                                </a>
                            @endif
                        </div>

                        <!-- Micro Trust Highlights -->
                        <div class="dm-project-details-hero-trust">
                            <div class="dm-project-trust-item">
                                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                                    <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path>
                                </svg>
                                <span>Verified Source Code</span>
                            </div>
                            <div class="dm-project-trust-item">
                                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                                    <circle cx="12" cy="12" r="10"></circle>
                                    <polyline points="12 6 12 12 14 14"></polyline>
                                </svg>
                                <span>Instant Access</span>
                            </div>
                            <div class="dm-project-trust-item">
                                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                                    <polyline points="20 6 9 17 4 12"></polyline>
                                </svg>
                                <span>Approved Status</span>
                            </div>
                        </div>

                    </div>
                </div>

            </div>
        </div>
    </header>

    <!-- ==========================================================================
         MAIN BODY: CONTENT (COL-LG-8) & STICKY PURCHASE SIDEBAR (COL-LG-4)
         ========================================================================== -->
    <section class="dm-project-details-body-section" aria-label="Project Details and Specifications">
        <div class="container-xl position-relative z-2">
            <div class="row gy-4">

                <!-- ==============================================================
                     LEFT COLUMN: Information Panel, Description, Details & Developer
                     ============================================================== -->
                <div class="col-lg-8">

                    <!-- 4. PROJECT INFORMATION -->
                    <div class="dm-project-details-card dm-project-info-panel-card">
                        <h2 class="dm-project-details-section-title">
                            <span class="dm-project-section-icon-wrap" aria-hidden="true">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                                    <circle cx="12" cy="12" r="10"></circle>
                                    <line x1="12" y1="16" x2="12" y2="12"></line>
                                    <line x1="12" y1="8" x2="12.01" y2="8"></line>
                                </svg>
                            </span>
                            <span>Project Information</span>
                        </h2>

                        <div class="dm-project-info-grid">
                            <!-- Category -->
                            <div class="dm-project-info-pill">
                                <span class="dm-project-info-label">Category</span>
                                <span class="dm-project-info-value">{{ $project->category->name ?? 'Software' }}</span>
                            </div>

                            <!-- Price -->
                            <div class="dm-project-info-pill">
                                <span class="dm-project-info-label">Price</span>
                                <span class="dm-project-info-value">{{ $project->price }}</span>
                            </div>

                            <!-- Currency -->
                            <div class="dm-project-info-pill">
                                <span class="dm-project-info-label">Currency</span>
                                <span class="dm-project-info-value">{{ $project->currency }}</span>
                            </div>

                            <!-- Published -->
                            <div class="dm-project-info-pill">
                                <span class="dm-project-info-label">Published</span>
                                <span class="dm-project-info-value">{{ $project->created_at->format('M d, Y') }}</span>
                            </div>

                            <!-- Status -->
                            <div class="dm-project-info-pill">
                                <span class="dm-project-info-label">Status</span>
                                <span class="dm-project-status-badge">
                                    <span class="dm-status-dot"></span>
                                    <span>Approved</span>
                                </span>
                            </div>
                        </div>
                    </div>

                    <!-- 5. ABOUT THIS PROJECT (DESCRIPTION) -->
                    <div class="dm-project-details-card dm-project-description-card">
                        <h2 class="dm-project-details-section-title">
                            <span class="dm-project-section-icon-wrap" aria-hidden="true">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                                    <polyline points="14 2 14 8 20 8"></polyline>
                                    <line x1="16" y1="13" x2="8" y2="13"></line>
                                    <line x1="16" y1="17" x2="8" y2="17"></line>
                                    <polyline points="10 9 9 9 8 9"></polyline>
                                </svg>
                            </span>
                            <span>About This Project</span>
                        </h2>

                        <div class="dm-project-details-description-body">
                            @if(!empty($project->description))
                                {!! nl2br(e($project->description)) !!}
                            @else
                                <p class="dm-project-empty-desc">No description available for this project.</p>
                            @endif
                        </div>
                    </div>

                    <!-- 6. PROJECT DETAILS (METADATA GRID) -->
                    <div class="dm-project-details-card dm-project-metadata-card">
                        <h2 class="dm-project-details-section-title">
                            <span class="dm-project-section-icon-wrap" aria-hidden="true">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                                    <polyline points="4 7 4 4 20 4 20 7"></polyline>
                                    <line x1="9" y1="20" x2="15" y2="20"></line>
                                    <line x1="12" y1="4" x2="12" y2="20"></line>
                                </svg>
                            </span>
                            <span>Project Details</span>
                        </h2>

                        <div class="dm-project-details-meta-grid">
                            <!-- Project Type -->
                            <div class="dm-project-meta-item">
                                <div class="dm-project-meta-item-left">
                                    <span class="dm-project-meta-icon" aria-hidden="true">
                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                                            <rect x="2" y="3" width="20" height="14" rx="2" ry="2"></rect>
                                            <line x1="8" y1="21" x2="16" y2="21"></line>
                                            <line x1="12" y1="17" x2="12" y2="21"></line>
                                        </svg>
                                    </span>
                                    <span class="dm-project-meta-item-label">Project Type</span>
                                </div>
                                <span class="dm-project-meta-item-value">Software Project</span>
                            </div>

                            <!-- Category -->
                            <div class="dm-project-meta-item">
                                <div class="dm-project-meta-item-left">
                                    <span class="dm-project-meta-icon" aria-hidden="true">
                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                                            <rect x="3" y="3" width="7" height="7"></rect>
                                            <rect x="14" y="3" width="7" height="7"></rect>
                                            <rect x="14" y="14" width="7" height="7"></rect>
                                            <rect x="3" y="14" width="7" height="7"></rect>
                                        </svg>
                                    </span>
                                    <span class="dm-project-meta-item-label">Category</span>
                                </div>
                                <span class="dm-project-meta-item-value">{{ $project->category->name ?? 'Software' }}</span>
                            </div>

                            <!-- Currency -->
                            <div class="dm-project-meta-item">
                                <div class="dm-project-meta-item-left">
                                    <span class="dm-project-meta-icon" aria-hidden="true">
                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                                            <circle cx="12" cy="12" r="10"></circle>
                                            <path d="M16 8h-6a2 2 0 1 0 0 4h4a2 2 0 1 1 0 4H8"></path>
                                            <line x1="12" y1="6" x2="12" y2="8"></line>
                                            <line x1="12" y1="16" x2="12" y2="18"></line>
                                        </svg>
                                    </span>
                                    <span class="dm-project-meta-item-label">Currency</span>
                                </div>
                                <span class="dm-project-meta-item-value">{{ $project->currency }}</span>
                            </div>

                            <!-- Price -->
                            <div class="dm-project-meta-item">
                                <div class="dm-project-meta-item-left">
                                    <span class="dm-project-meta-icon" aria-hidden="true">
                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                                            <line x1="12" y1="1" x2="12" y2="23"></line>
                                            <path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path>
                                        </svg>
                                    </span>
                                    <span class="dm-project-meta-item-label">Price</span>
                                </div>
                                <span class="dm-project-meta-item-value">{{ $project->price }}</span>
                            </div>

                            <!-- Demo Availability -->
                            <div class="dm-project-meta-item">
                                <div class="dm-project-meta-item-left">
                                    <span class="dm-project-meta-icon" aria-hidden="true">
                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                                            <polygon points="5 3 19 12 5 21 5 3"></polygon>
                                        </svg>
                                    </span>
                                    <span class="dm-project-meta-item-label">Demo</span>
                                </div>
                                <span class="dm-project-meta-item-value">
                                    @if(!empty($project->demo_url))
                                        <span class="dm-demo-available-badge">Available</span>
                                    @else
                                        <span class="dm-demo-unavailable-badge">Not Available</span>
                                    @endif
                                </span>
                            </div>

                            <!-- Status -->
                            <div class="dm-project-meta-item">
                                <div class="dm-project-meta-item-left">
                                    <span class="dm-project-meta-icon" aria-hidden="true">
                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                                            <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                                            <polyline points="22 4 12 14.01 9 11.01"></polyline>
                                        </svg>
                                    </span>
                                    <span class="dm-project-meta-item-label">Status</span>
                                </div>
                                <span class="dm-project-meta-item-value">
                                    <span class="dm-project-status-badge">
                                        <span class="dm-status-dot"></span>
                                        <span>Approved</span>
                                    </span>
                                </span>
                            </div>
                        </div>
                    </div>

                    <!-- 7. DEVELOPER CARD -->
                    {{--
                        ======================================================================
                        DEVELOPER SECTION
                        The Project model provides $project->developer_id, but there is NO
                        confirmed developer relationship yet (e.g. $project->developer->name).
                        TODO: Connect developer relationship once confirmed in the backend:
                              - $project->developer->name
                              - $project->developer->avatar
                              - $project->developer->github_url / portfolio
                        ======================================================================
                    --}}
                    <div class="dm-project-developer-card">
                        <div class="dm-project-developer-inner">
                            <div class="dm-project-developer-left">
                                <div class="dm-project-developer-avatar" aria-hidden="true">
                                    @if(!empty($project->developer->image) && file_exists(public_path('uploads/' . $project->developer->image)))
                                        <img src="{{ asset('uploads/' . $project->developer->image) }}" alt="{{ $project->developer->name }}" style="width:100%;height:100%;border-radius:50%;object-fit:cover;">
                                    @else
                                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                            <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                                            <circle cx="12" cy="7" r="4"></circle>
                                        </svg>
                                    @endif
                                </div>
                                <div class="dm-project-developer-info">
                                    <span class="dm-project-developer-badge">Published by Developer</span>
                                    <h3 class="dm-project-developer-title">{{ $project->developer->name ?? 'Verified Developer' }}</h3>
                                    <p class="dm-project-developer-sub">Verified contributor on DevMarket Lite</p>
                                </div>
                            </div>
                            <div class="dm-project-developer-right">
                                <button type="button" class="btn btn-sm btn-outline-primary rounded-pill px-3 py-1 fw-semibold d-inline-flex align-items-center gap-1" data-bs-toggle="modal" data-bs-target="#dmContactDeveloperModal">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path>
                                    </svg>
                                    <span>Contact</span>
                                </button>
                            </div>
                        </div>
                    </div>

                </div>

                <!-- ==============================================================
                     RIGHT COLUMN: 8. PURCHASE CARD (STICKY DESKTOP)
                     ============================================================== -->
                <div class="col-lg-4 dm-project-purchase-sidebar">
                    <div class="dm-project-purchase-card" id="dmProjectPurchaseCard">

                        <!-- Top Badge Row -->
                        <div class="dm-project-purchase-badge-row">
                            <span class="dm-project-purchase-license-pill">Full Source License</span>
                            <span class="dm-project-purchase-status-dot">
                                <span></span>
                                <span>Approved</span>
                            </span>
                        </div>

                        <!-- Project Title in Purchase Card -->
                        <h2 class="dm-project-purchase-title">
                            {{ $project->title }}
                        </h2>

                        <!-- Price Box -->
                        <div class="dm-project-purchase-price-box">
                            <span class="dm-project-purchase-price-label">Price</span>
                            <div class="dm-project-purchase-amount-wrap">
                                <span class="dm-project-purchase-currency">{{ $project->currency }}</span>
                                <span class="dm-project-purchase-amount">{{ $project->price }}</span>
                            </div>
                        </div>

                        <!-- Purchase CTAs -->
                        <div class="dm-project-purchase-actions">
                            {{--
                                TODO: Wire up to purchase checkout route once implemented:
                                e.g. route('checkout.project', $project->slug)
                            --}}
                            <button type="button" class="dm-project-purchase-btn-buy" id="dmBuyNowBtn" data-action="placeholder">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3">
                                    <circle cx="9" cy="21" r="1"></circle>
                                    <circle cx="20" cy="21" r="1"></circle>
                                    <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path>
                                </svg>
                                <span>Buy Now</span>
                            </button>

                            {{--
                                TODO: Wire up to wishlist toggle route once implemented:
                                e.g. route('wishlist.toggle', $project->id)
                            --}}
                            <button type="button" class="dm-project-purchase-btn-wishlist" id="dmWishlistBtn">
                                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                                    <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path>
                                </svg>
                                <span>Add to Wishlist</span>
                            </button>

                            {{-- 9. LIVE DEMO (in Purchase Card if available) --}}
                            @if(!empty($project->demo_url))
                                <a href="{{ $project->demo_url }}" target="_blank" rel="noopener noreferrer" class="dm-project-purchase-btn-demo" title="Open live interactive preview in a new tab">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3">
                                        <path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"></path>
                                        <polyline points="15 3 21 3 21 9"></polyline>
                                        <line x1="10" y1="14" x2="21" y2="3"></line>
                                    </svg>
                                    <span>View Live Demo ↗</span>
                                </a>
                            @endif
                        </div>

                        <!-- Trust Features -->
                        <div class="dm-project-purchase-trust-box">
                            <div class="dm-project-purchase-trust-line">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3">
                                    <rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect>
                                    <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
                                </svg>
                                <span>Secure checkout</span>
                            </div>
                            <div class="dm-project-purchase-trust-line">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3">
                                    <polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"></polygon>
                                </svg>
                                <span>Instant access after purchase</span>
                            </div>
                        </div>

                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- ==========================================================================
         10. BOTTOM CTA
         ========================================================================== -->
    <section class="dm-project-cta-section" aria-label="Explore More Projects Call to Action">
        <div class="container-xl position-relative z-2">
            <div class="dm-project-cta-card">
                <div class="dm-project-cta-glow-mesh" aria-hidden="true"></div>
                <div class="dm-project-cta-grid" aria-hidden="true"></div>

                <div class="dm-project-cta-content">
                    <div class="dm-project-cta-eyebrow">
                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                            <polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"></polygon>
                        </svg>
                        <span>DevMarket Marketplace</span>
                    </div>

                    <h2 class="dm-project-cta-title">
                        Looking for your next project?
                    </h2>

                    <p class="dm-project-cta-text">
                        Explore more ready-to-use software projects built by developers.
                    </p>

                    <a href="{{ route('projects.index') }}" class="dm-project-cta-btn">
                        <span>Explore More Projects →</span>
                    </a>
                </div>
            </div>
        </div>
    </section>

</div>

<!-- Contact Developer Modal -->
<div class="modal fade" id="dmContactDeveloperModal" tabindex="-1" aria-labelledby="dmContactDeveloperModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 20px;">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-bold" id="dmContactDeveloperModalLabel">Contact {{ $project->developer->name ?? 'Developer' }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('messages.start') }}" method="POST">
                @csrf
                <input type="hidden" name="developer_id" value="{{ $project->developer_id }}">
                <input type="hidden" name="project_id" value="{{ $project->id }}">
                <div class="modal-body py-3">
                    <p class="text-muted fs-13 mb-3">Send a direct message regarding <strong>{{ $project->title }}</strong>. The developer will receive an instant notification.</p>
                    <div class="mb-3">
                        <label class="form-label fw-semibold fs-13 text-dark">Your Message</label>
                        <textarea name="body" class="form-control" rows="4" placeholder="Hi! I have a question about this project..." required style="border-radius: 12px; font-size: 0.9rem;"></textarea>
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary rounded-pill px-4 fw-semibold">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" class="me-1">
                            <line x1="22" y1="2" x2="11" y2="13"></line>
                            <polygon points="22 2 15 22 11 13 2 9 22 2"></polygon>
                        </svg>
                        Send Message
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
