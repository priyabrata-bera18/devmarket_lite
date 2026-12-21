{{-- Header Stylesheet --}}
<link rel="stylesheet" href="{{ asset('assets/css/header.css') }}">

<header class="devmarket-site-header">
    <nav class="navbar navbar-expand-lg devmarket-navbar" aria-label="Main Navigation">
        <div class="container-fluid px-0">
            {{-- Brand Logo --}}
            <a class="devmarket-brand" href="{{ route('home.index') }}" aria-label="DevMarket Lite Homepage">
                <img src="{{ asset('assets/images/Logo-icon.png') }}" alt="DevMarket Lite Logo Icon" class="brand-logo-icon">
                <img src="{{ asset('assets/images/DevMarketLite_logo.png') }}" alt="DevMarket Lite" class="brand-logo-text">
            </a>

            {{-- Mobile Buyer-only Search Icon + Hamburger Toggler --}}
            <div class="d-flex align-items-center gap-2 d-lg-none">
                @if(\Illuminate\Support\Facades\Auth::guard('test')->check() && \Illuminate\Support\Facades\Auth::guard('test')->user()->role === 'buyer')
                    <button type="button"
                        class="btn d-inline-flex align-items-center justify-content-center rounded-circle p-0"
                        style="width: 38px; height: 38px; background: rgba(255,255,255,0.1); border: 1px solid rgba(255,255,255,0.18); color: #ffffff;"
                        aria-label="Search"
                        title="Search"
                        onclick="if(typeof window.openGlobalSearch === 'function'){ window.openGlobalSearch(); } else { document.dispatchEvent(new KeyboardEvent('keydown', { key: 'k', ctrlKey: true, bubbles: true })); }">
                        <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <circle cx="11" cy="11" r="8"></circle>
                            <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                        </svg>
                    </button>
                @endif
                <button class="navbar-toggler devmarket-toggler" id="devmarketMobileToggler" type="button" aria-controls="devMarketMobileOverlay" aria-expanded="false" aria-label="Open menu">
                    <div class="toggler-bars" aria-hidden="true">
                        <span class="bar-top"></span>
                        <span class="bar-mid"></span>
                        <span class="bar-bot"></span>
                    </div>
                </button>
            </div>

            {{-- Full-Screen Mobile Navigation Overlay --}}
            <div class="dm-mobile-nav-overlay" id="devMarketMobileOverlay" aria-hidden="true" role="dialog" aria-modal="true" aria-label="Mobile Navigation">
                <div class="dm-mobile-bg-glows" aria-hidden="true">
                    <div class="dm-mob-glow dm-mob-glow-1"></div>
                    <div class="dm-mob-glow dm-mob-glow-2"></div>
                </div>
                <div class="dm-mobile-bg-glyphs" aria-hidden="true">
                    <span class="dm-mob-glyph mg-1">&lt;/&gt;</span>
                    <span class="dm-mob-glyph mg-2">{ }</span>
                    <span class="dm-mob-glyph mg-3">#</span>
                    <span class="dm-mob-glyph mg-4">$</span>
                </div>

                <div class="dm-mobile-nav-scroll">
                    <div class="dm-mobile-nav-content">
                        {{-- Mobile Search Form --}}
                        <div class="dm-mob-search-wrap dm-mob-anim-item">
                            <div class="dm-mob-search-box">
                                <span class="dm-mob-search-icon" aria-hidden="true">
                                    <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                        <circle cx="11" cy="11" r="8"></circle>
                                        <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                                    </svg>
                                </span>
                                <input class="dm-mob-search-input" type="search" placeholder="Search projects, categories..." aria-label="Search">
                            </div>
                        </div>

                        {{-- Mobile Navigation Links --}}
                        <nav class="dm-mob-links-list" aria-label="Mobile Main Menu">
                            {{-- Home --}}
                            <div class="dm-mob-nav-item dm-mob-anim-item">
                                <a href="{{ route('home.index') }}" class="dm-mob-nav-link {{ request()->routeIs('home.index') ? 'active' : '' }}">
                                    <span class="dm-mob-nav-icon">
                                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
                                            <polyline points="9 22 9 12 15 12 15 22"></polyline>
                                        </svg>
                                    </span>
                                    <span class="dm-mob-nav-label">Home</span>
                                    @if(request()->routeIs('home.index'))
                                    <span class="dm-mob-active-dot" aria-hidden="true"></span>
                                    @endif
                                    <span class="dm-mob-arrow" aria-hidden="true">→</span>
                                </a>
                            </div>

                            {{-- Explore Projects --}}
                            <div class="dm-mob-nav-item dm-mob-anim-item">
                                <a href="{{ route('projects.index') }}" class="dm-mob-nav-link {{ request()->routeIs('projects.index') ? 'active' : '' }}">
                                    <span class="dm-mob-nav-icon">
                                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <circle cx="12" cy="12" r="10"></circle>
                                            <polygon points="16.24 7.76 14.12 14.12 7.76 16.24 9.88 9.88 16.24 7.76"></polygon>
                                        </svg>
                                    </span>
                                    <span class="dm-mob-nav-label">Projects</span>
                                    @if(request()->routeIs('projects.index'))
                                    <span class="dm-mob-active-dot" aria-hidden="true"></span>
                                    @endif
                                    <span class="dm-mob-arrow" aria-hidden="true">→</span>
                                </a>
                            </div>

                            {{-- Explore Developers --}}
                            <div class="dm-mob-nav-item dm-mob-anim-item">
                                <a href="{{ route('developers.index') }}" class="dm-mob-nav-link {{ request()->routeIs('developers.*') ? 'active' : '' }}">
                                    <span class="dm-mob-nav-icon">
                                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                                            <circle cx="8.5" cy="7" r="4"></circle>
                                            <line x1="20" y1="8" x2="20" y2="14"></line>
                                            <line x1="23" y1="11" x2="17" y2="11"></line>
                                        </svg>
                                    </span>
                                    <span class="dm-mob-nav-label">Developers</span>
                                    @if(request()->routeIs('developers.*'))
                                    <span class="dm-mob-active-dot" aria-hidden="true"></span>
                                    @endif
                                    <span class="dm-mob-arrow" aria-hidden="true">→</span>
                                </a>
                            </div>

                            {{-- Categories Expandable Accordion --}}
                            <div class="dm-mob-nav-item dm-mob-accordion dm-mob-anim-item">
                                <button type="button" class="dm-mob-nav-link dm-mob-accordion-btn" id="dmMobCategoriesBtn" aria-expanded="false" aria-controls="dmMobCategoriesSubmenu">
                                    <span class="dm-mob-nav-icon">
                                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <rect x="3" y="3" width="7" height="7"></rect>
                                            <rect x="14" y="3" width="7" height="7"></rect>
                                            <rect x="14" y="14" width="7" height="7"></rect>
                                            <rect x="3" y="14" width="7" height="7"></rect>
                                        </svg>
                                    </span>
                                    <span class="dm-mob-nav-label">Categories</span>
                                    <span class="dm-mob-chevron" aria-hidden="true">
                                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                            <polyline points="6 9 12 15 18 9"></polyline>
                                        </svg>
                                    </span>
                                </button>
                                <div class="dm-mob-submenu" id="dmMobCategoriesSubmenu" aria-hidden="true">
                                    <div class="dm-mob-submenu-grid">
                                        @forelse($headerCategories ?? [] as $cat)
                                        @php
                                        $catUrl = \Illuminate\Support\Facades\Route::has('categories.show')
                                        ? route('categories.show', $cat->slug)
                                        : (\Illuminate\Support\Facades\Route::has('home.index') ? route('home.index') . '?category=' . urlencode($cat->slug) : '#');

                                        $catNameLower = strtolower($cat->name);
                                        $iconClass = 'cat-icon-web';
                                        $iconKey = 'web';

                                        if (str_contains($catNameLower, 'laravel')) {
                                        $iconClass = 'cat-icon-php';
                                        $iconKey = 'laravel';
                                        } elseif (str_contains($catNameLower, 'php')) {
                                        $iconClass = 'cat-icon-php';
                                        $iconKey = 'php';
                                        } elseif (str_contains($catNameLower, 'flutter') || str_contains($catNameLower, 'mobile') || str_contains($catNameLower, 'android') || str_contains($catNameLower, 'ios') || str_contains($catNameLower, 'app')) {
                                        $iconClass = 'cat-icon-mobile';
                                        $iconKey = 'mobile';
                                        } elseif (str_contains($catNameLower, 'java')) {
                                        $iconClass = 'cat-icon-desktop';
                                        $iconKey = 'desktop';
                                        } elseif (str_contains($catNameLower, 'python')) {
                                        $iconClass = 'cat-icon-python';
                                        $iconKey = 'python';
                                        } elseif (str_contains($catNameLower, 'react') || str_contains($catNameLower, 'vue') || str_contains($catNameLower, 'js') || str_contains($catNameLower, 'javascript')) {
                                        $iconClass = 'cat-icon-js';
                                        $iconKey = 'js';
                                        } elseif (str_contains($catNameLower, 'ecom') || str_contains($catNameLower, 'shop') || str_contains($catNameLower, 'store') || str_contains($catNameLower, 'cart')) {
                                        $iconClass = 'cat-icon-ecom';
                                        $iconKey = 'ecom';
                                        }
                                        @endphp
                                        <a href="{{ $catUrl }}" class="category-item" title="{{ $cat->name }}">
                                            <div class="category-item-icon {{ $iconClass }}">
                                                @php
                                                $catImage = !empty($cat->image) ? asset('uploads/categories/' . $cat->image) : ($cat->image_url ?? null);
                                                @endphp

                                                @if(!empty($catImage))
                                                <img src="{{ $catImage }}" alt="{{ $cat->name }}" style="width: 20px; height: 20px; object-fit: contain; border-radius: 4px;">
                                                @elseif(!empty($cat->icon) && str_contains($cat->icon, '<svg'))
                                                    {!! $cat->icon !!}
                                                    @elseif(!empty($cat->icon))
                                                    <i class="{{ $cat->icon }}"></i>
                                                    @else
                                                    {{-- Built-in SVG fallbacks that render instantly without external icon fonts --}}
                                                    @if($iconKey === 'mobile')
                                                    <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                        <rect x="5" y="2" width="14" height="20" rx="2" ry="2"></rect>
                                                        <line x1="12" y1="18" x2="12.01" y2="18"></line>
                                                    </svg>
                                                    @elseif($iconKey === 'laravel' || $iconKey === 'php')
                                                    <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                        <path d="M12 2c1.5 3.5 4 5 4 8a6 6 0 1 1-12 0c0-3 2.5-4.5 4-8 1.5 2 2.5 3 4 0z"></path>
                                                    </svg>
                                                    @elseif($iconKey === 'desktop')
                                                    <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                        <rect x="2" y="3" width="20" height="14" rx="2" ry="2"></rect>
                                                        <line x1="8" y1="21" x2="16" y2="21"></line>
                                                        <line x1="12" y1="17" x2="12" y2="21"></line>
                                                    </svg>
                                                    @elseif($iconKey === 'js')
                                                    <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                        <polyline points="16 18 22 12 16 6"></polyline>
                                                        <polyline points="8 6 2 12 8 18"></polyline>
                                                    </svg>
                                                    @elseif($iconKey === 'ecom')
                                                    <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                        <path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"></path>
                                                        <line x1="3" y1="6" x2="21" y2="6"></line>
                                                        <path d="M16 10a4 4 0 0 1-8 0"></path>
                                                    </svg>
                                                    @else
                                                    <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                        <path d="M22 19a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5l2 3h9a2 2 0 0 1 2 2z"></path>
                                                    </svg>
                                                    @endif
                                                    @endif
                                            </div>
                                            <div class="category-info">
                                                <span class="category-title">{{ $cat->name }}</span>
                                                <span class="category-desc">
                                                    @if(!empty($cat->description))
                                                    {{ \Illuminate\Support\Str::limit($cat->description, 26, '...') }}
                                                    @else
                                                    {{ $cat->projects_count ?? 0 }} {{ \Illuminate\Support\Str::plural('project', $cat->projects_count ?? 0) }}
                                                    @endif
                                                </span>
                                            </div>
                                            <svg class="category-arrow" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                                <polyline points="9 18 15 12 9 6"></polyline>
                                            </svg>
                                        </a>
                                        @empty
                                        <div class="p-3 text-center text-white-50 small" style="grid-column: 1 / -1;">
                                            No categories available yet.
                                        </div>
                                        @endforelse
                                        <a href="{{ route('categories') }}" class="dm-mob-sublink" style="grid-column: 1 / -1; border-top: 1px dashed rgba(255,255,255,0.15); margin-top: 0.35rem; padding-top: 0.5rem;">
                                            <span class="dm-mob-sub-dot" style="background: #818cf8;"></span>
                                            <span style="color: #818cf8; font-weight: 700;">Browse All Categories &rarr;</span>
                                        </a>
                                    </div>
                                </div>
                            </div>

                            {{-- About --}}
                            <div class="dm-mob-nav-item dm-mob-anim-item">
                                <a href="{{ route('about.about') }}" class="dm-mob-nav-link {{ request()->routeIs('about.about') ? 'active' : '' }}">
                                    <span class="dm-mob-nav-icon">
                                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <circle cx="12" cy="12" r="10"></circle>
                                            <line x1="12" y1="16" x2="12" y2="12"></line>
                                            <line x1="12" y1="8" x2="12.01" y2="8"></line>
                                        </svg>
                                    </span>
                                    <span class="dm-mob-nav-label">About</span>
                                    <span class="dm-mob-arrow" aria-hidden="true">→</span>
                                </a>
                            </div>

                            {{-- Role-Based Items --}}
                            @php
                            $mobUser = auth()->guard('test')->user() ?? auth()->user();
                            @endphp
                            @if($mobUser)
                            @if($mobUser->role === 'buyer')
                            <div class="dm-mob-nav-item dm-mob-anim-item">
                                @php
                                    $mobWishlistCount = \App\Models\Wishlist::where('buyer_id', $mobUser->id)->whereHas('project', fn($q) => $q->where('status', 'approved'))->count();
                                @endphp
                                <a href="{{ route('buyer.wishlist.index') }}" class="dm-mob-nav-link">
                                    <span class="dm-mob-nav-icon">
                                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path>
                                        </svg>
                                    </span>
                                    <span class="dm-mob-nav-label">Wishlist</span>
                                    <span class="dm-mob-badge dm-wishlist-count-badge" style="{{ $mobWishlistCount > 0 ? '' : 'display: none;' }}">{{ $mobWishlistCount > 99 ? '99+' : $mobWishlistCount }}</span>
                                </a>
                            </div>
                            <div class="dm-mob-nav-item dm-mob-anim-item">
                                <a href="#" class="dm-mob-nav-link">
                                    <span class="dm-mob-nav-icon">
                                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <line x1="16.5" y1="9.4" x2="7.55" y2="4.24"></line>
                                            <path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"></path>
                                            <polyline points="3.29 7 12 12 20.71 7"></polyline>
                                            <line x1="12" y1="22" x2="12" y2="12"></line>
                                        </svg>
                                    </span>
                                    <span class="dm-mob-nav-label">My Orders</span>
                                    <span class="dm-mob-arrow" aria-hidden="true">→</span>
                                </a>
                            </div>
                            <div class="dm-mob-nav-item dm-mob-anim-item">
                                <a href="{{ route('messages.index') }}" class="dm-mob-nav-link {{ request()->routeIs('messages.*') ? 'active' : '' }}">
                                    <span class="dm-mob-nav-icon">
                                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path>
                                        </svg>
                                    </span>
                                    <span class="dm-mob-nav-label">Messages</span>
                                    @if(request()->routeIs('messages.*'))
                                    <span class="dm-mob-active-dot" aria-hidden="true"></span>
                                    @endif
                                    <span class="dm-mob-arrow" aria-hidden="true">→</span>
                                </a>
                            </div>
                            @elseif($mobUser->role === 'developer')
                            <div class="dm-mob-nav-item dm-mob-anim-item">
                                <a href="#" class="dm-mob-nav-link">
                                    <span class="dm-mob-nav-icon">
                                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M22 19a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5l2 3h9a2 2 0 0 1 2 2z"></path>
                                        </svg>
                                    </span>
                                    <span class="dm-mob-nav-label">My Projects</span>
                                    <span class="dm-mob-arrow" aria-hidden="true">→</span>
                                </a>
                            </div>
                            <div class="dm-mob-nav-item dm-mob-anim-item">
                                <a href="#" class="dm-mob-nav-link">
                                    <span class="dm-mob-nav-icon">
                                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <line x1="18" y1="20" x2="18" y2="10"></line>
                                            <line x1="12" y1="20" x2="12" y2="4"></line>
                                            <line x1="6" y1="20" x2="6" y2="14"></line>
                                        </svg>
                                    </span>
                                    <span class="dm-mob-nav-label">My Sales</span>
                                    <span class="dm-mob-arrow" aria-hidden="true">→</span>
                                </a>
                            </div>
                            <div class="dm-mob-nav-item dm-mob-anim-item">
                                <a href="{{ route('messages.index') }}" class="dm-mob-nav-link {{ request()->routeIs('messages.*') ? 'active' : '' }}">
                                    <span class="dm-mob-nav-icon">
                                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path>
                                        </svg>
                                    </span>
                                    <span class="dm-mob-nav-label">Messages</span>
                                    @if(request()->routeIs('messages.*'))
                                    <span class="dm-mob-active-dot" aria-hidden="true"></span>
                                    @endif
                                    <span class="dm-mob-arrow" aria-hidden="true">→</span>
                                </a>
                            </div>
                            @endif
                            @endif

                            {{-- Mobile Region & Currency --}}
                            @php
                            $mCountryCode = session('preferred_country') ?? ($mobUser->country_code ?? 'IN');
                            $mCurrencyCode = session('preferred_currency') ?? ($mobUser->currency_code ?? 'INR');
                            $mCountries = \App\Services\CurrencyService::getCountries();
                            $mCurrencies = \App\Services\CurrencyService::getCurrencies();
                            $mActiveCountry = $mCountries[$mCountryCode] ?? $mCountries['IN'];
                            $mActiveCurrency = $mCurrencies[$mCurrencyCode] ?? $mCurrencies['INR'];
                            @endphp
                            <div class="dm-mob-nav-item dm-mob-currency-section dm-mob-anim-item">
                                <div class="dm-mob-currency-card">
                                    <div class="dm-mob-currency-header">
                                        <div class="dm-mob-currency-pill">
                                            <span class="dm-mob-cur-flag" id="dmMobCurrentFlag">{{ $mActiveCountry['flag'] }}</span>
                                            <span class="dm-mob-cur-country" id="dmMobCurrentCountryName">{{ $mActiveCountry['name'] }}</span>
                                        </div>
                                        <div class="dm-mob-currency-pill active">
                                            <span class="dm-mob-cur-symbol" id="dmMobCurrentSymbol">{{ $mActiveCurrency['symbol'] }}</span>
                                            <span class="dm-mob-cur-code" id="dmMobCurrentCode">{{ $mActiveCurrency['code'] }}</span>
                                        </div>
                                    </div>

                                    <div class="dm-mob-currency-selects">
                                        <div class="dm-mob-select-col">
                                            <select class="dm-mob-select" id="dmMobCountrySelect" aria-label="Select Country" onchange="window.DevMarketCurrency && window.DevMarketCurrency.onCountryChange(this.value, 'dmMobCurrencySelect'); window.DevMarketCurrency && window.DevMarketCurrency.onMobileSelectChange();">
                                                @foreach($mCountries as $cCode => $country)
                                                <option value="{{ $cCode }}" {{ $cCode === $mCountryCode ? 'selected' : '' }}>
                                                    {{ $country['flag'] }} {{ $country['name'] }}
                                                </option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="dm-mob-select-col">
                                            <select class="dm-mob-select" id="dmMobCurrencySelect" aria-label="Select Preferred Currency" onchange="window.DevMarketCurrency && window.DevMarketCurrency.onMobileSelectChange();">
                                                @foreach($mCurrencies as $curCode => $curr)
                                                <option value="{{ $curCode }}" {{ $curCode === $mCurrencyCode ? 'selected' : '' }}>
                                                    {{ $curr['symbol'] }} {{ $curr['code'] }}
                                                </option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </nav>

                        {{-- Bottom CTA & User Card Area --}}
                        <div class="dm-mob-bottom-area dm-mob-anim-item">
                            @if($mobUser)
                            <div class="dm-mob-user-card">
                                <div class="dm-mob-user-head">
                                    <div class="user-avatar-wrap">
                                        @if(!empty($mobUser->image) && file_exists(public_path('uploads/' . $mobUser->image)))
                                        <img src="{{ asset('uploads/' . $mobUser->image) }}" alt="{{ $mobUser->name }}" class="user-avatar-img">
                                        @else
                                        <div class="user-avatar-initials">
                                            {{ strtoupper(substr($mobUser->name ?? 'U', 0, 1)) }}
                                        </div>
                                        @endif
                                        <span class="user-online-badge"></span>
                                    </div>
                                    <div class="dm-mob-user-info">
                                        <div class="dm-mob-user-name">{{ $mobUser->name }}</div>
                                        <div class="dm-mob-user-role">{{ ucfirst($mobUser->role ?? 'User') }}</div>
                                    </div>
                                </div>
                                <div class="dm-mob-user-links">
                                    <a href="{{ route('profile') }}" class="dm-mob-user-btn">Profile</a>
                                    <a href="{{ $mobUser->role === 'buyer' ? route('buyer.dashboard') : route('developer.dashboard') }}" class="dm-mob-user-btn">Dashboard</a>
                                    @if($mobUser->role === 'developer')
                                        <a href="{{ route('developer.earnings') }}" class="dm-mob-user-btn {{ request()->routeIs('developer.earnings') ? 'active' : '' }}">Earnings</a>
                                        <a href="{{ route('developer.withdrawals.index') }}" class="dm-mob-user-btn {{ request()->routeIs('developer.withdrawals*') ? 'active' : '' }}">Withdrawals</a>
                                    @endif
                                    <a href="{{ route('logout') }}" class="dm-mob-user-btn dm-mob-logout">Logout</a>
                                </div>
                            </div>
                            @else
                            <div class="dm-mob-auth-actions">
                                <a href="{{ route('user.register') }}" class="dm-mob-btn-primary">
                                    <span>Get Started</span>
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <line x1="5" y1="12" x2="19" y2="12"></line>
                                        <polyline points="12 5 19 12 12 19"></polyline>
                                    </svg>
                                </a>
                                <a href="{{ route('login') }}" class="dm-mob-btn-secondary">
                                    <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                                        <circle cx="12" cy="7" r="4"></circle>
                                    </svg>
                                    <span>Login to Account</span>
                                </a>
                            </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            {{-- Desktop Navbar Collapse Content --}}
            @php
            $headerUser = auth()->guard('test')->user() ?? auth()->user();
            @endphp
            <div class="collapse navbar-collapse d-none d-lg-flex" id="devMarketNav">
                <div class="nav-links-wrapper position-relative me-auto mb-2 mb-lg-0 ms-lg-3">
                    <div class="nav-sliding-pill" id="navSlidingPill" aria-hidden="true"></div>
                    <ul class="navbar-nav align-items-lg-center">
                        {{-- Home --}}
                        <li class="nav-item">
                            <a class="nav-link devmarket-nav-link {{ request()->routeIs('home.index') ? 'active' : '' }}" href="{{ route('home.index') }}">
                                <svg class="nav-icon" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
                                    <polyline points="9 22 9 12 15 12 15 22"></polyline>
                                </svg>
                                <span>Home</span>
                                @if(request()->routeIs('home.index'))
                                <span class="nav-link-dot" title="Active"></span>
                                @endif
                            </a>
                        </li>

                        {{-- Explore Projects --}}
                        <li class="nav-item">
                            <a class="nav-link devmarket-nav-link {{ request()->routeIs('projects.index') ? 'active' : '' }}" href="{{ route('projects.index') }}">
                                <svg class="nav-icon" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <circle cx="12" cy="12" r="10"></circle>
                                    <polygon points="16.24 7.76 14.12 14.12 7.76 16.24 9.88 9.88 16.24 7.76"></polygon>
                                </svg>
                                <span>Projects</span>
                            </a>
                        </li>

                        {{-- Explore Developers (Shown on main desktop navbar for guests & buyers; moved to more dropdown for developers) --}}
                        @if(!$headerUser || $headerUser->role !== 'developer')
                        <li class="nav-item">
                            <a class="nav-link devmarket-nav-link {{ request()->routeIs('developers.*') ? 'active' : '' }}" href="{{ route('developers.index') }}">
                                <svg class="nav-icon" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                                    <circle cx="8.5" cy="7" r="4"></circle>
                                    <line x1="20" y1="8" x2="20" y2="14"></line>
                                    <line x1="23" y1="11" x2="17" y2="11"></line>
                                </svg>
                                <span>Developers</span>
                                @if(request()->routeIs('developers.*'))
                                <span class="nav-link-dot" title="Active"></span>
                                @endif
                            </a>
                        </li>
                        @endif

                        {{-- Categories Dropdown --}}
                        <li class="nav-item dropdown">
                            <a class="nav-link devmarket-nav-link dropdown-toggle" href="#" id="categoriesNavDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                <svg class="nav-icon" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <rect x="3" y="3" width="7" height="7"></rect>
                                    <rect x="14" y="3" width="7" height="7"></rect>
                                    <rect x="14" y="14" width="7" height="7"></rect>
                                    <rect x="3" y="14" width="7" height="7"></rect>
                                </svg>
                                <span>Categories</span>
                                <svg class="dropdown-chevron" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <polyline points="6 9 12 15 18 9"></polyline>
                                </svg>
                            </a>

                            <div class="dropdown-menu devmarket-dropdown-menu categories-dropdown shadow-sm" aria-labelledby="categoriesNavDropdown">
                                <div class="categories-dropdown-grid">
                                    @forelse($headerCategories ?? [] as $cat)
                                    @php
                                    $catUrl = \Illuminate\Support\Facades\Route::has('categories.show')
                                    ? route('categories.show', $cat->slug)
                                    : (\Illuminate\Support\Facades\Route::has('home.index') ? route('home.index') . '?category=' . urlencode($cat->slug) : '#');

                                    $catNameLower = strtolower($cat->name);
                                    $iconClass = 'cat-icon-web';
                                    $fallbackIcon = 'bi bi-folder2-open';

                                    if (str_contains($catNameLower, 'laravel')) {
                                    $iconClass = 'cat-icon-php';
                                    $fallbackIcon = 'bi bi-fire';
                                    } elseif (str_contains($catNameLower, 'php')) {
                                    $iconClass = 'cat-icon-php';
                                    $fallbackIcon = 'bi bi-filetype-php';
                                    } elseif (str_contains($catNameLower, 'flutter') || str_contains($catNameLower, 'app') || str_contains($catNameLower, 'mobile') || str_contains($catNameLower, 'android') || str_contains($catNameLower, 'ios')) {
                                    $iconClass = 'cat-icon-mobile';
                                    $fallbackIcon = 'bi bi-phone-fill';
                                    } elseif (str_contains($catNameLower, 'java')) {
                                    $iconClass = 'cat-icon-desktop';
                                    $fallbackIcon = 'bi bi-cup-hot-fill';
                                    } elseif (str_contains($catNameLower, 'python')) {
                                    $iconClass = 'cat-icon-python';
                                    $fallbackIcon = 'bi bi-filetype-py';
                                    } elseif (str_contains($catNameLower, 'react') || str_contains($catNameLower, 'vue') || str_contains($catNameLower, 'js') || str_contains($catNameLower, 'javascript')) {
                                    $iconClass = 'cat-icon-js';
                                    $fallbackIcon = 'bi bi-code-slash';
                                    } elseif (str_contains($catNameLower, 'ecom') || str_contains($catNameLower, 'shop') || str_contains($catNameLower, 'store') || str_contains($catNameLower, 'cart')) {
                                    $iconClass = 'cat-icon-ecom';
                                    $fallbackIcon = 'bi bi-bag-check-fill';
                                    } elseif (str_contains($catNameLower, 'ai') || str_contains($catNameLower, 'bot')) {
                                    $iconClass = 'cat-icon-web';
                                    $fallbackIcon = 'bi bi-cpu-fill';
                                    }
                                    @endphp
                                    <a href="{{ $catUrl }}" class="category-item" title="{{ $cat->name }}">
                                        <div class="category-item-icon {{ $iconClass }}">
                                            @php
                                            $catImg = $cat->image_url ?? (!empty($cat->image) ? asset('uploads/categories/' . $cat->image) : null);
                                            @endphp
                                            @if(!empty($catImg))
                                                <img src="{{ $catImg }}" alt="{{ $cat->name }}" style="width: 22px; height: 22px; object-fit: contain; border-radius: 4px;">
                                            @elseif(!empty($cat->icon))
                                                @if(str_contains($cat->icon, '<svg'))
                                                    {!! $cat->icon !!}
                                                @else
                                                    <i class="{{ $cat->icon }}"></i>
                                                @endif
                                            @else
                                                <i class="{{ $fallbackIcon }}"></i>
                                            @endif
                                        </div>
                                        <div class="category-info">
                                            <span class="category-title">{{ $cat->name }}</span>
                                            <span class="category-desc">
                                                @if(!empty($cat->description))
                                                {{ \Illuminate\Support\Str::limit($cat->description, 26, '...') }}
                                                @else
                                                {{ $cat->projects_count ?? 0 }} {{ \Illuminate\Support\Str::plural('project', $cat->projects_count ?? 0) }}
                                                @endif
                                            </span>
                                        </div>
                                        <svg class="category-arrow" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                            <polyline points="9 18 15 12 9 6"></polyline>
                                        </svg>
                                    </a>
                                    @empty
                                    <div class="p-3 text-center text-white-50 small" style="grid-column: 1 / -1;">
                                        No categories available yet.
                                    </div>
                                    @endforelse
                                </div>

                                {{-- Dropdown Footer --}}
                                <div class="category-dropdown-footer">
                                    <span class="footer-highlight-text">
                                        ✨ {{ !empty($totalApprovedProjects) && $totalApprovedProjects > 0 ? number_format($totalApprovedProjects) . '+ ready-to-use projects' : 'Explore verified software projects' }}
                                    </span>
                                    <a href="{{ route('categories') }}" class="footer-link-all">
                                        Browse all categories
                                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                            <polyline points="9 18 15 12 9 6"></polyline>
                                        </svg>
                                    </a>
                                </div>
                            </div>
                        </li>

                        {{-- About Us Link --}}
                        <li class="nav-item">
                            <a class="nav-link devmarket-nav-link {{ request()->routeIs('about.about') ? 'active' : '' }}" href="{{ route('about.about') }}">
                                <svg class="nav-icon" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <circle cx="12" cy="12" r="10"></circle>
                                    <line x1="12" y1="16" x2="12" y2="12"></line>
                                    <line x1="12" y1="8" x2="12.01" y2="8"></line>
                                </svg>
                                <span>About</span>
                            </a>
                        </li>
                    </ul>
                </div>

                {{-- Expanding Search Input --}}
                <div class="nav-search-form me-lg-2 my-2 my-lg-0">
                    <div class="nav-search-wrapper">
                        <span class="nav-search-icon" aria-hidden="true">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="11" cy="11" r="8"></circle>
                                <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                            </svg>
                        </span>
                        <input class="nav-search-input" type="search" placeholder="Search..." aria-label="Search">
                        <div class="shortcut-keys" aria-hidden="true">
                            <kbd class="key-cap">⌘</kbd>
                            <kbd class="key-cap">K</kbd>
                        </div>
                    </div>
                </div>

                {{-- Dynamic Auth Navigation --}}
                <div class="d-flex align-items-lg-center flex-column flex-lg-row gap-2 gap-lg-2 mt-2 mt-lg-0">
                    @php
                    $currentUser = auth()->guard('test')->user() ?? auth()->user();
                    @endphp

                    @if($currentUser)
                    @if($currentUser->role === 'buyer')
                    @php
                        $headerWishlistCount = \App\Models\Wishlist::where('buyer_id', $currentUser->id)->whereHas('project', fn($q) => $q->where('status', 'approved'))->count();
                    @endphp
                    <a href="{{ route('buyer.wishlist.index') }}" class="nav-icon-badge-btn" title="Wishlist" aria-label="Wishlist">
                        <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path>
                        </svg>
                        <span class="d-lg-none fw-semibold">Wishlist</span>
                        <span class="nav-badge-pill dm-wishlist-count-badge" style="{{ $headerWishlistCount > 0 ? '' : 'display: none;' }}">{{ $headerWishlistCount > 99 ? '99+' : $headerWishlistCount }}</span>
                    </a>

                    <a href="{{ route('orders.index') }}" class="nav-action-link" title="My Orders">
                        <svg class="action-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <line x1="16.5" y1="9.4" x2="7.55" y2="4.24"></line>
                            <path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"></path>
                            <polyline points="3.29 7 12 12 20.71 7"></polyline>
                            <line x1="12" y1="22" x2="12" y2="12"></line>
                        </svg>
                        <span>My Orders</span>
                    </a>

                    <a href="{{ route('messages.index') }}" class="nav-icon-badge-btn {{ request()->routeIs('messages.*') ? 'active' : '' }}" title="Messages" aria-label="Messages">
                        <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path>
                        </svg>
                        <span class="d-lg-none fw-semibold">Messages</span>
                    </a>
                    @elseif($currentUser->role === 'developer')
                    <a href="{{ route('projects.create') }}" class="btn-nav-primary" title="Add Project">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <line x1="12" y1="5" x2="12" y2="19"></line>
                            <line x1="5" y1="12" x2="19" y2="12"></line>
                        </svg>
                        <span>Add Project</span>
                    </a>

                    @include('developer.components.notifications-dropdown')
                    @endif

                    <div class="dropdown user-profile-dropdown">
                        <button class="btn user-profile-btn dropdown-toggle" type="button" id="userMenuDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                            <div class="user-avatar-wrap">
                                @if(!empty($currentUser->image) && file_exists(public_path('uploads/' . $currentUser->image)))
                                <img src="{{ asset('uploads/' . $currentUser->image) }}" alt="{{ $currentUser->name }}" class="user-avatar-img">
                                @else
                                <div class="user-avatar-initials">
                                    {{ strtoupper(substr($currentUser->name ?? 'U', 0, 1)) }}
                                </div>
                                @endif
                                <span class="user-online-badge" title="Active"></span>
                            </div>
                            <div class="user-meta-preview d-none d-sm-flex text-start">
                                <span class="user-display-name">{{ $currentUser->name }}</span>
                                <span class="user-role-label role-{{ $currentUser->role ?? 'user' }}">{{ ucfirst($currentUser->role ?? 'User') }}</span>
                            </div>
                            <svg class="dropdown-chevron ms-1 text-muted" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <polyline points="6 9 12 15 18 9"></polyline>
                            </svg>
                        </button>

                        <ul class="dropdown-menu dropdown-menu-end devmarket-dropdown-menu profile-dropdown-menu shadow" aria-labelledby="userMenuDropdown">
                            <li class="user-dropdown-header">
                                <div class="d-flex align-items-center gap-2">
                                    <div class="user-avatar-wrap lg">
                                        @if(!empty($currentUser->image) && file_exists(public_path('uploads/' . $currentUser->image)))
                                        <img src="{{ asset('uploads/' . $currentUser->image) }}" alt="{{ $currentUser->name }}" class="user-avatar-img">
                                        @else
                                        <div class="user-avatar-initials">
                                            {{ strtoupper(substr($currentUser->name ?? 'U', 0, 1)) }}
                                        </div>
                                        @endif
                                    </div>
                                    <div class="overflow-hidden">
                                        <div class="user-full-name text-truncate">{{ $currentUser->name }}</div>
                                        <div class="user-email-text text-truncate">{{ $currentUser->email }}</div>
                                        <span class="role-pill-badge {{ ($currentUser->role === 'developer') ? 'developer-pill' : 'buyer-pill' }}">
                                            {{ ucfirst($currentUser->role ?? 'Member') }}
                                        </span>
                                    </div>
                                </div>
                            </li>

                            <li>
                                <a class="dropdown-item" href="{{ route('profile') }}">
                                    <svg class="dropdown-item-icon" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                                        <circle cx="12" cy="7" r="4"></circle>
                                    </svg>
                                    <span>Profile</span>
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="{{ $currentUser->role === 'buyer' ? route('buyer.dashboard') : route('developer.dashboard') }}">
                                    <svg class="dropdown-item-icon" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <rect x="3" y="3" width="7" height="9"></rect>
                                        <rect x="14" y="3" width="7" height="5"></rect>
                                        <rect x="14" y="12" width="7" height="9"></rect>
                                        <rect x="3" y="16" width="7" height="5"></rect>
                                    </svg>
                                    <span>Dashboard</span>
                                </a>
                            </li>
                            {{-- <li>
                                <a class="dropdown-item" href="#">
                                    <svg class="dropdown-item-icon" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <circle cx="12" cy="12" r="3"></circle>
                                        <path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83 0 2 2 0 0 1 0-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1-2-2 2 2 0 0 1 2-2h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 0-2.83 2 2 0 0 1 2.83 0l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 2-2 2 2 0 0 1 2 2v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 0 2 2 0 0 1 0 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 2 2 2 2 0 0 1-2 2h-.09a1.65 1.65 0 0 0-1.51 1z"></path>
                                    </svg>
                                    <span>Settings</span>
                                </a>
                            </li> --}}
                            <li>
                                <a class="dropdown-item dropdown-item-danger" href="{{ route('logout') }}">
                                    <svg class="dropdown-item-icon" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path>
                                        <polyline points="16 17 21 12 16 7"></polyline>
                                        <line x1="21" y1="12" x2="9" y2="12"></line>
                                    </svg>
                                    <span>Logout</span>
                                </a>
                            </li>
                        </ul>
                    </div>
                    @else
                    <a href="{{ route('login') }}" class="btn-nav-login-icon" title="Login" aria-label="Login">
                        <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                            <circle cx="12" cy="7" r="4"></circle>
                        </svg>
                        <span class="d-lg-none fw-semibold">Login</span>
                    </a>

                    <a href="{{ route('user.register') }}" class="btn-nav-primary" onmousemove="this.style.setProperty('--mx', ((event.offsetX / this.offsetWidth) * 100).toFixed(1) + '%')">
                        <span class="dm-glass-liquid" aria-hidden="true"></span>
                        <span class="dm-glass-shimmer" aria-hidden="true"></span>
                        <span>Get Started</span>
                        <svg class="cta-arrow" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <line x1="5" y1="12" x2="19" y2="12"></line>
                            <polyline points="12 5 19 12 12 19"></polyline>
                        </svg>
                    </a>
                    @endif

                    <div class="dropdown dm-nav-end-more-dropdown">
                        <button type="button" class="btn-nav-more-dots" id="dmNavbarMoreDropdown" data-bs-toggle="dropdown" aria-expanded="false" title="More options" aria-label="More options">
                            <span class="two-dots-icon" aria-hidden="true">
                                <span class="dot"></span>
                                <span class="dot"></span>
                                <span class="dot"></span>
                            </span>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end devmarket-dropdown-menu dm-more-menu shadow" aria-labelledby="dmNavbarMoreDropdown">
                            @if(isset($currentUser) && $currentUser)
                                @if($currentUser->role === 'buyer')
                                {{-- Buyer More Dropdown Actions --}}
                                @php
                                    $buyerHeaderUnreadCount = $currentUser->unreadNotifications()->count();
                                @endphp
                                <li>
                                    <a class="dropdown-item d-flex align-items-center justify-content-between {{ request()->routeIs('buyer.notifications.*') ? 'active' : '' }}" href="{{ route('buyer.notifications.index') }}">
                                        <div class="d-flex align-items-center gap-2">
                                            <svg class="dropdown-item-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"></path>
                                                <path d="M13.73 21a2 2 0 0 1-3.46 0"></path>
                                            </svg>
                                            <span>Notifications</span>
                                        </div>
                                        @if($buyerHeaderUnreadCount > 0)
                                        <span class="badge bg-indigo-subtle text-indigo rounded-pill px-2 py-0 fs-11 fw-bold">
                                            {{ $buyerHeaderUnreadCount > 99 ? '99+' : $buyerHeaderUnreadCount }}
                                        </span>
                                        @endif
                                    </a>
                                </li>
                                <li>
                                    <hr class="dropdown-divider">
                                </li>
                                @elseif($currentUser->role === 'developer')
                                {{-- Developer More Dropdown Actions --}}
                                <li>
                                    <a class="dropdown-item" href="{{ route('developer.projects.index') }}">
                                        <svg class="dropdown-item-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <path d="M22 19a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5l2 3h9a2 2 0 0 1 2 2z"></path>
                                        </svg>
                                        <span>My Projects</span>
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item" href="#">
                                        <svg class="dropdown-item-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <line x1="18" y1="20" x2="18" y2="10"></line>
                                            <line x1="12" y1="20" x2="12" y2="4"></line>
                                            <line x1="6" y1="20" x2="6" y2="14"></line>
                                        </svg>
                                        <span>My Sales</span>
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item {{ request()->routeIs('developer.earnings') ? 'active fw-semibold' : '' }}" href="{{ route('developer.earnings') }}">
                                        <svg class="dropdown-item-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <rect x="2" y="6" width="20" height="12" rx="2"></rect>
                                            <circle cx="12" cy="12" r="2"></circle>
                                            <path d="M6 12h.01M18 12h.01"></path>
                                        </svg>
                                        <span>Earnings</span>
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item {{ request()->routeIs('developer.withdrawals*') ? 'active fw-semibold' : '' }}" href="{{ route('developer.withdrawals.index') }}">
                                        <svg class="dropdown-item-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <path d="M12 2v20M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path>
                                        </svg>
                                        <span>Withdrawals</span>
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item d-flex align-items-center justify-content-between" href="{{ route('messages.index') }}">
                                        <div class="d-flex align-items-center gap-2">
                                            <svg class="dropdown-item-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path>
                                            </svg>
                                            <span>Messages</span>
                                        </div>
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item d-flex align-items-center justify-content-between {{ request()->routeIs('developers.*') ? 'active' : '' }}" href="{{ route('developers.index') }}">
                                        <div class="d-flex align-items-center gap-2">
                                            <svg class="dropdown-item-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                <path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                                                <circle cx="8.5" cy="7" r="4"></circle>
                                                <line x1="20" y1="8" x2="20" y2="14"></line>
                                                <line x1="23" y1="11" x2="17" y2="11"></line>
                                            </svg>
                                            <span>Developers</span>
                                        </div>
                                    </a>
                                </li>
                                <li>
                                    <hr class="dropdown-divider">
                                </li>
                                @endif
                            @endif
                            <li>
                                <button type="button" class="dropdown-item d-flex align-items-center justify-content-between border-0 bg-transparent w-100" id="dmNavbarMoreCurrencyBtn" onclick="window.dmOpenCurrencyModal ? window.dmOpenCurrencyModal(event) : (window.DevMarketCurrency && window.DevMarketCurrency.showModal());">
                                    <div class="d-flex align-items-center gap-2">
                                        <span class="dropdown-item-icon">🌍</span>
                                        <span>Currency / Region</span>
                                    </div>
                                    <span class="badge bg-indigo-subtle text-indigo rounded-pill px-2 py-0 fs-11" id="dmMoreMenuCurBadge">INR ₹</span>
                                </button>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </nav>
</header>

{{-- Sliding Pill and Menu Interactions Script --}}
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const siteHeader = document.querySelector('.devmarket-site-header');
        if (siteHeader) {
            const handleScroll = () => {
                const scrollY = window.pageYOffset || document.documentElement.scrollTop || window.scrollY || 0;
                if (scrollY > 8) {
                    siteHeader.classList.add('is-scrolled');
                } else {
                    siteHeader.classList.remove('is-scrolled');
                }
            };
            window.addEventListener('scroll', handleScroll, {
                passive: true
            });
            document.addEventListener('scroll', handleScroll, {
                passive: true
            });
            handleScroll();
        }

        const navWrapper = document.querySelector('.nav-links-wrapper');
        const pill = document.getElementById('navSlidingPill');
        if (!navWrapper || !pill) return;

        const links = navWrapper.querySelectorAll('.devmarket-nav-link');
        const activeLink = navWrapper.querySelector('.devmarket-nav-link.active');

        function positionPill(targetEl, visible = true) {
            if (!targetEl) {
                pill.style.opacity = '0';
                return;
            }
            const targetRect = targetEl.getBoundingClientRect();
            const wrapperRect = navWrapper.getBoundingClientRect();

            const x = targetRect.left - wrapperRect.left;
            const y = targetRect.top - wrapperRect.top;
            const width = targetRect.width;
            const height = targetRect.height;

            pill.style.transform = `translate3d(${x}px, ${y}px, 0)`;
            pill.style.width = `${width}px`;
            pill.style.height = `${height}px`;
            pill.style.opacity = visible ? '1' : '0';
        }

        if (activeLink && window.innerWidth >= 992) {
            positionPill(activeLink, true);
        }

        links.forEach(link => {
            link.addEventListener('mouseenter', () => {
                if (window.innerWidth >= 992) {
                    positionPill(link, true);
                }
            });
        });

        navWrapper.addEventListener('mouseleave', () => {
            if (window.innerWidth >= 992) {
                if (activeLink) {
                    positionPill(activeLink, true);
                } else {
                    positionPill(null, false);
                }
            }
        });

        window.addEventListener('resize', () => {
            if (window.innerWidth >= 992) {
                const current = navWrapper.querySelector('.devmarket-nav-link:hover') || activeLink;
                if (current) positionPill(current, true);
            } else {
                pill.style.opacity = '0';
            }
        });

        window.addEventListener('keydown', (e) => {
            if ((e.metaKey || e.ctrlKey) && e.key.toLowerCase() === 'k') {
                e.preventDefault();
                const searchInput = document.querySelector('.nav-search-input');
                if (searchInput) searchInput.focus();
            }
        });

        // Mobile Navigation Handler
        const mobToggler = document.getElementById('devmarketMobileToggler');
        const mobOverlay = document.getElementById('devMarketMobileOverlay');
        const mobCategoriesBtn = document.getElementById('dmMobCategoriesBtn');
        const mobCategoriesSubmenu = document.getElementById('dmMobCategoriesSubmenu');
        const mobAccordionParent = mobCategoriesBtn ? mobCategoriesBtn.closest('.dm-mob-accordion') : null;

        let isMobileMenuOpen = false;

        function openMobileMenu() {
            if (!mobOverlay || !mobToggler) return;
            isMobileMenuOpen = true;

            mobToggler.classList.add('is-active');
            mobToggler.setAttribute('aria-expanded', 'true');
            mobToggler.setAttribute('aria-label', 'Close menu');

            mobOverlay.classList.add('is-open');
            mobOverlay.setAttribute('aria-hidden', 'false');

            document.body.classList.add('dm-menu-open');

            const animItems = mobOverlay.querySelectorAll('.dm-mob-anim-item');
            if (window.gsap && animItems.length > 0) {
                const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
                if (!prefersReducedMotion) {
                    gsap.fromTo(animItems, {
                        opacity: 0,
                        y: 24,
                        scale: 0.98
                    }, {
                        opacity: 1,
                        y: 0,
                        scale: 1,
                        duration: 0.5,
                        stagger: 0.05,
                        ease: 'power3.out',
                        delay: 0.15,
                        clearProps: 'transform'
                    });
                }
            }
        }

        function closeMobileMenu() {
            if (!mobOverlay || !mobToggler) return;
            isMobileMenuOpen = false;

            mobToggler.classList.remove('is-active');
            mobToggler.setAttribute('aria-expanded', 'false');
            mobToggler.setAttribute('aria-label', 'Open menu');

            mobOverlay.classList.remove('is-open');
            mobOverlay.setAttribute('aria-hidden', 'true');

            document.body.classList.remove('dm-menu-open');

            if (mobAccordionParent && mobAccordionParent.classList.contains('is-open')) {
                mobAccordionParent.classList.remove('is-open');
                if (mobCategoriesBtn) mobCategoriesBtn.setAttribute('aria-expanded', 'false');
                if (mobCategoriesSubmenu) mobCategoriesSubmenu.setAttribute('aria-hidden', 'true');
            }
        }

        if (mobToggler && mobOverlay) {
            mobToggler.addEventListener('click', (e) => {
                e.stopPropagation();
                if (isMobileMenuOpen) {
                    closeMobileMenu();
                } else {
                    openMobileMenu();
                }
            });

            const navLinks = mobOverlay.querySelectorAll('.dm-mob-nav-link:not(.dm-mob-accordion-btn), .dm-mob-sublink, .dm-mob-btn-primary, .dm-mob-btn-secondary, .dm-mob-user-btn');
            navLinks.forEach(link => {
                link.addEventListener('click', () => {
                    closeMobileMenu();
                });
            });

            if (mobCategoriesBtn && mobAccordionParent) {
                mobCategoriesBtn.addEventListener('click', (e) => {
                    e.preventDefault();
                    e.stopPropagation();
                    const currentlyOpen = mobAccordionParent.classList.contains('is-open');
                    if (currentlyOpen) {
                        mobAccordionParent.classList.remove('is-open');
                        mobCategoriesBtn.setAttribute('aria-expanded', 'false');
                        if (mobCategoriesSubmenu) mobCategoriesSubmenu.setAttribute('aria-hidden', 'true');
                    } else {
                        mobAccordionParent.classList.add('is-open');
                        mobCategoriesBtn.setAttribute('aria-expanded', 'true');
                        if (mobCategoriesSubmenu) mobCategoriesSubmenu.setAttribute('aria-hidden', 'false');
                    }
                });
            }

            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape' && isMobileMenuOpen) {
                    closeMobileMenu();
                    mobToggler.focus();
                }
            });

            window.addEventListener('resize', () => {
                if (window.innerWidth >= 992 && isMobileMenuOpen) {
                    closeMobileMenu();
                }
            });
        }
    });

    window.dmOpenCurrencyModal = function(e) {
        if (e) {
            if (typeof e.preventDefault === 'function') e.preventDefault();
            if (typeof e.stopPropagation === 'function') e.stopPropagation();
        }

        try {
            document.querySelectorAll('.dropdown-menu.show').forEach(menu => {
                menu.classList.remove('show');
            });
            const moreBtn = document.getElementById('dmNavbarMoreDropdown');
            if (moreBtn && window.bootstrap && window.bootstrap.Dropdown) {
                const inst = window.bootstrap.Dropdown.getInstance(moreBtn);
                if (inst) inst.hide();
            }
        } catch (err) {}

        if (window.DevMarketCurrency && typeof window.DevMarketCurrency.showModal === 'function') {
            window.DevMarketCurrency.showModal();
            return;
        }

        const backdrop = document.getElementById('dmCurrencyModalBackdrop');
        if (backdrop) {
            backdrop.style.setProperty('display', 'flex', 'important');
            backdrop.setAttribute('aria-hidden', 'false');
            document.body.classList.add('dm-modal-open');
            void backdrop.offsetWidth;
            backdrop.classList.add('is-active');
        }
    };
</script>