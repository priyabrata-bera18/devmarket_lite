@extends('admin.layouts.app')

@section('title', $user->name . ' — User Details | Admin Control Center')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/adminCSS/admin-users.css') }}">
@endpush

@push('scripts')
    <script src="{{ asset('assets/js/adminJS/admin-users.js') }}"></script>
@endpush

@section('content')
<div class="dm-admin-users-wrapper">

    {{-- ======================================================================
         1. BREADCRUMB
         ====================================================================== --}}
    <nav class="dm-admin-users-breadcrumb" aria-label="Breadcrumb navigation">
        <a href="{{ route('admin.dashboard') }}" title="Back to Admin Dashboard">
            <i class="fa-solid fa-house"></i>
            <span>Admin</span>
        </a>
        <span class="separator" aria-hidden="true">
            <i class="fa-solid fa-chevron-right"></i>
        </span>
        <a href="{{ route('admin.users.index') }}" title="Back to User Management">
            <span>Users</span>
        </a>
        <span class="separator" aria-hidden="true">
            <i class="fa-solid fa-chevron-right"></i>
        </span>
        <span class="current" aria-current="page">{{ $user->name }}</span>
    </nav>

    {{-- ======================================================================
         2. PAGE HEADER
         ====================================================================== --}}
    <header class="dm-admin-users-header">
        <div class="dm-admin-users-header-text">
            <div class="dm-admin-users-eyebrow">
                <span class="dm-admin-users-eyebrow-dot"></span>
                <span>USER PROFILE & ACTIVITY</span>
            </div>
            <h1 class="dm-admin-users-title">{{ $user->name }}</h1>
            <p class="dm-admin-users-subtitle">
                Complete account details, security information, and marketplace engagement.
            </p>
        </div>

        <div class="dm-admin-users-header-actions">
            <a href="{{ route('admin.users.index') }}" class="btn btn-sm btn-outline-secondary px-3 py-2" style="border-radius: 10px;">
                <i class="fa-solid fa-arrow-left me-1"></i> Back to Users
            </a>

            @php
                $isActive = (int) $user->status === 1;
            @endphp

            @if($isActive)
                <button
                    type="button"
                    class="dm-user-btn-toggle btn-deactivate px-3 py-2"
                    data-action="toggle-status"
                    data-user-id="{{ $user->id }}"
                    data-user-name="{{ $user->name }}"
                    data-current-status="1"
                    title="Deactivate account">
                    <i class="fa-solid fa-user-slash"></i>
                    <span>Deactivate Account</span>
                </button>
            @else
                <button
                    type="button"
                    class="dm-user-btn-toggle btn-activate px-3 py-2"
                    data-action="toggle-status"
                    data-user-id="{{ $user->id }}"
                    data-user-name="{{ $user->name }}"
                    data-current-status="0"
                    title="Activate account">
                    <i class="fa-solid fa-user-check"></i>
                    <span>Activate Account</span>
                </button>
            @endif
        </div>
    </header>

    {{-- ======================================================================
         3. PROFILE DETAILS GRID
         ====================================================================== --}}
    @php
        $userAvatarUrl = null;
        if (!empty($user->image)) {
            if (str_starts_with($user->image, 'http://') || str_starts_with($user->image, 'https://')) {
                $userAvatarUrl = $user->image;
            } elseif (file_exists(public_path('uploads/' . $user->image))) {
                $userAvatarUrl = asset('uploads/' . $user->image);
            } elseif (file_exists(public_path($user->image))) {
                $userAvatarUrl = asset($user->image);
            }
        }
        $initial = strtoupper(substr($user->name ?: 'U', 0, 1));
    @endphp

    <div class="dm-user-detail-grid">
        {{-- Left: User Profile Sidebar Card --}}
        <div class="dm-user-profile-card">
            <div class="dm-user-profile-avatar-wrap">
                @if($userAvatarUrl)
                    <img src="{{ $userAvatarUrl }}" alt="{{ $user->name }}" class="dm-user-profile-avatar-large">
                @else
                    <div class="dm-user-profile-initials-large">{{ $initial }}</div>
                @endif
            </div>

            <h2 class="dm-user-profile-name">{{ $user->name }}</h2>
            <div class="dm-user-profile-email">{{ $user->email }}</div>

            <div class="dm-user-profile-badges">
                {{-- Role Badge --}}
                @if(strtolower($user->role) === 'developer')
                    <span class="dm-role-badge dm-role-developer">
                        <i class="fa-solid fa-laptop-code"></i> Developer
                    </span>
                @else
                    <span class="dm-role-badge dm-role-buyer">
                        <i class="fa-solid fa-bag-shopping"></i> Buyer
                    </span>
                @endif

                {{-- Status Badge --}}
                <span class="dm-status-pill {{ $isActive ? 'dm-status-active' : 'dm-status-inactive' }}" id="dmUserDetailStatusBadge">
                    <span class="dm-status-dot"></span>
                    <span>{{ $isActive ? 'Active' : 'Inactive' }}</span>
                </span>
            </div>

            {{-- Metadata Quick List --}}
            <div class="dm-user-profile-meta-list">
                <div class="dm-user-meta-row">
                    <span class="dm-user-meta-label">
                        <i class="fa-solid fa-id-badge"></i> User ID
                    </span>
                    <span class="dm-user-meta-val font-monospace">#USR-{{ str_pad($user->id, 4, '0', STR_PAD_LEFT) }}</span>
                </div>
                <div class="dm-user-meta-row">
                    <span class="dm-user-meta-label">
                        <i class="fa-solid fa-phone"></i> Phone
                    </span>
                    <span class="dm-user-meta-val">{{ $user->phone ?: 'Not provided' }}</span>
                </div>
                <div class="dm-user-meta-row">
                    <span class="dm-user-meta-label">
                        <i class="fa-solid fa-globe"></i> Country
                    </span>
                    <span class="dm-user-meta-val">{{ $user->country_code ? strtoupper($user->country_code) : 'Not selected' }}</span>
                </div>
                <div class="dm-user-meta-row">
                    <span class="dm-user-meta-label">
                        <i class="fa-solid fa-coins"></i> Currency
                    </span>
                    <span class="dm-user-meta-val">{{ $user->currency_code ? strtoupper($user->currency_code) : 'INR' }}</span>
                </div>
                <div class="dm-user-meta-row">
                    <span class="dm-user-meta-label">
                        <i class="fa-solid fa-calendar"></i> Registered
                    </span>
                    <span class="dm-user-meta-val">{{ $user->created_at ? $user->created_at->format('M d, Y') : '—' }}</span>
                </div>
            </div>
        </div>

        {{-- Right: Account Information & Activity --}}
        <div class="dm-user-detail-main">

            {{-- Section 1: Security & Verification Information --}}
            <div class="dm-user-section-card">
                <div class="dm-user-section-header">
                    <h3 class="dm-user-section-title">
                        <i class="fa-solid fa-shield-halved"></i> Account Security & Credentials
                    </h3>
                </div>

                <div class="row g-3">
                    <div class="col-md-6">
                        <div class="p-3 bg-light rounded-3 border">
                            <span class="text-muted d-block small mb-1">Email Verification</span>
                            @if($user->email_verified_at)
                                <div class="text-success fw-bold d-flex align-items-center gap-1">
                                    <i class="fa-solid fa-circle-check"></i>
                                    <span>Verified on {{ $user->email_verified_at->format('M d, Y h:i A') }}</span>
                                </div>
                            @else
                                <div class="text-warning fw-bold d-flex align-items-center gap-1">
                                    <i class="fa-solid fa-circle-exclamation"></i>
                                    <span>Unverified Email</span>
                                </div>
                            @endif
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="p-3 bg-light rounded-3 border">
                            <span class="text-muted d-block small mb-1">Authentication Method</span>
                            @if(!empty($user->google_id))
                                <div class="text-dark fw-bold d-flex align-items-center gap-1">
                                    <i class="fa-brands fa-google text-danger"></i>
                                    <span>Google Single Sign-On</span>
                                </div>
                            @else
                                <div class="text-dark fw-bold d-flex align-items-center gap-1">
                                    <i class="fa-solid fa-key text-primary"></i>
                                    <span>Standard Password Authentication</span>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            {{-- Section 2: Engagement & Activity Counters --}}
            <div class="dm-user-section-card">
                <div class="dm-user-section-header">
                    <h3 class="dm-user-section-title">
                        <i class="fa-solid fa-chart-line"></i> Marketplace Engagement
                    </h3>
                </div>

                <div class="dm-user-stats-h-grid">
                    @if(strtolower($user->role) === 'developer')
                        <div class="dm-user-h-stat-box">
                            <div class="dm-user-h-stat-num">{{ $user->projects_count }}</div>
                            <div class="dm-user-h-stat-lbl">Total Uploaded Projects</div>
                        </div>
                        <div class="dm-user-h-stat-box">
                            <div class="dm-user-h-stat-num text-success">{{ $user->approved_projects_count }}</div>
                            <div class="dm-user-h-stat-lbl">Approved & Live</div>
                        </div>
                        <div class="dm-user-h-stat-box">
                            <div class="dm-user-h-stat-num text-indigo">{{ $conversationsCount }}</div>
                            <div class="dm-user-h-stat-lbl">Direct Inquiries</div>
                        </div>
                    @else
                        <div class="dm-user-h-stat-box">
                            <div class="dm-user-h-stat-num text-indigo">{{ $conversationsCount }}</div>
                            <div class="dm-user-h-stat-lbl">Active Conversations</div>
                        </div>
                        <div class="dm-user-h-stat-box">
                            <div class="dm-user-h-stat-num text-primary">{{ $messagesSentCount }}</div>
                            <div class="dm-user-h-stat-lbl">Messages Sent</div>
                        </div>
                        <div class="dm-user-h-stat-box">
                            <div class="dm-user-h-stat-num text-success">Active</div>
                            <div class="dm-user-h-stat-lbl">Buyer Status</div>
                        </div>
                    @endif
                </div>
            </div>

            {{-- Section 3: Developer Uploaded Projects (If Developer) --}}
            @if(strtolower($user->role) === 'developer')
                <div class="dm-user-section-card">
                    <div class="dm-user-section-header">
                        <h3 class="dm-user-section-title">
                            <i class="fa-solid fa-layer-group"></i> Submitted Projects ({{ $projects->count() }})
                        </h3>
                    </div>

                    @if($projects->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0" style="font-size: 0.84rem;">
                                <thead class="table-light">
                                    <tr>
                                        <th>Project Title</th>
                                        <th>Category</th>
                                        <th>Price</th>
                                        <th>Status</th>
                                        <th>Date</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($projects as $p)
                                        <tr>
                                            <td class="fw-bold text-dark">{{ $p->title }}</td>
                                            <td>
                                                <span class="badge bg-light text-secondary border">
                                                    {{ $p->category->name ?? 'Uncategorized' }}
                                                </span>
                                            </td>
                                            <td class="fw-bold">{{ $p->currency }} {{ number_format($p->price, 2) }}</td>
                                            <td>
                                                @if($p->status === 'approved')
                                                    <span class="badge bg-success-subtle text-success border border-success-subtle">Approved</span>
                                                @elseif($p->status === 'pending')
                                                    <span class="badge bg-warning-subtle text-warning border border-warning-subtle">Pending</span>
                                                @elseif($p->status === 'rejected')
                                                    <span class="badge bg-danger-subtle text-danger border border-danger-subtle">Rejected</span>
                                                @else
                                                    <span class="badge bg-secondary-subtle text-secondary border">Inactive</span>
                                                @endif
                                            </td>
                                            <td class="text-muted">{{ $p->created_at->format('M d, Y') }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-4 text-muted">
                            <i class="fa-solid fa-folder-open mb-2" style="font-size: 2rem;"></i>
                            <p class="mb-0">This developer has not uploaded any projects yet.</p>
                        </div>
                    @endif
                </div>
            @endif

        </div>
    </div>

</div>
@endsection

