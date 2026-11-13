{{-- Footer Stylesheet --}}
<link rel="stylesheet" href="{{ asset('assets/css/footer.css') }}">

<footer class="devmarket-site-footer">
    {{-- Top Tab / Concave Cutout Curve (Supaste Style with Rounded Outer Corners) --}}
    <div class="footer-top-cutout" aria-hidden="true">
        <svg class="footer-cutout-svg" viewBox="0 0 1440 60" preserveAspectRatio="none" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M 0,60 L 0,24 C 0,10.7 10.7,0 24,0 L 100,0 C 130,0 145,50 185,50 L 1255,50 C 1295,50 1310,0 1340,0 L 1416,0 C 1429.3,0 1440,10.7 1440,24 L 1440,60 Z" fill="#090d16" />
        </svg>
    </div>

    {{-- Atmospheric Ambient Glow Lighting (Contained within wrapper to eliminate any overflow) --}}
    <div class="footer-ambient-glow-wrapper" aria-hidden="true">
        <div class="footer-ambient-glow glow-top-left"></div>
        <div class="footer-ambient-glow glow-bottom-right"></div>
    </div>

    <div class="container-xl footer-content-layer">
        {{-- Floating Glass Pre-Footer CTA Card --}}
        <div class="footer-cta-card">
            <div class="row align-items-center g-4">
                <div class="col-lg-7">
                    <h2 class="cta-heading">
                        Ready to monetize your code or <span class="gradient-text">build faster?</span>
                    </h2>
                    <p class="cta-subtext">
                        Join over 10,000+ developers, tech creators, and indie founders buying and selling verified software assets worldwide.
                    </p>
                </div>
                <div class="col-lg-5">
                    <form class="footer-newsletter-form ms-lg-auto" onsubmit="return false;">
                        <div class="newsletter-input-wrapper">
                            <input type="email" class="newsletter-input" placeholder="Enter your developer email..." required>
                            <button type="submit" class="btn-newsletter-submit">
                                <span>Get Started</span>
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <line x1="5" y1="12" x2="19" y2="12"></line>
                                    <polyline points="12 5 19 12 12 19"></polyline>
                                </svg>
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            {{-- Trust & Quality Metrics Strip --}}
            <div class="trust-badges-row">
                <div class="trust-badge-pill">
                    <div class="trust-badge-icon">✓</div>
                    <span>100% Tested & Verified Code</span>
                </div>
                <div class="trust-badge-pill">
                    <div class="trust-badge-icon">⚡</div>
                    <span>Instant Digital Downloads</span>
                </div>
                <div class="trust-badge-pill">
                    <div class="trust-badge-icon">🛡️</div>
                    <span>Escrow Buyer Protection</span>
                </div>
                <div class="trust-badge-pill">
                    <div class="trust-badge-icon">💬</div>
                    <span>Direct Creator Support</span>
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
                <p class="footer-brand-desc">
                    The premier software marketplace for developers to sell turn-key projects and for creators to acquire production-ready code with complete confidence.
                </p>

                {{-- Real-Time System Status Badge --}}
                <div class="footer-system-status">
                    <span class="status-beacon-dot"></span>
                    <span>All Marketplace Systems Operational</span>
                </div>

                {{-- Social Media Community Links --}}
                <div class="footer-social-links">
                    {{-- GitHub --}}
                    <a href="#" class="social-btn" aria-label="GitHub" title="GitHub">
                        <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M9 19c-5 1.5-5-2.5-7-3m14 6v-3.87a3.37 3.37 0 0 0-.94-2.61c3.14-.35 6.44-1.54 6.44-7A5.44 5.44 0 0 0 20 4.77 5.07 5.07 0 0 0 19.91 1S18.73.65 16 2.48a13.38 13.38 0 0 0-7 0C6.27.65 5.09 1 5.09 1A5.07 5.07 0 0 0 5 4.77a5.44 5.44 0 0 0-1.5 3.78c0 5.42 3.3 6.61 6.44 7A3.37 3.37 0 0 0 9 18.13V22"></path>
                        </svg>
                    </a>
                    {{-- X / Twitter --}}
                    <a href="#" class="social-btn" aria-label="X (Twitter)" title="X (Twitter)">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                            <path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/>
                        </svg>
                    </a>
                    {{-- Discord --}}
                    <a href="#" class="social-btn" aria-label="Discord" title="Discord">
                        <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M18 6h0a14.5 14.5 0 0 0-4-1.2 1 1 0 0 0-.5.2 10 10 0 0 0-.8 1.6 14.2 14.2 0 0 0-5.4 0A10 10 0 0 0 6.5 5a1 1 0 0 0-.5-.2A14.5 14.5 0 0 0 2 6h0a16.3 16.3 0 0 0 3 13.5 1 1 0 0 0 .8.4 15.6 15.6 0 0 0 4.8 2.4 1 1 0 0 0 1-.4 11.2 11.2 0 0 0 1-1.6 9.8 9.8 0 0 1-3.2-1.5 1 1 0 0 1 .4-1.8c.2.1.4.2.6.3a12.7 12.7 0 0 0 11.2 0c.2-.1.4-.2.6-.3a1 1 0 0 1 .4 1.8 9.8 9.8 0 0 1-3.2 1.5 11.2 11.2 0 0 0 1 1.6 1 1 0 0 0 1 .4 15.6 15.6 0 0 0 4.8-2.4 1 1 0 0 0 .8-.4A16.3 16.3 0 0 0 18 6z"></path>
                            <circle cx="8.5" cy="12.5" r="1.5"></circle>
                            <circle cx="15.5" cy="12.5" r="1.5"></circle>
                        </svg>
                    </a>
                    {{-- LinkedIn --}}
                    <a href="#" class="social-btn" aria-label="LinkedIn" title="LinkedIn">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M16 8a6 6 0 0 1 6 6v7h-4v-7a2 2 0 0 0-2-2 2 2 0 0 0-2 2v7h-4v-7a6 6 0 0 1 6-6z"></path>
                            <rect x="2" y="9" width="4" height="12"></rect>
                            <circle cx="4" cy="4" r="2"></circle>
                        </svg>
                    </a>
                </div>
            </div>

            {{-- Column 2: Marketplace Categories --}}
            <div class="col-lg-2 col-md-3 col-6">
                <h3 class="footer-column-title">Marketplace</h3>
                <ul class="footer-links-list">
                    <li>
                        <a href="#" class="footer-nav-link">
                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="9 18 15 12 9 6"></polyline></svg>
                            <span>Web Development</span>
                        </a>
                    </li>
                    <li>
                        <a href="#" class="footer-nav-link">
                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="9 18 15 12 9 6"></polyline></svg>
                            <span>Mobile Apps</span>
                        </a>
                    </li>
                    <li>
                        <a href="#" class="footer-nav-link">
                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="9 18 15 12 9 6"></polyline></svg>
                            <span>Desktop Software</span>
                        </a>
                    </li>
                    <li>
                        <a href="#" class="footer-nav-link">
                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="9 18 15 12 9 6"></polyline></svg>
                            <span>E-Commerce Kits</span>
                        </a>
                    </li>
                    <li>
                        <a href="#" class="footer-nav-link">
                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="9 18 15 12 9 6"></polyline></svg>
                            <span>PHP & Laravel</span>
                            <span class="footer-tag-pill tag-popular">Popular</span>
                        </a>
                    </li>
                    <li>
                        <a href="#" class="footer-nav-link">
                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="9 18 15 12 9 6"></polyline></svg>
                            <span>Python & AI Code</span>
                        </a>
                    </li>
                    <li>
                        <a href="#" class="footer-nav-link">
                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="9 18 15 12 9 6"></polyline></svg>
                            <span>JavaScript & React</span>
                        </a>
                    </li>
                </ul>
            </div>

            {{-- Column 3: For Developers (Creators) --}}
            <div class="col-lg-2 col-md-3 col-6">
                <h3 class="footer-column-title">For Developers</h3>
                <ul class="footer-links-list">
                    <li>
                        <a href="{{ route('user.register') }}" class="footer-nav-link">
                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="9 18 15 12 9 6"></polyline></svg>
                            <span>Start Selling</span>
                        </a>
                    </li>
                    <li>
                        <a href="#" class="footer-nav-link">
                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="9 18 15 12 9 6"></polyline></svg>
                            <span>Creator Guidelines</span>
                        </a>
                    </li>
                    <li>
                        <a href="#" class="footer-nav-link">
                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="9 18 15 12 9 6"></polyline></svg>
                            <span>Payouts & Royalties</span>
                        </a>
                    </li>
                    <li>
                        <a href="#" class="footer-nav-link">
                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="9 18 15 12 9 6"></polyline></svg>
                            <span>Review Standards</span>
                        </a>
                    </li>
                    <li>
                        <a href="#" class="footer-nav-link">
                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="9 18 15 12 9 6"></polyline></svg>
                            <span>Developer Dashboard</span>
                        </a>
                    </li>
                    <li>
                        <a href="#" class="footer-nav-link">
                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="9 18 15 12 9 6"></polyline></svg>
                            <span>API & Webhooks</span>
                        </a>
                    </li>
                </ul>
            </div>

            {{-- Column 4: For Buyers --}}
            <div class="col-lg-2 col-md-6 col-6">
                <h3 class="footer-column-title">For Buyers</h3>
                <ul class="footer-links-list">
                    <li>
                        <a href="#" class="footer-nav-link">
                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="9 18 15 12 9 6"></polyline></svg>
                            <span>How Buying Works</span>
                        </a>
                    </li>
                    <li>
                        <a href="#" class="footer-nav-link">
                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="9 18 15 12 9 6"></polyline></svg>
                            <span>License Comparison</span>
                        </a>
                    </li>
                    <li>
                        <a href="#" class="footer-nav-link">
                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="9 18 15 12 9 6"></polyline></svg>
                            <span>Refund & Escrow</span>
                        </a>
                    </li>
                    <li>
                        <a href="#" class="footer-nav-link">
                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="9 18 15 12 9 6"></polyline></svg>
                            <span>Buyer Protection</span>
                        </a>
                    </li>
                    <li>
                        <a href="#" class="footer-nav-link">
                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="9 18 15 12 9 6"></polyline></svg>
                            <span>Custom Dev Requests</span>
                        </a>
                    </li>
                    <li>
                        <a href="#" class="footer-nav-link">
                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="9 18 15 12 9 6"></polyline></svg>
                            <span>Customer Reviews</span>
                        </a>
                    </li>
                </ul>
            </div>

            {{-- Column 5: Company & Legal --}}
            <div class="col-lg-2 col-md-6 col-6">
                <h3 class="footer-column-title">Company</h3>
                <ul class="footer-links-list">
                    <li>
                        <a href="{{ route('about.about') }}" class="footer-nav-link">
                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="9 18 15 12 9 6"></polyline></svg>
                            <span>About Us</span>
                        </a>
                    </li>
                    <li>
                        <a href="#" class="footer-nav-link">
                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="9 18 15 12 9 6"></polyline></svg>
                            <span>Careers</span>
                            <span class="footer-tag-pill tag-hiring">Hiring</span>
                        </a>
                    </li>
                    <li>
                        <a href="#" class="footer-nav-link">
                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="9 18 15 12 9 6"></polyline></svg>
                            <span>Terms of Service</span>
                        </a>
                    </li>
                    <li>
                        <a href="#" class="footer-nav-link">
                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="9 18 15 12 9 6"></polyline></svg>
                            <span>Privacy Policy</span>
                        </a>
                    </li>
                    <li>
                        <a href="#" class="footer-nav-link">
                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="9 18 15 12 9 6"></polyline></svg>
                            <span>Security & Trust</span>
                        </a>
                    </li>
                    <li>
                        <a href="#" class="footer-nav-link">
                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="9 18 15 12 9 6"></polyline></svg>
                            <span>Help Center</span>
                        </a>
                    </li>
                </ul>
            </div>
        </div>

        {{-- Sub-Footer / Copyright & Utility Controls --}}
        <div class="footer-bottom-bar">
            <p class="footer-copyright-text">
                &copy; {{ date('Y') }} <strong>DevMarket Lite</strong>. All rights reserved. Crafted with <span class="footer-heart-icon">♥</span> for creators and developers worldwide.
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

    {{-- Floating Back to Top Button (Bottom-Right Screen Corner) --}}
    <button type="button" id="floatingBackToTop" class="dm-floating-back-to-top" onclick="window.scrollTo({top: 0, behavior: 'smooth'});" aria-label="Back to Top" title="Back to top">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <line x1="12" y1="19" x2="12" y2="5"></line>
            <polyline points="5 12 12 5 19 12"></polyline>
        </svg>
    </button>

    {{-- Hidden Google Translate Element (Contained to avoid layout shift or document growth) --}}
    <div id="google_translate_element" style="position: absolute !important; width: 0 !important; height: 0 !important; overflow: hidden !important; opacity: 0 !important; pointer-events: none !important; z-index: -9999 !important;"></div>
</footer>

<script src="{{ asset('assets/js/footer.js') }}"></script>
<script src="//translate.google.com/translate_a/element.js?cb=googleTranslateElementInit"></script>
