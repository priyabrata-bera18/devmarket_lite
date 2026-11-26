@php
$navUser = auth()->guard('test')->user() ?? auth()->user();
$isHome = request()->routeIs('home.index') || request()->is('/');
$devUnreadCount = ($navUser && $navUser->role === 'developer') ? $navUser->unreadNotifications()->count() : 0;
$buyerUnreadCount = ($navUser && $navUser->role === 'buyer') ? $navUser->unreadNotifications()->count() : 0;
@endphp

{{-- Backdrop for Quick Action Sheet --}}
<div class="dm-mobile-sheet-backdrop" id="dmMobileSheetBackdrop" aria-hidden="true"></div>

{{-- Quick Action Expanding Sheet (Reference Image 2: Grid of soft rounded action cards) --}}
<div class="dm-mobile-action-sheet" id="dmMobileActionSheet" aria-hidden="true" role="dialog" aria-label="Quick Actions">
    <div class="dm-sheet-header">
        <span class="dm-sheet-title">
            @if($navUser && $navUser->role === 'developer')
            Developer Quick Hub
            @elseif($navUser && $navUser->role === 'buyer')
            Buyer Quick Actions
            @else
            Explore DevMarket
            @endif
        </span>
        <span class="dm-sheet-badge">
            {{ ucfirst($navUser->role ?? 'Guest') }}
        </span>
    </div>

    <div class="dm-sheet-grid">
        @if($navUser && $navUser->role === 'developer')
        {{-- DEVELOPER ACTIONS (8 Quick Tiles) --}}
        {{-- 1. Add Project --}}
        <a href="#" class="dm-sheet-tile" title="Add Project">
            <div class="dm-sheet-tile-icon">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="12" y1="5" x2="12" y2="19"></line>
                    <line x1="5" y1="12" x2="19" y2="12"></line>
                </svg>
            </div>
            <span class="dm-sheet-tile-label">Add Project</span>
        </a>

        {{-- 2. My Projects --}}
        <a href="#" class="dm-sheet-tile" title="My Projects">
            <div class="dm-sheet-tile-icon">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M22 19a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5l2 3h9a2 2 0 0 1 2 2z"></path>
                </svg>
            </div>
            <span class="dm-sheet-tile-label">My Projects</span>
        </a>

        {{-- 3. My Sales --}}
        <a href="#" class="dm-sheet-tile" title="My Sales">
            <div class="dm-sheet-tile-icon">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="18" y1="20" x2="18" y2="10"></line>
                    <line x1="12" y1="20" x2="12" y2="4"></line>
                    <line x1="6" y1="20" x2="6" y2="14"></line>
                </svg>
            </div>
            <span class="dm-sheet-tile-label">My Sales</span>
        </a>

        {{-- 4. Notifications --}}
        <a href="{{ route('developer.notifications.index') }}" class="dm-sheet-tile {{ request()->routeIs('developer.notifications.*') ? 'active' : '' }}" title="Notifications">
            <div class="dm-sheet-tile-icon position-relative">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"></path>
                    <path d="M13.73 21a2 2 0 0 1-3.46 0"></path>
                </svg>
                <span class="dm-dock-badge-dot {{ $devUnreadCount > 0 ? '' : 'd-none' }}" id="dmQuickHubNotifDot" style="top: 8px; right: 8px;"></span>
            </div>
            <span class="dm-sheet-tile-label">Notifications</span>
        </a>

        {{-- 5. Currency / Region --}}
        <button type="button" class="dm-sheet-tile" onclick="window.dmCloseMobileActionSheet && window.dmCloseMobileActionSheet(); window.DevMarketCurrency && window.DevMarketCurrency.showModal();" title="Currency & Region">
            <div class="dm-sheet-tile-icon">
                <span style="font-size: 19px; line-height: 1;">🌍</span>
            </div>
            <span class="dm-sheet-tile-label">Currency</span>
        </button>

        {{-- 6. Marketplace --}}
        <a href="{{ route('home.index') }}#projects" class="dm-sheet-tile" title="Browse Marketplace">
            <div class="dm-sheet-tile-icon">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="11" cy="11" r="8"></circle>
                    <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                </svg>
            </div>
            <span class="dm-sheet-tile-label">Explore</span>
        </a>

        {{-- 7. Account --}}
        <a href="{{ route('profile') }}" class="dm-sheet-tile" title="Developer Profile">
            <div class="dm-sheet-tile-icon">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                    <circle cx="12" cy="7" r="4"></circle>
                </svg>
            </div>
            <span class="dm-sheet-tile-label">Profile</span>
        </a>

        {{-- 8. Logout --}}
        <a href="{{ route('logout') }}" class="dm-sheet-tile danger" title="Sign Out">
            <div class="dm-sheet-tile-icon">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path>
                    <polyline points="16 17 21 12 16 7"></polyline>
                    <line x1="21" y1="12" x2="9" y2="12"></line>
                </svg>
            </div>
            <span class="dm-sheet-tile-label">Logout</span>
        </a>

        @elseif($navUser && $navUser->role === 'buyer')
        {{-- BUYER ACTIONS (8 Quick Tiles) --}}
        {{-- 1. Explore Projects --}}
        <a href="{{ route('home.index') }}#projects" class="dm-sheet-tile" title="Explore Projects">
            <div class="dm-sheet-tile-icon">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="11" cy="11" r="8"></circle>
                    <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                </svg>
            </div>
            <span class="dm-sheet-tile-label">Explore</span>
        </a>

        {{-- 2. My Orders --}}
        <a href="{{ route('orders.index') }}" class="dm-sheet-tile" title="My Orders">
            <div class="dm-sheet-tile-icon">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <polyline points="22 12 16 12 14 15 10 15 8 12 2 12"></polyline>
                    <path d="M5.45 5.11L2 12v6a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2v-6l-3.45-6.89A2 2 0 0 0 16.76 4H7.24a2 2 0 0 0-1.79 1.11z"></path>
                </svg>
            </div>
            <span class="dm-sheet-tile-label">Orders</span>
        </a>

        {{-- 3. Wishlist --}}
        <a href="#" class="dm-sheet-tile" title="Wishlist">
            <div class="dm-sheet-tile-icon">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path>
                </svg>
            </div>
            <span class="dm-sheet-tile-label">Wishlist</span>
        </a>

        {{-- 4. Notifications --}}
        <a href="{{ route('buyer.notifications.index') }}" class="dm-sheet-tile {{ request()->routeIs('buyer.notifications.*') ? 'active' : '' }}" title="Notifications">
            <div class="dm-sheet-tile-icon position-relative">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"></path>
                    <path d="M13.73 21a2 2 0 0 1-3.46 0"></path>
                </svg>
                <span class="dm-dock-badge-dot {{ $buyerUnreadCount > 0 ? '' : 'd-none' }}" id="dmBuyerQuickHubNotifDot" style="top: 8px; right: 8px;"></span>
            </div>
            <span class="dm-sheet-tile-label">Notifications</span>
        </a>

        {{-- 5. Currency / Region --}}
        <button type="button" class="dm-sheet-tile" onclick="window.dmCloseMobileActionSheet && window.dmCloseMobileActionSheet(); window.DevMarketCurrency && window.DevMarketCurrency.showModal();" title="Currency & Region">
            <div class="dm-sheet-tile-icon">
                <span style="font-size: 19px; line-height: 1;">🌍</span>
            </div>
            <span class="dm-sheet-tile-label">Currency</span>
        </button>

        {{-- 6. Stacks --}}
        <a href="{{ route('technologies.index') }}" class="dm-sheet-tile {{ request()->routeIs('technologies.index') ? 'active' : '' }}" title="Technologies & Stacks">
            <div class="dm-sheet-tile-icon">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="3" y="3" width="7" height="7"></rect>
                    <rect x="14" y="3" width="7" height="7"></rect>
                    <rect x="14" y="14" width="7" height="7"></rect>
                    <rect x="3" y="14" width="7" height="7"></rect>
                </svg>
            </div>
            <span class="dm-sheet-tile-label">Stacks</span>
        </a>

        {{-- 7. Profile --}}
        <a href="{{ route('profile') }}" class="dm-sheet-tile" title="Buyer Profile">
            <div class="dm-sheet-tile-icon">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                    <circle cx="12" cy="7" r="4"></circle>
                </svg>
            </div>
            <span class="dm-sheet-tile-label">Profile</span>
        </a>

        {{-- 8. Logout --}}
        <a href="{{ route('logout') }}" class="dm-sheet-tile danger" title="Sign Out">
            <div class="dm-sheet-tile-icon">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path>
                    <polyline points="16 17 21 12 16 7"></polyline>
                    <line x1="21" y1="12" x2="9" y2="12"></line>
                </svg>
            </div>
            <span class="dm-sheet-tile-label">Logout</span>
        </a>

        @else
        {{-- GUEST ACTIONS (8 Quick Tiles) --}}
        {{-- 1. Register --}}
        <a href="{{ route('user.register') }}" class="dm-sheet-tile" title="Create Account">
            <div class="dm-sheet-tile-icon">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                    <circle cx="8.5" cy="7" r="4"></circle>
                    <line x1="20" y1="8" x2="20" y2="14"></line>
                    <line x1="23" y1="11" x2="17" y2="11"></line>
                </svg>
            </div>
            <span class="dm-sheet-tile-label">Register</span>
        </a>

        {{-- 2. Sign In --}}
        <a href="{{ route('login') }}" class="dm-sheet-tile" title="Sign In">
            <div class="dm-sheet-tile-icon">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"></path>
                    <polyline points="10 17 15 12 10 7"></polyline>
                    <line x1="15" y1="12" x2="3" y2="12"></line>
                </svg>
            </div>
            <span class="dm-sheet-tile-label">Sign In</span>
        </a>

        {{-- 3. Explore Projects --}}
        <a href="{{ route('home.index') }}#projects" class="dm-sheet-tile" title="Explore Marketplace">
            <div class="dm-sheet-tile-icon">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="11" cy="11" r="8"></circle>
                    <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                </svg>
            </div>
            <span class="dm-sheet-tile-label">Explore</span>
        </a>

        {{-- 4. Currency / Region --}}
        <button type="button" class="dm-sheet-tile" onclick="window.dmCloseMobileActionSheet && window.dmCloseMobileActionSheet(); window.DevMarketCurrency && window.DevMarketCurrency.showModal();" title="Currency & Region">
            <div class="dm-sheet-tile-icon">
                <span style="font-size: 19px; line-height: 1;">🌍</span>
            </div>
            <span class="dm-sheet-tile-label">Currency</span>
        </button>

        {{-- 5. Sell Code --}}
        <a href="{{ route('user.register') }}" class="dm-sheet-tile" title="Become a Developer">
            <div class="dm-sheet-tile-icon">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <polyline points="16 18 22 12 16 6"></polyline>
                    <polyline points="8 6 2 12 8 18"></polyline>
                </svg>
            </div>
            <span class="dm-sheet-tile-label">Sell Code</span>
        </a>

        {{-- 6. Stacks --}}
        <a href="{{ route('technologies.index') }}" class="dm-sheet-tile {{ request()->routeIs('technologies.index') ? 'active' : '' }}" title="Technologies & Stacks">
            <div class="dm-sheet-tile-icon">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="3" y="3" width="7" height="7"></rect>
                    <rect x="14" y="3" width="7" height="7"></rect>
                    <rect x="14" y="14" width="7" height="7"></rect>
                    <rect x="3" y="14" width="7" height="7"></rect>
                </svg>
            </div>
            <span class="dm-sheet-tile-label">Stacks</span>
        </a>

        {{-- 7. Features / Docs --}}
        <a href="{{ route('about.about') }}" class="dm-sheet-tile {{ request()->routeIs('about.about') ? 'active' : '' }}" title="About DevMarket">
            <div class="dm-sheet-tile-icon">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="10"></circle>
                    <line x1="12" y1="16" x2="12" y2="12"></line>
                    <line x1="12" y1="8" x2="12.01" y2="8"></line>
                </svg>
            </div>
            <span class="dm-sheet-tile-label">About</span>
        </a>

        {{-- 8. Support --}}
        <a href="#" class="dm-sheet-tile" title="Help & Support">
            <div class="dm-sheet-tile-icon">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"></path>
                </svg>
            </div>
            <span class="dm-sheet-tile-label">Support</span>
        </a>
        @endif
    </div>
</div>

{{-- Floating Mobile Bottom Navigation Dock (Visible only on mobile screens < 992px) --}}
<nav class="dm-floating-mobile-bar" aria-label="Mobile Bottom Navigation">
    {{-- Main Rounded Pill Dock with 4 Core Role-Based Navigation Items --}}
    <div class="dm-mobile-dock shadow">
        {{-- 1. Home Tab (Always available) --}}
        <a href="{{ route('home.index') }}"
            class="dm-dock-item {{ $isHome ? 'active' : '' }}"
            title="Home"
            aria-label="Home">
            <div class="dm-dock-icon-wrap">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M3 10.2L12 3l9 7.2V20a1.8 1.8 0 0 1-1.8 1.8H4.8A1.8 1.8 0 0 1 3 20V10.2z"></path>
                    <path d="M9 21v-6h6v6"></path>
                </svg>
            </div>
            <span class="dm-dock-label">Home</span>
        </a>

        @if($navUser && $navUser->role === 'developer')
        {{-- DEVELOPER ROLE ITEMS --}}
        {{-- 2. My Projects (Inbox / Tray Icon matching reference) --}}
        <a href="{{ route('projects.index') }}"
            class="dm-dock-item {{ request()->routeIs('projects.*') ? 'active' : '' }}"
            title="My Projects"
            aria-label="My Projects">
            <div class="dm-dock-icon-wrap">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <polyline points="22 12 16 12 14 15 10 15 8 12 2 12"></polyline>
                    <path d="M5.45 5.11L2 12v6a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2v-6l-3.45-6.89A2 2 0 0 0 16.76 4H7.24a2 2 0 0 0-1.79 1.11z"></path>
                </svg>
            </div>
            <span class="dm-dock-label">Projects</span>
        </a>

        {{-- 3. Messages (Realtime Messaging) --}}
        <a href="{{ route('messages.index') }}"
            class="dm-dock-item {{ request()->routeIs('messages.*') ? 'active' : '' }}"
            title="Messages"
            aria-label="Messages">
            <div class="dm-dock-icon-wrap">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path>
                </svg>
            </div>
            <span class="dm-dock-label">Messages</span>
        </a>

        {{-- 4. My Sales (Layers / Stacks Icon matching reference) --}}
        <a href="#"
            class="dm-dock-item"
            title="My Sales"
            aria-label="My Sales">
            <div class="dm-dock-icon-wrap">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <polygon points="12 2 2 7 12 12 22 7 12 2"></polygon>
                    <polyline points="2 17 12 22 22 17"></polyline>
                    <polyline points="2 12 12 17 22 12"></polyline>
                </svg>
            </div>
            <span class="dm-dock-label">Sales</span>
        </a>

        @elseif($navUser && $navUser->role === 'buyer')
        {{-- BUYER ROLE ITEMS --}}
        {{-- 2. My Orders (Inbox / Orders Tray Icon) --}}
        <a href="{{ route('orders.index') }}"
            class="dm-dock-item"
            title="My Orders"
            aria-label="My Orders">
            <div class="dm-dock-icon-wrap">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <polyline points="22 12 16 12 14 15 10 15 8 12 2 12"></polyline>
                    <path d="M5.45 5.11L2 12v6a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2v-6l-3.45-6.89A2 2 0 0 0 16.76 4H7.24a2 2 0 0 0-1.79 1.11z"></path>
                </svg>
            </div>
            <span class="dm-dock-label">Orders</span>
        </a>

        {{-- 3. Messages (Realtime Messaging) --}}
        <a href="{{ route('messages.index') }}"
            class="dm-dock-item {{ request()->routeIs('messages.*') ? 'active' : '' }}"
            title="Messages"
            aria-label="Messages">
            <div class="dm-dock-icon-wrap">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path>
                </svg>
            </div>
            <span class="dm-dock-label">Messages</span>
        </a>

        {{-- 4. Wishlist (Layers / Stacks Icon) --}}
        <a href="#"
            class="dm-dock-item"
            title="Wishlist"
            aria-label="Wishlist">
            <div class="dm-dock-icon-wrap">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <polygon points="12 2 2 7 12 12 22 7 12 2"></polygon>
                    <polyline points="2 17 12 22 22 17"></polyline>
                    <polyline points="2 12 12 17 22 12"></polyline>
                </svg>
            </div>
            <span class="dm-dock-label">Wishlist</span>
        </a>

        @else
        {{-- GUEST / VISITOR ITEMS --}}
        {{-- 2. Explore Projects (Inbox / Browse Tray Icon) --}}
        <a href="{{ route('home.index') }}#projects"
            class="dm-dock-item"
            title="Explore Projects"
            aria-label="Explore Projects">
            <div class="dm-dock-icon-wrap">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <polyline points="22 12 16 12 14 15 10 15 8 12 2 12"></polyline>
                    <path d="M5.45 5.11L2 12v6a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2v-6l-3.45-6.89A2 2 0 0 0 16.76 4H7.24a2 2 0 0 0-1.79 1.11z"></path>
                </svg>
            </div>
            <span class="dm-dock-label">Explore</span>
        </a>

        {{-- 3. Region & Currency (Bell / Preferences with Badge Dot) --}}
        <button type="button"
            class="dm-dock-item"
            onclick="window.dmOpenCurrencyModal ? window.dmOpenCurrencyModal(event) : (window.DevMarketCurrency && window.DevMarketCurrency.showModal());"
            title="Region & Currency"
            aria-label="Region & Currency">
            <div class="dm-dock-icon-wrap">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"></path>
                    <path d="M13.73 21a2 2 0 0 1-3.46 0"></path>
                </svg>
                <span class="dm-dock-badge-dot" title="Currency / Region"></span>
            </div>
            <span class="dm-dock-label">Currency</span>
        </button>

        {{-- 4. Login (Layers / Stacks Icon) --}}
        <a href="{{ route('login') }}"
            class="dm-dock-item {{ request()->routeIs('login') ? 'active' : '' }}"
            title="Sign In"
            aria-label="Sign In">
            <div class="dm-dock-icon-wrap">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <polygon points="12 2 2 7 12 12 22 7 12 2"></polygon>
                    <polyline points="2 17 12 22 22 17"></polyline>
                    <polyline points="2 12 12 17 22 12"></polyline>
                </svg>
            </div>
            <span class="dm-dock-label">Login</span>
        </a>
        @endif
    </div>

    {{-- Circular Floating Action Button (+) that opens/closes the Quick Action Sheet --}}
    <button type="button"
        class="dm-mobile-action-btn shadow"
        id="dmMobileActionToggle"
        aria-expanded="false"
        aria-controls="dmMobileActionSheet"
        aria-label="Toggle Quick Menu"
        title="Quick Menu">
        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <line x1="12" y1="5" x2="12" y2="19"></line>
            <line x1="5" y1="12" x2="19" y2="12"></line>
        </svg>
    </button>
</nav>

{{-- Mobile Dock Spring Animation & Toggle Script --}}
<script>
    (function() {
        const toggleBtn = document.getElementById('dmMobileActionToggle');
        const sheet = document.getElementById('dmMobileActionSheet');
        const backdrop = document.getElementById('dmMobileSheetBackdrop');

        if (!toggleBtn || !sheet || !backdrop) return;

        let isOpen = false;

        function openSheet() {
            isOpen = true;
            toggleBtn.classList.add('is-active');
            toggleBtn.setAttribute('aria-expanded', 'true');
            sheet.classList.add('is-open');
            sheet.setAttribute('aria-hidden', 'false');
            backdrop.classList.add('is-open');
        }

        function closeSheet() {
            isOpen = false;
            toggleBtn.classList.remove('is-active');
            toggleBtn.setAttribute('aria-expanded', 'false');
            sheet.classList.remove('is-open');
            sheet.setAttribute('aria-hidden', 'true');
            backdrop.classList.remove('is-open');
        }

        window.dmCloseMobileActionSheet = closeSheet;

        toggleBtn.addEventListener('click', (e) => {
            e.stopPropagation();
            if (isOpen) {
                closeSheet();
            } else {
                openSheet();
            }
        });

        backdrop.addEventListener('click', closeSheet);

        // Close on ESC key
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && isOpen) {
                closeSheet();
            }
        });

        // Close sheet when clicking on any tile link inside sheet
        const sheetTiles = sheet.querySelectorAll('.dm-sheet-tile');
        sheetTiles.forEach(tile => {
            tile.addEventListener('click', () => {
                setTimeout(closeSheet, 150);
            });
        });
    })();
</script>