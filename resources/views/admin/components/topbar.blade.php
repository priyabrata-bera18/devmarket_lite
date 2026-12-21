{{--
  DevMarket Lite - Admin Control Center Topbar
--}}

@php
$adminUser = Auth::guard('admin')->user();
$adminName = $adminUser->name ?? 'Administrator';
$adminEmail = $adminUser->email ?? 'admin@devmarket.com';
$adminInitials = strtoupper(substr($adminName, 0, 1));
@endphp

<header class="admin-topbar" id="adminTopbar">
    <div class="admin-topbar-inner">

        {{-- Left Area: Hamburger Toggle & Breadcrumb --}}
        <div class="topbar-left">
            {{-- Mobile & Desktop Hamburger Toggle --}}
            <button type="button" class="topbar-toggle-btn" id="adminSidebarToggle" aria-label="Toggle navigation menu" title="Toggle Sidebar">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="3" y1="12" x2="21" y2="12"></line>
                    <line x1="3" y1="6" x2="21" y2="6"></line>
                    <line x1="3" y1="18" x2="21" y2="18"></line>
                </svg>
            </button>

            {{-- Breadcrumb Navigation --}}
            <nav class="topbar-breadcrumb" aria-label="breadcrumb">
                <ol class="breadcrumb m-0 align-items-center">
                    <li class="breadcrumb-item">
                        <a href="{{ route('admin.dashboard') }}" class="breadcrumb-root">Admin</a>
                    </li>
                    <li class="breadcrumb-item active" aria-current="page">
                        Dashboard
                    </li>
                </ol>
            </nav>
        </div>

        {{-- Right Area: Global Search, Quick Link, Notifications & Profile Dropdown --}}
        <div class="topbar-right">

            {{-- Search Bar (Desktop/Tablet) + Mobile Icon --}}
            <button type="button" class="btn btn-sm d-inline-flex d-md-none align-items-center justify-content-center rounded-circle p-0 me-1"
                style="width:36px;height:36px;background:rgba(15,23,42,0.06);border:1px solid rgba(15,23,42,0.1);"
                aria-label="Global Search"
                onclick="if(typeof window.openAdminGlobalSearch==='function') window.openAdminGlobalSearch();">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
            </button>
            <div class="topbar-search-wrap d-none d-md-flex" style="cursor:pointer;" onclick="if(typeof window.openAdminGlobalSearch==='function') window.openAdminGlobalSearch();">
                <span class="search-icon">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="11" cy="11" r="8"></circle>
                        <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                    </svg>
                </span>
                <input type="text" class="topbar-search-input" placeholder="Search orders, users, projects... [⌘K]" id="topbarSearchInput" readonly>
                <span class="search-kbd-shortcut">⌘K</span>
            </div>
            @include('admin.components.global-search')

            @php
            $adminUser = Auth::guard('admin')->user();

            // Fetch the latest 10 notifications (both read and unread)
            $notifications = $adminUser
                ? $adminUser->notifications()->latest()->take(10)->get()
                : collect();

            // Total unread notifications count for the authenticated admin
            $unreadCount = $adminUser
                ? $adminUser->unreadNotifications()->count()
                : 0;
            @endphp

            {{-- Notification Bell Dropdown --}}
            <div class="dropdown topbar-notification-dropdown" id="adminNotificationDropdownWrap"
                data-read-all-url="{{ route('admin.notifications.read-all') }}">
                <button
                    type="button"
                    class="topbar-icon-btn position-relative"
                    id="notificationDropdownBtn"
                    data-bs-toggle="dropdown"
                    data-bs-auto-close="outside"
                    aria-expanded="false"
                    title="System Notifications">
                    <svg width="19" height="19" viewBox="0 0 24 24"
                        fill="none" stroke="currentColor" stroke-width="2"
                        stroke-linecap="round" stroke-linejoin="round">
                        <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"></path>
                        <path d="M13.73 21a2 2 0 0 1-3.46 0"></path>
                    </svg>

                    <span class="notification-badge-pulse {{ $unreadCount > 0 ? '' : 'd-none' }}" id="notificationPulse"></span>
                    <span class="badge bg-danger rounded-pill position-absolute top-0 start-100 translate-middle {{ $unreadCount > 0 ? '' : 'd-none' }}" id="notificationBadge">
                        {{ $unreadCount > 99 ? '99+' : $unreadCount }}
                    </span>
                </button>

                <div
                    class="dropdown-menu dropdown-menu-end topbar-dropdown-menu notification-menu shadow-lg"
                    aria-labelledby="notificationDropdownBtn">
                    <div class="dropdown-header-custom d-flex align-items-center justify-content-between">
                        <div class="d-flex align-items-center gap-2">
                            <span class="fw-bold text-dark">Notifications</span>
                            <span class="badge bg-primary-subtle text-primary rounded-pill" id="notificationHeaderBadge">
                                <span id="notificationUnreadCountText">{{ $unreadCount }}</span> Unread
                            </span>
                        </div>
                        <button type="button" class="btn-mark-all-read {{ $unreadCount > 0 ? '' : 'd-none' }}" id="btnMarkAllRead" title="Mark all notifications as read">
                            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                <polyline points="20 6 9 17 4 12"></polyline>
                            </svg>
                            <span>Mark all read</span>
                        </button>
                    </div>

                    <div class="notification-list-scroll" id="notificationListScroll">
                        @forelse($notifications as $notification)
                        @php
                            $isUnread = is_null($notification->read_at);
                            $categoryName = $notification->data['title'] ?? $notification->data['category_name'] ?? 'Notification';
                            $message = $notification->data['message'] ?? 'New notification';
                            $clickUrl = route('admin.notifications.click', $notification->id);
                            $readUrl = route('admin.notifications.read', $notification->id);
                            $deleteUrl = route('admin.notifications.destroy', $notification->id);
                        @endphp
                        <div
                            class="notification-item {{ $isUnread ? 'unread' : 'read' }}"
                            id="notif-item-{{ $notification->id }}"
                            data-notification-id="{{ $notification->id }}"
                            data-is-unread="{{ $isUnread ? '1' : '0' }}">
                            
                            {{-- Clickable body that marks as read & navigates --}}
                            <a href="{{ $clickUrl }}" class="notif-main-link" title="{{ $isUnread ? 'Unread: click to review' : 'Click to review' }}">
                                <span class="notif-dot {{ $isUnread ? 'unread-dot' : 'read-dot' }}"></span>

                                <div class="notif-content">
                                    <p class="notif-title">
                                        {{ $categoryName }}
                                    </p>

                                    <span class="notif-time">
                                        {{ $message }} · {{ $notification->created_at->diffForHumans() }}
                                    </span>
                                </div>
                            </a>

                            {{-- Contextual Actions (Desktop Hover & Mobile Three-dot Menu) --}}
                            <div class="notif-actions-wrap d-flex align-items-center gap-1">
                                @if($isUnread)
                                <button
                                    type="button"
                                    class="notif-action-btn notif-quick-read-btn d-none d-md-inline-flex"
                                    title="Mark as read"
                                    aria-label="Mark as read"
                                    data-action="mark-read"
                                    data-url="{{ $readUrl }}">
                                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                        <polyline points="20 6 9 17 4 12"></polyline>
                                    </svg>
                                </button>
                                @endif

                                <div class="dropdown">
                                    <button
                                        type="button"
                                        class="notif-action-btn notif-menu-trigger"
                                        data-bs-toggle="dropdown"
                                        aria-expanded="false"
                                        aria-label="Notification options"
                                        title="Options">
                                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                            <circle cx="12" cy="12" r="1.5"></circle>
                                            <circle cx="12" cy="5" r="1.5"></circle>
                                            <circle cx="12" cy="19" r="1.5"></circle>
                                        </svg>
                                    </button>
                                    <ul class="dropdown-menu dropdown-menu-end notif-context-menu shadow">
                                        <li class="menu-item-mark-read {{ $isUnread ? '' : 'd-none' }}">
                                            <button
                                                type="button"
                                                class="dropdown-item"
                                                data-action="mark-read"
                                                data-url="{{ $readUrl }}">
                                                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                                    <polyline points="20 6 9 17 4 12"></polyline>
                                                </svg>
                                                <span>Mark as read</span>
                                            </button>
                                        </li>
                                        <li>
                                            <button
                                                type="button"
                                                class="dropdown-item text-danger"
                                                data-action="delete"
                                                data-url="{{ $deleteUrl }}">
                                                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                                    <polyline points="3 6 5 6 21 6"></polyline>
                                                    <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
                                                </svg>
                                                <span>Delete</span>
                                            </button>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        @empty
                        <div class="text-center text-muted py-4 px-3" id="notifEmptyState">
                            <i class="bi bi-bell-slash fs-4 d-block mb-2 text-secondary opacity-50"></i>
                            <span class="small fw-semibold">No notifications yet.</span>
                        </div>
                        @endforelse
                    </div>
                </div>
            </div>


            {{-- Admin Profile Dropdown --}}
            <div class="dropdown admin-profile-dropdown">
                <button type="button" class="admin-profile-btn" id="adminUserDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                    <div class="admin-topbar-avatar">
                        <span>{{ $adminInitials }}</span>
                    </div>
                    <div class="admin-profile-text d-none d-sm-flex flex-column text-start">
                        <span class="admin-name">{{ $adminName }}</span>
                        <span class="admin-email">{{ $adminEmail }}</span>
                    </div>
                    <svg class="admin-dropdown-arrow ms-1 text-muted" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <polyline points="6 9 12 15 18 9"></polyline>
                    </svg>
                </button>

                <ul class="dropdown-menu dropdown-menu-end topbar-dropdown-menu admin-user-menu shadow-lg" aria-labelledby="adminUserDropdown">
                    <li class="dropdown-user-header">
                        <div class="d-flex align-items-center gap-2">
                            <div class="admin-topbar-avatar lg">
                                <span>{{ $adminInitials }}</span>
                            </div>
                            <div class="overflow-hidden">
                                <div class="fw-bold text-dark text-truncate">{{ $adminName }}</div>
                                <div class="text-muted small text-truncate">{{ $adminEmail }}</div>
                                <span class="badge bg-primary-subtle text-primary mt-1">Super Administrator</span>
                            </div>
                        </div>
                    </li>
                    <li>
                        <hr class="dropdown-divider my-2">
                    </li>
                    <li>
                        <a class="dropdown-item" href="javascript:void(0)">
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                                <circle cx="12" cy="7" r="4"></circle>
                            </svg>
                            <span>Profile</span>
                        </a>
                    </li>
                    <li>
                        <a class="dropdown-item" href="javascript:void(0)">
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="12" r="3"></circle>
                                <path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83 0 2 2 0 0 1 0-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1-2-2 2 2 0 0 1 2-2h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 0-2.83 2 2 0 0 1 2.83 0l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 2-2 2 2 0 0 1 2 2v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 0 2 2 0 0 1 0 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 2 2 2 2 0 0 1-2 2h-.09a1.65 1.65 0 0 0-1.51 1z"></path>
                            </svg>
                            <span>Settings</span>
                        </a>
                    </li>
                    <li>
                        <a class="dropdown-item" href="javascript:void(0)">
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="12" r="10"></circle>
                                <polyline points="12 6 12 12 16 14"></polyline>
                            </svg>
                            <span>System Status</span>
                            <span class="badge bg-success-subtle text-success ms-auto font-monospace small">100% OK</span>
                        </a>
                    </li>
                    <li>
                        <hr class="dropdown-divider my-2">
                    </li>
                    <li>
                        <form action="{{ route('admin.logout') }}" method="POST" id="topbarLogoutForm">
                            @csrf
                            <button type="submit" class="dropdown-item dropdown-item-danger text-danger">
                                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path>
                                    <polyline points="16 17 21 12 16 7"></polyline>
                                    <line x1="21" y1="12" x2="9" y2="12"></line>
                                </svg>
                                <span>Logout</span>
                            </button>
                        </form>
                    </li>
                </ul>
            </div>

        </div>

    </div>
</header>