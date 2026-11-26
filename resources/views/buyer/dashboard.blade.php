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
                        <a href="{{ route('projects.index') }}" class="dm-dev-btn-primary">
                            <i class="bi bi-grid-fill"></i>
                            <span>Browse Projects</span>
                        </a>
                        <a href="{{ route('messages.index') }}" class="dm-dev-btn-secondary">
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

                {{-- Orders & Purchased Projects (Transparent Pending Module State) --}}
                <div class="dm-dev-card">
                    <div class="dm-dev-card-header">
                        <div class="dm-dev-card-title-wrap">
                            <h2 class="dm-dev-card-title">
                                <i class="bi bi-bag-check-fill"></i>
                                <span>Orders &amp; Purchased Projects</span>
                            </h2>
                            <p class="dm-dev-card-subtitle">Your software purchases and authorized source downloads</p>
                        </div>
                    </div>
                    <div class="text-center py-4 bg-light rounded-3 border">
                        <i class="bi bi-cart-x text-muted fs-2 d-block mb-2"></i>
                        <h6 class="fw-semibold mb-1">No Orders Yet</h6>
                        <p class="text-muted small mb-0">Checkout and order history are not enabled yet in this environment. Browse the marketplace to explore available software projects.</p>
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
                                <i class="bi bi-lightning-charge-fill"></i>
                                <span>Quick Actions</span>
                            </h2>
                        </div>
                    </div>
                    <div class="d-grid gap-2">
                        <a href="{{ route('projects.index') }}" class="btn btn-outline-primary text-start d-flex align-items-center gap-2">
                            <i class="bi bi-grid"></i> <span>Browse Projects</span>
                        </a>
                        <a href="{{ route('messages.index') }}" class="btn btn-outline-secondary text-start d-flex align-items-center gap-2">
                            <i class="bi bi-chat-dots"></i> <span>Messages</span>
                        </a>
                        <a href="{{ route('buyer.notifications.index') }}" class="btn btn-outline-secondary text-start d-flex align-items-center gap-2">
                            <i class="bi bi-bell"></i> <span>Notifications</span>
                        </a>
                        <a href="{{ route('profile') }}" class="btn btn-outline-secondary text-start d-flex align-items-center gap-2">
                            <i class="bi bi-person-gear"></i> <span>Edit Profile</span>
                        </a>
                        <a href="{{ route('home.index') }}" class="btn btn-outline-secondary text-start d-flex align-items-center gap-2">
                            <i class="bi bi-house"></i> <span>Back to Marketplace</span>
                        </a>
                        <a href="{{ route('logout') }}" class="btn btn-outline-danger text-start d-flex align-items-center gap-2">
                            <i class="bi bi-box-arrow-right"></i> <span>Logout</span>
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
                    <ul class="list-unstyled mb-0 small">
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
