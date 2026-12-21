@extends('layouts.app')

@section('title', ($project->title ?? 'Project Details') . ' — DevMarket Lite')
@section('body_class', 'dm-page-project-details')

@push('styles')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
<link rel="stylesheet" href="{{ asset('assets/css/project-details.css') }}">
@endpush

@push('scripts')
<script src="{{ asset('assets/js/project-details.js') }}"></script>
@endpush

@section('content')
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
        'SGD' => 'S$',
        'JPY' => '¥',
        default => $curr . ' '
    };
    $priceVal = (float) ($project->price ?? 0);
    $formattedPrice = fmod($priceVal, 1.0) !== 0.0
        ? number_format($priceVal, 2)
        : number_format($priceVal, 0);

    $category = $project->category;
    $parentCategory = $category?->parent;
    $categoryUrl = ($category && $category->slug && \Illuminate\Support\Facades\Route::has('categories.show'))
        ? route('categories.show', $category->slug)
        : route('categories');
    $parentCategoryUrl = ($parentCategory && $parentCategory->slug && \Illuminate\Support\Facades\Route::has('categories.show'))
        ? route('categories.show', $parentCategory->slug)
        : null;

    // Build unified gallery image list (ordered gallery images, falling back to thumbnail_url)
    $galleryItems = collect();
    if ($project->images && $project->images->count() > 0) {
        foreach ($project->images as $img) {
            $path = $img->image_path;
            $url = str_starts_with($path, 'http')
                ? $path
                : (str_starts_with($path, 'uploads/projects/') ? asset($path) : asset('uploads/projects/' . $path));
            $galleryItems->push([
                'url' => $url,
                'is_primary' => (bool) $img->is_primary,
                'alt' => $project->title . ' Screenshot',
            ]);
        }
    } elseif (!empty($project->thumbnail_url)) {
        $galleryItems->push([
            'url' => $project->thumbnail_url,
            'is_primary' => true,
            'alt' => $project->title . ' Preview',
        ]);
    }

    // Put primary image first
    $primaryGalleryIndex = $galleryItems->search(fn ($item) => $item['is_primary'] === true);
    if ($primaryGalleryIndex === false) {
        $primaryGalleryIndex = 0;
    }
    $primaryImage = $galleryItems->get($primaryGalleryIndex);

    $technologies = $project->technologies ?? collect();
    $hasDemo = !empty($project->demo_url)
        && filter_var($project->demo_url, FILTER_VALIDATE_URL) !== false
        && in_array(strtolower((string) parse_url($project->demo_url, PHP_URL_SCHEME)), ['http', 'https'], true);
    $hasSourceZip = !empty($project->source_zip);
    $zipSizeBytes = (int) ($project->source_zip_size_bytes ?? 0);
    $formattedZipSize = null;
    if ($zipSizeBytes > 0) {
        if ($zipSizeBytes >= 1048576) {
            $formattedZipSize = number_format($zipSizeBytes / 1048576, 2) . ' MB';
        } elseif ($zipSizeBytes >= 1024) {
            $formattedZipSize = number_format($zipSizeBytes / 1024, 1) . ' KB';
        } else {
            $formattedZipSize = $zipSizeBytes . ' B';
        }
    }
    $developer = $project->developer;
    $developerApprovedCount = $developer?->approved_projects_count ?? null;
@endphp

<div class="dm-pdp-page">
    <!-- Breadcrumb Bar -->
    <div class="dm-pdp-breadcrumb-bar">
        <div class="container-xl">
            <nav aria-label="Breadcrumb navigation">
                <ol class="dm-pdp-breadcrumb">
                    <li>
                        <a href="{{ \Illuminate\Support\Facades\Route::has('home.index') ? route('home.index') : url('/') }}">
                            <i class="bi bi-house-door" aria-hidden="true"></i>
                            <span>Home</span>
                        </a>
                    </li>
                    <li class="dm-pdp-bc-sep" aria-hidden="true"><i class="bi bi-chevron-right"></i></li>
                    <li>
                        <a href="{{ route('projects.index') }}">Projects</a>
                    </li>
                    @if($parentCategory && $parentCategoryUrl)
                        <li class="dm-pdp-bc-sep" aria-hidden="true"><i class="bi bi-chevron-right"></i></li>
                        <li>
                            <a href="{{ $parentCategoryUrl }}">{{ $parentCategory->name }}</a>
                        </li>
                    @endif
                    @if($category)
                        <li class="dm-pdp-bc-sep" aria-hidden="true"><i class="bi bi-chevron-right"></i></li>
                        <li>
                            <a href="{{ $categoryUrl }}">{{ $category->name }}</a>
                        </li>
                    @endif
                    <li class="dm-pdp-bc-sep" aria-hidden="true"><i class="bi bi-chevron-right"></i></li>
                    <li class="dm-pdp-bc-current" aria-current="page">{{ $project->title }}</li>
                </ol>
            </nav>
        </div>
    </div>

    <!-- Main Two-Column Product Container -->
    <section class="dm-pdp-main-section" aria-label="Product Details">
        <div class="container-xl">
            <div class="dm-pdp-layout">

                <!-- ==========================================================
                     LEFT COLUMN (~65%): Hero Identity, Gallery, Stack, Specs, Developer
                     ========================================================== -->
                <div class="dm-pdp-primary-col">

                    <!-- Product Hero Header -->
                    <header class="dm-pdp-hero-header">
                        <div class="dm-pdp-badges-row">
                            <a href="{{ $categoryUrl }}" class="dm-pdp-cat-pill">
                                <span class="dm-pdp-cat-dot" aria-hidden="true"></span>
                                <span>
                                    @if($parentCategory)
                                        {{ $parentCategory->name }} &middot; {{ $category->name }}
                                    @else
                                        {{ $category->name ?? 'Software Project' }}
                                    @endif
                                </span>
                            </a>
                            <span class="dm-pdp-status-pill">
                                <i class="bi bi-patch-check-fill" aria-hidden="true"></i>
                                <span>Approved Listing</span>
                            </span>
                        </div>

                        <h1 class="dm-pdp-title">{{ $project->title }}</h1>

                        <p class="dm-pdp-lead">
                            {{ Str::limit($project->description ?? 'Production-ready software codebase built with clean architecture.', 210) }}
                        </p>
                    </header>

                    <!-- Main Product Gallery -->
                    <div class="dm-pdp-gallery-card" id="dmPdpGallery" data-gallery-count="{{ $galleryItems->count() }}">
                        <div class="dm-pdp-gallery-stage">
                            @if($primaryImage)
                                <button type="button"
                                        class="dm-pdp-stage-btn"
                                        id="dmPdpLightboxTrigger"
                                        aria-label="Enlarge project preview image">
                                    <img src="{{ $primaryImage['url'] }}"
                                         alt="{{ $primaryImage['alt'] }}"
                                         class="dm-pdp-stage-img"
                                         id="mainProjectPreviewImage">
                                    <span class="dm-pdp-zoom-pill">
                                        <i class="bi bi-arrows-fullscreen" aria-hidden="true"></i>
                                        <span>Expand</span>
                                    </span>
                                </button>

                                @if($galleryItems->count() > 1)
                                    <button type="button" class="dm-pdp-nav-btn dm-pdp-nav-prev" id="dmPdpPrevBtn" aria-label="Previous screenshot">
                                        <i class="bi bi-chevron-left" aria-hidden="true"></i>
                                    </button>
                                    <button type="button" class="dm-pdp-nav-btn dm-pdp-nav-next" id="dmPdpNextBtn" aria-label="Next screenshot">
                                        <i class="bi bi-chevron-right" aria-hidden="true"></i>
                                    </button>
                                    <span class="dm-pdp-counter-pill" id="dmPdpCounter">
                                        {{ $primaryGalleryIndex + 1 }} / {{ $galleryItems->count() }}
                                    </span>
                                @endif
                            @else
                                <div class="dm-pdp-fallback-stage">
                                    <div class="dm-pdp-fallback-grid" aria-hidden="true"></div>
                                    <div class="dm-pdp-fallback-inner">
                                        <div class="dm-pdp-fallback-code">&lt;/&gt;</div>
                                        <div class="dm-pdp-fallback-title">{{ $project->title }}</div>
                                        <div class="dm-pdp-fallback-sub">{{ $category->name ?? 'Software Architecture' }}</div>
                                    </div>
                                </div>
                            @endif
                        </div>

                        @if($galleryItems->count() > 1)
                            <div class="dm-pdp-thumbs-strip" role="list" aria-label="Project screenshots">
                                @foreach($galleryItems as $idx => $item)
                                    <button type="button"
                                            role="listitem"
                                            class="dm-pdp-thumb-btn {{ $idx === $primaryGalleryIndex ? 'is-active' : '' }}"
                                            data-gallery-index="{{ $idx }}"
                                            data-gallery-src="{{ $item['url'] }}"
                                            data-gallery-alt="{{ $item['alt'] }}"
                                            aria-label="View screenshot {{ $idx + 1 }}"
                                            aria-pressed="{{ $idx === $primaryGalleryIndex ? 'true' : 'false' }}">
                                        <img src="{{ $item['url'] }}" alt="Thumbnail {{ $idx + 1 }}" loading="lazy">
                                        @if($item['is_primary'])
                                            <span class="dm-pdp-thumb-cover">Cover</span>
                                        @endif
                                    </button>
                                @endforeach
                            </div>
                        @endif
                    </div>

                    <!-- Confirmed Technology Stack -->
                    @if($technologies->count() > 0)
                        <section class="dm-pdp-card" aria-labelledby="pdp-tech-heading">
                            <div class="dm-pdp-card-head">
                                <h2 class="dm-pdp-card-title" id="pdp-tech-heading">
                                    <i class="bi bi-stack text-primary" aria-hidden="true"></i>
                                    <span>Confirmed Technology Stack</span>
                                </h2>
                                <span class="dm-pdp-card-count">{{ $technologies->count() }} {{ Str::plural('technology', $technologies->count()) }}</span>
                            </div>
                            <div class="dm-pdp-tech-list">
                                @foreach($technologies as $tech)
                                    <a href="{{ route('projects.index', ['technology' => $tech->slug]) }}" class="dm-pdp-tech-pill">
                                        @if(!empty($tech->icon))
                                            <i class="{{ $tech->icon }}" aria-hidden="true"></i>
                                        @else
                                            <span class="dm-pdp-tech-dot" aria-hidden="true"></span>
                                        @endif
                                        <span>{{ $tech->name }}</span>
                                    </a>
                                @endforeach
                            </div>
                        </section>
                    @endif

                    <!-- About This Project -->
                    <section class="dm-pdp-card" aria-labelledby="pdp-about-heading">
                        <div class="dm-pdp-card-head">
                            <h2 class="dm-pdp-card-title" id="pdp-about-heading">
                                <i class="bi bi-file-text text-primary" aria-hidden="true"></i>
                                <span>About This Project</span>
                            </h2>
                        </div>
                        <div class="dm-pdp-description">
                            @if(!empty($project->description))
                                {!! nl2br(e($project->description)) !!}
                            @else
                                <p class="text-secondary mb-0">No detailed description provided for this project.</p>
                            @endif
                        </div>
                    </section>

                    <!-- Project Specifications Grid (Single Consolidated Source of Metadata) -->
                    <section class="dm-pdp-card" aria-labelledby="pdp-specs-heading">
                        <div class="dm-pdp-card-head">
                            <h2 class="dm-pdp-card-title" id="pdp-specs-heading">
                                <i class="bi bi-sliders2 text-primary" aria-hidden="true"></i>
                                <span>Project Specifications</span>
                            </h2>
                        </div>
                        <dl class="dm-pdp-specs-grid">
                            <div class="dm-pdp-spec-item">
                                <dt>Category</dt>
                                <dd>
                                    <a href="{{ $categoryUrl }}" class="dm-pdp-spec-link">
                                        @if($parentCategory)
                                            {{ $parentCategory->name }} / {{ $category->name }}
                                        @else
                                            {{ $category->name ?? 'Software' }}
                                        @endif
                                    </a>
                                </dd>
                            </div>
                            <div class="dm-pdp-spec-item">
                                <dt>Listing Price</dt>
                                <dd>{{ $symbol }}{{ $formattedPrice }} ({{ $curr }})</dd>
                            </div>
                            <div class="dm-pdp-spec-item">
                                <dt>Live Demo</dt>
                                <dd>
                                    @if($hasDemo)
                                        <a href="{{ $project->demo_url }}" target="_blank" rel="noopener noreferrer" class="dm-pdp-spec-badge is-success">
                                            Available ↗
                                        </a>
                                    @else
                                        <span class="dm-pdp-spec-badge is-muted">Not Provided</span>
                                    @endif
                                </dd>
                            </div>
                            <div class="dm-pdp-spec-item">
                                <dt>Source Archive</dt>
                                <dd>
                                    @if($hasSourceZip)
                                        <span class="dm-pdp-spec-badge is-success">
                                            Verified Archive{{ $formattedZipSize ? ' (' . $formattedZipSize . ')' : '' }}
                                        </span>
                                    @else
                                        <span class="dm-pdp-spec-badge is-muted">Pending Archive</span>
                                    @endif
                                </dd>
                            </div>
                            <div class="dm-pdp-spec-item">
                                <dt>Published</dt>
                                <dd>{{ $project->created_at?->format('M d, Y') ?? '—' }}</dd>
                            </div>
                            <div class="dm-pdp-spec-item">
                                <dt>Last Updated</dt>
                                <dd>{{ $project->updated_at?->format('M d, Y') ?? '—' }}</dd>
                            </div>
                        </dl>
                    </section>

                    <!-- Buyer FAQ & Licensing Accordion (Grounded in Platform Behavior) -->
                    <section class="dm-pdp-card" aria-labelledby="pdp-faq-heading">
                        <div class="dm-pdp-card-head">
                            <h2 class="dm-pdp-card-title" id="pdp-faq-heading">
                                <i class="bi bi-question-circle text-primary" aria-hidden="true"></i>
                                <span>Frequently Asked Questions</span>
                            </h2>
                        </div>
                        <div class="accordion dm-pdp-faq-accordion" id="dmPdpFaqAccordion">
                            <div class="accordion-item">
                                <h3 class="accordion-header">
                                    <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#pdpFaq1" aria-expanded="true" aria-controls="pdpFaq1">
                                        How is the source code delivered?
                                    </button>
                                </h3>
                                <div id="pdpFaq1" class="accordion-collapse collapse show" data-bs-parent="#dmPdpFaqAccordion">
                                    <div class="accordion-body">
                                        Source archives are stored in private cloud/local storage and are never exposed via permanent public URLs. Once checkout is enabled and an order is verified, authorized buyers receive time-limited download access.
                                    </div>
                                </div>
                            </div>
                            <div class="accordion-item">
                                <h3 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#pdpFaq2" aria-expanded="false" aria-controls="pdpFaq2">
                                        Can I preview the project before inquiring?
                                    </button>
                                </h3>
                                <div id="pdpFaq2" class="accordion-collapse collapse" data-bs-parent="#dmPdpFaqAccordion">
                                    <div class="accordion-body">
                                        @if($hasDemo)
                                            Yes — this project includes an interactive <a href="{{ $project->demo_url }}" target="_blank" rel="noopener noreferrer">Live Demo</a> provided by the developer, along with screenshot previews above.
                                        @else
                                            You can inspect the project screenshots above and review the confirmed technology stack, or contact the developer directly for a walkthrough.
                                        @endif
                                    </div>
                                </div>
                            </div>
                            <div class="accordion-item">
                                <h3 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#pdpFaq3" aria-expanded="false" aria-controls="pdpFaq3">
                                        How can I contact the developer with technical questions?
                                    </button>
                                </h3>
                                <div id="pdpFaq3" class="accordion-collapse collapse" data-bs-parent="#dmPdpFaqAccordion">
                                    <div class="accordion-body">
                                        Signed-in users can click <strong>Contact Developer</strong> to send a direct message inside DevMarket Lite regarding customization, setup, or licensing.
                                    </div>
                                </div>
                            </div>
                        </div>
                    </section>

                    <!-- Verified Reviews & Ratings -->
                    <section class="dm-pdp-card" id="reviews" aria-labelledby="pdp-reviews-heading">
                        <div class="dm-pdp-card-head">
                            <h2 class="dm-pdp-card-title" id="pdp-reviews-heading">
                                <i class="bi bi-star-fill text-warning" aria-hidden="true"></i>
                                <span>Verified Reviews &amp; Ratings</span>
                            </h2>
                            <span class="dm-pdp-card-count">{{ $totalReviews ?? 0 }} {{ \Illuminate\Support\Str::plural('review', $totalReviews ?? 0) }}</span>
                        </div>

                        @if(($totalReviews ?? 0) > 0)
                            <div class="row g-3 align-items-center mb-4 pb-3 border-bottom">
                                <div class="col-sm-4 text-center">
                                    <div class="display-5 fw-black text-dark mb-0">{{ number_format($averageRating, 1) }}</div>
                                    <div class="text-warning small mb-1">
                                        @for($s = 1; $s <= 5; $s++)
                                            <i class="bi {{ $s <= round($averageRating) ? 'bi-star-fill' : 'bi-star' }}" aria-hidden="true"></i>
                                        @endfor
                                    </div>
                                    <div class="text-secondary small">Based on {{ $totalReviews }} verified {{ \Illuminate\Support\Str::plural('purchase', $totalReviews) }}</div>
                                </div>
                                <div class="col-sm-8">
                                    @foreach($ratingDistribution as $star => $dist)
                                        <div class="d-flex align-items-center gap-2 mb-1 small">
                                            <span class="text-nowrap fw-semibold" style="width: 44px;">{{ $star }} ★</span>
                                            <div class="progress flex-grow-1" style="height: 8px;">
                                                <div class="progress-bar bg-warning" role="progressbar" style="width: {{ $dist['percent'] }}%;" aria-valuenow="{{ $dist['percent'] }}" aria-valuemin="0" aria-valuemax="100"></div>
                                            </div>
                                            <span class="text-secondary text-end" style="width: 28px;">{{ $dist['count'] }}</span>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @else
                            <div class="text-center py-4 mb-3 bg-light rounded-4">
                                <i class="bi bi-chat-square-text fs-3 text-secondary d-block mb-2" aria-hidden="true"></i>
                                <p class="fw-semibold text-dark mb-1">No reviews yet</p>
                                <p class="text-secondary small mb-0">Verified buyers who purchase this project can share their feedback here.</p>
                            </div>
                        @endif

                        @if($canReview ?? false)
                            <form action="{{ route('reviews.store', $project->id) }}" method="POST" class="p-3 bg-light rounded-4 mb-4">
                                @csrf
                                <h3 class="h6 fw-bold text-dark mb-2">Write a Verified Review</h3>
                                <div class="mb-2">
                                    <label for="dmReviewRating" class="form-label small fw-semibold">Rating (1–5)</label>
                                    <select name="rating" id="dmReviewRating" class="form-select form-select-sm" required style="max-width: 180px;">
                                        <option value="5">5 — Excellent</option>
                                        <option value="4">4 — Very Good</option>
                                        <option value="3">3 — Good</option>
                                        <option value="2">2 — Fair</option>
                                        <option value="1">1 — Poor</option>
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label for="dmReviewComment" class="form-label small fw-semibold">Comment (optional)</label>
                                    <textarea name="comment" id="dmReviewComment" rows="3" class="form-control form-control-sm" maxlength="1500" placeholder="Share your experience with the codebase and documentation..."></textarea>
                                </div>
                                <button type="submit" class="btn btn-dark btn-sm rounded-pill px-4 fw-semibold">Submit Review</button>
                            </form>
                        @elseif(!empty($buyerReview))
                            <div class="p-3 border rounded-4 mb-4 bg-light">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <span class="fw-bold small text-dark">Your Review</span>
                                    <form action="{{ route('reviews.destroy', $buyerReview->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-link btn-sm text-danger p-0 text-decoration-none">Delete</button>
                                    </form>
                                </div>
                                <form action="{{ route('reviews.update', $buyerReview->id) }}" method="POST">
                                    @csrf
                                    @method('PUT')
                                    <div class="mb-2">
                                        <select name="rating" class="form-select form-select-sm" required style="max-width: 180px;">
                                            @for($r = 5; $r >= 1; $r--)
                                                <option value="{{ $r }}" {{ (int)$buyerReview->rating === $r ? 'selected' : '' }}>{{ $r }} Stars</option>
                                            @endfor
                                        </select>
                                    </div>
                                    <div class="mb-2">
                                        <textarea name="comment" rows="2" class="form-control form-control-sm" maxlength="1500">{{ $buyerReview->comment }}</textarea>
                                    </div>
                                    <button type="submit" class="btn btn-outline-dark btn-sm rounded-pill px-3 fw-semibold">Update Review</button>
                                </form>
                            </div>
                        @endif

                        @if(($reviews ?? collect())->count() > 0)
                            <div class="d-flex flex-column gap-3">
                                @foreach($reviews as $rev)
                                    <div class="pb-3 border-bottom">
                                        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-1">
                                            <div class="fw-bold text-dark small">
                                                {{ $rev->buyer?->name ?? 'Verified Buyer' }}
                                                <span class="badge bg-success-subtle text-success-emphasis border border-success-subtle ms-1">Verified Purchase</span>
                                            </div>
                                            <div class="text-secondary small">{{ $rev->created_at?->format('M d, Y') }}</div>
                                        </div>
                                        <div class="text-warning small mb-1">
                                            @for($s = 1; $s <= 5; $s++)
                                                <i class="bi {{ $s <= $rev->rating ? 'bi-star-fill' : 'bi-star' }}" aria-hidden="true"></i>
                                            @endfor
                                        </div>
                                        @if(!empty($rev->comment))
                                            <p class="text-secondary small mb-0">{{ $rev->comment }}</p>
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </section>

                    <!-- Developer Profile Card -->
                    @if($developer)
                        <section class="dm-pdp-developer-card" aria-labelledby="pdp-dev-heading">
                            <div class="dm-pdp-dev-left">
                                <div class="dm-pdp-dev-avatar">
                                    @if(!empty($developer->image) && file_exists(public_path('uploads/' . $developer->image)))
                                        <img src="{{ asset('uploads/' . $developer->image) }}" alt="{{ $developer->name }}">
                                    @else
                                        <span>{{ strtoupper(substr($developer->name ?? 'D', 0, 1)) }}</span>
                                    @endif
                                </div>
                                <div class="dm-pdp-dev-info">
                                    <span class="dm-pdp-dev-eyebrow">Published by Developer</span>
                                    <h2 class="dm-pdp-dev-name" id="pdp-dev-heading">
                                        <a href="{{ route('developers.show', $developer->id) }}">{{ $developer->name }}</a>
                                    </h2>
                                    <p class="dm-pdp-dev-meta">
                                        @if(!is_null($developerApprovedCount))
                                            <span>{{ $developerApprovedCount }} approved {{ Str::plural('project', $developerApprovedCount) }}</span>
                                        @else
                                            <span>DevMarket Lite Contributor</span>
                                        @endif
                                    </p>
                                </div>
                            </div>
                            <div class="dm-pdp-dev-actions">
                                <a href="{{ route('developers.show', $developer->id) }}" class="dm-pdp-btn-outline">
                                    View Profile
                                </a>
                                <button type="button" class="dm-pdp-btn-soft" data-bs-toggle="modal" data-bs-target="#dmContactDeveloperModal">
                                    <i class="bi bi-chat-dots" aria-hidden="true"></i>
                                    <span>Contact</span>
                                </button>
                            </div>
                        </section>
                    @endif

                </div>

                <!-- ==========================================================
                     RIGHT COLUMN (~35%): Sticky Purchase / Action Sidebar
                     ========================================================== -->
                <aside class="dm-pdp-sidebar-col" aria-label="Project Summary and Actions">
                    <div class="dm-pdp-sidebar-card" id="dmProjectPurchaseCard">
                        <div class="dm-pdp-sidebar-top">
                            <span class="dm-pdp-sidebar-label">Marketplace Listing</span>
                            <span class="dm-pdp-sidebar-status">
                                <span class="dm-pdp-live-dot" aria-hidden="true"></span>
                                <span>Approved</span>
                            </span>
                        </div>

                        <div class="dm-pdp-price-box"
                             data-price-container="true"
                             data-base-price="{{ $priceVal }}"
                             data-base-old-price="0"
                             data-base-currency="{{ $curr }}">
                            <span class="dm-pdp-price-caption">Listing Price</span>
                            <div class="dm-pdp-price-value">
                                <span data-project-price="main">{{ $symbol }}{{ $formattedPrice }}</span>
                                <span class="dm-pdp-price-curr">{{ $curr }}</span>
                            </div>
                        </div>

                        <div class="dm-pdp-sidebar-actions">
                            @if(auth('test')->check() && (int) auth('test')->id() === (int) $project->developer_id)
                                <button type="button" class="dm-pdp-cta-primary dm-pdp-cta-disabled" disabled aria-disabled="true" title="You cannot purchase your own project">
                                    <i class="bi bi-person-check" aria-hidden="true"></i>
                                    <span>Your Own Project</span>
                                </button>
                            @else
                                <a href="{{ route('checkout.show', $project->slug) }}" class="dm-pdp-cta-primary">
                                    <i class="bi bi-bag-check" aria-hidden="true"></i>
                                    <span>Buy Now →</span>
                                </a>
                            @endif

                            @if($hasDemo)
                                <a href="{{ $project->demo_url }}" target="_blank" rel="noopener noreferrer" class="dm-pdp-cta-secondary">
                                    <i class="bi bi-box-arrow-up-right" aria-hidden="true"></i>
                                    <span>{{ $project->previewTypeLabel() }}</span>
                                </a>
                            @endif

                            @if($developer)
                                <button type="button"
                                        class="dm-pdp-cta-ghost"
                                        data-bs-toggle="modal"
                                        data-bs-target="#dmContactDeveloperModal">
                                    <i class="bi bi-chat-dots" aria-hidden="true"></i>
                                    <span>Contact Developer</span>
                                </button>
                            @endif

                            @php
                                $authUser = auth('test')->user();
                                $isBuyer = $authUser && $authUser->role === 'buyer';
                                $isWishlisted = $isBuyer ? \App\Models\Wishlist::where('buyer_id', $authUser->id)->where('project_id', $project->id)->exists() : false;
                            @endphp
                            @if(!$authUser || $isBuyer)
                                <button type="button"
                                        class="dm-pdp-cta-ghost dm-wishlist-toggle-btn {{ $isWishlisted ? 'is-wishlisted' : '' }}"
                                        data-project-id="{{ $project->id }}"
                                        data-wishlisted="{{ $isWishlisted ? '1' : '0' }}"
                                        data-guest="{{ $authUser ? '0' : '1' }}"
                                        data-store-url="{{ route('buyer.wishlist.store', $project->id) }}"
                                        data-destroy-url="{{ route('buyer.wishlist.destroy', $project->id) }}"
                                        aria-pressed="{{ $isWishlisted ? 'true' : 'false' }}"
                                        title="{{ $isWishlisted ? 'Remove from Wishlist' : 'Add to Wishlist' }}">
                                    <i class="{{ $isWishlisted ? 'bi bi-heart-fill text-danger' : 'bi bi-heart' }}" aria-hidden="true"></i>
                                    <span>{{ $isWishlisted ? 'Saved in Wishlist' : 'Save to Wishlist' }}</span>
                                </button>
                            @endif
                        </div>

                        <div class="dm-pdp-checkout-note">
                            <i class="bi bi-info-circle" aria-hidden="true"></i>
                            <span>Online cart &amp; payment checkout is not active in this local build. Use <strong>Contact Developer</strong> to inquire about this codebase.</span>
                        </div>

                        <ul class="dm-pdp-sidebar-facts">
                            <li>
                                <i class="bi bi-check-circle-fill text-success" aria-hidden="true"></i>
                                <span>Approved &amp; publicly verified listing</span>
                            </li>
                            @if($hasSourceZip)
                                <li>
                                    <i class="bi bi-check-circle-fill text-success" aria-hidden="true"></i>
                                    <span>Private source code archive attached</span>
                                </li>
                            @endif
                            @if($technologies->count() > 0)
                                <li>
                                    <i class="bi bi-check-circle-fill text-success" aria-hidden="true"></i>
                                    <span>{{ $technologies->count() }} confirmed stack {{ Str::plural('technology', $technologies->count()) }}</span>
                                </li>
                            @endif
                        </ul>
                    </div>
                </aside>

            </div>
        </div>
    </section>

    <!-- Related Projects Section -->
    @if(isset($relatedProjects) && $relatedProjects->count() > 0)
        <section class="dm-pdp-related-section" aria-label="Related Projects">
            <div class="container-xl">
                <div class="dm-pdp-related-head">
                    <div>
                        <h2 class="dm-pdp-related-title">Related Projects</h2>
                        <p class="dm-pdp-related-sub">Explore approved software projects in the same category</p>
                    </div>
                    <a href="{{ route('projects.index') }}" class="dm-pdp-btn-outline">
                        View All Projects →
                    </a>
                </div>

                <div class="dm-marketplace-grid">
                    @foreach($relatedProjects as $relProj)
                        <div class="dm-marketplace-grid-item">
                            <x-project-card :project="$relProj" variant="compact" />
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif
</div>

<!-- Mobile Sticky Bottom Action Bar (<= 767px) -->
<div class="dm-pdp-mobile-bar" aria-label="Quick project action">
    <div class="dm-pdp-mobile-price"
         data-price-container="true"
         data-base-price="{{ $priceVal }}"
         data-base-old-price="0"
         data-base-currency="{{ $curr }}">
        <span class="dm-pdp-mobile-price-label">Price</span>
        <strong data-project-price="main">{{ $symbol }}{{ $formattedPrice }}</strong>
    </div>
    <div class="dm-pdp-mobile-cta">
        @if($hasDemo)
            <a href="{{ $project->demo_url }}" target="_blank" rel="noopener noreferrer" class="dm-pdp-mobile-btn">
                <span>Live Demo ↗</span>
            </a>
        @elseif($developer)
            <button type="button" class="dm-pdp-mobile-btn" data-bs-toggle="modal" data-bs-target="#dmContactDeveloperModal">
                <span>Contact Developer</span>
            </button>
        @else
            <a href="{{ route('projects.index') }}" class="dm-pdp-mobile-btn">
                <span>Browse Projects</span>
            </a>
        @endif
    </div>
</div>

<!-- Accessible Image Lightbox Modal -->
<div class="dm-pdp-lightbox" id="dmPdpLightbox" role="dialog" aria-modal="true" aria-label="Project screenshot viewer" hidden>
    <div class="dm-pdp-lightbox-backdrop" id="dmPdpLightboxBackdrop"></div>
    <div class="dm-pdp-lightbox-dialog">
        <button type="button" class="dm-pdp-lightbox-close" id="dmPdpLightboxClose" aria-label="Close image viewer">
            <i class="bi bi-x-lg" aria-hidden="true"></i>
        </button>

        @if($galleryItems->count() > 1)
            <button type="button" class="dm-pdp-lightbox-nav dm-pdp-lightbox-prev" id="dmPdpLightboxPrev" aria-label="Previous image">
                <i class="bi bi-chevron-left" aria-hidden="true"></i>
            </button>
            <button type="button" class="dm-pdp-lightbox-nav dm-pdp-lightbox-next" id="dmPdpLightboxNext" aria-label="Next image">
                <i class="bi bi-chevron-right" aria-hidden="true"></i>
            </button>
        @endif

        <img src="" alt="" class="dm-pdp-lightbox-img" id="dmPdpLightboxImg">
        <div class="dm-pdp-lightbox-caption" id="dmPdpLightboxCounter"></div>
    </div>
</div>

<!-- Contact Developer Modal -->
@if($developer)
<div class="modal fade" id="dmContactDeveloperModal" tabindex="-1" aria-labelledby="dmContactDeveloperModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 20px;">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-bold" id="dmContactDeveloperModalLabel">Contact {{ $developer->name }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            @if(auth('test')->check())
                <form action="{{ route('messages.start') }}" method="POST">
                    @csrf
                    <input type="hidden" name="developer_id" value="{{ $project->developer_id }}">
                    <input type="hidden" name="project_id" value="{{ $project->id }}">
                    <div class="modal-body py-3">
                        <p class="text-muted fs-13 mb-3">Send a direct message regarding <strong>{{ $project->title }}</strong>. The developer will receive an instant notification.</p>
                        <div class="mb-3">
                            <label for="dmContactMessageBody" class="form-label fw-semibold fs-13 text-dark">Your Message</label>
                            <textarea id="dmContactMessageBody" name="body" class="form-control" rows="4" placeholder="Hi! I have a question about this project..." required style="border-radius: 12px; font-size: 0.9rem;"></textarea>
                        </div>
                    </div>
                    <div class="modal-footer border-0 pt-0">
                        <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary rounded-pill px-4 fw-semibold">
                            <i class="bi bi-send me-1" aria-hidden="true"></i> Send Message
                        </button>
                    </div>
                </form>
            @else
                <div class="modal-body py-3">
                    <p class="text-muted mb-3">Please sign in to send a direct message to <strong>{{ $developer->name }}</strong> regarding <strong>{{ $project->title }}</strong>.</p>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Close</button>
                    @if(\Illuminate\Support\Facades\Route::has('login'))
                        <a href="{{ route('login') }}" class="btn btn-primary rounded-pill px-4 fw-semibold">Sign In to Message</a>
                    @endif
                </div>
            @endif
        </div>
    </div>
</div>
@endif
@endsection
