@extends('layouts.app')

@section('title', ($developer->name ?? 'Developer Profile') . ' — DevMarket Lite')
@section('body_class', 'dm-page-developer-profile')

@push('styles')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="{{ asset('assets/css/developers.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/projects.css') }}">
@endpush

@section('content')
    <div class="dm-dev-page">

        {{-- Ambient Glowing Background Mesh & Code Glyphs --}}
        <div class="dm-dev-ambient-mesh" aria-hidden="true">
            <div class="dm-dev-glow-orb glow-purple"></div>
            <div class="dm-dev-glow-orb glow-blue"></div>
            <div class="dm-dev-grid-overlay"></div>
            <div class="dm-dev-code-glyphs">
                <span class="dm-dev-glyph" style="top: 12%; left: 6%;">&lt;/&gt;</span>
                <span class="dm-dev-glyph" style="top: 28%; right: 7%;">{ }</span>
                <span class="dm-dev-glyph" style="top: 52%; left: 4%;">$()</span>
                <span class="dm-dev-glyph" style="top: 75%; right: 5%;">//</span>
                <span class="dm-dev-glyph" style="top: 90%; left: 8%;">#profile</span>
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
                        <li>
                            <a href="{{ route('developers.index') }}" class="dm-dev-breadcrumb-link">
                                <span>Developers</span>
                            </a>
                        </li>
                        <li class="dm-dev-breadcrumb-separator" aria-hidden="true">
                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                <polyline points="9 18 15 12 9 6"></polyline>
                            </svg>
                        </li>
                        <li class="dm-dev-breadcrumb-current" aria-current="page">
                            <span>{{ $developer->name }}</span>
                        </li>
                    </ol>
                </nav>
            </div>

            {{-- ==================================================================
            2. DEVELOPER PROFILE HERO CARD
            ================================================================== --}}
            @php
                $avatarUrl = !empty($developer->image) ? asset('uploads/' . $developer->image) : null;
                $initials = strtoupper(substr($developer->name ?? 'D', 0, 1));
                $isOwnProfile = $currentUser && (int) $currentUser->id === (int) $developer->id;
                $canContact = $currentUser && $currentUser->role === 'buyer' && !$isOwnProfile;
            @endphp

            <div class="dm-dev-profile-header-card">
                {{-- Decorative Banner --}}
                <div class="dm-dev-profile-banner">
                    <div class="dm-dev-profile-banner-mesh"></div>
                    <div class="dm-dev-profile-banner-glyphs">
                        <span style="position: absolute; top: 20px; left: 30px;">const role = 'Software Developer';</span>
                        <span style="position: absolute; bottom: 20px; right: 40px;">// DevMarket Verified Creator</span>
                    </div>
                </div>

                {{-- Main Content --}}
                <div class="dm-dev-profile-content">
                    <div class="dm-dev-profile-top-row">
                        <div class="dm-dev-profile-avatar-wrap">
                            @if(!empty($avatarUrl))
                                <img src="{{ $avatarUrl }}" alt="{{ $developer->name }}" class="dm-dev-profile-avatar">
                            @else
                                <div class="dm-dev-profile-avatar-fallback">{{ $initials }}</div>
                            @endif
                        </div>

                        <div class="dm-dev-profile-actions">
                            @if($canContact)
                                <button type="button" class="dm-dev-btn-primary px-4 py-2" data-bs-toggle="modal"
                                    data-bs-target="#dmContactDeveloperModal">
                                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                        stroke-width="2.3">
                                        <line x1="22" y1="2" x2="11" y2="13"></line>
                                        <polygon points="22 2 15 22 11 13 2 9 22 2"></polygon>
                                    </svg>
                                    <span>Contact Developer</span>
                                </button>
                            @elseif(!$currentUser)
                                <a href="{{ route('login') }}" class="dm-dev-btn-primary px-4 py-2">
                                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                        stroke-width="2.3">
                                        <line x1="22" y1="2" x2="11" y2="13"></line>
                                        <polygon points="22 2 15 22 11 13 2 9 22 2"></polygon>
                                    </svg>
                                    <span>Contact Developer</span>
                                </a>
                            @elseif($isOwnProfile)
                                <a href="{{ route('profile') }}" class="dm-dev-btn-secondary px-4 py-2">
                                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                        stroke-width="2.2">
                                        <path d="M12 20h9"></path>
                                        <path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"></path>
                                    </svg>
                                    <span>Edit My Account</span>
                                </a>
                            @endif
                        </div>
                    </div>

                    <div class="dm-dev-profile-main-info">
                        <h1 class="dm-dev-profile-name">{{ $developer->name }}</h1>

                        <div class="dm-dev-profile-tags">
                            <span class="dm-dev-profile-role-tag">
                                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="2.5">
                                    <polyline points="16 18 22 12 16 6"></polyline>
                                    <polyline points="8 6 2 12 8 18"></polyline>
                                </svg>
                                Verified Developer Account
                            </span>

                            @if(!empty($developer->country_code))
                                <span class="dm-dev-profile-meta-tag">
                                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                        stroke-width="2">
                                        <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path>
                                        <circle cx="12" cy="10" r="3"></circle>
                                    </svg>
                                    {{ strtoupper($developer->country_code) }}
                                </span>
                            @endif

                            <span class="dm-dev-profile-meta-tag">
                                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="2">
                                    <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                                    <line x1="16" y1="2" x2="16" y2="6"></line>
                                    <line x1="8" y1="2" x2="8" y2="6"></line>
                                    <line x1="3" y1="10" x2="21" y2="10"></line>
                                </svg>
                                Joined {{ $developer->created_at ? $developer->created_at->format('M Y') : 'DevMarket' }}
                            </span>
                        </div>

                        <div class="dm-dev-profile-bio">
                            Professional software engineer and creator delivering turnkey software solutions, web
                            applications, and developer toolkits on DevMarket Lite.
                        </div>

                        {{-- Technologies & Skills --}}
                        @if($developerTechnologies->count() > 0)
                            <div class="mb-3">
                                <div class="dm-dev-card-tech-label">Technologies &amp; Frameworks</div>
                                <div class="dm-dev-tech-chips">
                                    @foreach($developerTechnologies as $tech)
                                        <a href="{{ route('developers.index', ['technology' => $tech->slug]) }}"
                                            class="dm-dev-tech-chip">
                                            <span>{{ $tech->name }}</span>
                                        </a>
                                    @endforeach
                                </div>
                            </div>
                        @endif

                        {{-- Stats Grid --}}
                        <div class="dm-dev-profile-stats-grid">
                            <div class="dm-dev-stat-box">
                                <div class="dm-dev-stat-box-label">Approved Projects</div>
                                <div class="dm-dev-stat-box-value">{{ $developer->approved_projects_count }}</div>
                            </div>

                            <div class="dm-dev-stat-box">
                                <div class="dm-dev-stat-box-label">Account Status</div>
                                <div class="dm-dev-stat-box-value text-success" style="font-size: 1.1rem;">Active Member
                                </div>
                            </div>

                            <div class="dm-dev-stat-box">
                                <div class="dm-dev-stat-box-label">Direct Communication</div>
                                <div class="dm-dev-stat-box-value text-primary" style="font-size: 1.1rem;">Enabled</div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>

            {{-- ==================================================================
            3. DEVELOPER'S APPROVED PROJECTS SECTION
            ================================================================== --}}
            <div class="dm-dev-projects-section">
                <div class="dm-dev-projects-header">
                    <div>
                        <h2 class="dm-dev-section-title">Projects by {{ $developer->name }}</h2>
                        <p class="dm-dev-section-subtitle">Verified software projects and ready-to-use codebases available
                            for acquisition.</p>
                    </div>
                </div>

                <div class="row g-4">
                    @forelse($projects as $project)
                        @php
                            $thumbPath = $project->thumbnail ?? null;
                            $thumbUrl = null;
                            if (!empty($thumbPath)) {
                                $thumbUrl = str_starts_with($thumbPath, 'http') ? $thumbPath : (file_exists(public_path('uploads/projects/' . $thumbPath)) ? asset('uploads/projects/' . $thumbPath) : asset($thumbPath));
                            }
                        @endphp
                        <div class="col-xl-4 col-lg-4 col-md-6 col-12">
                            <div class="dm-project-card">

                                {{-- Card Thumbnail Area --}}
                                <div class="dm-project-thumbnail-wrap">
                                    <div class="dm-project-thumbnail">
                                        @if(!empty($thumbUrl))
                                            <img src="{{ $thumbUrl }}" alt="{{ $project->title }}" class="dm-project-img"
                                                loading="lazy">
                                        @else
                                            <div class="dm-project-img-placeholder">
                                                <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                    stroke-width="1.8">
                                                    <polyline points="16 18 22 12 16 6"></polyline>
                                                    <polyline points="8 6 2 12 8 18"></polyline>
                                                </svg>
                                                <span>{{ $project->category->name ?? 'Software Project' }}</span>
                                            </div>
                                        @endif

                                        @if($project->category)
                                            <span class="dm-project-category-badge">
                                                {{ $project->category->name }}
                                            </span>
                                        @endif
                                    </div>
                                </div>

                                {{-- Card Content --}}
                                <div class="dm-project-card-body">
                                    <h3 class="dm-project-card-title">
                                        <a href="{{ route('project.show', $project->slug) }}">{{ $project->title }}</a>
                                    </h3>

                                    <p class="dm-project-card-desc">
                                        {{ \Illuminate\Support\Str::limit(strip_tags($project->description ?? 'Production-ready software project built by ' . $developer->name), 100) }}
                                    </p>

                                    <div class="dm-project-card-footer">
                                        <div class="dm-project-price-wrap">
                                            <span class="dm-price-label">Price</span>
                                            <span class="dm-price-amount" data-currency="{{ $project->currency }}"
                                                data-amount="{{ $project->price }}">
                                                {{ $project->currency }} {{ number_format($project->price, 2) }}
                                            </span>
                                        </div>

                                        <div class="d-flex align-items-center gap-2">
                                            <a href="{{ route('project.show', $project->slug) }}" class="dm-btn-view-details">
                                                <span>View</span>
                                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none"
                                                    stroke="currentColor" stroke-width="2.3">
                                                    <line x1="5" y1="12" x2="19" y2="12"></line>
                                                    <polyline points="12 5 19 12 12 19"></polyline>
                                                </svg>
                                            </a>

                                            @if($canContact)
                                                <button type="button" class="btn btn-sm btn-outline-primary rounded-pill px-3"
                                                    data-bs-toggle="modal" data-bs-target="#dmContactProjectModal{{ $project->id }}"
                                                    title="Message regarding this project">
                                                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none"
                                                        stroke="currentColor" stroke-width="2.3">
                                                        <line x1="22" y1="2" x2="11" y2="13"></line>
                                                        <polygon points="22 2 15 22 11 13 2 9 22 2"></polygon>
                                                    </svg>
                                                </button>
                                            @endif
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>

                    @empty
                        <div class="col-12">
                            <div class="dm-dev-empty-state">
                                <div class="dm-dev-empty-icon-wrap" aria-hidden="true">
                                    <svg width="34" height="34" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                        stroke-width="2">
                                        <rect x="3" y="3" width="7" height="7"></rect>
                                        <rect x="14" y="3" width="7" height="7"></rect>
                                        <rect x="14" y="14" width="7" height="7"></rect>
                                        <rect x="3" y="14" width="7" height="7"></rect>
                                    </svg>
                                </div>
                                <h3 class="dm-dev-empty-title">No Approved Projects Yet</h3>
                                <p class="dm-dev-empty-desc">
                                    {{ $developer->name }} has not published any approved marketplace projects yet. Check back
                                    soon!
                                </p>
                            </div>
                        </div>
                    @endforelse
                </div>

                @if(method_exists($projects, 'hasPages') && $projects->hasPages())
                    <div class="dm-dev-pagination-wrap">
                        {{ $projects->links() }}
                    </div>
                @endif
            </div>

        </div>
    </div>

    {{-- Contact Project Modals (Rendered outside transformed card containers) --}}
    @if($canContact)
        @foreach($projects as $project)
            <div class="modal fade" id="dmContactProjectModal{{ $project->id }}" tabindex="-1"
                aria-labelledby="dmContactProjectModalLabel{{ $project->id }}" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content dm-dev-modal-content">
                        <div class="modal-header border-0 pb-0">
                            <h5 class="modal-title fw-bold" id="dmContactProjectModalLabel{{ $project->id }}">
                                Inquire About {{ $project->title }}</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                aria-label="Close"></button>
                        </div>
                        <form action="{{ route('messages.start') }}" method="POST">
                            @csrf
                            <input type="hidden" name="developer_id" value="{{ $developer->id }}">
                            <input type="hidden" name="project_id" value="{{ $project->id }}">
                            <div class="modal-body py-3">
                                <p class="text-muted small mb-3">
                                    Send a direct message to <strong>{{ $developer->name }}</strong> regarding
                                    <strong>{{ $project->title }}</strong>. The conversation will preserve this
                                    project's context.
                                </p>
                                <div class="mb-3">
                                    <label class="form-label fw-semibold small text-dark">Your Message <span
                                            class="text-danger">*</span></label>
                                    <textarea name="body" class="form-control" rows="4"
                                        placeholder="Hi {{ $developer->name }}, I'm interested in '{{ $project->title }}' and had a few questions..."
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
        @endforeach
    @endif

    {{-- General Contact Developer Modal --}}
    @if($canContact)
        <div class="modal fade" id="dmContactDeveloperModal" tabindex="-1" aria-labelledby="dmContactDeveloperModalLabel"
            aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content dm-dev-modal-content">
                    <div class="modal-header border-0 pb-0">
                        <h5 class="modal-title fw-bold" id="dmContactDeveloperModalLabel">Contact {{ $developer->name }}</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form action="{{ route('messages.start') }}" method="POST">
                        @csrf
                        <input type="hidden" name="developer_id" value="{{ $developer->id }}">
                        <div class="modal-body py-3">
                            <p class="text-muted small mb-3">
                                Initiate a direct conversation with <strong>{{ $developer->name }}</strong>. You can discuss
                                custom software engineering, code licensing, or technical inquiries.
                            </p>
                            <div class="mb-3">
                                <label class="form-label fw-semibold small text-dark">Your Message <span
                                        class="text-danger">*</span></label>
                                <textarea name="body" class="form-control" rows="4"
                                    placeholder="Hi {{ $developer->name }}, I saw your developer profile on DevMarket Lite..."
                                    required style="border-radius: 12px; font-size: 0.9rem;"></textarea>
                            </div>
                        </div>
                        <div class="modal-footer border-0 pt-0">
                            <button type="button" class="btn btn-light rounded-pill px-4"
                                data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-primary rounded-pill px-4 fw-semibold">
                                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="2.5" class="me-1">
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

@endsection