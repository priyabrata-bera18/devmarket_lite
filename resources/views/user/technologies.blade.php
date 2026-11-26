@extends('layouts.app')

@section('title', 'Technology Catalog — Browse Tech Stacks & Frameworks | DevMarket Lite')
@section('body_class', 'dm-page-technologies')

@push('styles')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
<style>
    .dm-tech-hero-section {
        position: relative;
        padding: 3.5rem 0 2rem;
        text-align: center;
        background: radial-gradient(circle at 50% 10%, rgba(99, 102, 241, 0.08) 0%, rgba(255, 255, 255, 0) 70%);
    }
    .dm-tech-badge-glow {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.35rem 0.9rem;
        border-radius: 9999px;
        background: rgba(99, 102, 241, 0.08);
        border: 1px solid rgba(99, 102, 241, 0.2);
        color: #4f46e5;
        font-size: 0.78rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        margin-bottom: 1rem;
    }
    .dm-tech-grid-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 1.5rem;
        height: 100%;
        display: flex;
        flex-direction: column;
        transition: all 0.25s cubic-bezier(0.16, 1, 0.3, 1);
        text-decoration: none;
        color: inherit;
        position: relative;
        box-shadow: 0 1px 3px rgba(15, 23, 42, 0.03);
    }
    .dm-tech-grid-card:hover {
        transform: translateY(-4px);
        border-color: #6366f1;
        box-shadow: 0 12px 28px -6px rgba(99, 102, 241, 0.15);
        color: inherit;
    }
    .dm-tech-grid-icon-box {
        width: 48px;
        height: 48px;
        border-radius: 12px;
        background: linear-gradient(135deg, rgba(99, 102, 241, 0.1) 0%, rgba(168, 85, 247, 0.08) 100%);
        border: 1px solid rgba(99, 102, 241, 0.15);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.35rem;
        color: #4f46e5;
        margin-bottom: 1rem;
        transition: transform 0.25s ease;
    }
    .dm-tech-grid-card:hover .dm-tech-grid-icon-box {
        transform: scale(1.08);
        background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%);
        color: #ffffff;
    }
    .dm-tech-search-container {
        max-width: 680px;
        margin: 0 auto 2.5rem;
        padding: 0 1rem;
        width: 100%;
        box-sizing: border-box;
    }
    .dm-tech-search-form {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        background: #ffffff;
        padding: 0.35rem 0.4rem 0.35rem 1rem;
        border-radius: 16px;
        border: 1.5px solid #cbd5e1;
        box-shadow: 0 4px 16px rgba(15, 23, 42, 0.05);
        transition: all 0.2s ease;
        width: 100%;
        box-sizing: border-box;
        overflow: hidden;
    }
    .dm-tech-search-form:focus-within {
        border-color: #6366f1;
        box-shadow: 0 0 0 4px rgba(99, 102, 241, 0.12), 0 4px 16px rgba(99, 102, 241, 0.08);
    }
    .dm-tech-search-icon {
        color: #94a3b8;
        font-size: 1rem;
        flex-shrink: 0;
        display: inline-flex;
        align-items: center;
    }
    .dm-tech-search-input {
        border: none;
        outline: none;
        padding: 0.5rem 0.5rem;
        font-size: 0.95rem;
        flex: 1 1 auto;
        min-width: 0;
        width: 0;
        background: transparent;
        color: #0f172a;
    }
    .dm-tech-search-input::placeholder {
        color: #94a3b8;
        font-weight: 450;
    }
    .dm-tech-search-btn {
        background: linear-gradient(135deg, #4f46e5 0%, #6366f1 100%);
        border: none;
        color: #ffffff;
        font-weight: 600;
        font-size: 0.88rem;
        padding: 0.6rem 1.3rem;
        border-radius: 12px;
        white-space: nowrap;
        flex-shrink: 0;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 0.4rem;
        line-height: 1.2;
        transition: all 0.2s ease;
        box-shadow: 0 2px 6px rgba(79, 70, 229, 0.2);
    }
    .dm-tech-search-btn:hover {
        opacity: 0.92;
        color: #ffffff;
        transform: translateY(-1px);
        box-shadow: 0 4px 10px rgba(79, 70, 229, 0.3);
    }
    .dm-tech-search-btn:active {
        transform: translateY(0);
    }
    .dm-tech-reset-btn {
        background: #f1f5f9;
        border: 1px solid #e2e8f0;
        color: #64748b;
        padding: 0.55rem 0.75rem;
        border-radius: 12px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        transition: all 0.2s ease;
        text-decoration: none;
    }
    .dm-tech-reset-btn:hover {
        background: #e2e8f0;
        color: #0f172a;
    }

    @media (max-width: 576px) {
        .dm-tech-search-container {
            padding: 0 0.75rem;
            margin-bottom: 1.5rem;
            width: 100%;
        }
        .dm-tech-search-form {
            padding: 0.3rem 0.35rem 0.3rem 0.75rem;
            border-radius: 14px;
            gap: 0.35rem;
            display: flex;
            align-items: center;
            width: 100%;
        }
        .dm-tech-search-icon {
            font-size: 0.9rem;
        }
        .dm-tech-search-input {
            font-size: 0.84rem;
            padding: 0.45rem 0.25rem;
            min-width: 0;
            width: 0;
            flex: 1 1 auto;
        }
        .dm-tech-search-btn {
            padding: 0.5rem 0.85rem;
            font-size: 0.82rem;
            border-radius: 10px;
            gap: 0.3rem;
            flex-shrink: 0;
        }
    }
</style>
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
