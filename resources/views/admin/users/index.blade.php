@extends('admin.layouts.app')

@section('title', 'User Management | Admin Control Center')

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
            <span class="current" aria-current="page">Users</span>
        </nav>

        {{-- ======================================================================
        2. PAGE HEADER
        ====================================================================== --}}
        <header class="dm-admin-users-header">
            <div class="dm-admin-users-header-text">
                <div class="dm-admin-users-eyebrow">
                    <span class="dm-admin-users-eyebrow-dot"></span>
                    <span>AUTHENTICATION & ACCESS</span>
                </div>
                <h1 class="dm-admin-users-title">User Management</h1>
                <p class="dm-admin-users-subtitle">
                    Manage and monitor all registered Buyers and Developers across DevMarket Lite.
                </p>
            </div>

            <div class="dm-admin-users-header-actions">
                <span class="dm-admin-users-badge-total">
                    <i class="fa-solid fa-users"></i>
                    <span>{{ number_format($totalUsers) }} Total Registered</span>
                </span>
            </div>
        </header>

        {{-- ======================================================================
        3. STATISTICS SUMMARY CARDS (DB-Driven)
        ====================================================================== --}}
        <div class="dm-admin-users-stats-grid">
            {{-- Card 1: Total Users --}}
            <a href="{{ route('admin.users.index') }}" class="dm-user-stat-card card-total" title="View all users">
                <div class="dm-user-stat-watermark" aria-hidden="true">
                    <i class="fa-solid fa-users"></i>
                </div>
                <div class="dm-user-stat-top">
                    <span class="dm-user-stat-label">Total Users</span>
                    <div class="dm-user-stat-icon">
                        <i class="fa-solid fa-users"></i>
                    </div>
                </div>
                <div class="dm-user-stat-number">{{ number_format($totalUsers) }}</div>
                <div class="dm-user-stat-meta">
                    <i class="fa-solid fa-shield-halved"></i>
                    <span>All accounts</span>
                </div>
            </a>

            {{-- Card 2: Total Developers --}}
            <a href="{{ route('admin.users.index', ['role' => 'developer']) }}" class="dm-user-stat-card card-dev"
                title="Filter developers">
                <div class="dm-user-stat-watermark" aria-hidden="true">
                    <i class="fa-solid fa-code"></i>
                </div>
                <div class="dm-user-stat-top">
                    <span class="dm-user-stat-label">Developers</span>
                    <div class="dm-user-stat-icon">
                        <i class="fa-solid fa-laptop-code"></i>
                    </div>
                </div>
                <div class="dm-user-stat-number">{{ number_format($totalDevelopers) }}</div>
                <div class="dm-user-stat-meta">
                    <i class="fa-solid fa-code-branch"></i>
                    <span>Sellers & Creators</span>
                </div>
            </a>

            {{-- Card 3: Total Buyers --}}
            <a href="{{ route('admin.users.index', ['role' => 'buyer']) }}" class="dm-user-stat-card card-buyer"
                title="Filter buyers">
                <div class="dm-user-stat-watermark" aria-hidden="true">
                    <i class="fa-solid fa-cart-shopping"></i>
                </div>
                <div class="dm-user-stat-top">
                    <span class="dm-user-stat-label">Buyers</span>
                    <div class="dm-user-stat-icon">
                        <i class="fa-solid fa-bag-shopping"></i>
                    </div>
                </div>
                <div class="dm-user-stat-number">{{ number_format($totalBuyers) }}</div>
                <div class="dm-user-stat-meta">
                    <i class="fa-solid fa-wallet"></i>
                    <span>Clients & Shoppers</span>
                </div>
            </a>

            {{-- Card 4: Active Users --}}
            <a href="{{ route('admin.users.index', ['status' => 'active']) }}" class="dm-user-stat-card card-active"
                title="Filter active users">
                <div class="dm-user-stat-watermark" aria-hidden="true">
                    <i class="fa-solid fa-circle-check"></i>
                </div>
                <div class="dm-user-stat-top">
                    <span class="dm-user-stat-label">Active Users</span>
                    <div class="dm-user-stat-icon">
                        <i class="fa-solid fa-check"></i>
                    </div>
                </div>
                <div class="dm-user-stat-number">{{ number_format($totalActive) }}</div>
                <div class="dm-user-stat-meta text-success">
                    <i class="fa-solid fa-signal"></i>
                    <span>Normal access</span>
                </div>
            </a>

            {{-- Card 5: Inactive / Suspended Users --}}
            <a href="{{ route('admin.users.index', ['status' => 'inactive']) }}" class="dm-user-stat-card card-inactive"
                title="Filter inactive users">
                <div class="dm-user-stat-watermark" aria-hidden="true">
                    <i class="fa-solid fa-user-slash"></i>
                </div>
                <div class="dm-user-stat-top">
                    <span class="dm-user-stat-label">Inactive Users</span>
                    <div class="dm-user-stat-icon">
                        <i class="fa-solid fa-ban"></i>
                    </div>
                </div>
                <div class="dm-user-stat-number">{{ number_format($totalInactive) }}</div>
                <div class="dm-user-stat-meta text-danger">
                    <i class="fa-solid fa-lock"></i>
                    <span>Deactivated / Suspended</span>
                </div>
            </a>
        </div>

        {{-- ======================================================================
        4. TOOLBAR, SEARCH & FILTERS
        ====================================================================== --}}
        <div class="dm-user-management-card">
            <div class="dm-user-management-toolbar">
                <form action="{{ route('admin.users.index') }}" method="GET" class="dm-user-filter-form">
                    {{-- Search by Name, Email, Phone, ID --}}
                    <div class="dm-user-search-box">
                        <i class="fa-solid fa-magnifying-glass dm-user-search-icon" aria-hidden="true"></i>
                        <input type="search" name="search" id="dmUserSearchInput" class="dm-user-search-input"
                            placeholder="Search by name, email, or phone..." value="{{ request('search') }}"
                            autocomplete="off">
                        <button type="button" class="dm-user-search-clear" id="dmUserSearchClear" title="Clear search">
                            <i class="fa-solid fa-xmark"></i>
                        </button>
                    </div>

                    {{-- Filters & Sort --}}
                    <div class="dm-user-filter-group">
                        {{-- Role Filter --}}
                        <select name="role" class="dm-user-filter-select" aria-label="Filter by role">
                            <option value="">All Roles</option>
                            <option value="developer" {{ request('role') === 'developer' ? 'selected' : '' }}>Developer
                            </option>
                            <option value="buyer" {{ request('role') === 'buyer' ? 'selected' : '' }}>Buyer</option>
                        </select>

                        {{-- Account Status Filter --}}
                        <select name="status" class="dm-user-filter-select" aria-label="Filter by account status">
                            <option value="">All Statuses</option>
                            <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Active</option>
                            <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Inactive /
                                Suspended</option>
                        </select>

                        {{-- Registration Date Filter --}}
                        <select name="date" class="dm-user-filter-select" aria-label="Filter by registration date">
                            <option value="">All Dates</option>
                            <option value="today" {{ request('date') === 'today' ? 'selected' : '' }}>Registered Today
                            </option>
                            <option value="this_week" {{ request('date') === 'this_week' ? 'selected' : '' }}>This Week
                            </option>
                            <option value="this_month" {{ request('date') === 'this_month' ? 'selected' : '' }}>This Month
                            </option>
                            <option value="this_year" {{ request('date') === 'this_year' ? 'selected' : '' }}>This Year
                            </option>
                        </select>

                        {{-- Submit Filter Button --}}
                        <button type="submit" class="dm-user-filter-btn" title="Apply filters">
                            <i class="fa-solid fa-filter"></i>
                            <span>Filter</span>
                        </button>

                        {{-- Reset Button --}}
                        @if(request()->hasAny(['search', 'role', 'status', 'date']))
                            <a href="{{ route('admin.users.index') }}" class="dm-user-reset-btn" title="Reset all filters">
                                <i class="fa-solid fa-rotate-left"></i>
                                <span>Reset</span>
                            </a>
                        @endif

                        {{-- Visible Count Badge --}}
                        <span class="dm-user-counter-badge">
                            Showing {{ $users->count() }} of {{ $users->total() }}
                        </span>
                    </div>
                </form>
            </div>

            {{-- ==================================================================
            5. USERS TABLE
            ================================================================== --}}
            <div class="dm-user-table-wrapper">
                <table class="dm-user-table" id="dmUserTable">
                    <thead>
                        <tr>
                            <th scope="col" style="min-width: 240px;">User</th>
                            <th scope="col" style="min-width: 220px;">Email</th>
                            <th scope="col" style="min-width: 140px;">Phone</th>
                            <th scope="col" style="min-width: 120px;">Role</th>
                            <th scope="col" style="min-width: 100px;">Country</th>
                            <th scope="col" style="min-width: 120px;">Status</th>
                            <th scope="col" style="min-width: 140px;">Joined Date</th>
                            <th scope="col" class="text-end" style="min-width: 150px;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($users as $user)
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
                                $isActive = (int) $user->status === 1;
                            @endphp
                            <tr id="userRow_{{ $user->id }}">
                                {{-- User (Avatar + Name + ID) --}}
                                <td>
                                    <div class="dm-user-cell">
                                        @if($userAvatarUrl)
                                            <img src="{{ $userAvatarUrl }}" alt="{{ $user->name }}" class="dm-user-avatar"
                                                loading="lazy">
                                        @else
                                            <div class="dm-user-avatar-initials">{{ $initial }}</div>
                                        @endif
                                        <div class="dm-user-info">
                                            <a href="{{ route('admin.users.show', $user->id) }}" class="dm-user-name-link"
                                                title="View {{ $user->name }}">
                                                {{ $user->name }}
                                            </a>
                                            <span
                                                class="dm-user-id-sub">#USR-{{ str_pad($user->id, 4, '0', STR_PAD_LEFT) }}</span>
                                        </div>
                                    </div>
                                </td>

                                {{-- Email --}}
                                <td>
                                    <div class="text-truncate" style="max-width: 200px;" title="{{ $user->email }}">
                                        {{ $user->email }}
                                    </div>
                                    @if($user->email_verified_at)
                                        <span class="badge bg-success-subtle text-success border border-success-subtle"
                                            style="font-size: 0.65rem;">
                                            <i class="fa-solid fa-check"></i> Verified
                                        </span>
                                    @endif
                                </td>

                                {{-- Phone --}}
                                <td>
                                    {{ $user->phone ?: '—' }}
                                </td>

                                {{-- Role --}}
                                <td>
                                    @if(strtolower($user->role) === 'developer')
                                        <span class="dm-role-badge dm-role-developer">
                                            <i class="fa-solid fa-laptop-code"></i> Developer
                                        </span>
                                    @else
                                        <span class="dm-role-badge dm-role-buyer">
                                            <i class="fa-solid fa-bag-shopping"></i> Buyer
                                        </span>
                                    @endif
                                </td>

                                {{-- Country --}}
                                <td>
                                    @if($user->country_code)
                                        <span class="badge bg-light text-dark border">
                                            {{ strtoupper($user->country_code) }}
                                        </span>
                                    @else
                                        <span class="text-muted">—</span>
                                    @endif
                                </td>

                                {{-- Status --}}
                                <td class="dm-status-pill-container">
                                    @if($isActive)
                                        <span class="dm-status-pill dm-status-active">
                                            <span class="dm-status-dot"></span>
                                            <span>Active</span>
                                        </span>
                                    @else
                                        <span class="dm-status-pill dm-status-inactive">
                                            <span class="dm-status-dot"></span>
                                            <span>Inactive</span>
                                        </span>
                                    @endif
                                </td>

                                {{-- Joined Date --}}
                                <td>
                                    <span title="{{ $user->created_at ? $user->created_at->format('M d, Y h:i A') : '—' }}">
                                        {{ $user->created_at ? $user->created_at->format('M d, Y') : '—' }}
                                    </span>
                                </td>

                                {{-- Actions --}}
                                <td class="text-end">
                                    <div class="dm-user-action-btn-group">
                                        {{-- View Details --}}
                                        <a href="{{ route('admin.users.show', $user->id) }}" class="dm-user-btn-view"
                                            title="View details">
                                            <i class="fa-solid fa-eye"></i>
                                        </a>

                                        {{-- Activate / Deactivate Toggle --}}
                                        @if($isActive)
                                            <button type="button" class="dm-user-btn-toggle btn-deactivate"
                                                data-action="toggle-status" data-user-id="{{ $user->id }}"
                                                data-user-name="{{ $user->name }}" data-current-status="1"
                                                title="Deactivate account">
                                                <i class="fa-solid fa-user-slash"></i>
                                                <span>Deactivate</span>
                                            </button>
                                        @else
                                            <button type="button" class="dm-user-btn-toggle btn-activate"
                                                data-action="toggle-status" data-user-id="{{ $user->id }}"
                                                data-user-name="{{ $user->name }}" data-current-status="0" title="Activate account">
                                                <i class="fa-solid fa-user-check"></i>
                                                <span>Activate</span>
                                            </button>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-5">
                                    <div class="py-4">
                                        <div class="mb-3 text-muted" style="font-size: 2.5rem;">
                                            <i class="fa-solid fa-user-group"></i>
                                        </div>
                                        <h5 class="fw-bold text-dark">No users found</h5>
                                        <p class="text-muted mb-3">No buyers or developers matched your current search and
                                            filter criteria.</p>
                                        <a href="{{ route('admin.users.index') }}" class="btn btn-sm btn-outline-primary">
                                            <i class="fa-solid fa-rotate-left me-1"></i> Clear all filters
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- ==================================================================
            6. PAGINATION
            ================================================================== --}}
            @if($users->hasPages())
                <div class="dm-user-pagination-wrapper">
                    <div class="dm-user-pagination-info">
                        Showing <strong>{{ $users->firstItem() }}</strong> to <strong>{{ $users->lastItem() }}</strong> of
                        <strong>{{ $users->total() }}</strong> users
                    </div>
                    <div class="dm-user-pagination-links">
                        {{ $users->links('pagination::bootstrap-4') }}
                    </div>
                </div>
            @endif
        </div>

    </div>
@endsection