@extends('layouts.app')

@section('title', 'My Wishlist — DevMarket Lite')
@section('body_class', 'dm-page-developer-dashboard')

@push('styles')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
<link rel="stylesheet" href="{{ asset('assets/css/developer-dashboard.css') }}">
<link rel="stylesheet" href="{{ asset('assets/css/buyer/wishlist.css') }}">
@endpush

@section('content')
<div class="dm-developer-dashboard-page">
    {{-- Ambient Mesh Background --}}
    <div class="dm-dev-mesh" aria-hidden="true">
        <div class="dm-dev-glow-orb glow-indigo"></div>
        <div class="dm-dev-glow-orb glow-purple"></div>
        <div class="dm-dev-glow-orb glow-cyan"></div>
        <div class="dm-dev-grid-overlay"></div>
    </div>

    {{-- Breadcrumb --}}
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
                    <li class="dm-dev-breadcrumb-separator" aria-hidden="true"><i class="bi bi-chevron-right"></i></li>
                    <li class="dm-dev-breadcrumb-item">
                        <a href="{{ route('buyer.dashboard') }}" class="dm-dev-breadcrumb-link">Buyer Dashboard</a>
                    </li>
                    <li class="dm-dev-breadcrumb-separator" aria-hidden="true"><i class="bi bi-chevron-right"></i></li>
                    <li class="dm-dev-breadcrumb-item dm-dev-breadcrumb-current" aria-current="page">
                        <span>My Wishlist</span>
                    </li>
                </ol>
            </nav>
        </div>
    </div>

    {{-- Hero Header --}}
    <section class="dm-dev-header-hero mb-4">
        <div class="container-xl">
            <div class="dm-dev-hero-card">
                <div class="dm-dev-hero-flex">
                    <div class="dm-dev-hero-main">
                        <div class="d-inline-flex align-items-center justify-content-center rounded-4 flex-shrink-0"
                             style="width: 64px; height: 64px; background: linear-gradient(135deg, #fff1f2, #ffe4e6); border: 1px solid #fecdd3;">
                            <i class="bi bi-heart-fill text-danger fs-3"></i>
                        </div>
                        <div class="dm-dev-hero-text">
                            <div class="dm-dev-badge-eyebrow">
                                <span class="dm-dev-badge-dot"></span>
                                <span>SAVED COLLECTION</span>
                            </div>
                            <h1 class="dm-dev-hero-title">
                                My <span class="dm-gradient-text">Wishlist</span>
                            </h1>
                            <p class="dm-dev-hero-desc mb-0">
                                <span id="dmWishlistPageTotal" class="fw-bold text-dark">{{ $wishlists->total() }}</span> saved project(s) ready to review or purchase anytime.
                            </p>
                        </div>
                    </div>

                    <div class="dm-dev-hero-actions">
                        <a href="{{ route('projects.index') }}" class="dm-btn-primary">
                            <i class="bi bi-grid-fill"></i>
                            <span>Browse Projects</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Wishlist Grid / Empty State --}}
    <section class="container-xl pb-5 position-relative" style="z-index: 2;">
        <div id="dmWishlistEmptyState" class="dm-wishlist-empty text-center" style="{{ $wishlists->isEmpty() ? '' : 'display: none;' }}">
            <div class="dm-wishlist-empty-illustration" aria-hidden="true">
                <svg viewBox="0 0 120 120" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <circle cx="60" cy="60" r="52" fill="url(#dmWlBg)"/>
                    <rect x="30" y="36" width="60" height="50" rx="12" fill="#FFFFFF" stroke="#E2E8F0" stroke-width="2"/>
                    <path d="M44 36V32C44 24.268 50.268 18 58 18H62C69.732 18 76 24.268 76 32V36" stroke="#6366F1" stroke-width="3" stroke-linecap="round"/>
                    <path d="M60 72.5L58.4 71.05C52.7 65.88 49 62.52 49 58.4C49 55.04 51.64 52.4 55 52.4C56.9 52.4 58.72 53.28 60 54.68C61.28 53.28 63.1 52.4 65 52.4C68.36 52.4 71 55.04 71 58.4C71 62.52 67.3 65.88 61.6 71.05L60 72.5Z" fill="#F43F5E" fill-opacity="0.16" stroke="#F43F5E" stroke-width="2.2" stroke-linejoin="round"/>
                    <circle cx="90" cy="34" r="4" fill="#818CF8"/>
                    <circle cx="28" cy="76" r="3" fill="#38BDF8"/>
                    <defs>
                        <linearGradient id="dmWlBg" x1="12" y1="12" x2="108" y2="108" gradientUnits="userSpaceOnUse">
                            <stop stop-color="#EEF2FF"/>
                            <stop offset="1" stop-color="#FFF1F2"/>
                        </linearGradient>
                    </defs>
                </svg>
            </div>
            <h2 class="h3 fw-bold text-dark mb-2">Your Wishlist is Empty</h2>
            <p class="text-muted mb-4 mx-auto" style="max-width: 440px; line-height: 1.65;">
                Looks like you haven't saved any projects yet. Explore our marketplace and discover projects worth keeping.
            </p>
            <a href="{{ route('projects.index') }}" class="dm-btn-primary d-inline-flex align-items-center gap-2 px-4 py-2 rounded-pill">
                <span>Browse Projects &rarr;</span>
            </a>
        </div>

        @if($wishlists->isNotEmpty())
            <div class="row g-4" id="dmWishlistGrid">
                @foreach($wishlists as $wishlist)
                    @php
                        $project = $wishlist->project;
                        if (!$project) continue;
                        $thumbUrl = $project->thumbnail_url;
                    @endphp
                    <div class="col-md-6 col-lg-4 dm-wishlist-card-col">
                        <div class="dm-wishlist-card h-100 d-flex flex-column">
                            <div class="dm-wishlist-thumb">
                                @if($thumbUrl)
                                    <img src="{{ $thumbUrl }}" alt="{{ $project->title }}" class="w-100 h-100 object-fit-cover">
                                @else
                                    <div class="w-100 h-100 d-flex flex-column align-items-center justify-content-center text-white-50">
                                        <i class="bi bi-code-slash fs-1 mb-1"></i>
                                        <span class="small">{{ $project->category->name ?? 'Software' }}</span>
                                    </div>
                                @endif

                                @if($project->category)
                                    <span class="badge position-absolute top-0 start-0 m-3 px-2 py-1 rounded-pill"
                                          style="background: rgba(15, 23, 42, 0.72); backdrop-filter: blur(6px); font-size: 0.72rem; font-weight: 600;">
                                        {{ $project->category->name }}
                                    </span>
                                @endif

                                <button
                                    type="button"
                                    class="btn rounded-circle position-absolute top-0 end-0 m-3 shadow-sm dm-wishlist-heart-btn dm-wishlist-toggle-btn is-wishlisted"
                                    data-project-id="{{ $project->id }}"
                                    data-wishlisted="1"
                                    data-remove-card="1"
                                    data-store-url="{{ route('buyer.wishlist.store', $project->id) }}"
                                    data-destroy-url="{{ route('buyer.wishlist.destroy', $project->id) }}"
                                    title="Remove from Wishlist"
                                    aria-label="Remove from Wishlist"
                                >
                                    <i class="bi bi-heart-fill text-danger"></i>
                                </button>
                            </div>

                            <div class="p-4 d-flex flex-column flex-grow-1">
                                <h5 class="fw-bold text-dark mb-1 text-truncate" title="{{ $project->title }}">{{ $project->title }}</h5>
                                <p class="text-muted small mb-3 d-flex align-items-center gap-1">
                                    <i class="bi bi-person-circle"></i>
                                    <span>by <strong class="text-dark fw-semibold">{{ $project->developer->name ?? 'Developer' }}</strong></span>
                                </p>

                                @if($project->technologies && $project->technologies->isNotEmpty())
                                    <div class="d-flex flex-wrap gap-1 mb-3">
                                        @foreach($project->technologies->take(3) as $tech)
                                            <span class="badge bg-light text-dark border px-2 py-1" style="font-size: 0.72rem; font-weight: 600;">
                                                @if($tech->icon)<i class="{{ $tech->icon }} me-1 text-primary"></i>@endif
                                                {{ $tech->name }}
                                            </span>
                                        @endforeach
                                    </div>
                                @endif

                                <div class="mt-auto pt-3 border-top d-flex align-items-center justify-content-between">
                                    <div>
                                        <span class="d-block text-muted" style="font-size: 0.7rem; text-transform: uppercase; letter-spacing: 0.04em;">Price</span>
                                        <span class="fw-bold text-primary fs-6">
                                            {{ strtoupper($project->currency ?? 'INR') }} {{ number_format((float) $project->price, 2) }}
                                        </span>
                                    </div>
                                    <a href="{{ route('project.show', $project->slug) }}" class="btn btn-sm btn-primary rounded-pill px-3 py-2 fw-semibold d-inline-flex align-items-center gap-1">
                                        <span>View Project</span>
                                        <i class="bi bi-arrow-right"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            @if($wishlists->hasPages())
                <div class="mt-4">
                    {{ $wishlists->links() }}
                </div>
            @endif
        @endif
    </section>
</div>
@endsection
