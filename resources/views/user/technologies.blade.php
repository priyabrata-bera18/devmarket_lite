@extends('layouts.app')

@section('title', 'Technology Catalog — Browse Tech Stacks & Frameworks | DevMarket Lite')
@section('body_class', 'dm-page-technologies')

@push('styles')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
<link rel="stylesheet" href="{{ asset('assets/css/user/technologies.css') }}">
@endpush

@section('content')
<div class="dm-technologies-page pb-5">

    {{-- Breadcrumb --}}
    <div class="container-xl pt-3 pb-2">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0" style="font-size: 0.85rem;">
                <li class="breadcrumb-item"><a href="{{ route('home.index') }}" class="text-decoration-none text-muted">Home</a></li>
                <li class="breadcrumb-item active" aria-current="page">Technologies</li>
            </ol>
        </nav>
    </div>

    {{-- Hero Section --}}
    <section class="dm-tech-hero-section">
        <div class="container-xl">
            <div class="dm-tech-badge-glow">
                <i class="bi bi-stack"></i> Standardized Catalog
            </div>
            <h1 class="display-6 fw-bold mb-3 text-dark">Explore by Technology & Stack</h1>
            <p class="text-muted mx-auto mb-4" style="max-width: 640px;">
                Discover software projects built with industry-standard languages, frameworks, and modern tools verified on DevMarket Lite.
            </p>

            {{-- Search Bar --}}
            <div class="dm-tech-search-container">
                <form action="{{ route('technologies.index') }}" method="GET" class="dm-tech-search-form">
                    <span class="dm-tech-search-icon" aria-hidden="true">
                        <i class="bi bi-search"></i>
                    </span>
                    <input type="text" name="search" class="dm-tech-search-input" value="{{ request('search') }}" placeholder="Search technologies (e.g. Laravel, React, Docker)..." autocomplete="off" aria-label="Search technologies">
                    @if(request('category'))
                        <input type="hidden" name="category" value="{{ request('category') }}">
                    @endif
                    @if(request('sort'))
                        <input type="hidden" name="sort" value="{{ request('sort') }}">
                    @endif
                    <button type="submit" class="dm-tech-search-btn">
                        <span>Search</span>
                    </button>
                    @if(request()->hasAny(['search', 'category', 'sort']))
                        <a href="{{ route('technologies.index') }}" class="dm-tech-reset-btn" title="Reset Filters" aria-label="Reset Filters">
                            <i class="bi bi-x-lg"></i>
                        </a>
                    @endif
                </form>
            </div>

            {{-- Filter Pills by Category --}}
            @if(!empty($availableCategories) && $availableCategories->count() > 0)
                <div class="d-flex align-items-center justify-content-center flex-wrap gap-2 mb-2">
                    <a href="{{ route('technologies.index', request()->only(['search', 'sort'])) }}" class="badge rounded-pill text-decoration-none px-3 py-2 {{ !request('category') || request('category') === 'all' ? 'bg-primary text-white' : 'bg-light text-dark border' }}">
                        All Stacks ({{ $totalActive }})
                    </a>
                    @foreach($availableCategories as $cat)
                        <a href="{{ route('technologies.index', array_merge(request()->only(['search', 'sort']), ['category' => $cat])) }}" class="badge rounded-pill text-decoration-none px-3 py-2 {{ request('category') === $cat ? 'bg-primary text-white' : 'bg-light text-dark border' }}">
                            {{ $cat }}
                        </a>
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    {{-- Main Grid --}}
    <div class="container-xl mt-4">
        <div class="d-flex align-items-center justify-content-between mb-4 flex-wrap gap-2">
            <div class="text-muted small">
                Showing <strong class="text-dark">{{ $technologies->firstItem() ?? 0 }}</strong> to <strong class="text-dark">{{ $technologies->lastItem() ?? 0 }}</strong> of <strong class="text-dark">{{ $technologies->total() }}</strong> active technologies
            </div>
            <div class="d-flex align-items-center gap-2">
                <span class="small text-muted">Sort by:</span>
                <form action="{{ route('technologies.index') }}" method="GET" id="techSortForm" class="m-0">
                    @if(request('search')) <input type="hidden" name="search" value="{{ request('search') }}"> @endif
                    @if(request('category')) <input type="hidden" name="category" value="{{ request('category') }}"> @endif
                    <select name="sort" class="form-select form-select-sm" onchange="document.getElementById('techSortForm').submit();" style="border-radius: 8px;">
                        <option value="name_asc" {{ request('sort') === 'name_asc' ? 'selected' : '' }}>Name (A – Z)</option>
                        <option value="name_desc" {{ request('sort') === 'name_desc' ? 'selected' : '' }}>Name (Z – A)</option>
                        <option value="projects_desc" {{ request('sort') === 'projects_desc' ? 'selected' : '' }}>Most Projects</option>
                        <option value="newest" {{ request('sort') === 'newest' ? 'selected' : '' }}>Recently Added</option>
                    </select>
                </form>
            </div>
        </div>

        <div class="row g-4">
            @forelse($technologies as $tech)
                <div class="col-xl-3 col-lg-4 col-md-6 col-12">
                    <a href="{{ route('projects.index', ['technology' => $tech->slug]) }}" class="dm-tech-grid-card">
                        <div class="d-flex align-items-start justify-content-between">
                            <div class="dm-tech-grid-icon-box">
                                <i class="{{ $tech->icon ?: 'bi bi-code-slash' }}"></i>
                            </div>
                            @if($tech->category)
                                <span class="badge bg-light text-muted border" style="font-size: 0.72rem; font-weight: 600;">
                                    {{ $tech->category }}
                                </span>
                            @endif
                        </div>
                        <h5 class="fw-bold text-dark mb-1">{{ $tech->name }}</h5>
                        <p class="text-muted small mb-3 flex-grow-1" style="line-height: 1.45;">
                            {{ Str::limit($tech->description ?: 'Verified technology used for building production-ready projects.', 85) }}
                        </p>
                        <div class="d-flex align-items-center justify-content-between pt-2 border-top text-muted small">
                            <span class="d-inline-flex align-items-center gap-1">
                                <i class="bi bi-box-seam text-primary"></i>
                                <strong class="text-dark">{{ $tech->projects_count }}</strong> projects
                            </span>
                            <span class="text-primary fw-semibold" style="font-size: 0.8rem;">
                                View Projects &rarr;
                            </span>
                        </div>
                    </a>
                </div>
            @empty
                <div class="col-12 py-5 text-center">
                    <div class="py-5">
                        <i class="bi bi-search text-muted mb-3" style="font-size: 2.5rem; opacity: 0.5;"></i>
                        <h4 class="fw-bold">No technologies found</h4>
                        <p class="text-muted mb-3">No active technologies matched your search criteria.</p>
                        <a href="{{ route('technologies.index') }}" class="btn btn-outline-primary btn-sm px-3">
                            Clear all filters
                        </a>
                    </div>
                </div>
            @endforelse
        </div>

        {{-- Pagination --}}
        @if($technologies->hasPages())
            <div class="d-flex justify-content-center pt-5">
                {{ $technologies->links('pagination::bootstrap-4') }}
            </div>
        @endif
    </div>

</div>
@endsection
