@extends('layouts.app')

@section('title', 'Notifications — Buyer Center | DevMarket Lite')
@section('body_class', 'dm-page-developer-notifications')

@push('styles')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="{{ asset('assets/css/developer-notifications.css') }}">
@endpush

@push('scripts')
    <script src="{{ asset('assets/js/developer-notifications.js') }}"></script>
@endpush

@section('content')
    <div class="dm-notif-center-page" id="dmNotifCenterPage">
        <div class="container-xl dm-notif-center-container">

            {{-- ==================================================================
            1. HEADER SECTION
            ================================================================== --}}
            <header class="dm-notif-center-header">
                <div class="dm-notif-center-header-left">
                    {{-- Back button to Home --}}
                    <a href="{{ route('home.index') }}" class="dm-notif-back-btn" title="Back to Home"
                        aria-label="Back to Home">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"
                            stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <line x1="19" y1="12" x2="5" y2="12"></line>
                            <polyline points="12 19 5 12 12 5"></polyline>
                        </svg>
                    </a>
                    <div>
                        <h1 class="dm-notif-center-title">Buyer Notifications</h1>
                        <p class="dm-notif-center-subtitle">Stay updated with developer messages and order activity.</p>
                    </div>
                </div>

                <div class="dm-notif-center-header-actions">
                    {{-- Dynamic Unread Count Pill --}}
                    <span class="dm-notif-unread-pill" id="dmNotifCenterUnreadPill">
                        <span id="dmNotifCenterUnreadCountNum">{{ $unreadCount }}</span>&nbsp;Unread
                    </span>

                    {{-- Mark All As Read Button --}}
                    <button type="button" class="dm-notif-mark-all-page-btn {{ $unreadCount > 0 ? '' : 'd-none' }}"
                        id="dmNotifCenterMarkAllBtn" data-url="{{ route('buyer.notifications.read-all') }}"
                        title="Mark all notifications as read">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"
                            stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <polyline points="20 6 9 17 4 12"></polyline>
                        </svg>
                        <span>Mark All as Read</span>
                    </button>
                </div>
            </header>

            {{-- ==================================================================
            2. HORIZONTAL SCROLLABLE FILTER TABS
            ================================================================== --}}
            <div class="dm-notif-tabs-wrapper">
                <nav class="dm-notif-tabs-scroll" aria-label="Notification category filters">
                    {{-- All Tab --}}
                    <a href="{{ route('buyer.notifications.index', ['filter' => 'all']) }}"
                        class="dm-notif-tab {{ $filter === 'all' ? 'active' : '' }}">
                        <span>All</span>
                        <span class="dm-notif-tab-count">{{ $allCount }}</span>
                    </a>

                    {{-- Unread Tab --}}
                    <a href="{{ route('buyer.notifications.index', ['filter' => 'unread']) }}"
                        class="dm-notif-tab {{ $filter === 'unread' ? 'active' : '' }}">
                        <span>Unread</span>
                        <span class="dm-notif-tab-count" id="dmNotifTabUnreadCount">{{ $unreadCount }}</span>
                    </a>

                    {{-- Messages Tab --}}
                    <a href="{{ route('buyer.notifications.index', ['filter' => 'messages']) }}"
                        class="dm-notif-tab {{ $filter === 'messages' ? 'active' : '' }}">
                        <span>Messages</span>
                        <span class="dm-notif-tab-count">{{ $messagesCount }}</span>
                    </a>

                    {{-- Orders Tab --}}
                    <a href="{{ route('buyer.notifications.index', ['filter' => 'orders']) }}"
                        class="dm-notif-tab {{ $filter === 'orders' ? 'active' : '' }}">
                        <span>Orders</span>
                        <span class="dm-notif-tab-count">{{ $ordersCount }}</span>
                    </a>

                    {{-- Account / System Tab --}}
                    <a href="{{ route('buyer.notifications.index', ['filter' => 'system']) }}"
                        class="dm-notif-tab {{ $filter === 'system' ? 'active' : '' }}">
                        <span>Account</span>
                        <span class="dm-notif-tab-count">{{ $systemCount }}</span>
                    </a>
                </nav>
            </div>

            {{-- ==================================================================
            3. NOTIFICATION CARDS LIST
            ================================================================== --}}
            <div class="dm-notif-center-cards" id="dmNotifCenterCards">
                @forelse($notifications as $notification)
                    @php
                        $data = $notification->data;
                        $isUnread = is_null($notification->read_at);
                        $type = $data['type'] ?? 'general';
                        $title = $data['title'] ?? 'Notification';
                        $message = $data['message'] ?? '';
                        $createdAt = $notification->created_at;

                        $clickUrl = route('buyer.notifications.click', $notification->id);
                        $readUrl = route('buyer.notifications.read', $notification->id);
                        $deleteUrl = route('buyer.notifications.destroy', $notification->id);
                    @endphp

                    <div class="dm-notif-card {{ $isUnread ? 'unread' : 'read' }}" data-id="{{ $notification->id }}"
                        data-is-unread="{{ $isUnread ? '1' : '0' }}" id="dmNotifCard_{{ $notification->id }}">

                        {{-- Type Icon Badge --}}
                        <div class="dm-notif-card-icon badge-{{ $type }}" aria-hidden="true">
                            @if($type === 'new_message' || str_contains($type, 'message'))
                                {{-- Message Chat Bubble --}}
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                    <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path>
                                </svg>
                            @elseif(str_contains($type, 'order') || str_contains($type, 'payment') || str_contains($type, 'approved'))
                                {{-- Success / Order Checkmark --}}
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                    <polyline points="20 6 9 17 4 12"></polyline>
                                </svg>
                            @elseif(str_contains($type, 'rejected') || str_contains($type, 'cancel'))
                                {{-- Decline Icon --}}
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                    <circle cx="12" cy="12" r="10"></circle>
                                    <line x1="15" y1="9" x2="9" y2="15"></line>
                                    <line x1="9" y1="9" x2="15" y2="15"></line>
                                </svg>
                            @else
                                {{-- Bell Icon --}}
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                    <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"></path>
                                    <path d="M13.73 21a2 2 0 0 1-3.46 0"></path>
                                </svg>
                            @endif
                        </div>

                        {{-- Clickable Main Body --}}
                        <a href="{{ $clickUrl }}" class="dm-notif-card-main" title="{{ $title }}">
                            <div class="dm-notif-card-top">
                                <h3 class="dm-notif-card-title">{{ $title }}</h3>
                                <span class="dm-notif-card-time">
                                    <i class="bi bi-clock me-1"></i>
                                    <span>{{ $createdAt->diffForHumans() }}</span>
                                </span>
                            </div>
                            <p class="dm-notif-card-desc">{{ $message }}</p>
                        </a>

                        {{-- Card Actions --}}
                        <div class="dm-notif-card-actions">
                            @if($isUnread)
                                {{-- Quick Mark Read Action --}}
                                <button type="button" class="dm-notif-card-action-btn" data-action="mark-read"
                                    data-url="{{ $readUrl }}" title="Mark as read"
                                    aria-label="Mark notification as read">
                                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                        stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                        <polyline points="20 6 9 17 4 12"></polyline>
                                    </svg>
                                </button>
                            @endif

                            {{-- 3-Dot Context Dropdown --}}
                            <div class="dropdown">
                                <button type="button" class="dm-notif-card-action-btn" data-bs-toggle="dropdown"
                                    data-bs-display="static" aria-expanded="false" title="Actions"
                                    aria-label="Notification options">
                                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                        stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                        <circle cx="12" cy="12" r="1"></circle>
                                        <circle cx="12" cy="5" r="1"></circle>
                                        <circle cx="12" cy="19" r="1"></circle>
                                    </svg>
                                </button>

                                <ul class="dropdown-menu dropdown-menu-end dm-dev-notif-context-menu shadow-sm">
                                    @if($isUnread)
                                        <li>
                                            <button type="button" class="dm-dev-notif-context-item" data-action="mark-read"
                                                data-url="{{ $readUrl }}">
                                                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                    stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                                    <polyline points="20 6 9 17 4 12"></polyline>
                                                </svg>
                                                <span>Mark as read</span>
                                            </button>
                                        </li>
                                    @endif
                                    <li>
                                        <button type="button" class="dm-dev-notif-context-item danger" data-action="delete"
                                            data-url="{{ $deleteUrl }}">
                                            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                                <polyline points="3 6 5 6 21 6"></polyline>
                                                <path
                                                    d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2">
                                                </path>
                                            </svg>
                                            <span>Delete</span>
                                        </button>
                                    </li>
                                </ul>
                            </div>
                        </div>

                    </div>
                @empty
                    <div class="dm-notif-page-empty">
                        <div class="dm-notif-page-empty-icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round">
                                <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"></path>
                                <path d="M13.73 21a2 2 0 0 1-3.46 0"></path>
                                <line x1="2" y1="2" x2="22" y2="22"></line>
                            </svg>
                        </div>

                        @if($filter === 'unread')
                            <h2 class="dm-notif-page-empty-title">All Caught Up!</h2>
                            <p class="dm-notif-page-empty-desc">You have no unread notifications.</p>
                            <a href="{{ route('buyer.notifications.index', ['filter' => 'all']) }}"
                                class="dm-notif-page-empty-btn">
                                <span>View All Notifications</span>
                            </a>
                        @else
                            <h2 class="dm-notif-page-empty-title">No Notifications Yet</h2>
                            <p class="dm-notif-page-empty-desc">Your notification center is empty. When developers reply to your messages or project updates arrive, they will appear here.</p>
                            <a href="{{ route('home.index') }}" class="dm-notif-page-empty-btn">
                                <span>Explore Marketplace</span>
                            </a>
                        @endif
                    </div>
                @endforelse
            </div>

            {{-- ==================================================================
            4. PAGINATION
            ================================================================== --}}
            @if($notifications->hasPages())
                <div class="dm-notif-pagination">
                    {{ $notifications->links() }}
                </div>
            @endif

        </div>
    </div>
@endsection

