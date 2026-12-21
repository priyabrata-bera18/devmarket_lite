{{--
  DevMarket Lite - Admin Control Center Sidebar
  Reusable Sidebar Component (resources/views/admin/components/sidebar.blade.php)
--}}

<aside class="admin-sidebar" id="adminSidebar" aria-label="Admin Navigation Sidebar">
    {{-- Top Branding Header --}}
    <div class="admin-sidebar-brand">
        <a href="{{ route('admin.dashboard') }}" class="admin-brand-link" title="DevMarket Lite Control Center">
            <div class="admin-brand-icon-wrap">
                <img src="{{ asset('assets/images/DevMarket Lite Admin Panel Logo.png') }}" alt="DevMarket Lite Admin Panel" class="admin-sidebar-logo">
            </div>
            <div class="admin-brand-text-block">
                <span class="admin-brand-name">DevMarket Lite</span>
                <span class="admin-brand-badge">ADMIN PANEL</span>
            </div>
        </a>

        {{-- Desktop Quick Collapse Toggle Icon (Chevron) --}}
        <button type="button" class="admin-sidebar-collapse-btn d-none d-lg-flex" id="sidebarCollapseBtn" title="Toggle Sidebar [Ctrl+B]" aria-label="Toggle Sidebar">
            <svg class="collapse-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                <polyline points="15 18 9 12 15 6"></polyline>
            </svg>
        </button>
    </div>

    {{-- Scrollable Sidebar Navigation Menu --}}
    <div class="admin-sidebar-nav-container">
        <nav class="admin-sidebar-menu">

            {{-- 1. MAIN --}}
            <div class="nav-section-label">MAIN</div>
            <ul class="nav-menu-list">
                <li class="nav-menu-item">
                    <a href="{{ route('admin.dashboard') }}" class="nav-menu-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" data-tooltip="Dashboard">
                        <span class="nav-item-indicator"></span>
                        <span class="nav-menu-icon">
                            <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <rect x="3" y="3" width="7" height="9" rx="1.5"></rect>
                                <rect x="14" y="3" width="7" height="5" rx="1.5"></rect>
                                <rect x="14" y="12" width="7" height="9" rx="1.5"></rect>
                                <rect x="3" y="16" width="7" height="5" rx="1.5"></rect>
                            </svg>
                        </span>
                        <span class="nav-menu-text">Dashboard</span>
                    </a>
                </li>
            </ul>

            {{-- 2. MARKETPLACE --}}
            <div class="nav-section-label">MARKETPLACE</div>
            <ul class="nav-menu-list">
                <li class="nav-menu-item">
                    <a href="{{ route('admin.projects.index') }}" class="nav-menu-link {{ request()->routeIs('admin.projects*') ? 'active' : '' }}" data-tooltip="Projects">
                        <span class="nav-item-indicator"></span>
                        <span class="nav-menu-icon">
                            <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <polygon points="12 2 2 7 12 12 22 7 12 2"></polygon>
                                <polyline points="2 17 12 22 22 17"></polyline>
                                <polyline points="2 12 12 17 22 12"></polyline>
                            </svg>
                        </span>
                        <span class="nav-menu-text">Projects</span>
                        <span class="nav-badge-count">{{ number_format($adminPendingProjectsCount ?? 0) }}</span>
                    </a>
                </li>
                <li class="nav-menu-item">
                    <a href="{{ route('admin.categories.index') }}" class="nav-menu-link {{ request()->routeIs('admin.categories*') ? 'active' : '' }}" data-tooltip="Categories">
                        <span class="nav-item-indicator"></span>
                        <span class="nav-menu-icon">
                            <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <rect x="3" y="3" width="7" height="7" rx="1.5"></rect>
                                <rect x="14" y="3" width="7" height="7" rx="1.5"></rect>
                                <rect x="14" y="14" width="7" height="7" rx="1.5"></rect>
                                <rect x="3" y="14" width="7" height="7" rx="1.5"></rect>
                            </svg>
                        </span>
                        <span class="nav-menu-text">Categories</span>
                    </a>
                </li>
                <li class="nav-menu-item">
                    <a href="{{ route('admin.technologies.index') }}" class="nav-menu-link {{ request()->routeIs('admin.technologies*') ? 'active' : '' }}" data-tooltip="Technologies">
                        <span class="nav-item-indicator"></span>
                        <span class="nav-menu-icon">
                            <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <rect x="4" y="4" width="16" height="16" rx="2"></rect>
                                <rect x="9" y="9" width="6" height="6"></rect>
                                <line x1="9" y1="1" x2="9" y2="4"></line>
                                <line x1="15" y1="1" x2="15" y2="4"></line>
                                <line x1="9" y1="20" x2="9" y2="23"></line>
                                <line x1="15" y1="20" x2="15" y2="23"></line>
                                <line x1="20" y1="9" x2="23" y2="9"></line>
                                <line x1="20" y1="15" x2="23" y2="15"></line>
                                <line x1="1" y1="9" x2="4" y2="9"></line>
                                <line x1="1" y1="15" x2="4" y2="15"></line>
                            </svg>
                        </span>
                        <span class="nav-menu-text">Technologies</span>
                    </a>
                </li>
            </ul>

            {{-- 3. USERS --}}
            <div class="nav-section-label">USERS</div>
            <ul class="nav-menu-list">
                <li class="nav-menu-item">
                    <a href="{{ route('admin.users.index') }}" class="nav-menu-link {{ request()->routeIs('admin.users*') ? 'active' : '' }}" data-tooltip="Users">
                        <span class="nav-item-indicator"></span>
                        <span class="nav-menu-icon">
                            <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                                <circle cx="9" cy="7" r="4"></circle>
                                <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
                                <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                            </svg>
                        </span>
                        <span class="nav-menu-text">Users</span>
                    </a>
                </li>
                <li class="nav-menu-item">
                    <a href="{{ route('admin.users.index', ['role' => 'developer']) }}" class="nav-menu-link {{ request()->routeIs('admin.users*') && request('role') === 'developer' ? 'active' : '' }}" data-tooltip="Developers">
                        <span class="nav-item-indicator"></span>
                        <span class="nav-menu-icon">
                            <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <polyline points="4 17 10 11 4 5"></polyline>
                                <line x1="12" y1="19" x2="20" y2="19"></line>
                            </svg>
                        </span>
                        <span class="nav-menu-text">Developers</span>
                        <span class="nav-badge-role dev">DEV</span>
                    </a>
                </li>
                <li class="nav-menu-item">
                    <a href="{{ route('admin.users.index', ['role' => 'buyer']) }}" class="nav-menu-link {{ request()->routeIs('admin.users*') && request('role') === 'buyer' ? 'active' : '' }}" data-tooltip="Buyers">
                        <span class="nav-item-indicator"></span>
                        <span class="nav-menu-icon">
                            <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"></path>
                                <line x1="3" y1="6" x2="21" y2="6"></line>
                                <path d="M16 10a4 4 0 0 1-8 0"></path>
                            </svg>
                        </span>
                        <span class="nav-menu-text">Buyers</span>
                    </a>
                </li>
            </ul>

            {{-- 4. TRANSACTIONS --}}
            <div class="nav-section-label">TRANSACTIONS</div>
            <ul class="nav-menu-list">
                <li class="nav-menu-item">
                    <a href="{{ route('admin.orders.index') }}" class="nav-menu-link {{ request()->routeIs('admin.orders*') ? 'active' : '' }}" data-tooltip="Orders">
                        <span class="nav-item-indicator"></span>
                        <span class="nav-menu-icon">
                            <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="9" cy="21" r="1"></circle>
                                <circle cx="20" cy="21" r="1"></circle>
                                <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path>
                            </svg>
                        </span>
                        <span class="nav-menu-text">Orders</span>
                    </a>
                </li>
                <li class="nav-menu-item">
                    <a href="{{ route('admin.downloads.index') }}" class="nav-menu-link {{ request()->routeIs('admin.downloads*') ? 'active' : '' }}" data-tooltip="Downloads">
                        <span class="nav-item-indicator"></span>
                        <span class="nav-menu-icon">
                            <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                                <polyline points="7 10 12 15 17 10"></polyline>
                                <line x1="12" y1="15" x2="12" y2="3"></line>
                            </svg>
                        </span>
                        <span class="nav-menu-text">Downloads</span>
                    </a>
                </li>
                <li class="nav-menu-item">
                    <a href="{{ route('admin.payments.index') }}" class="nav-menu-link {{ request()->routeIs('admin.payments*') ? 'active' : '' }}" data-tooltip="Payments">
                        <span class="nav-item-indicator"></span>
                        <span class="nav-menu-icon">
                            <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <rect x="1" y="4" width="22" height="16" rx="2" ry="2"></rect>
                                <line x1="1" y1="10" x2="23" y2="10"></line>
                            </svg>
                        </span>
                        <span class="nav-menu-text">Payments</span>
                    </a>
                </li>
                <li class="nav-menu-item">
                    <a href="{{ route('admin.withdrawals.index') }}" class="nav-menu-link {{ request()->routeIs('admin.withdrawals*') ? 'active' : '' }}" data-tooltip="Withdrawals">
                        <span class="nav-item-indicator"></span>
                        <span class="nav-menu-icon">
                            <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <rect x="2" y="6" width="20" height="12" rx="2"></rect>
                                <circle cx="12" cy="12" r="2"></circle>
                                <path d="M6 12h.01M18 12h.01"></path>
                            </svg>
                        </span>
                        <span class="nav-menu-text">Withdrawals</span>
                    </a>
                </li>
            </ul>

            {{-- 5. ENGAGEMENT --}}
            <div class="nav-section-label">ENGAGEMENT</div>
            <ul class="nav-menu-list">
                <li class="nav-menu-item">
                    <a href="{{ route('admin.reviews.index') }}" class="nav-menu-link {{ request()->routeIs('admin.reviews*') ? 'active' : '' }}" data-tooltip="Reviews">
                        <span class="nav-item-indicator"></span>
                        <span class="nav-menu-icon">
                            <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"></polygon>
                            </svg>
                        </span>
                        <span class="nav-menu-text">Reviews</span>
                    </a>
                </li>
                <li class="nav-menu-item">
                    <a href="{{ route('admin.messages.index') }}" class="nav-menu-link {{ request()->routeIs('admin.messages*') ? 'active' : '' }}" data-tooltip="Messages">
                        <span class="nav-item-indicator"></span>
                        <span class="nav-menu-icon">
                            <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"></path>
                            </svg>
                        </span>
                        <span class="nav-menu-text">Messages</span>
                    </a>
                </li>
            </ul>

            {{-- 6. SYSTEM --}}
            <div class="nav-section-label">SYSTEM</div>
            <ul class="nav-menu-list">
                <li class="nav-menu-item">
                    <a href="{{ route('admin.storage.index') }}" class="nav-menu-link {{ request()->routeIs('admin.storage*') ? 'active' : '' }}" data-tooltip="Cloud Storage">
                        <span class="nav-item-indicator"></span>
                        <span class="nav-menu-icon">
                            <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M18 10h-1.26A8 8 0 1 0 9 20h9a5 5 0 0 0 0-10z"></path>
                            </svg>
                        </span>
                        <span class="nav-menu-text">Cloud Storage</span>
                    </a>
                </li>
                <li class="nav-menu-item">
                    <a href="{{ route('admin.reports.index') }}" class="nav-menu-link {{ request()->routeIs('admin.reports*') ? 'active' : '' }}" data-tooltip="Reports">
                        <span class="nav-item-indicator"></span>
                        <span class="nav-menu-icon">
                            <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <line x1="18" y1="20" x2="18" y2="10"></line>
                                <line x1="12" y1="20" x2="12" y2="4"></line>
                                <line x1="6" y1="20" x2="6" y2="14"></line>
                            </svg>
                        </span>
                        <span class="nav-menu-text">Reports</span>
                    </a>
                </li>
                <li class="nav-menu-item">
                    <a href="{{ route('admin.notifications.index') }}" class="nav-menu-link {{ request()->routeIs('admin.notifications*') ? 'active' : '' }}" data-tooltip="Notifications">
                        <span class="nav-item-indicator"></span>
                        <span class="nav-menu-icon">
                            <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"></path>
                                <path d="M13.73 21a2 2 0 0 1-3.46 0"></path>
                            </svg>
                        </span>
                        <span class="nav-menu-text">Notifications</span>
                    </a>
                </li>
                <li class="nav-menu-item">
                    <a href="{{ route('admin.settings.index') }}" class="nav-menu-link {{ request()->routeIs('admin.settings*') ? 'active' : '' }}" data-tooltip="Settings">
                        <span class="nav-item-indicator"></span>
                        <span class="nav-menu-icon">
                            <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="12" r="3"></circle>
                                <path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83 0 2 2 0 0 1 0-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1-2-2 2 2 0 0 1 2-2h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 0-2.83 2 2 0 0 1 2.83 0l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 2-2 2 2 0 0 1 2 2v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 0 2 2 0 0 1 0 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 2 2 2 2 0 0 1-2 2h-.09a1.65 1.65 0 0 0-1.51 1z"></path>
                            </svg>
                        </span>
                        <span class="nav-menu-text">Settings</span>
                    </a>
                </li>
            </ul>

            {{-- 7. ACCOUNT --}}
            <div class="nav-section-label">ACCOUNT</div>
            <ul class="nav-menu-list mb-3">
                <li class="nav-menu-item">
                    <form action="{{ route('admin.logout') }}" method="POST" id="sidebarLogoutForm">
                        @csrf
                        <button type="submit" class="nav-menu-link btn-logout-link" data-tooltip="Logout">
                            <span class="nav-item-indicator"></span>
                            <span class="nav-menu-icon text-danger">
                                <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path>
                                    <polyline points="16 17 21 12 16 7"></polyline>
                                    <line x1="21" y1="12" x2="9" y2="12"></line>
                                </svg>
                            </span>
                            <span class="nav-menu-text text-danger">Logout</span>
                        </button>
                    </form>
                </li>
            </ul>

        </nav>
    </div>

    {{-- Bottom Mini User Footnote --}}
    @php
    $currentAdmin = Auth::guard('admin')->user();
    $adminInitial = $currentAdmin ? strtoupper(substr($currentAdmin->name ?? 'A', 0, 1)) : 'A';
    @endphp
    <div class="admin-sidebar-footer">
        <div class="sidebar-user-pill">
            <div class="sidebar-user-avatar">
                <span class="fw-bold bg-primary p-1 py-2 text-white rounded-circle px-3">{{ $adminInitial }}</span>
            </div>
            <div class="sidebar-user-info">
                <span class="sidebar-user-name">{{ $currentAdmin->name ?? 'Administrator' }}</span>
                <span class="sidebar-user-role">Super Admin</span>
            </div>
        </div>
    </div>
</aside>