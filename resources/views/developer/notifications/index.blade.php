@extends('layouts.app')

@section('title', 'Notifications — Developer Center | DevMarket Lite')
@section('body_class', 'dm-page-developer-notifications')

@push('styles')
    {{-- Bootstrap Icons CDN --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    {{-- Developer Notifications Stylesheet --}}
    <link rel="stylesheet" href="{{ asset('assets/css/developer-notifications.css') }}">
@endpush

@push('scripts')
    {{-- Developer Notifications Interactive Client Script --}}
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
                    {{-- Back button to Developer Dashboard --}}
                    <a href="{{ route('developer.dashboard') }}" class="dm-notif-back-btn" title="Back to Dashboard"
                        aria-label="Back to Dashboard">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"
                            stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <line x1="19" y1="12" x2="5" y2="12"></line>
                            <polyline points="12 19 5 12 12 5"></polyline>
                        </svg>
                    </a>
                    <div>
                        <h1 class="dm-notif-center-title">Notifications</h1>
                        <p class="dm-notif-center-subtitle">Stay updated with your marketplace activity and proposals.</p>
                    </div>
                </div>

                <div class="dm-notif-center-header-actions">
                    {{-- Dynamic Unread Count Pill --}}
                    <span class="dm-notif-unread-pill" id="dmNotifCenterUnreadPill">
                        <span id="dmNotifCenterUnreadCountNum">{{ $unreadCount }}</span>&nbsp;Unread
                    </span>

                    {{-- Mark All As Read Button --}}
                    <button type="button" class="dm-notif-mark-all-page-btn {{ $unreadCount > 0 ? '' : 'd-none' }}"
                        id="dmNotifCenterMarkAllBtn" data-url="{{ route('developer.notifications.read-all') }}"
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
                    <a href="{{ route('developer.notifications.index', ['filter' => 'all']) }}"
                        class="dm-notif-tab {{ $filter === 'all' ? 'active' : '' }}">
                        <span>All</span>
                        <span class="dm-notif-tab-count">{{ $allCount }}</span>
                    </a>

                    {{-- Unread Tab --}}
                    <a href="{{ route('developer.notifications.index', ['filter' => 'unread']) }}"
                        class="dm-notif-tab {{ $filter === 'unread' ? 'active' : '' }}">
                        <span>Unread</span>
                        <span class="dm-notif-tab-count" id="dmNotifTabUnreadCount">{{ $unreadCount }}</span>
                    </a>

                    {{-- Projects Tab --}}
                    <a href="{{ route('developer.notifications.index', ['filter' => 'projects']) }}"
                        class="dm-notif-tab {{ $filter === 'projects' ? 'active' : '' }}">
                        <span>Projects</span>
                        <span class="dm-notif-tab-count">{{ $projectsCount }}</span>
                    </a>

                    {{-- Categories Tab --}}
                    <a href="{{ route('developer.notifications.index', ['filter' => 'categories']) }}"
                        class="dm-notif-tab {{ $filter === 'categories' ? 'active' : '' }}">
                        <span>Categories</span>
                        <span class="dm-notif-tab-count">{{ $categoriesCount }}</span>
                    </a>

                    {{-- Messages Tab --}}
                    <a href="{{ route('developer.notifications.index', ['filter' => 'messages']) }}"
                        class="dm-notif-tab {{ $filter === 'messages' ? 'active' : '' }}">
                        <span>Messages</span>
                        <span class="dm-notif-tab-count">{{ $messagesCount }}</span>
                    </a>

                    {{-- Account Tab --}}
                    <a href="{{ route('developer.notifications.index', ['filter' => 'account']) }}"
                        class="dm-notif-tab {{ $filter === 'account' ? 'active' : '' }}">
                        <span>Account</span>
                        <span class="dm-notif-tab-count">{{ $accountCount }}</span>
                    </a>
                </nav>
            </div>

            {{-- ==================================================================
            3. NOTIFICATION CARDS LIST
            ================================================================== --}}
            <div class="dm-notif-center-cards" id="dmNotifCenterCards">
                @forelse($notifications as $notification)
                    @php
                        $nData = $notification->data ?? [];
                        $nType = $nData['type'] ?? 'general';
                        $nTitle = $nData['title'] ?? 'Developer Notification';
                        $nMessage = $nData['message'] ?? '';
                        $isUnread = is_null($notification->read_at);
                    @endphp

                    <div class="dm-notif-card {{ $isUnread ? 'unread' : 'read' }}" data-id="{{ $notification->id }}"
                        data-is-unread="{{ $isUnread ? '1' : '0' }}">

                        {{-- Type Icon Badge --}}
                        <div class="dm-notif-card-icon badge-{{ $nType }}" aria-hidden="true">
                            @if($nType === 'category_approved' || $nType === 'project_approved')
                                {{-- Checkmark Icon --}}
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                    <polyline points="20 6 9 17 4 12"></polyline>
                                </svg>
                            @elseif($nType === 'category_rejected' || $nType === 'project_rejected')
                                {{-- Decline Icon --}}
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                    <circle cx="12" cy="12" r="10"></circle>
                                    <line x1="15" y1="9" x2="9" y2="15"></line>
                                    <line x1="9" y1="9" x2="15" y2="15"></line>
                                </svg>
                            @elseif($nType === 'project_deactivated')
                                {{-- Deactivated / Pause Icon --}}
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                    <circle cx="12" cy="12" r="10"></circle>
                                    <line x1="10" y1="15" x2="10" y2="9"></line>
                                    <line x1="14" y1="15" x2="14" y2="9"></line>
                                </svg>
                            @elseif($nType === 'new_message')
                                {{-- Message Chat Bubble --}}
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                    <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path>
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
                        <a href="{{ route('developer.notifications.click', $notification->id) }}" class="dm-notif-card-main"
                            title="{{ $nTitle }}">
                            <div class="dm-notif-card-top">
                                <h3 class="dm-notif-card-title">{{ $nTitle }}</h3>
                                <span class="dm-notif-card-time">
                                    <i class="bi bi-clock me-1"></i>
                                    <span>{{ $notification->created_at->diffForHumans() }}</span>
                                </span>
                            </div>
                            <p class="dm-notif-card-desc">{{ $nMessage }}</p>
                        </a>

                        {{-- Card Actions --}}
                        <div class="dm-notif-card-actions">
                            @if($isUnread)
                                {{-- Quick Mark Read Action --}}
                                <button type="button" class="dm-notif-card-action-btn" data-action="mark-read"
                                    data-url="{{ route('developer.notifications.read', $notification->id) }}" title="Mark as read"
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
                                                data-url="{{ route('developer.notifications.read', $notification->id) }}">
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
                                            data-url="{{ route('developer.notifications.destroy', $notification->id) }}">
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
                    {{-- Contextual Empty States --}}
                    <div class="dm-notif-page-empty" id="dmNotifCenterEmptyState">
                        <div class="dm-notif-page-empty-icon" aria-hidden="true">
                            @if($filter === 'unread')
                                {{-- Check circle for unread caught-up --}}
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round">
                                    <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                                    <polyline points="22 4 12 14.01 9 11.01"></polyline>
                                </svg>
                            @elseif($filter === 'projects')
                                {{-- Projects box --}}
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round">
                                    <path d="M22 19a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5l2 3h9a2 2 0 0 1 2 2z"></path>
                                </svg>
                            @elseif($filter === 'categories')
                                {{-- Folder tree --}}
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round">
                                    <rect x="3" y="3" width="7" height="7"></rect>
                                    <rect x="14" y="3" width="7" height="7"></rect>
                                    <rect x="14" y="14" width="7" height="7"></rect>
                                    <rect x="3" y="14" width="7" height="7"></rect>
                                </svg>
                            @elseif($filter === 'messages')
                                {{-- Messages chat --}}
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round">
                                    <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path>
                                </svg>
                            @else
                                {{-- Bell slash --}}
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round">
                                    <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"></path>
                                    <path d="M13.73 21a2 2 0 0 1-3.46 0"></path>
                                    <line x1="2" y1="2" x2="22" y2="22"></line>
                                </svg>
                            @endif
                        </div>

                        @if($filter === 'unread')
                            <h2 class="dm-notif-page-empty-title">All Caught Up!</h2>
                            <p class="dm-notif-page-empty-desc">You have no unread notifications. New alerts regarding your
                                proposals and projects will appear here.</p>
                            <a href="{{ route('developer.notifications.index', ['filter' => 'all']) }}"
                                class="dm-notif-page-empty-btn">
                                <span>View All Notifications</span>
                            </a>
                        @elseif($filter !== 'all')
                            <h2 class="dm-notif-page-empty-title">No {{ ucfirst($filter) }} Notifications</h2>
                            <p class="dm-notif-page-empty-desc">There are currently no notifications matching the
                                "{{ ucfirst($filter) }}" category.</p>
                            <a href="{{ route('developer.notifications.index', ['filter' => 'all']) }}"
                                class="dm-notif-page-empty-btn">
                                <span>View All Notifications</span>
                            </a>
                        @else
                            <h2 class="dm-notif-page-empty-title">No Notifications Yet</h2>
                            <p class="dm-notif-page-empty-desc">Your notification center is empty. When your projects are approved
                                or category suggestions are reviewed, you'll see them here.</p>
                            <a href="{{ route('developer.dashboard') }}" class="dm-notif-page-empty-btn">
                                <span>Go to Dashboard</span>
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