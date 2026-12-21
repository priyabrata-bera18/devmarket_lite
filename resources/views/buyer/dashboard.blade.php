@extends('layouts.app')

@section('title', 'Buyer Dashboard — DevMarket Lite')
@section('body_class', 'dm-page-developer-dashboard')

@push('styles')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
<link rel="stylesheet" href="{{ asset('assets/css/developer-dashboard.css') }}">
@endpush

@push('scripts')
<script src="{{ asset('assets/js/developer-dashboard.js') }}"></script>
@endpush

@push('styles')
<link rel="stylesheet" href="{{ asset('assets/css/buyer/dashboard.css') }}">
@endpush
@section('content')
<div class="dm-developer-dashboard-page">

    {{-- Subtle Ambient Mesh Glows & Coordinate Grid Overlay --}}
    <div class="dm-dev-mesh" aria-hidden="true">
        <div class="dm-dev-glow-orb glow-indigo"></div>
        <div class="dm-dev-glow-orb glow-purple"></div>
        <div class="dm-dev-glow-orb glow-cyan"></div>
        <div class="dm-dev-grid-overlay"></div>
    </div>

    {{-- 1. BREADCRUMB NAVIGATION --}}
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
                    <li class="dm-dev-breadcrumb-separator" aria-hidden="true">
                        <i class="bi bi-chevron-right"></i>
                    </li>
                    <li class="dm-dev-breadcrumb-item">
                        <span class="text-muted">Workspace</span>
                    </li>
                    <li class="dm-dev-breadcrumb-separator" aria-hidden="true">
                        <i class="bi bi-chevron-right"></i>
                    </li>
                    <li class="dm-dev-breadcrumb-item dm-dev-breadcrumb-current" aria-current="page">
                        <span>Buyer Dashboard</span>
                    </li>
                </ol>
            </nav>
        </div>
    </div>

    {{-- 2. WELCOME HEADER HERO BANNER --}}
    <section class="dm-dev-header-hero">
        <div class="container-xl">
            <div class="dm-dev-hero-card">
                <div class="dm-dev-hero-flex">
                    <div class="dm-dev-hero-main">
                        <div class="dm-dev-avatar-wrap">
                            @php
                                $buyerAvatarUrl = null;
                                if (!empty($buyer->image)) {
                                    if (str_starts_with($buyer->image, 'http://') || str_starts_with($buyer->image, 'https://')) {
                                        $buyerAvatarUrl = $buyer->image;
                                    } elseif (file_exists(public_path('uploads/' . $buyer->image))) {
                                        $buyerAvatarUrl = asset('uploads/' . $buyer->image);
                                    } elseif (file_exists(public_path($buyer->image))) {
                                        $buyerAvatarUrl = asset($buyer->image);
                                    }
                                }
                            @endphp

                            @if($buyerAvatarUrl)
                                <img src="{{ $buyerAvatarUrl }}" alt="{{ $buyer->name ?? 'Buyer' }}" class="dm-dev-avatar-img">
                            @else
                                <div class="dm-dev-avatar-initials">
                                    {{ strtoupper(substr($buyer->name ?? 'B', 0, 1)) }}
                                </div>
                            @endif
                            <span class="dm-dev-avatar-online" title="Active Buyer"></span>
                        </div>

                        <div class="dm-dev-hero-text">
                            <div class="dm-dev-badge-eyebrow">
                                <span class="dm-dev-badge-dot"></span>
                                <span>BUYER WORKSPACE</span>
                            </div>
                            <h1 class="dm-dev-hero-title">
                                Welcome back, <span class="dm-gradient-text">{{ $buyer->name ?? 'Buyer' }}</span>!
                            </h1>
                            <p class="dm-dev-hero-desc">
                                Track your developer conversations, notifications, saved preferences, and marketplace activity.
                            </p>
                        </div>
                    </div>

                    <div class="dm-dev-hero-actions">
                        <a href="{{ route('projects.index') }}" class="dm-btn-primary">
                            <i class="bi bi-grid-fill"></i>
                            <span>Browse Projects</span>
                        </a>
                        <a href="{{ route('messages.index') }}" class="dm-btn-secondary">
                            <i class="bi bi-chat-dots-fill"></i>
                            <span>Messages</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- 3. SUMMARY STAT CARDS --}}
    <section class="container-xl">
        <div class="dm-dev-stats-grid">
            <div class="dm-stat-card stat-total">
                <div class="dm-stat-head">
                    <span class="dm-stat-label">Unread Messages</span>
                    <div class="dm-stat-icon">
                        <i class="bi bi-chat-left-text-fill"></i>
                    </div>
                </div>
                <div class="dm-stat-body">
                    <div class="dm-stat-value">{{ $unreadMessagesCount }}</div>
                </div>
                <div class="dm-stat-footer">
                    <i class="bi bi-chat-dots text-primary"></i>
                    <span>Developer replies</span>
                </div>
            </div>

            <div class="dm-stat-card stat-pending">
                <div class="dm-stat-head">
                    <span class="dm-stat-label">Unread Notifications</span>
                    <div class="dm-stat-icon">
                        <i class="bi bi-bell-fill"></i>
                    </div>
                </div>
                <div class="dm-stat-body">
                    <div class="dm-stat-value">{{ $unreadNotificationsCount }}</div>
                </div>
                <div class="dm-stat-footer">
                    <i class="bi bi-activity text-warning"></i>
                    <span>Marketplace alerts</span>
                </div>
            </div>

            <div class="dm-stat-card stat-approved">
                <div class="dm-stat-head">
                    <span class="dm-stat-label">Active Conversations</span>
                    <div class="dm-stat-icon">
                        <i class="bi bi-people-fill"></i>
                    </div>
                </div>
                <div class="dm-stat-body">
                    <div class="dm-stat-value">{{ $totalConversationsCount }}</div>
                </div>
                <div class="dm-stat-footer">
                    <i class="bi bi-check-circle text-success"></i>
                    <span>Direct threads</span>
                </div>
            </div>

            <div class="dm-stat-card stat-earnings">
                <div class="dm-stat-head">
                    <span class="dm-stat-label">Preferred Currency</span>
                    <div class="dm-stat-icon">
                        <i class="bi bi-currency-exchange"></i>
                    </div>
                </div>
                <div class="dm-stat-body">
                    <div class="dm-stat-value">{{ strtoupper($buyer->currency_code ?? 'INR') }}</div>
                </div>
                <div class="dm-stat-footer">
                    <i class="bi bi-globe text-info"></i>
                    <span>Display preference</span>
                </div>
            </div>
        </div>
    </section>

    {{-- 4. MAIN DASHBOARD CONTENT GRID --}}
    <section class="container-xl pb-5">
        <div class="dm-dev-workspace-grid">

            {{-- LEFT COLUMN: Conversations, Notifications, Orders --}}
            <div class="d-flex flex-column gap-4">

                {{-- Recent Conversations --}}
                <div class="dm-dev-card">
                    <div class="dm-dev-card-header">
                        <div class="dm-dev-card-title-wrap">
                            <h2 class="dm-dev-card-title">
                                <i class="bi bi-chat-dots-fill"></i>
                                <span>Recent Conversations</span>
                            </h2>
                            <p class="dm-dev-card-subtitle">Direct discussions with project developers</p>
                        </div>
                        <a href="{{ route('messages.index') }}" class="btn btn-sm btn-outline-primary">View All</a>
                    </div>

                    <div style="padding: 1.4rem 1.6rem;">
                        @if($recentConversations->count() > 0)
                            <div class="list-group list-group-flush">
                                @foreach($recentConversations as $conv)
                                    <a href="{{ route('messages.show', $conv->id) }}" class="list-group-item list-group-item-action px-0 py-3 d-flex align-items-center justify-content-between">
                                        <div>
                                            <div class="fw-semibold text-dark">{{ $conv->developer->name ?? 'Developer' }}</div>
                                            <div class="small text-muted">
                                                {{ \Illuminate\Support\Str::limit($conv->latestMessage->body ?? $conv->latestMessage->message ?? 'No messages yet', 70) }}
                                            </div>
                                        </div>
                                        <span class="small text-muted">{{ $conv->updated_at ? $conv->updated_at->diffForHumans() : '' }}</span>
                                    </a>
                                @endforeach
                            </div>
                        @else
                            <div class="text-center py-4 bg-light rounded-3 border">
                                <i class="bi bi-chat-square-text text-muted fs-2 d-block mb-2"></i>
                                <p class="text-muted small mb-2">You have not started any conversations with developers yet.</p>
                                <a href="{{ route('projects.index') }}" class="btn btn-sm btn-primary">Explore Projects</a>
                            </div>
                        @endif
                    </div>
                </div>

                {{-- Recent Notifications --}}
                <div class="dm-dev-card">
                    <div class="dm-dev-card-header">
                        <div class="dm-dev-card-title-wrap">
                            <h2 class="dm-dev-card-title">
                                <i class="bi bi-bell-fill"></i>
                                <span>Recent Notifications</span>
                            </h2>
                            <p class="dm-dev-card-subtitle">Updates on your messages and marketplace activity</p>
                        </div>
                        <a href="{{ route('buyer.notifications.index') }}" class="btn btn-sm btn-outline-primary">View All</a>
                    </div>

                    <div style="padding: 1.4rem 1.6rem;">
                        @if($recentNotifications->count() > 0)
                            <div class="list-group list-group-flush">
                                @foreach($recentNotifications as $notif)
                                    <a href="{{ route('buyer.notifications.click', $notif->id) }}" class="list-group-item list-group-item-action px-0 py-3 d-flex align-items-center justify-content-between">
                                        <div>
                                            <div class="fw-semibold text-dark">
                                                {{ $notif->data['title'] ?? 'Notification' }}
                                                @if(is_null($notif->read_at))
                                                    <span class="badge bg-primary ms-1">New</span>
                                                @endif
                                            </div>
                                            <div class="small text-muted">{{ $notif->data['message'] ?? '' }}</div>
                                        </div>
                                        <span class="small text-muted">{{ $notif->created_at ? $notif->created_at->diffForHumans() : '' }}</span>
                                    </a>
                                @endforeach
                            </div>
                        @else
                            <div class="text-center py-4 bg-light rounded-3 border">
                                <i class="bi bi-bell-slash text-muted fs-2 d-block mb-2"></i>
                                <p class="text-muted small mb-0">You have no notifications right now.</p>
                            </div>
                        @endif
                    </div>
                </div>

                {{-- Orders & Purchased Projects --}}
                <div class="dm-dev-card">
                    <div class="dm-dev-card-header">
                        <div class="dm-dev-card-title-wrap">
                            <h2 class="dm-dev-card-title">
                                <i class="bi bi-bag-check-fill"></i>
                                <span>Purchased Projects &amp; Documentation</span>
                            </h2>
                            <p class="dm-dev-card-subtitle">
                                {{ $purchasedProjectsCount ?? 0 }} purchased {{ \Illuminate\Support\Str::plural('project', $purchasedProjectsCount ?? 0) }} &middot; {{ $activeOrdersCount ?? 0 }} active {{ \Illuminate\Support\Str::plural('order', $activeOrdersCount ?? 0) }}
                            </p>
                        </div>
                        <a href="{{ route('orders.index') }}" class="dm-dev-card-action">All Orders</a>
                    </div>
                    <div style="padding: 1.4rem 1.6rem;">
                        @if(isset($purchasedItems) && $purchasedItems->count() > 0)
                            <div class="d-flex flex-column gap-3">
                                @foreach($purchasedItems as $item)
                                    @php
                                        $proj = $item->project;
                                        $ord = $item->order;
                                        $hasDocs = $proj && ($proj->documentation || ($proj->documentationFiles && $proj->documentationFiles->count() > 0));
                                        $hasZip = $proj && !empty($proj->source_zip);
                                    @endphp
                                    @if($proj && $ord)
                                        <div class="p-3 border rounded-4 bg-light d-flex align-items-center justify-content-between flex-wrap gap-3">
                                            <div class="d-flex align-items-center gap-3 min-w-0">
                                                <div style="width: 72px; aspect-ratio: 16/9; border-radius: 8px; overflow: hidden; background: #0f172a; flex-shrink: 0;">
                                                    @if($proj->thumbnail_url)
                                                        <img src="{{ $proj->thumbnail_url }}" alt="{{ $proj->title }}" style="width: 100%; height: 100%; object-fit: cover;">
                                                    @endif
                                                </div>
                                                <div class="min-w-0">
                                                    <h6 class="fw-bold text-dark mb-1 text-truncate">{{ $proj->title }}</h6>
                                                    <div class="small text-secondary mb-1">
                                                        Order <strong>{{ $ord->order_number }}</strong> &middot; {{ $ord->paid_at?->format('M d, Y') ?? $ord->created_at?->format('M d, Y') }}
                                                    </div>
                                                    <div class="d-flex flex-wrap gap-1">
                                                        <span class="badge bg-success-subtle text-success-emphasis border border-success-subtle">Paid</span>
                                                        @if($hasDocs)
                                                            <span class="badge bg-primary-subtle text-primary-emphasis border border-primary-subtle">Docs Available</span>
                                                        @endif
                                                        @if($hasZip)
                                                            <span class="badge bg-dark-subtle text-dark-emphasis border">ZIP Ready</span>
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="d-flex align-items-center gap-2 flex-wrap">
                                                <a href="{{ route('buyer.purchased-projects.show', $proj->id) }}" class="btn btn-dark btn-sm rounded-pill px-3 fw-semibold">
                                                    Documentation Center
                                                </a>
                                                @if($hasZip)
                                                    <div class="dm-uiverse-dl-wrap">
                                                        <label class="dm-uiverse-dl-label" aria-label="Download project source ZIP">
                                                            <input type="checkbox" class="dm-uiverse-input" onchange="if(this.checked){ window.location.href='{{ route('orders.download', [$ord->order_number, $proj->id]) }}'; }">
                                                            <span class="dm-uiverse-circle">
                                                                <svg class="dm-uiverse-icon" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                                                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 19V5m0 14-4-4m4 4 4-4"></path>
                                                                </svg>
                                                                <div class="dm-uiverse-square"></div>
                                                            </span>
                                                            <p class="dm-uiverse-title">Download</p>
                                                            <p class="dm-uiverse-title">Open</p>
                                                        </label>
                                                    </div>
                                                @endif
                                            </div>
                                        </div>
                                    @endif
                                @endforeach
                            </div>
                            @if($purchasedItems->hasPages())
                                <div class="mt-3">{{ $purchasedItems->links() }}</div>
                            @endif
                        @else
                            <div class="text-center py-4 bg-light rounded-3 border">
                                <i class="bi bi-cart-x text-muted fs-2 d-block mb-2"></i>
                                <h6 class="fw-semibold mb-1">You haven't purchased any projects yet.</h6>
                                <p class="text-muted small mb-3">Explore the marketplace to find verified software projects and source code.</p>
                                <a href="{{ route('projects.index') }}" class="btn btn-dark btn-sm rounded-pill px-4 fw-semibold">Browse Projects</a>
                            </div>
                        @endif
                    </div>
                </div>

            </div>

            {{-- RIGHT COLUMN: Quick Actions & Account Information --}}
            <div class="d-flex flex-column gap-4">

                {{-- Quick Actions & Navigation --}}
                <div class="dm-dev-card">
                    <div class="dm-dev-card-header">
                        <div class="dm-dev-card-title-wrap">
                            <h2 class="dm-dev-card-title">
                                <i class="bi bi-lightning-charge-fill text-warning"></i>
                                <span>Quick Actions</span>
                            </h2>
                            <p class="dm-dev-card-subtitle">Fast links to marketplace &amp; account tools</p>
                        </div>
                    </div>
                    <div class="dm-quick-actions-list">
                        <a href="{{ route('projects.index') }}" class="dm-action-item">
                            <div class="dm-action-icon act-indigo">
                                <i class="bi bi-grid-fill"></i>
                            </div>
                            <div class="dm-action-text">
                                <span class="dm-action-title">Browse Projects</span>
                                <span class="dm-action-desc">Explore verified software listings</span>
                            </div>
                            <i class="bi bi-arrow-right dm-action-arrow"></i>
                        </a>

                        <a href="{{ route('buyer.wishlist.index') }}" class="dm-action-item">
                            <div class="dm-action-icon" style="background: #fff1f2; color: #e11d48;">
                                <i class="bi bi-heart-fill"></i>
                            </div>
                            <div class="dm-action-text">
                                <span class="dm-action-title">My Wishlist</span>
                                <span class="dm-action-desc">View saved projects</span>
                            </div>
                            <i class="bi bi-arrow-right dm-action-arrow"></i>
                        </a>

                        <a href="{{ route('messages.index') }}" class="dm-action-item">
                            <div class="dm-action-icon act-purple">
                                <i class="bi bi-chat-dots-fill"></i>
                            </div>
                            <div class="dm-action-text">
                                <span class="dm-action-title">Messages</span>
                                <span class="dm-action-desc">{{ $unreadMessagesCount }} unread message{{ $unreadMessagesCount === 1 ? '' : 's' }}</span>
                            </div>
                            <i class="bi bi-arrow-right dm-action-arrow"></i>
                        </a>

                        <a href="{{ route('buyer.notifications.index') }}" class="dm-action-item">
                            <div class="dm-action-icon act-amber">
                                <i class="bi bi-bell-fill"></i>
                            </div>
                            <div class="dm-action-text">
                                <span class="dm-action-title">Notifications</span>
                                <span class="dm-action-desc">{{ $unreadNotificationsCount }} unread alert{{ $unreadNotificationsCount === 1 ? '' : 's' }}</span>
                            </div>
                            <i class="bi bi-arrow-right dm-action-arrow"></i>
                        </a>

                        <a href="{{ route('profile') }}" class="dm-action-item">
                            <div class="dm-action-icon act-cyan">
                                <i class="bi bi-person-gear"></i>
                            </div>
                            <div class="dm-action-text">
                                <span class="dm-action-title">Edit Profile</span>
                                <span class="dm-action-desc">Avatar, currency &amp; contact info</span>
                            </div>
                            <i class="bi bi-arrow-right dm-action-arrow"></i>
                        </a>

                        <a href="{{ route('home.index') }}" class="dm-action-item">
                            <div class="dm-action-icon act-indigo">
                                <i class="bi bi-house-door-fill"></i>
                            </div>
                            <div class="dm-action-text">
                                <span class="dm-action-title">Back to Marketplace</span>
                                <span class="dm-action-desc">Return to public storefront</span>
                            </div>
                            <i class="bi bi-arrow-right dm-action-arrow"></i>
                        </a>

                        <a href="{{ route('logout') }}" class="dm-action-item">
                            <div class="dm-action-icon" style="background: #fef2f2; color: #ef4444;">
                                <i class="bi bi-box-arrow-right"></i>
                            </div>
                            <div class="dm-action-text">
                                <span class="dm-action-title text-danger">Logout</span>
                                <span class="dm-action-desc">Sign out of your session</span>
                            </div>
                            <i class="bi bi-arrow-right dm-action-arrow text-danger"></i>
                        </a>
                    </div>
                </div>

                {{-- Account Information --}}
                <div class="dm-dev-card">
                    <div class="dm-dev-card-header">
                        <div class="dm-dev-card-title-wrap">
                            <h2 class="dm-dev-card-title">
                                <i class="bi bi-person-badge-fill"></i>
                                <span>Account Information</span>
                            </h2>
                        </div>
                    </div>
                    <ul class="list-unstyled mb-0 small" style="padding: 1.4rem 1.6rem;">
                        <li class="py-2 border-bottom d-flex justify-content-between">
                            <span class="text-muted">Name</span>
                            <span class="fw-semibold text-dark">{{ $buyer->name }}</span>
                        </li>
                        <li class="py-2 border-bottom d-flex justify-content-between">
                            <span class="text-muted">Email</span>
                            <span class="fw-semibold text-dark">{{ $buyer->email }}</span>
                        </li>
                        @if(!empty($buyer->phone))
                        <li class="py-2 border-bottom d-flex justify-content-between">
                            <span class="text-muted">Phone</span>
                            <span class="fw-semibold text-dark">{{ $buyer->phone }}</span>
                        </li>
                        @endif
                        <li class="py-2 d-flex justify-content-between">
                            <span class="text-muted">Preferred Currency</span>
                            <span class="fw-semibold text-dark">{{ strtoupper($buyer->currency_code ?? 'INR') }}</span>
                        </li>
                    </ul>
                </div>

            </div>
        </div>
    </section>

</div>
@endsection
