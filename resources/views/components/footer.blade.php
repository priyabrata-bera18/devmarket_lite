{{-- Footer Stylesheet --}}
<link rel="stylesheet" href="{{ asset('assets/css/footer.css') }}">

@php
    $footerUser = auth()->guard('test')->user();
    $footerRole = $footerUser?->role ?? 'guest';
@endphp

<footer class="devmarket-site-footer">
    {{-- Top Tab / Concave Cutout Curve --}}
    <div class="footer-top-cutout" aria-hidden="true">
        <svg class="footer-cutout-svg" viewBox="0 0 1440 60" preserveAspectRatio="none" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M 0,60 L 0,24 C 0,10.7 10.7,0 24,0 L 100,0 C 130,0 145,50 185,50 L 1255,50 C 1295,50 1310,0 1340,0 L 1416,0 C 1429.3,0 1440,10.7 1440,24 L 1440,60 Z" fill="#090d16" />
        </svg>
    </div>

    {{-- Atmospheric Ambient Glow Lighting --}}
    <div class="footer-ambient-glow-wrapper" aria-hidden="true">
        <div class="footer-ambient-glow glow-top-left"></div>
        <div class="footer-ambient-glow glow-bottom-right"></div>
    </div>

    <div class="container-xl footer-content-layer">
        {{-- Pre-Footer CTA Card (Honest copy, real routes, no fake newsletter) --}}
        <div class="footer-cta-card">
            <div class="row align-items-center g-4">
                <div class="col-lg-7">
                    <h2 class="cta-heading">
                        Have a project worth <span class="gradient-text">sharing?</span>
                    </h2>
                    <p class="cta-subtext mb-0">
                        Turn your software project into a marketplace listing and connect with potential buyers.
                    </p>
                </div>
                <div class="col-lg-5">
                    <div class="d-flex flex-wrap align-items-center justify-content-lg-end gap-2">
                        @if($footerRole === 'developer' && Route::has('projects.create'))
                            <a href="{{ route('projects.create') }}" class="btn-newsletter-submit text-decoration-none">
                                <span>Add Project</span>
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <line x1="5" y1="12" x2="19" y2="12"></line>
                                    <polyline points="12 5 19 12 12 19"></polyline>
                                </svg>
                            </a>
                        @else
                            <a href="{{ route('user.register') }}" class="btn-newsletter-submit text-decoration-none">
                                <span>Start Selling</span>
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <line x1="5" y1="12" x2="19" y2="12"></line>
                                    <polyline points="12 5 19 12 12 19"></polyline>
                                </svg>
                            </a>
                        @endif
                        <a href="{{ route('projects.index') }}" class="utility-pill-btn text-decoration-none">
                            Explore Projects
                        </a>
                    </div>
                </div>
            </div>
        </div>

        {{-- Main Multi-Column Footer Grid --}}
        <div class="row g-4 g-lg-5">
            {{-- Column 1: Brand & Identity --}}
            <div class="col-lg-4 col-md-6 footer-brand-column">
                <a class="footer-brand" href="{{ route('home.index') }}" aria-label="DevMarket Lite Homepage">
                    <img src="{{ asset('assets/images/Logo-icon.png') }}" alt="DevMarket Lite Logo Icon" class="footer-logo-icon">
                    <img src="{{ asset('assets/images/DevMarketLite_logo.png') }}" alt="DevMarket Lite" class="footer-logo-text">
                </a>
                <p class="footer-brand-desc mb-0">
                    DevMarket Lite connects software creators with buyers looking for quality, production-ready digital projects. Discover, showcase and monetize software in one marketplace.
                </p>
            </div>

            {{-- Column 2: Marketplace --}}
            <div class="col-lg-2 col-md-3 col-6">
                <h3 class="footer-column-title">Marketplace</h3>
                <ul class="footer-links-list">
                    <li>
                        <a href="{{ route('projects.index') }}" class="footer-nav-link">
                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><polyline points="9 18 15 12 9 6"></polyline></svg>
                            <span>Explore Projects</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('categories') }}" class="footer-nav-link">
                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><polyline points="9 18 15 12 9 6"></polyline></svg>
                            <span>Browse Categories</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('technologies.index') }}" class="footer-nav-link">
                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><polyline points="9 18 15 12 9 6"></polyline></svg>
                            <span>Technologies</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('about.about') }}" class="footer-nav-link">
                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><polyline points="9 18 15 12 9 6"></polyline></svg>
                            <span>About DevMarket</span>
                        </a>
                    </li>
                </ul>
            </div>

            {{-- Column 3: Role-Aware Developers Column --}}
            <div class="col-lg-2 col-md-3 col-6">
                <h3 class="footer-column-title">For Developers</h3>
                <ul class="footer-links-list">
                    @if($footerRole === 'developer')
                        <li>
                            <a href="{{ route('developer.dashboard') }}" class="footer-nav-link">
                                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><polyline points="9 18 15 12 9 6"></polyline></svg>
                                <span>Developer Dashboard</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('developer.projects.index') }}" class="footer-nav-link">
                                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><polyline points="9 18 15 12 9 6"></polyline></svg>
                                <span>My Projects</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('developer.sales.index') }}" class="footer-nav-link">
                                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><polyline points="9 18 15 12 9 6"></polyline></svg>
                                <span>My Sales</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('developer.earnings') }}" class="footer-nav-link">
                                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><polyline points="9 18 15 12 9 6"></polyline></svg>
                                <span>Earnings</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('developer.withdrawals.index') }}" class="footer-nav-link">
                                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><polyline points="9 18 15 12 9 6"></polyline></svg>
                                <span>Withdrawals</span>
                            </a>
                        </li>
                    @else
                        <li>
                            <a href="{{ route('user.register') }}" class="footer-nav-link">
                                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><polyline points="9 18 15 12 9 6"></polyline></svg>
                                <span>Start Selling</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('login') }}" class="footer-nav-link">
                                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><polyline points="9 18 15 12 9 6"></polyline></svg>
                                <span>Developer Sign In</span>
                            </a>
                        </li>
                    @endif
                </ul>
            </div>

            {{-- Column 4: Role-Aware Buyers Column --}}
            <div class="col-lg-2 col-md-6 col-6">
                <h3 class="footer-column-title">For Buyers</h3>
                <ul class="footer-links-list">
                    @if($footerRole === 'buyer')
                        <li>
                            <a href="{{ route('buyer.dashboard') }}" class="footer-nav-link">
                                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><polyline points="9 18 15 12 9 6"></polyline></svg>
                                <span>Buyer Dashboard</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('orders.index') }}" class="footer-nav-link">
                                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><polyline points="9 18 15 12 9 6"></polyline></svg>
                                <span>My Orders</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('buyer.wishlist.index') }}" class="footer-nav-link">
                                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><polyline points="9 18 15 12 9 6"></polyline></svg>
                                <span>Wishlist</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('messages.index') }}" class="footer-nav-link">
                                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><polyline points="9 18 15 12 9 6"></polyline></svg>
                                <span>Messages</span>
                            </a>
                        </li>
                    @else
                        <li>
                            <a href="{{ route('projects.index') }}" class="footer-nav-link">
                                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><polyline points="9 18 15 12 9 6"></polyline></svg>
                                <span>Explore Projects</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('categories') }}" class="footer-nav-link">
                                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><polyline points="9 18 15 12 9 6"></polyline></svg>
                                <span>Browse Categories</span>
                            </a>
                        </li>
                        @if($footerRole === 'guest')
                            <li>
                                <a href="{{ route('login') }}" class="footer-nav-link">
                                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><polyline points="9 18 15 12 9 6"></polyline></svg>
                                    <span>Sign In</span>
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('user.register') }}" class="footer-nav-link">
                                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><polyline points="9 18 15 12 9 6"></polyline></svg>
                                    <span>Create Account</span>
                                </a>
                            </li>
                        @endif
                    @endif
                </ul>
            </div>

            {{-- Column 5: Company & Legal --}}
            <div class="col-lg-2 col-md-6 col-6">
                <h3 class="footer-column-title">Company</h3>
                <ul class="footer-links-list">
                    <li>
                        <a href="{{ route('about.about') }}" class="footer-nav-link">
                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><polyline points="9 18 15 12 9 6"></polyline></svg>
                            <span>About Us</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('legal.terms') }}" class="footer-nav-link">
                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><polyline points="9 18 15 12 9 6"></polyline></svg>
                            <span>Terms of Service</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('legal.privacy') }}" class="footer-nav-link">
                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><polyline points="9 18 15 12 9 6"></polyline></svg>
                            <span>Privacy Policy</span>
                        </a>
                    </li>
                </ul>
            </div>
        </div>

        {{-- Sub-Footer / Copyright & Utility Controls --}}
        <div class="footer-bottom-bar">
            <p class="footer-copyright-text">
                &copy; {{ date('Y') }} <strong>DevMarket Lite</strong>. All rights reserved.
            </p>

            <div class="footer-utilities-group">
                {{-- Language Selector Dropup (English & Bengali) --}}
                <div class="dropup position-relative">
                    <button class="utility-pill-btn dropdown-toggle border-0" type="button" id="footerLangDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                        <span>🌐</span>
                        <span id="currentLangLabel">English (US)</span>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end footer-lang-dropdown-menu" aria-labelledby="footerLangDropdown">
                        <li>
                            <button type="button" class="dropdown-item footer-lang-item active" id="langOptEn" onclick="changeSiteLanguage('en', 'English (US)')">
                                <span>English (US)</span>
                                <span class="footer-lang-check">✓</span>
                            </button>
                        </li>
                        <li>
                            <button type="button" class="dropdown-item footer-lang-item" id="langOptBn" onclick="changeSiteLanguage('bn', 'বাংলা (Bengali)')">
                                <span>বাংলা (Bengali)</span>
                                <span class="footer-lang-check">✓</span>
                            </button>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    {{-- Floating Animated Rocket Back to Top Button (Bottom-Right Screen Corner) --}}
    <link rel="stylesheet" href="{{ asset('assets/css/rocket-back-to-top.css') }}?v=4">
    <button type="button" id="floatingBackToTop" class="dm-floating-back-to-top dm-rocket-btn" aria-label="Launch back to top" title="Back to top">
        <span class="dm-rocket-wrap" aria-hidden="true">
            <svg class="dm-rocket-svg" viewBox="0 0 64 96" fill="none" xmlns="http://www.w3.org/2000/svg">
                <g class="dm-rocket-boost-flame">
                    <path d="M23 56C20 66 20 78 24 83C28 85 36 85 40 83C44 78 44 66 41 56H23Z" fill="#FFB057" stroke="#525252" stroke-width="3.2" stroke-linejoin="round"/>
                    <ellipse cx="32" cy="70" rx="6.5" ry="9" fill="#FFE66D"/>
                </g>
                <path class="dm-rocket-idle-flame" d="M32 52C28 55 27 60 32 65C37 60 36 55 32 52Z" fill="#FFFFFF" stroke="#18181B" stroke-width="3.5" stroke-linejoin="round"/>
                <path d="M32 6C22 15 19 27 19 36C14 39 11 45 11 50C11 53 13 55 15 54L21 49C24 51 28 52 32 52C36 52 40 51 43 49L49 54C51 55 53 53 53 50C53 45 50 39 45 36C45 27 42 15 32 6Z" fill="#FFFFFF" stroke="#18181B" stroke-width="3.8" stroke-linecap="round" stroke-linejoin="round"/>
                <circle cx="32" cy="28" r="6" fill="#FFFFFF" stroke="#18181B" stroke-width="3.5"/>
            </svg>
        </span>
    </button>

    {{-- Hidden Google Translate Element --}}
    <div id="google_translate_element" style="position: absolute !important; width: 0 !important; height: 0 !important; overflow: hidden !important; opacity: 0 !important; pointer-events: none !important; z-index: -9999 !important;"></div>
</footer>

<script src="{{ asset('assets/js/footer.js') }}"></script>
<script src="//translate.google.com/translate_a/element.js?cb=googleTranslateElementInit"></script>
