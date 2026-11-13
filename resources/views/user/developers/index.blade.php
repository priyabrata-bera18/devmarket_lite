@extends('layouts.app')

@section('title', 'Explore Developers — Discover Verified Creators | DevMarket Lite')
@section('body_class', 'dm-page-developers')

@push('styles')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="{{ asset('assets/css/developers.css') }}">
@endpush

@section('content')
    <div class="dm-dev-page">

        {{-- Ambient Glowing Background Mesh & Code Glyphs --}}
        <div class="dm-dev-ambient-mesh" aria-hidden="true">
            <div class="dm-dev-glow-orb glow-purple"></div>
            <div class="dm-dev-glow-orb glow-blue"></div>
            <div class="dm-dev-glow-orb glow-cyan"></div>
            <div class="dm-dev-grid-overlay"></div>
            <div class="dm-dev-code-glyphs">
                <span class="dm-dev-glyph" style="top: 10%; left: 5%;">&lt;/&gt;</span>
                <span class="dm-dev-glyph" style="top: 24%; right: 7%;">{ }</span>
                <span class="dm-dev-glyph" style="top: 48%; left: 4%;">$()</span>
                <span class="dm-dev-glyph" style="top: 70%; right: 6%;">//</span>
                <span class="dm-dev-glyph" style="top: 88%; left: 8%;">#developers</span>
            </div>
        </div>

        <div class="container-xl position-relative z-2">

            {{-- ==================================================================
            1. BREADCRUMB NAVIGATION
            ================================================================== --}}
            <div class="dm-dev-breadcrumb-wrap">
                <nav aria-label="Breadcrumb navigation">
                    <ol class="dm-dev-breadcrumb m-0 p-0 list-unstyled">
                        <li>
                            <a href="{{ route('home.index') }}" class="dm-dev-breadcrumb-link">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
                                    <polyline points="9 22 9 12 15 12 15 22"></polyline>
                                </svg>
                                <span>Home</span>
                            </a>
                        </li>
                        <li class="dm-dev-breadcrumb-separator" aria-hidden="true">
                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                <polyline points="9 18 15 12 9 6"></polyline>
                            </svg>
                        </li>
                        <li class="dm-dev-breadcrumb-current" aria-current="page">
                            <span>Developers</span>
                        </li>
                    </ol>
                </nav>
            </div>

            {{-- ==================================================================
            2. HERO SECTION
            ================================================================== --}}
            <header class="dm-dev-hero">
                <div class="row align-items-center gy-4">
                    <div class="col-lg-7">
                        <div class="dm-dev-eyebrow-wrap mb-3">
                            <div class="dm-dev-eyebrow">
                                <span class="dm-dev-radar-dot"></span>
                                <span>DEVMARKET TALENT DIRECTORY</span>
                            </div>
                        </div>

                        <h1 class="dm-dev-hero-title">
                            Discover &amp; Connect With <br>
                            <span class="dm-dev-gradient-text">Top Software Creators</span>
                        </h1>

                        <p class="dm-dev-hero-subtitle">
                            Explore verified developer profiles, browse their ready-to-use software projects, and initiate
                            direct conversations to build solutions together.
                        </p>

                        <div class="dm-dev-stats-row">
                            <div class="dm-dev-stat-chip">
                                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="2.2">
                                    <path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                                    <circle cx="8.5" cy="7" r="4"></circle>
                                    <line x1="20" y1="8" x2="20" y2="14"></line>
                                    <line x1="23" y1="11" x2="17" y2="11"></line>
                                </svg>
                                <span><strong>{{ $developers->total() }}</strong> Active
                                    {{ \Illuminate\Support\Str::plural('Developer', $developers->total()) }}</span>
                            </div>
                            <div class="dm-dev-stat-chip">
                                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="2.2">
                                    <polyline points="22 12 16 12 14 15 10 15 8 12 2 12"></polyline>
                                    <path
                                        d="M5.45 5.11L2 12v6a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2v-6l-3.45-6.89A2 2 0 0 0 16.76 4H7.24a2 2 0 0 0-1.79 1.11z">
                                    </path>
                                </svg>
                                <span>Direct <strong>Messaging</strong> Support</span>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-5 d-none d-lg-block">
                        <div class="dm-dev-code-window">
                            <div class="dm-dev-window-header">
                                <div class="dm-dev-window-dots">
                                    <span class="dm-dev-dot dot-red"></span>
                                    <span class="dm-dev-dot dot-yellow"></span>
                                    <span class="dm-dev-dot dot-green"></span>
                                </div>
                                <span class="dm-dev-window-title">developers.directory.ts</span>
                                <span class="dm-dev-window-badge">Verified</span>
                            </div>
                            <div class="dm-dev-window-body">
                                <div><span class="dm-dev-cm">// Connect with creators directly</span></div>
                                <div><span class="dm-dev-kw">const</span> <span class="dm-dev-var">creator</span> = <span
                                        class="dm-dev-kw">await</span> <span class="dm-dev-fn">DevMarket</span>.<span
                                        class="dm-dev-fn">findDeveloper</span>({</div>
                                <div class="ps-3"><span class="dm-dev-str">role</span>: <span
                                        class="dm-dev-str">'developer'</span>,</div>
                                <div class="ps-3"><span class="dm-dev-str">verified</span>: <span
                                        class="dm-dev-kw">true</span>,</div>
                                <div class="ps-3"><span class="dm-dev-str">status</span>: <span
                                        class="dm-dev-str">'active'</span></div>
                                <div>});</div>
                                <div class="mt-2"><span class="dm-dev-kw">await</span> <span
                                        class="dm-dev-var">creator</span>.<span class="dm-dev-fn">openConversation</span>();
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </header>

            {{-- ==================================================================
            3. SEARCH & FILTERS BAR
            ================================================================== --}}
            <div class="dm-dev-filter-bar">
                <form action="{{ route('developers.index') }}" method="GET" class="row g-3 align-items-end">
                    {{-- Search by Developer Name --}}
                    <div class="col-lg-5 col-md-6 col-12">
                        <div class="dm-dev-filter-label">Search Developer</div>
                        <div class="dm-dev-search-input-wrap">
                            <span class="dm-dev-search-icon">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                    <circle cx="11" cy="11" r="8"></circle>
                                    <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                                </svg>
                            </span>
                            <input type="text" name="search" value="{{ $search }}" placeholder="Search developer by name..."
                                class="dm-dev-search-input" aria-label="Search developer by name">
                        </div>
                    </div>

                    {{-- Filter by Available Technologies --}}
                    <div class="col-lg-3 col-md-3 col-12">
                        <div class="dm-dev-filter-label">Technology</div>
                        <select name="technology" class="dm-dev-select" aria-label="Filter by technology">
                            <option value="">All Technologies</option>
                            @foreach($availableTechnologies as $tech)
                                <option value="{{ $tech->slug }}" {{ $techSlug === $tech->slug ? 'selected' : '' }}>
                                    {{ $tech->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Sort By --}}
                    <div class="col-lg-2 col-md-3 col-12">
                        <div class="dm-dev-filter-label">Sort By</div>
                        <select name="sort" class="dm-dev-select" aria-label="Sort developers">
                            <option value="newest" {{ $sort === 'newest' ? 'selected' : '' }}>Newest</option>
                            <option value="projects" {{ $sort === 'projects' ? 'selected' : '' }}>Most Projects</option>
                            <option value="name" {{ $sort === 'name' ? 'selected' : '' }}>Name (A-Z)</option>
                        </select>
                    </div>

                    {{-- Filter Buttons --}}
                    <div class="col-lg-2 col-12 d-flex gap-2">
                        <button type="submit" class="dm-dev-filter-submit-btn flex-grow-1">
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2.4">
                                <circle cx="11" cy="11" r="8"></circle>
                                <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                            </svg>
                            <span>Filter</span>
                        </button>
                        @if(!empty($search) || !empty($techSlug) || $sort !== 'newest')
                            <a href="{{ route('developers.index') }}" class="dm-dev-filter-reset-btn" title="Reset Filters">
                                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="2.2">
                                    <line x1="18" y1="6" x2="6" y2="18"></line>
                                    <line x1="6" y1="6" x2="18" y2="18"></line>
                                </svg>
                            </a>
                        @endif
                    </div>
                </form>

                {{-- Active Filter Tags --}}
                @if(!empty($search) || !empty($techSlug))
                    <div class="dm-dev-active-filters">
                        <span class="text-muted small fw-semibold">Active Filters:</span>
                        @if(!empty($search))
                            <span class="dm-dev-filter-badge">
                                <span>Name: "{{ $search }}"</span>
                                <a href="{{ route('developers.index', array_filter(['technology' => $techSlug, 'sort' => $sort])) }}"
                                    class="dm-dev-badge-remove" aria-label="Remove search filter">&times;</a>
                            </span>
                        @endif
                        @if(!empty($techSlug))
                            @php
                                $matchedTech = $availableTechnologies->firstWhere('slug', $techSlug);
                            @endphp
                            <span class="dm-dev-filter-badge">
                                <span>Technology: {{ $matchedTech->name ?? $techSlug }}</span>
                                <a href="{{ route('developers.index', array_filter(['search' => $search, 'sort' => $sort])) }}"
                                    class="dm-dev-badge-remove" aria-label="Remove technology filter">&times;</a>
                            </span>
                        @endif
                    </div>
                @endif
            </div>

            {{-- ==================================================================
            4. DEVELOPER CARDS GRID
            ================================================================== --}}
            <div class="dm-dev-cards-grid">
                <div class="row g-4">
                    @forelse($developers as $dev)
                        @php
                            // Compute technologies from approved projects
                            $devTechs = $dev->approvedProjects->map(fn($p) => $p->category)->filter()->unique('id');
                            $avatarUrl = !empty($dev->image) ? asset('uploads/' . $dev->image) : null;
                            $initials = strtoupper(substr($dev->name ?? 'D', 0, 1));
                        @endphp
                        <div class="col-xl-4 col-lg-4 col-md-6 col-12">
                            <div class="dm-dev-card">

                                {{-- Card Header: Avatar & Details --}}
                                <div class="dm-dev-card-header">
                                    <div class="dm-dev-avatar-wrap">
                                        @if(!empty($avatarUrl))
                                            <img src="{{ $avatarUrl }}" alt="{{ $dev->name }}" class="dm-dev-avatar" loading="lazy">
                                        @else
                                            <div class="dm-dev-avatar-fallback">{{ $initials }}</div>
                                        @endif
                                    </div>

                                    <div class="dm-dev-card-meta">
                                        <h3 class="dm-dev-card-name">
                                            <a href="{{ route('developers.show', $dev->id) }}">{{ $dev->name }}</a>
                                        </h3>
                                        <div class="d-flex align-items-center gap-2 flex-wrap">
                                            <span class="dm-dev-card-role">
                                                <svg width="12" height="12" viewBox="0 0 24 24" fill="none"
                                                    stroke="currentColor" stroke-width="2.5">
                                                    <polyline points="16 18 22 12 16 6"></polyline>
                                                    <polyline points="8 6 2 12 8 18"></polyline>
                                                </svg>
                                                Software Developer
                                            </span>
                                        </div>
                                        @if(!empty($dev->country_code))
                                            <div class="dm-dev-card-location">
                                                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                    stroke-width="2">
                                                    <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path>
                                                    <circle cx="12" cy="10" r="3"></circle>
                                                </svg>
                                                <span>{{ strtoupper($dev->country_code) }}</span>
                                            </div>
                                        @endif
                                    </div>
                                </div>

                                {{-- Card Body: Bio & Technologies --}}
                                <div class="dm-dev-card-body">
                                    <div class="dm-dev-card-bio">
                                        Developer creating production-ready software solutions and templates on DevMarket Lite.
                                    </div>

                                    <div class="dm-dev-card-tech-wrap">
                                        <div class="dm-dev-card-tech-label">Technologies &amp; Stacks</div>
                                        <div class="dm-dev-tech-chips">
                                            @forelse($devTechs->take(4) as $tech)
                                                <a href="{{ route('developers.index', ['technology' => $tech->slug]) }}"
                                                    class="dm-dev-tech-chip">
                                                    <span>{{ $tech->name }}</span>
                                                </a>
                                            @empty
                                                <span class="text-muted small">No approved projects yet</span>
                                            @endforelse
                                            @if($devTechs->count() > 4)
                                                <span class="dm-dev-tech-chip text-muted">+{{ $devTechs->count() - 4 }}</span>
                                            @endif
                                        </div>
                                    </div>
                                </div>

                                {{-- Card Stats Bar --}}
                                <div class="dm-dev-card-stats">
                                    <div class="dm-dev-stat-item">
                                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                            stroke-width="2.2">
                                            <rect x="3" y="3" width="7" height="7"></rect>
                                            <rect x="14" y="3" width="7" height="7"></rect>
                                            <rect x="14" y="14" width="7" height="7"></rect>
                                            <rect x="3" y="14" width="7" height="7"></rect>
                                        </svg>
                                        <span>Approved Projects:</span>
                                    </div>
                                    <span class="dm-dev-stat-value">{{ $dev->approved_projects_count }}</span>
                                </div>

                                {{-- Card Footer Action Buttons --}}
                                <div class="dm-dev-card-actions">
                                    <a href="{{ route('developers.show', $dev->id) }}" class="dm-dev-btn-secondary">
                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                            stroke-width="2.2">
                                            <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                                            <circle cx="12" cy="12" r="3"></circle>
                                        </svg>
                                        <span>View Profile</span>
                                    </a>

                                    @if($currentUser && $currentUser->role === 'buyer' && $currentUser->id !== $dev->id)
                                        {{-- Trigger Modal for Buyer --}}
                                        <button type="button" class="dm-dev-btn-primary" data-bs-toggle="modal"
                                            data-bs-target="#dmContactModal{{ $dev->id }}">
                                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                stroke-width="2.2">
                                                <line x1="22" y1="2" x2="11" y2="13"></line>
                                                <polygon points="22 2 15 22 11 13 2 9 22 2"></polygon>
                                            </svg>
                                            <span>Contact</span>
                                        </button>
                                    @elseif(!$currentUser)
                                        {{-- Guest: redirect to login --}}
                                        <a href="{{ route('login') }}" class="dm-dev-btn-primary">
                                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                stroke-width="2.2">
                                                <line x1="22" y1="2" x2="11" y2="13"></line>
                                                <polygon points="22 2 15 22 11 13 2 9 22 2"></polygon>
                                            </svg>
                                            <span>Contact</span>
                                        </a>
                                    @else
                                        {{-- Self or developer account --}}
                                        <button type="button" class="dm-dev-btn-secondary" disabled
                                            title="Only buyers can contact developers">
                                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                stroke-width="2.2">
                                                <circle cx="12" cy="12" r="10"></circle>
                                                <line x1="4.93" y1="4.93" x2="19.07" y2="19.07"></line>
                                            </svg>
                                            <span>Contact</span>
                                        </button>
                                    @endif
                                </div>

                            </div>
                        </div>

                    @empty
                        <div class="col-12">
                            <div class="dm-dev-empty-state">
                                <div class="dm-dev-empty-icon-wrap" aria-hidden="true">
                                    <svg width="34" height="34" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <circle cx="11" cy="11" r="8"></circle>
                                        <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                                    </svg>
                                </div>
                                <h3 class="dm-dev-empty-title">No Developers Found</h3>
                                <p class="dm-dev-empty-desc">
                                    We could not find any active developers matching your current search criteria. Try clearing
                                    your filters.
                                </p>
                                <a href="{{ route('developers.index') }}" class="dm-dev-empty-btn">
                                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                        stroke-width="2.2">
                                        <line x1="18" y1="6" x2="6" y2="18"></line>
                                        <line x1="6" y1="6" x2="18" y2="18"></line>
                                    </svg>
                                    <span>Clear All Filters</span>
                                </a>
                            </div>
                        </div>
                    @endforelse
                </div>

                {{-- Pagination Links --}}
                @if(method_exists($developers, 'hasPages') && $developers->hasPages())
                    <div class="dm-dev-pagination-wrap">
                        {{ $developers->links() }}
                    </div>
                @endif
            </div>

        </div>
    </div>

    {{-- Contact Modals rendered outside animated/transformed card grid to prevent backdrop layering issues --}}
    @if($currentUser && $currentUser->role === 'buyer')
        @foreach($developers as $dev)
            @if($currentUser->id !== $dev->id)
                <div class="modal fade" id="dmContactModal{{ $dev->id }}" tabindex="-1"
                    aria-labelledby="dmContactModalLabel{{ $dev->id }}" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content dm-dev-modal-content">
                            <div class="modal-header border-0 pb-0">
                                <h5 class="modal-title fw-bold" id="dmContactModalLabel{{ $dev->id }}">Contact
                                    {{ $dev->name }}</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                    aria-label="Close"></button>
                            </div>
                            <form action="{{ route('messages.start') }}" method="POST">
                                @csrf
                                <input type="hidden" name="developer_id" value="{{ $dev->id }}">
                                <div class="modal-body py-3">
                                    <p class="text-muted small mb-3">
                                        Start a direct conversation with <strong>{{ $dev->name }}</strong>. You can
                                        discuss customizations, technical requirements, or custom project requests.
                                    </p>
                                    <div class="mb-3">
                                        <label class="form-label fw-semibold small text-dark">Your Message <span
                                                class="text-danger">*</span></label>
                                        <textarea name="body" class="form-control" rows="4"
                                            placeholder="Hi {{ $dev->name }}, I am interested in your software development work..."
                                            required style="border-radius: 12px; font-size: 0.9rem;"></textarea>
                                    </div>
                                </div>
                                <div class="modal-footer border-0 pt-0">
                                    <button type="button" class="btn btn-light rounded-pill px-4"
                                        data-bs-dismiss="modal">Cancel</button>
                                    <button type="submit" class="btn btn-primary rounded-pill px-4 fw-semibold">
                                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none"
                                            stroke="currentColor" stroke-width="2.5" class="me-1">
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
            @endif
        @endforeach
    @endif
@endsection