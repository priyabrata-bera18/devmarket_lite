@extends('layouts.app')

@section('title', 'About DevMarket Lite')
@section('body_class', 'dm-page-about')

@push('styles')
<link rel="stylesheet" href="{{ asset('assets/css/about.css') }}">
@endpush

@push('scripts')
<script src="{{ asset('assets/js/about.js') }}"></script>
@endpush

@section('content')
<div class="about-page">

    <!-- Ambient Glowing Background Elements & Subtle Grid -->
    <div class="about-ambient-mesh" aria-hidden="true">
        <div class="about-glow-orb glow-purple"></div>
        <div class="about-glow-orb glow-blue"></div>
        <div class="about-glow-orb glow-pink"></div>
        <div class="about-grid-overlay"></div>
        <div class="about-code-glyphs">
            <span class="about-glyph" style="top: 14%; left: 8%;">{ }</span>
            <span class="about-glyph" style="top: 26%; right: 12%;">&lt;/&gt;</span>
            <span class="about-glyph" style="top: 48%; left: 5%;">$()</span>
            <span class="about-glyph" style="top: 65%; right: 8%;">//</span>
            <span class="about-glyph" style="top: 82%; left: 10%;">#</span>
            <span class="about-glyph" style="top: 90%; right: 15%;">&lt;/&gt;</span>
        </div>
    </div>

    <!-- ==========================================================================
         SECTION 1: HERO SECTION
         ========================================================================== -->
    <section class="about-hero" id="aboutHero" aria-label="About DevMarket Lite Hero">
        <div class="container-xl position-relative z-2">
            <div class="row align-items-center gy-5">

                <!-- Left Column: Headline, Description & Key Metrics -->
                <div class="col-lg-6">
                    <div class="about-hero-badge mb-3">
                        <span class="about-hero-pill">
                            <span class="about-pill-radar"></span>
                            <span class="about-pill-label">The Story &amp; Philosophy Behind DevMarket Lite</span>
                        </span>
                    </div>

                    <h1 class="about-hero-title">
                        Where Great Code Finds <br>
                        <span class="dm-gradient-text">Real-World Purpose.</span>
                    </h1>

                    <p class="about-hero-subtitle">
                        We bridge the gap between brilliant developers building clean, production-ready software and creators, founders, and teams looking to launch faster without reinventing the wheel.
                    </p>

                    <!-- Trust Highlights Pills -->
                    <div class="about-hero-highlights d-flex flex-wrap align-items-center gap-2 mb-4">
                        <span class="about-highlight-chip">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"></polyline></svg>
                            100% Full Source Code
                        </span>
                        <span class="about-highlight-chip">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"></polyline></svg>
                            Automated Quality Audit
                        </span>
                        <span class="about-highlight-chip">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"></polyline></svg>
                            90% Creator Revenue Share
                        </span>
                    </div>

                    <div class="about-hero-actions d-flex flex-wrap align-items-center gap-3 mb-4">
                        <a href="{{ route('home.index') }}#projects" class="dm-btn dm-btn-primary" aria-label="Explore Projects">
                            <span class="dm-btn-text">Explore The Marketplace</span>
                            <span class="dm-btn-icon" aria-hidden="true">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                    <line x1="5" y1="12" x2="19" y2="12"></line>
                                    <polyline points="12 5 19 12 12 19"></polyline>
                                </svg>
                            </span>
                        </a>

                        <a href="{{ route('user.register') }}" class="dm-btn dm-btn-ghost" aria-label="Become a Creator">
                            <span class="dm-btn-text">Become a Creator</span>
                        </a>
                    </div>

                    <!-- Trust Metrics Grid -->
                    <div class="about-hero-metrics-grid">
                        <div class="about-metric-card">
                            <div class="metric-val-wrap">
                                <span class="metric-val">1,200+</span>
                                <span class="metric-sparkle">★</span>
                            </div>
                            <span class="metric-title">Active Creators</span>
                            <span class="metric-sub">Global software engineers</span>
                        </div>
                        <div class="about-metric-card">
                            <div class="metric-val-wrap">
                                <span class="metric-val">450+</span>
                                <span class="metric-badge-shield">✓</span>
                            </div>
                            <span class="metric-title">Verified Codebases</span>
                            <span class="metric-sub">Production-ready apps</span>
                        </div>
                        <div class="about-metric-card">
                            <div class="metric-val-wrap">
                                <span class="metric-val">99.8%</span>
                                <span class="metric-bolt">⚡</span>
                            </div>
                            <span class="metric-title">Clean Code Standard</span>
                            <span class="metric-sub">Zero malware &amp; PSR-12</span>
                        </div>
                    </div>
                </div>

                <!-- Right Column: Interactive Code-to-Commerce Studio Stage -->
                <div class="col-lg-6">
                    <div class="about-studio-stage" id="aboutStudioStage">

                        <!-- Background Radiant Glow Orb -->
                        <div class="studio-ambient-glow" aria-hidden="true"></div>

                        <!-- Floating Accent 1: Live Purchase Notification Beacon (Top Right) -->
                        <div class="studio-float-pill pill-live-sale">
                            <div class="sale-icon-wrap">
                                <span class="sale-pulse-dot"></span>
                                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"></path><line x1="3" y1="6" x2="21" y2="6"></line><path d="M16 10a4 4 0 0 1-8 0"></path></svg>
                            </div>
                            <div class="sale-details">
                                <div class="d-flex align-items-center gap-1">
                                    <span class="sale-title">Verified Purchase</span>
                                    <span class="sale-badge">+$59.00</span>
                                </div>
                                <span class="sale-meta">DevFlow SaaS • Just now</span>
                            </div>
                        </div>

                        <!-- Base Layer: The Creator Code Terminal (Dark Frosted Glass) -->
                        <div class="studio-terminal-window">
                            <div class="terminal-bar">
                                <div class="terminal-dots">
                                    <span class="tdot red"></span>
                                    <span class="tdot yellow"></span>
                                    <span class="tdot green"></span>
                                </div>
                                <div class="terminal-tab">
                                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="16 18 22 12 16 6"></polyline><polyline points="8 6 2 12 8 18"></polyline></svg>
                                    <span>DevMarketEngine.php</span>
                                    <span class="terminal-branch">git:main</span>
                                </div>
                                <span class="terminal-status-tag">
                                    <span class="live-status-dot"></span> Audit Passed
                                </span>
                            </div>
                            <div class="terminal-body">
                                <pre class="terminal-code"><code><span class="t-comment">// 1. DevMarket Quality Gate Pipeline</span>
<span class="t-keyword">use</span> <span class="t-class">DevMarket\Core\QualityGate</span>;

<span class="t-var">$project</span> = <span class="t-class">QualityGate</span>::<span class="t-func">inspect</span>([
    <span class="t-prop">'architecture'</span> =&gt; <span class="t-string">'PSR-12 Standard'</span>,
    <span class="t-prop">'security'</span>     =&gt; <span class="t-string">'0 Vulnerabilities'</span>,
    <span class="t-prop">'license'</span>      =&gt; <span class="t-string">'Commercial Ready'</span>
]);

<span class="t-comment">// 2. Automated Global Marketplace Deployment</span>
<span class="t-var">$listing</span> = <span class="t-var">$project</span>-&gt;<span class="t-func">publish</span>([
    <span class="t-prop">'creator_share'</span> =&gt; <span class="t-number">0.90</span> <span class="t-comment">/* 90% direct payout */</span>
]);
<span class="t-comment">✓ Verified &amp; Ready for Global Buyers 🚀</span></code></pre>
                            </div>
                        </div>

                        <!-- Foreground Layer: Elevated Live Marketplace Card -->
                        <div class="studio-product-card shadow-2xl">
                            <div class="product-card-top">
                                <div class="product-badge-group">
                                    <span class="badge-featured">
                                        <svg width="12" height="12" viewBox="0 0 24 24" fill="currentColor"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"></polygon></svg>
                                        Featured Codebase
                                    </span>
                                    <span class="badge-cat">Full-Stack SaaS</span>
                                </div>
                                <div class="product-price-box">
                                    <span class="price-val">$59</span>
                                    <span class="price-type">one-time</span>
                                </div>
                            </div>

                            <div class="product-title-row">
                                <div class="product-avatar-icon">
                                    <img src="{{ asset('assets/images/Logo-icon.png') }}" alt="DevMarket Project Icon">
                                </div>
                                <div>
                                    <h4 class="product-name">DevFlow Cloud Starter</h4>
                                    <p class="product-desc">Enterprise SaaS boilerplate with multi-tenancy &amp; billing.</p>
                                </div>
                            </div>

                            <div class="product-tech-stack">
                                <span class="tech-chip chip-laravel"><span class="chip-dot"></span>Laravel 11</span>
                                <span class="tech-chip chip-vue"><span class="chip-dot"></span>Vue 3</span>
                                <span class="tech-chip chip-tailwind"><span class="chip-dot"></span>Tailwind</span>
                                <span class="tech-chip chip-mysql"><span class="chip-dot"></span>MySQL 8</span>
                            </div>

                            <div class="product-card-footer">
                                <div class="product-rating">
                                    <span class="stars">★★★★★</span>
                                    <span class="score">4.95</span>
                                    <span class="count">(124 sales)</span>
                                </div>
                                <span class="verified-audit-tag">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path></svg>
                                    Verified Source Code
                                </span>
                            </div>
                        </div>

                        <!-- Floating Accent 2: Direct Creator Payout Pill (Bottom Left) -->
                        <div class="studio-float-pill pill-creator-payout">
                            <div class="payout-icon-wrap">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"></polygon></svg>
                            </div>
                            <div>
                                <div class="payout-title">90% Creator Payout</div>
                                <div class="payout-sub">$53.10 Sent via Stripe Instant</div>
                            </div>
                        </div>

                        <!-- Floating Accent 3: Security Seal (Bottom Right) -->
                        <div class="studio-float-pill pill-security-seal">
                            <span class="seal-icon">🛡️</span>
                            <div>
                                <div class="seal-title">Clean Code Standard</div>
                                <div class="seal-sub">0 Vulnerabilities • PSR-12</div>
                            </div>
                        </div>

                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- ==========================================================================
         SECTION 2: WHAT IS DEVMARKET LITE?
         ========================================================================== -->
    <section class="about-overview-section" id="aboutOverview" aria-label="What is DevMarket Lite">
        <div class="container-xl position-relative z-2">
            <div class="row gy-5 align-items-center">

                <div class="col-lg-5">
                    <span class="about-section-eyebrow">The Platform</span>
                    <h2 class="about-section-title">What is DevMarket Lite?</h2>
                    <p class="about-overview-lead">
                        DevMarket Lite is a developer-focused marketplace designed to make software projects easier to discover, showcase and sell.
                    </p>
                    <p class="text-secondary leading-relaxed mb-4">
                        We bridge the gap between talented engineers with completed codebases and startups, founders, and creators seeking robust, ready-to-deploy software to accelerate their time to market.
                    </p>
                    <div class="d-flex align-items-center gap-3">
                        <div class="d-flex align-items-center gap-2">
                            <span class="badge bg-emerald-subtle text-emerald rounded-circle p-1">✓</span>
                            <span class="fw-semibold text-slate-700 fs-14">Commercial License</span>
                        </div>
                        <div class="d-flex align-items-center gap-2">
                            <span class="badge bg-indigo-subtle text-indigo rounded-circle p-1">✓</span>
                            <span class="fw-semibold text-slate-700 fs-14">Source Code Included</span>
                        </div>
                    </div>
                </div>

                <!-- Two Interactive Breakdown Pillars -->
                <div class="col-lg-7">
                    <div class="row g-4">
                        <!-- Pillar 1: Developers -->
                        <div class="col-md-6">
                            <div class="about-glass-card about-pillar-card">
                                <div class="about-pillar-head">
                                    <div class="about-pillar-icon">
                                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                            <polyline points="16 18 22 12 16 6"></polyline>
                                            <polyline points="8 6 2 12 8 18"></polyline>
                                        </svg>
                                    </div>
                                    <h3 class="about-pillar-title">For Developers</h3>
                                </div>
                                <ul class="about-checklist">
                                    <li>
                                        <span class="about-check-icon">✓</span>
                                        <span>Upload projects &amp; showcase architecture</span>
                                    </li>
                                    <li>
                                        <span class="about-check-icon">✓</span>
                                        <span>Tag specific framework &amp; tech stacks</span>
                                    </li>
                                    <li>
                                        <span class="about-check-icon">✓</span>
                                        <span>Provide interactive live preview demos</span>
                                    </li>
                                    <li>
                                        <span class="about-check-icon">✓</span>
                                        <span>Set transparent pricing &amp; keep revenue</span>
                                    </li>
                                    <li>
                                        <span class="about-check-icon">✓</span>
                                        <span>Directly reach verified software buyers</span>
                                    </li>
                                </ul>
                            </div>
                        </div>

                        <!-- Pillar 2: Buyers -->
                        <div class="col-md-6">
                            <div class="about-glass-card about-pillar-card">
                                <div class="about-pillar-head">
                                    <div class="about-pillar-icon" style="color: #0284c7; background: rgba(2, 132, 199, 0.1);">
                                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                            <circle cx="11" cy="11" r="8"></circle>
                                            <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                                        </svg>
                                    </div>
                                    <h3 class="about-pillar-title">For Buyers</h3>
                                </div>
                                <ul class="about-checklist">
                                    <li>
                                        <span class="about-check-icon" style="background: rgba(2, 132, 199, 0.15); color: #0284c7;">✓</span>
                                        <span>Explore verified, ready-made codebases</span>
                                    </li>
                                    <li>
                                        <span class="about-check-icon" style="background: rgba(2, 132, 199, 0.15); color: #0284c7;">✓</span>
                                        <span>Search by technology, stack, and category</span>
                                    </li>
                                    <li>
                                        <span class="about-check-icon" style="background: rgba(2, 132, 199, 0.15); color: #0284c7;">✓</span>
                                        <span>Test interactive live demos before buying</span>
                                    </li>
                                    <li>
                                        <span class="about-check-icon" style="background: rgba(2, 132, 199, 0.15); color: #0284c7;">✓</span>
                                        <span>Compare architectural solutions</span>
                                    </li>
                                    <li>
                                        <span class="about-check-icon" style="background: rgba(2, 132, 199, 0.15); color: #0284c7;">✓</span>
                                        <span>Instant full source code downloads</span>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- ==========================================================================
         SECTION 3: THE PROBLEM WE'RE SOLVING
         ========================================================================== -->
    <section class="about-problem-section" id="aboutProblems" aria-label="The Problem We are Solving">
        <div class="container-xl position-relative z-2">
            <div class="text-center max-w-2xl mx-auto mb-5">
                <span class="about-section-eyebrow">Market Inefficiencies</span>
                <h2 class="about-section-title">The Problem We're Solving</h2>
                <p class="about-section-desc">
                    Why traditional software discovery and distribution methods fall short for ambitious engineers and founders.
                </p>
            </div>

            <div class="row g-4">
                <!-- Card 1 -->
                <div class="col-md-6 col-lg-3">
                    <div class="about-glass-card about-problem-card">
                        <div class="about-problem-badge">
                            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                                <circle cx="12" cy="12" r="10"></circle>
                                <line x1="12" y1="8" x2="12" y2="12"></line>
                                <line x1="12" y1="16" x2="12.01" y2="16"></line>
                            </svg>
                        </div>
                        <h3 class="about-problem-title">Developers Build, But Struggle to Reach Buyers</h3>
                        <p class="about-problem-desc">
                            Great projects often remain hidden after development, gathering dust in private repositories without an active sales channel.
                        </p>
                    </div>
                </div>

                <!-- Card 2 -->
                <div class="col-md-6 col-lg-3">
                    <div class="about-glass-card about-problem-card">
                        <div class="about-problem-badge">
                            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                                <circle cx="12" cy="12" r="10"></circle>
                                <polyline points="12 6 12 12 16 14"></polyline>
                            </svg>
                        </div>
                        <h3 class="about-problem-title">Buyers Spend Too Much Time Searching</h3>
                        <p class="about-problem-desc">
                            Finding a suitable ready-made solution can take weeks of sifting through outdated scripts or unverified snippets.
                        </p>
                    </div>
                </div>

                <!-- Card 3 -->
                <div class="col-md-6 col-lg-3">
                    <div class="about-glass-card about-problem-card">
                        <div class="about-problem-badge">
                            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                                <polygon points="12 2 2 7 12 12 22 7 12 2"></polygon>
                                <polyline points="2 17 12 22 22 17"></polyline>
                                <polyline points="2 12 12 17 22 12"></polyline>
                            </svg>
                        </div>
                        <h3 class="about-problem-title">Project Discovery Is Fragmented</h3>
                        <p class="about-problem-desc">
                            Source code, live interactive demos, and technology details are scattered across disparate platforms and video blogs.
                        </p>
                    </div>
                </div>

                <!-- Card 4 -->
                <div class="col-md-6 col-lg-3">
                    <div class="about-glass-card about-problem-card">
                        <div class="about-problem-badge">
                            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                                <path d="M12 2v20"></path>
                                <path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path>
                            </svg>
                        </div>
                        <h3 class="about-problem-title">Unused Code Has Untapped Value</h3>
                        <p class="about-problem-desc">
                            Completed production-grade architectures can become profitable products instead of staying dormant in archives.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ==========================================================================
         SECTION 4: OUR SOLUTION (ONE MARKETPLACE. TWO SIDES. ONE ECOSYSTEM)
         ========================================================================== -->
    <section class="about-solution-section" id="aboutSolution" aria-label="Our Solution Ecosystem">
        <div class="container-xl position-relative z-2">
            <div class="text-center max-w-2xl mx-auto mb-4">
                <span class="about-section-eyebrow">The Solution</span>
                <h2 class="about-section-title">One Marketplace. Two Sides. One Ecosystem.</h2>
                <p class="about-section-desc">
                    A unified developer economy connecting software production directly with commercial demand.
                </p>
            </div>

            <!-- 3-Column Solution Ecosystem -->
            <div class="about-ecosystem-diagram">

                <!-- Left: Developers -->
                <div class="about-glass-card about-side-box">
                    <div class="about-side-title dev-title">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                            <polyline points="16 18 22 12 16 6"></polyline>
                            <polyline points="8 6 2 12 8 18"></polyline>
                        </svg>
                        <span>Developers</span>
                    </div>
                    <div class="about-steps-grid">
                        <div class="about-step-pill">
                            <span class="badge bg-indigo-subtle text-indigo rounded-circle">01</span>
                            <span>Build</span>
                        </div>
                        <div class="about-step-pill">
                            <span class="badge bg-indigo-subtle text-indigo rounded-circle">02</span>
                            <span>Upload</span>
                        </div>
                        <div class="about-step-pill">
                            <span class="badge bg-indigo-subtle text-indigo rounded-circle">03</span>
                            <span>Showcase</span>
                        </div>
                        <div class="about-step-pill">
                            <span class="badge bg-indigo-subtle text-indigo rounded-circle">04</span>
                            <span>Sell</span>
                        </div>
                    </div>
                </div>

                <!-- Center: DevMarket Lite Nexus -->
                <div class="about-center-nexus">
                    <div class="about-nexus-circle">
                        <div class="about-nexus-ring"></div>
                        <img src="{{ asset('assets/images/Logo-icon.png') }}" alt="DevMarket Core" width="46" height="46">
                        <span class="about-nexus-label">DevMarket Lite</span>
                    </div>
                </div>

                <!-- Right: Buyers -->
                <div class="about-glass-card about-side-box">
                    <div class="about-side-title buyer-title">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                            <circle cx="11" cy="11" r="8"></circle>
                            <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                        </svg>
                        <span>Buyers</span>
                    </div>
                    <div class="about-steps-grid">
                        <div class="about-step-pill">
                            <span class="badge bg-sky-subtle text-sky rounded-circle" style="background: rgba(2, 132, 199, 0.1); color: #0284c7;">01</span>
                            <span>Discover</span>
                        </div>
                        <div class="about-step-pill">
                            <span class="badge bg-sky-subtle text-sky rounded-circle" style="background: rgba(2, 132, 199, 0.1); color: #0284c7;">02</span>
                            <span>Preview</span>
                        </div>
                        <div class="about-step-pill">
                            <span class="badge bg-sky-subtle text-sky rounded-circle" style="background: rgba(2, 132, 199, 0.1); color: #0284c7;">03</span>
                            <span>Purchase</span>
                        </div>
                        <div class="about-step-pill">
                            <span class="badge bg-sky-subtle text-sky rounded-circle" style="background: rgba(2, 132, 199, 0.1); color: #0284c7;">04</span>
                            <span>Build Faster</span>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- ==========================================================================
         SECTION 5: HOW IT WORKS
         ========================================================================== -->
    <section class="about-timeline-section" id="aboutHowItWorks" aria-label="How DevMarket Lite Works">
        <div class="container-xl position-relative z-2">
            <div class="text-center max-w-2xl mx-auto mb-4">
                <span class="about-section-eyebrow">Step-By-Step Workflow</span>
                <h2 class="about-section-title">How DevMarket Lite Works</h2>
                <p class="about-section-desc">
                    From initial code preparation to production deployment in six streamlined steps.
                </p>
            </div>

            <!-- Responsive 6-Step Horizontal / Vertical Timeline -->
            <div class="about-timeline-track">
                <!-- Step 1 -->
                <div class="about-timeline-step">
                    <div class="about-step-number-bubble">01</div>
                    <h3 class="about-step-title">Create</h3>
                    <p class="about-step-desc">Developers create or prepare their software project and clean up codebase architecture.</p>
                </div>

                <!-- Step 2 -->
                <div class="about-timeline-step">
                    <div class="about-step-number-bubble">02</div>
                    <h3 class="about-step-title">Showcase</h3>
                    <p class="about-step-desc">Add screenshots, technical documentation, technology stack, and live interactive demo link.</p>
                </div>

                <!-- Step 3 -->
                <div class="about-timeline-step">
                    <div class="about-step-number-bubble">03</div>
                    <h3 class="about-step-title">Publish</h3>
                    <p class="about-step-desc">Set transparent pricing, select licensing models, and make the codebase discoverable to thousands.</p>
                </div>

                <!-- Step 4 -->
                <div class="about-timeline-step">
                    <div class="about-step-number-bubble">04</div>
                    <h3 class="about-step-title">Discover</h3>
                    <p class="about-step-desc">Buyers search, filter by tech stacks, compare architecture, and inspect live preview demos.</p>
                </div>

                <!-- Step 5 -->
                <div class="about-timeline-step">
                    <div class="about-step-number-bubble">05</div>
                    <h3 class="about-step-title">Purchase</h3>
                    <p class="about-step-desc">Buyers purchase verified projects securely with instant multi-currency payment checkout.</p>
                </div>

                <!-- Step 6 -->
                <div class="about-timeline-step">
                    <div class="about-step-number-bubble">06</div>
                    <h3 class="about-step-title">Build</h3>
                    <p class="about-step-desc">Buyers get immediate access to complete source code and launch projects months ahead of schedule.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- ==========================================================================
         SECTION 6: UNIFIED MARKETPLACE (FOR CREATORS & FOR BUYERS)
         ========================================================================== -->
    <section class="about-unified-section" id="aboutPlatformRoles" aria-label="Creators and Buyers Ecosystem">
        <div class="container-xl position-relative z-2">
            <!-- Section Header -->
            <div class="text-center max-w-2xl mx-auto mb-5">
                <span class="about-section-eyebrow">Two Roles • One Thriving Economy</span>
                <h2 class="about-section-title">
                    Turn Code Into Revenue. <br class="d-none d-sm-inline">
                    <span class="dm-gradient-text">Find What You Need to Launch.</span>
                </h2>
                <p class="about-section-desc">
                    Whether you're an engineer monetizing your best production-tested software or a founder hunting for ready-to-deploy architecture, DevMarket Lite bridges the gap seamlessly.
                </p>

                <!-- Interactive View Switcher Tabs -->
                <div class="about-hub-nav-wrap mt-4" role="tablist" aria-label="Marketplace Role Selector">
                    <button type="button" class="about-hub-tab active" data-role-filter="all" role="tab" aria-selected="true">
                        <span>Show Both</span>
                    </button>
                    <button type="button" class="about-hub-tab" data-role-filter="creator" role="tab" aria-selected="false">
                        <span class="hub-tab-icon">💻</span>
                        <span>For Creators</span>
                    </button>
                    <button type="button" class="about-hub-tab" data-role-filter="buyer" role="tab" aria-selected="false">
                        <span class="hub-tab-icon">⚡</span>
                        <span>For Buyers</span>
                    </button>
                </div>
            </div>

            <!-- Dual Marketplace Showcase Columns -->
            <div class="row g-4 align-items-stretch" id="aboutHubCardsRow">

                <!-- CARD 1: FOR CREATORS & DEVELOPERS -->
                <div class="col-lg-6 about-hub-col" data-role-card="creator">
                    <div class="about-glass-card about-hub-card hub-creator-card h-100 d-flex flex-column">
                        <!-- Top Ambient Aura -->
                        <div class="hub-card-aura aura-indigo" aria-hidden="true"></div>

                        <!-- Card Header & Badge -->
                        <div class="hub-card-header mb-4">
                            <div class="d-flex align-items-center justify-content-between mb-3">
                                <span class="hub-role-badge badge-creator">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                        <polyline points="16 18 22 12 16 6"></polyline>
                                        <polyline points="8 6 2 12 8 18"></polyline>
                                    </svg>
                                    For Developers &amp; Creators
                                </span>
                                <span class="hub-perk-tag">Keep 90% Revenue</span>
                            </div>
                            <h3 class="hub-card-title">Turn Your Code Into a Product</h3>
                            <p class="hub-card-subtitle">
                                Don't let your finished software gather dust in private repos. Publish your code, reach thousands of global buyers, and generate recurring passive income.
                            </p>
                        </div>

                        <!-- Core Creator Highlights -->
                        <ul class="about-checklist hub-checklist mb-4">
                            <li>
                                <span class="about-check-icon">✓</span>
                                <span><strong>Showcase completed projects:</strong> Upload full source code with framework and architecture tags.</span>
                            </li>
                            <li>
                                <span class="about-check-icon">✓</span>
                                <span><strong>Embedded live previews:</strong> Hook interactive sandbox demos so buyers experience your app live.</span>
                            </li>
                            <li>
                                <span class="about-check-icon">✓</span>
                                <span><strong>Transparent pricing &amp; licensing:</strong> You control the price with zero lock-in and keep 90% of every sale.</span>
                            </li>
                            <li>
                                <span class="about-check-icon">✓</span>
                                <span><strong>Creator telemetry:</strong> Monitor impressions, demo engagement, downloads, and real-time Stripe payouts.</span>
                            </li>
                        </ul>

                        <!-- Live Visual Preview Replica (Featured Card) -->
                        <div class="hub-visual-box mb-4 mt-auto">
                            <div class="hub-visual-label">
                                <span>Live Project Listing Preview</span>
                                <span class="hub-label-dot"></span>
                            </div>
                            <div class="about-sample-card-wrap">
                                <article class="dm-project-card m-0">
                                    <div class="dm-card-notch-wrap">
                                        <div class="dm-card-notch">
                                            <span class="dm-notch-app-icon dm-icon-ai-saas">
                                                <svg width="13" height="13" viewBox="0 0 24 24" fill="currentColor">
                                                    <polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"></polygon>
                                                </svg>
                                            </span>
                                            <span class="dm-notch-title">SaaS Engine</span>
                                            <span class="dm-notch-badge dm-notch-badge-verified">✓ Verified</span>
                                        </div>
                                    </div>

                                    <div class="dm-card-body">
                                        <div class="dm-project-thumbnail-wrap">
                                            <div class="dm-project-thumbnail">
                                                <img src="{{ asset('assets/images/projects/ai-saas.jpg') }}" alt="Laravel SaaS Preview" class="dm-project-thumb-img">
                                                <div class="dm-thumb-overlay">
                                                    <span class="dm-thumb-tag">
                                                        <span class="dm-thumb-pulse" aria-hidden="true"></span>Live Preview
                                                    </span>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="dm-tech-stack-row">
                                            <span class="dm-tech-tag dm-tech-laravel"><span class="dm-tech-tag-dot"></span>Laravel</span>
                                            <span class="dm-tech-tag dm-tech-php"><span class="dm-tech-tag-dot"></span>PHP</span>
                                            <span class="dm-tech-tag dm-tech-mysql"><span class="dm-tech-tag-dot"></span>MySQL</span>
                                            <span class="dm-tech-tag dm-tech-bootstrap"><span class="dm-tech-tag-dot"></span>Bootstrap</span>
                                        </div>

                                        <h4 class="dm-project-title mt-2">Laravel SaaS Multi-Tenant Dashboard</h4>

                                        <div class="dm-rating-row mt-2">
                                            <span class="dm-stars" style="color: #f59e0b;">★★★★★</span>
                                            <span class="dm-rating-num fw-bold">4.9</span>
                                            <span class="dm-reviews-count text-muted fs-12">(128 reviews)</span>
                                        </div>

                                        <div class="dm-price-row mt-3">
                                            <div class="dm-price-wrap">
                                                <span class="dm-price-current">$49.00</span>
                                                <span class="dm-price-old">$89.00</span>
                                            </div>
                                            <span class="btn-demo-badge">Live Demo</span>
                                        </div>
                                    </div>
                                </article>
                            </div>
                        </div>

                        <!-- Card CTA Footer -->
                        <div class="hub-card-footer pt-3 mt-2 border-top">
                            <a href="{{ route('user.register') }}" class="dm-btn dm-btn-primary w-100 justify-content-center">
                                <span class="dm-btn-text">Join as a Developer &amp; Start Selling</span>
                                <span class="dm-btn-icon">→</span>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- CARD 2: FOR BUYERS & FOUNDERS -->
                <div class="col-lg-6 about-hub-col" data-role-card="buyer">
                    <div class="about-glass-card about-hub-card hub-buyer-card h-100 d-flex flex-column">
                        <!-- Top Ambient Aura -->
                        <div class="hub-card-aura aura-sky" aria-hidden="true"></div>

                        <!-- Card Header & Badge -->
                        <div class="hub-card-header mb-4">
                            <div class="d-flex align-items-center justify-content-between mb-3">
                                <span class="hub-role-badge badge-buyer">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                        <circle cx="11" cy="11" r="8"></circle>
                                        <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                                    </svg>
                                    For Buyers &amp; Startups
                                </span>
                                <span class="hub-perk-tag tag-sky">100% Full Source Code</span>
                            </div>
                            <h3 class="hub-card-title">Find the Software You Need</h3>
                            <p class="hub-card-subtitle">
                                Skip 6+ months of boilerplate development. Explore production-ready, verified codebases and launch your startup or commercial app in days.
                            </p>
                        </div>

                        <!-- Core Buyer Highlights -->
                        <ul class="about-checklist hub-checklist mb-4">
                            <li>
                                <span class="about-check-icon icon-sky">✓</span>
                                <span><strong>Instant multi-stack discovery:</strong> Filter by exact frameworks, databases, and architectural categories.</span>
                            </li>
                            <li>
                                <span class="about-check-icon icon-sky">✓</span>
                                <span><strong>Interactive live previews:</strong> Test frontend workflows and admin panels before making any purchasing decision.</span>
                            </li>
                            <li>
                                <span class="about-check-icon icon-sky">✓</span>
                                <span><strong>Lifetime source code ownership:</strong> Instant code download with commercial rights, clean PSR-12 structure.</span>
                            </li>
                            <li>
                                <span class="about-check-icon icon-sky">✓</span>
                                <span><strong>Verified clean code standard:</strong> Automated quality gates ensure zero security vulnerabilities or obfuscated scripts.</span>
                            </li>
                        </ul>

                        <!-- Live Visual Preview Mockup (Interactive Search Bar & Results) -->
                        <div class="hub-visual-box mb-4 mt-auto">
                            <div class="hub-visual-label">
                                <span>Interactive Filter &amp; Search Engine</span>
                                <span class="hub-label-dot dot-sky"></span>
                            </div>
                            <div class="about-glass-card about-mockup-search-box p-3 m-0 shadow-sm">
                                <!-- Search Input Simulation -->
                                <div class="about-mock-search-bar mb-2">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                                        <circle cx="11" cy="11" r="8"></circle>
                                        <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                                    </svg>
                                    <span>Laravel E-commerce</span>
                                </div>

                                <!-- Filter Pills -->
                                <div class="about-mock-filter-pills mb-3">
                                    <span class="about-mock-pill">✓ Laravel 11</span>
                                    <span class="about-mock-pill">✓ PHP 8.3</span>
                                    <span class="about-mock-pill">✓ MySQL</span>
                                    <span class="about-mock-pill" style="background: rgba(2, 132, 199, 0.1); color: #0284c7; border-color: rgba(2, 132, 199, 0.25);">✓ Stripe Ready</span>
                                </div>

                                <!-- Search Result Mini List -->
                                <div class="about-mock-results">
                                    <div class="about-mock-result-item">
                                        <div class="d-flex align-items-center gap-2">
                                            <span class="badge bg-indigo-subtle text-indigo rounded-circle">🛒</span>
                                            <div>
                                                <div class="about-mock-result-name">NovaShop Modern E-Commerce</div>
                                                <div class="text-muted fs-11">Laravel 11 • Vue 3 • Tailwind</div>
                                            </div>
                                        </div>
                                        <span class="about-mock-result-tag">$59</span>
                                    </div>

                                    <div class="about-mock-result-item">
                                        <div class="d-flex align-items-center gap-2">
                                            <span class="badge bg-sky-subtle text-sky rounded-circle">⚡</span>
                                            <div>
                                                <div class="about-mock-result-name">QuickCart Multi-Vendor Engine</div>
                                                <div class="text-muted fs-11">PHP • MySQL • Bootstrap 5</div>
                                            </div>
                                        </div>
                                        <span class="about-mock-result-tag">$49</span>
                                    </div>

                                    <div class="about-mock-result-item mb-0">
                                        <div class="d-flex align-items-center gap-2">
                                            <span class="badge bg-purple-subtle text-purple rounded-circle">📦</span>
                                            <div>
                                                <div class="about-mock-result-name">Inventory &amp; POS SaaS</div>
                                                <div class="text-muted fs-11">Laravel • Livewire • MySQL</div>
                                            </div>
                                        </div>
                                        <span class="about-mock-result-tag">$79</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Card CTA Footer -->
                        <div class="hub-card-footer pt-3 mt-2 border-top">
                            <a href="{{ route('home.index') }}#projects" class="dm-btn dm-btn-ghost w-100 justify-content-center">
                                <span class="dm-btn-text">Explore Verified Marketplace Projects</span>
                                <span class="dm-btn-icon">→</span>
                            </a>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- ==========================================================================
         SECTION 8: FUTURE VISION (WHERE WE'RE GOING)
         ========================================================================== -->
    <section class="about-vision-section" id="aboutVision" aria-label="Future Vision">
        <div class="container-xl position-relative z-2">
            <div class="text-center max-w-2xl mx-auto mb-5">
                <span class="about-section-eyebrow">Roadmap &amp; Evolution</span>
                <h2 class="about-section-title">Where We're Going</h2>
                <p class="about-section-desc">
                    DevMarket Lite is designed to evolve into a complete ecosystem for discovering, showcasing and distributing software.
                </p>
            </div>

            <div class="row g-4">
                <!-- Vision 1 -->
                <div class="col-md-6 col-lg-3">
                    <div class="about-glass-card about-vision-card">
                        <span class="about-vision-badge">Coming Later</span>
                        <h3 class="about-vision-title">AI Project Analysis</h3>
                        <p class="about-vision-desc">Automated code health checks, test coverage scoring, and framework security inspections.</p>
                    </div>
                </div>

                <!-- Vision 2 -->
                <div class="col-md-6 col-lg-3">
                    <div class="about-glass-card about-vision-card">
                        <span class="about-vision-badge">Coming Later</span>
                        <h3 class="about-vision-title">Smart Recommendations</h3>
                        <p class="about-vision-desc">Personalized discovery engine matching codebase recommendations to your tech stack.</p>
                    </div>
                </div>

                <!-- Vision 3 -->
                <div class="col-md-6 col-lg-3">
                    <div class="about-glass-card about-vision-card">
                        <span class="about-vision-badge">Coming Later</span>
                        <h3 class="about-vision-title">Secure Escrow Payments</h3>
                        <p class="about-vision-desc">Protected multi-stage payouts ensuring buyer satisfaction and developer safety.</p>
                    </div>
                </div>

                <!-- Vision 4 -->
                <div class="col-md-6 col-lg-3">
                    <div class="about-glass-card about-vision-card">
                        <span class="about-vision-badge">Coming Later</span>
                        <h3 class="about-vision-title">Developer Analytics</h3>
                        <p class="about-vision-desc">Comprehensive telemetry on demo interactions, visitor conversion, and customer geographic reach.</p>
                    </div>
                </div>

                <!-- Vision 5 -->
                <div class="col-md-6 col-lg-3">
                    <div class="about-glass-card about-vision-card">
                        <span class="about-vision-badge">Coming Later</span>
                        <h3 class="about-vision-title">Compatibility Checker</h3>
                        <p class="about-vision-desc">Instant verification of PHP, Node.js, and database version compatibility before purchase.</p>
                    </div>
                </div>

                <!-- Vision 6 -->
                <div class="col-md-6 col-lg-3">
                    <div class="about-glass-card about-vision-card">
                        <span class="about-vision-badge">Coming Later</span>
                        <h3 class="about-vision-title">Cloud-based Live Demos</h3>
                        <p class="about-vision-desc">One-click isolated sandbox environments to test-drive apps without leaving the browser.</p>
                    </div>
                </div>

                <!-- Vision 7 -->
                <div class="col-md-6 col-lg-3">
                    <div class="about-glass-card about-vision-card">
                        <span class="about-vision-badge">Coming Later</span>
                        <h3 class="about-vision-title">Direct Messaging</h3>
                        <p class="about-vision-desc">Built-in real-time developer communication for pre-sale inquiries and technical onboarding.</p>
                    </div>
                </div>

                <!-- Vision 8 -->
                <div class="col-md-6 col-lg-3">
                    <div class="about-glass-card about-vision-card">
                        <span class="about-vision-badge">Coming Later</span>
                        <h3 class="about-vision-title">Automated Licensing</h3>
                        <p class="about-vision-desc">Cryptographically signed digital license keys with transfer and commercial rights tracking.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ==========================================================================
         SECTION 11: FINAL CALL TO ACTION
         ========================================================================== -->
    <section class="about-cta-section" id="aboutCta" aria-label="Call to Action">
        <div class="container-xl position-relative z-2">
            <div class="about-cta-card">
                <div class="about-cta-glow"></div>

                <div class="row align-items-center gy-4 position-relative z-2">
                    <div class="col-lg-7">
                        <span class="about-section-eyebrow">Start Today</span>
                        <h2 class="about-section-title" style="font-size: clamp(2rem, 3.8vw, 2.75rem);">
                            Have a Project Worth Sharing?
                        </h2>
                        <p class="text-secondary leading-relaxed mb-4 fs-16" style="max-width: 520px;">
                            Turn your code into a product and connect it with people looking for their next solution.
                        </p>
                        <div class="d-flex flex-wrap gap-3">
                            <a href="{{ route('user.register') }}" class="dm-btn dm-btn-primary">
                                <span class="dm-btn-text">Start Selling</span>
                                <span class="dm-btn-icon">→</span>
                            </a>
                            <a href="{{ route('home.index') }}#projects" class="dm-btn dm-btn-ghost">
                                <span class="dm-btn-text">Explore Projects</span>
                            </a>
                        </div>
                    </div>

                    <!-- Code Snippet Window -->
                    <div class="col-lg-5">
                        <div class="about-code-window">
                            <div class="about-window-dots">
                                <span class="about-dot red"></span>
                                <span class="about-dot yellow"></span>
                                <span class="about-dot green"></span>
                            </div>
                            <pre class="m-0"><code><span class="about-code-keyword">const</span> <span class="about-code-var">project</span> = {
    <span class="about-code-var">name</span>: <span class="about-code-string">"DevMarket Lite"</span>,
    <span class="about-code-var">build</span>: <span class="about-code-string">"great"</span>,
    <span class="about-code-var">showcase</span>: <span class="about-code-bool">true</span>,
    <span class="about-code-var">sell</span>: <span class="about-code-bool">true</span>,
    <span class="about-code-var">scale</span>: <span class="about-code-keyword">async</span> () =&gt; {
        <span class="about-code-keyword">await</span> launch();
    }
};</code></pre>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

</div>
@endsection