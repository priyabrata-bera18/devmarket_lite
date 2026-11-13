@php
    $devUser = Auth::guard('test')->user();
    if (!$devUser || $devUser->role !== 'developer') {
        return;
    }

    $devNotifications = $devUser->notifications()->latest()->take(10)->get();
    $devUnreadCount = $devUser->unreadNotifications()->count();
@endphp

<div class="dropdown dm-dev-notif-wrap" id="dmDevNotificationDropdownWrap"
    data-read-all-url="{{ route('developer.notifications.read-all') }}">

    {{-- Notification Bell Trigger Button --}}
    <button type="button" class="dm-dev-notif-btn" id="dmDevNotificationBtn" data-bs-toggle="dropdown"
        data-bs-auto-close="outside" aria-expanded="false" aria-label="Developer Notifications"
        title="Developer Notifications">

        {{-- Bell SVG --}}
        <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"
            stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"></path>
            <path d="M13.73 21a2 2 0 0 1-3.46 0"></path>
        </svg>

        {{-- Radar Ping Pulse --}}
        <span class="dm-dev-notif-pulse {{ $devUnreadCount > 0 ? '' : 'd-none' }}" id="dmDevNotificationPulse"
            aria-hidden="true"></span>

        {{-- Counter Badge --}}
        <span class="dm-dev-notif-badge {{ $devUnreadCount > 0 ? '' : 'd-none' }}" id="dmDevNotificationBadge">
            {{ $devUnreadCount > 99 ? '99+' : $devUnreadCount }}
        </span>
    </button>

    {{-- Dropdown Surface --}}
    <div class="dropdown-menu dropdown-menu-end dm-dev-notif-dropdown shadow-lg" aria-labelledby="dmDevNotificationBtn">

        {{-- Dropdown Header --}}
        <div class="dm-dev-notif-header">
            <div class="dm-dev-notif-title-wrap">
                <h4 class="dm-dev-notif-title">Notifications</h4>
                <span class="dm-dev-notif-count-pill" id="dmDevNotificationHeaderPill">
                    <span id="dmDevNotificationUnreadCount">{{ $devUnreadCount }}</span> Unread
                </span>
            </div>

            {{-- Mark all as read button --}}
            <button type="button" class="dm-dev-notif-mark-all-btn {{ $devUnreadCount > 0 ? '' : 'd-none' }}"
                id="dmDevBtnMarkAllRead" title="Mark all notifications as read">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"
                    stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <polyline points="20 6 9 17 4 12"></polyline>
                </svg>
                <span>Mark all read</span>
            </button>
        </div>

        {{-- Notification List --}}
        <ul class="dm-dev-notif-list" id="dmDevNotificationList">
            @forelse($devNotifications as $notification)
                @php
                    $nData = $notification->data ?? [];
                    $nType = $nData['type'] ?? 'general';
                    $nTitle = $nData['title'] ?? 'Developer Update';
                    $nMessage = $nData['message'] ?? '';
                    $isUnread = is_null($notification->read_at);
                @endphp

                <li class="dm-dev-notif-item {{ $isUnread ? 'unread' : 'read' }}" data-id="{{ $notification->id }}"
                    data-is-unread="{{ $isUnread ? '1' : '0' }}">

                    {{-- Main Clickable Area (Redirects safely via click route) --}}
                    <a href="{{ route('developer.notifications.click', $notification->id) }}" class="dm-dev-notif-link"
                        title="{{ $nTitle }}">

                        {{-- Type-specific Icon Badge --}}
                        <div class="dm-dev-notif-icon-badge badge-{{ $nType }}" aria-hidden="true">
                            @if($nType === 'category_approved' || $nType === 'project_approved')
                                {{-- Checkmark / Approval SVG --}}
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                    <polyline points="20 6 9 17 4 12"></polyline>
                                </svg>
                            @elseif($nType === 'category_rejected' || $nType === 'project_rejected')
                                {{-- Decline / Cross SVG --}}
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                    <circle cx="12" cy="12" r="10"></circle>
                                    <line x1="15" y1="9" x2="9" y2="15"></line>
                                    <line x1="9" y1="9" x2="15" y2="15"></line>
                                </svg>
                            @elseif($nType === 'project_deactivated')
                                {{-- Pause / Deactivate SVG --}}
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                    <circle cx="12" cy="12" r="10"></circle>
                                    <line x1="10" y1="15" x2="10" y2="9"></line>
                                    <line x1="14" y1="15" x2="14" y2="9"></line>
                                </svg>
                            @elseif($nType === 'new_message')
                                {{-- Message Chat Bubble SVG --}}
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                    <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path>
                                </svg>
                            @else
                                {{-- Default Bell SVG --}}
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                    <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"></path>
                                    <path d="M13.73 21a2 2 0 0 1-3.46 0"></path>
                                </svg>
                            @endif
                        </div>

                        {{-- Text Content --}}
                        <div class="dm-dev-notif-content">
                            <div class="dm-dev-notif-item-title">{{ $nTitle }}</div>
                            <div class="dm-dev-notif-item-message">{{ $nMessage }}</div>
                            <span class="dm-dev-notif-item-time">
                                <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <circle cx="12" cy="12" r="10"></circle>
                                    <polyline points="12 6 12 12 16 14"></polyline>
                                </svg>
                                <span>{{ $notification->created_at->diffForHumans() }}</span>
                            </span>
                        </div>

                        {{-- Unread Dot --}}
                        <span class="dm-dev-notif-unread-dot" aria-hidden="true"></span>
                    </a>

                    {{-- Actions Menu / Desktop Quick Action --}}
                    <div class="dm-dev-notif-actions-wrap">
                        @if($isUnread)
                            {{-- Quick Mark as Read (Desktop Hover) --}}
                            <button type="button" class="dm-dev-notif-action-btn dm-dev-notif-quick-read"
                                data-action="mark-read"
                                data-url="{{ route('developer.notifications.read', $notification->id) }}" title="Mark as read"
                                aria-label="Mark notification as read">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                    <polyline points="20 6 9 17 4 12"></polyline>
                                </svg>
                            </button>
                        @endif

                        {{-- 3-Dot Dropdown Menu --}}
                        <div class="dropdown">
                            <button type="button" class="dm-dev-notif-action-btn" data-bs-toggle="dropdown"
                                data-bs-display="static" aria-expanded="false" title="More options"
                                aria-label="Notification options">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor"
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
                </li>
            @empty
                {{-- Empty State --}}
                <div class="dm-dev-notif-empty" id="dmDevNotifEmptyState">
                    <div class="dm-dev-notif-empty-icon">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                            stroke-linecap="round" stroke-linejoin="round">
                            <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"></path>
                            <path d="M13.73 21a2 2 0 0 1-3.46 0"></path>
                            <line x1="2" y1="2" x2="22" y2="22"></line>
                        </svg>
                    </div>
                    <div class="dm-dev-notif-empty-title">No notifications yet</div>
                    <p class="dm-dev-notif-empty-text">You're all caught up! Updates regarding your projects and proposals
                        will appear here.</p>
                </div>
            @endforelse
        </ul>
    </div>
</div>