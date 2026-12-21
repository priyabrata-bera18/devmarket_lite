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
    <!-- ==========================================================================
         SECTION 6: UNIFIED MARKETPLACE (FOR CREATORS & FOR BUYERS)
         ========================================================================== -->
    <section class="py-5" id="aboutPlatformRoles" aria-label="Creators and Buyers Ecosystem">
        <div class="container-xl position-relative z-2">
            <div class="text-center mx-auto mb-5" style="max-width: 720px;">
                <span class="about-section-eyebrow">Two Roles &bull; One Thriving Ecosystem</span>
                <h2 class="about-section-title mb-3">
                    Turn Code Into Revenue. <br class="d-none d-sm-inline">
                    <span class="dm-gradient-text">Find What You Need to Launch.</span>
                </h2>
                <p class="about-section-desc mb-0">
                    Whether you're a developer monetizing production-ready software or a buyer searching for clean source code, DevMarket Lite connects both sides in one place.
                </p>
            </div>

            <div class="row g-4 align-items-stretch">
                <!-- For Developers & Creators -->
                <div class="col-lg-6">
                    <div class="h-100 bg-white border rounded-4 p-4 p-md-5 shadow-sm d-flex flex-column" style="border-top: 4px solid #6366f1 !important;">
                        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
                            <span class="badge bg-primary-subtle text-primary rounded-pill px-3 py-2 fw-semibold">&lt;/&gt; For Developers &amp; Creators</span>
                            <span class="badge bg-success-subtle text-success rounded-pill px-3 py-2 fw-semibold">Keep {{ number_format(100 - (float) config('services.marketplace.commission_rate', 15.00), 0) }}% Net Earnings</span>
                        </div>
                        <h3 class="h4 fw-bold text-dark mb-2">Turn Your Code Into a Product</h3>
                        <p class="text-muted mb-4">Publish finished software projects, reach buyers directly, and track sales from your Developer Dashboard.</p>

                        <ul class="list-unstyled d-flex flex-column gap-3 mb-4 flex-grow-1">
                            <li class="d-flex gap-3">
                                <span class="text-primary fw-bold">&check;</span>
                                <span><strong>Private Cloud Uploads:</strong> Upload source-code ZIPs directly to private Backblaze B2 storage with automated manifest technology detection.</span>
                            </li>
                            <li class="d-flex gap-3">
                                <span class="text-primary fw-bold">&check;</span>
                                <span><strong>Rich Listings &amp; Demos:</strong> Showcase gallery screenshots, documentation, verified tech stacks, and live demo URLs.</span>
                            </li>
                            <li class="d-flex gap-3">
                                <span class="text-primary fw-bold">&check;</span>
                                <span><strong>Transparent Earnings Ledger:</strong> Every verified sale records gross revenue, platform commission, and net earnings automatically.</span>
                            </li>
                            <li class="d-flex gap-3">
                                <span class="text-primary fw-bold">&check;</span>
                                <span><strong>Admin-Reviewed Withdrawals:</strong> Save encrypted payout account references and submit manual withdrawal requests securely.</span>
                            </li>
                        </ul>

                        <a href="{{ route('user.register') }}" class="btn btn-primary rounded-pill py-2 px-4 fw-semibold w-100 mt-auto">
                            Join as a Developer &amp; Start Selling &rarr;
                        </a>
                    </div>
                </div>

                <!-- For Buyers & Startups -->
                <div class="col-lg-6">
                    <div class="h-100 bg-white border rounded-4 p-4 p-md-5 shadow-sm d-flex flex-column" style="border-top: 4px solid #0ea5e9 !important;">
                        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
                            <span class="badge bg-info-subtle text-info-emphasis rounded-pill px-3 py-2 fw-semibold">For Buyers &amp; Startups</span>
                            <span class="badge bg-primary-subtle text-primary rounded-pill px-3 py-2 fw-semibold">Verified Listings</span>
                        </div>
                        <h3 class="h4 fw-bold text-dark mb-2">Find the Software You Need</h3>
                        <p class="text-muted mb-4">Explore admin-reviewed projects organized by domain category and confirmed technology stack.</p>

                        <ul class="list-unstyled d-flex flex-column gap-3 mb-4 flex-grow-1">
                            <li class="d-flex gap-3">
                                <span class="text-info fw-bold">&check;</span>
                                <span><strong>Smart Discovery:</strong> Filter approved projects by main category, subcategory, and confirmed programming technologies.</span>
                            </li>
                            <li class="d-flex gap-3">
                                <span class="text-info fw-bold">&check;</span>
                                <span><strong>Pre-Purchase Previews:</strong> Inspect screenshots, documentation, technology stacks, and live demos before buying.</span>
                            </li>
                            <li class="d-flex gap-3">
                                <span class="text-info fw-bold">&check;</span>
                                <span><strong>Secure Razorpay Checkout:</strong> Orders are verified server-side via payment signatures and webhooks before unlocking downloads.</span>
                            </li>
                            <li class="d-flex gap-3">
                                <span class="text-info fw-bold">&check;</span>
                                <span><strong>Wishlist &amp; Direct Messaging:</strong> Save favorite projects to your wishlist and message developers directly inside the platform.</span>
                            </li>
                        </ul>

                        <a href="{{ route('projects.index') }}" class="btn btn-outline-primary rounded-pill py-2 px-4 fw-semibold w-100 mt-auto">
                            Explore Marketplace Projects &rarr;
                        </a>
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
                <h2 class="about-section-title">Our Vision &amp; Core Capabilities</h2>
                <p class="about-section-desc">
                    DevMarket Lite is designed to evolve into a complete ecosystem for discovering, showcasing and distributing software.
                </p>
            </div>

            <div class="row g-4">
                <!-- Capability 1 (Live) -->
                <div class="col-md-6 col-lg-3">
                    <div class="about-glass-card about-vision-card">
                        <span class="about-vision-badge bg-success-subtle text-success">Live Now</span>
                        <h3 class="about-vision-title">Automated Tech Detection</h3>
                        <p class="about-vision-desc">Rule-based manifest scanning and optional AI-assisted classification detect languages and frameworks from uploaded ZIPs.</p>
                    </div>
                </div>

                <!-- Capability 2 (Live) -->
                <div class="col-md-6 col-lg-3">
                    <div class="about-glass-card about-vision-card">
                        <span class="about-vision-badge bg-success-subtle text-success">Live Now</span>
                        <h3 class="about-vision-title">Devora AI Assistant</h3>
                        <p class="about-vision-desc">Context-aware marketplace assistant for project discovery, side-by-side comparison, orders, earnings, and notifications.</p>
                    </div>
                </div>

                <!-- Capability 3 (Live) -->
                <div class="col-md-6 col-lg-3">
                    <div class="about-glass-card about-vision-card">
                        <span class="about-vision-badge bg-success-subtle text-success">Live Now</span>
                        <h3 class="about-vision-title">Direct Messaging</h3>
                        <p class="about-vision-desc">Built-in buyer-to-developer messaging for pre-sale questions, project details, and post-purchase communication.</p>
                    </div>
                </div>

                <!-- Capability 4 (Live) -->
                <div class="col-md-6 col-lg-3">
                    <div class="about-glass-card about-vision-card">
                        <span class="about-vision-badge bg-success-subtle text-success">Live Now</span>
                        <h3 class="about-vision-title">Earnings &amp; Sales Ledger</h3>
                        <p class="about-vision-desc">Tracks gross sales, configurable platform commission, net developer earnings, and admin-reviewed withdrawal requests.</p>
                    </div>
                </div>

                <!-- Vision 5 (Future) -->
                <div class="col-md-6 col-lg-3">
                    <div class="about-glass-card about-vision-card">
                        <span class="about-vision-badge">Coming Later</span>
                        <h3 class="about-vision-title">Automated Live Payouts</h3>
                        <p class="about-vision-desc">Automated live bank and UPI settlement via RazorpayX (currently sandbox mode only with manual admin approval).</p>
                    </div>
                </div>

                <!-- Vision 6 (Future) -->
                <div class="col-md-6 col-lg-3">
                    <div class="about-glass-card about-vision-card">
                        <span class="about-vision-badge">Coming Later</span>
                        <h3 class="about-vision-title">Cloud-based Live Demos</h3>
                        <p class="about-vision-desc">One-click isolated sandbox environments to test-drive apps without leaving the browser.</p>
                    </div>
                </div>

                <!-- Vision 7 (Future) -->
                <div class="col-md-6 col-lg-3">
                    <div class="about-glass-card about-vision-card">
                        <span class="about-vision-badge">Coming Later</span>
                        <h3 class="about-vision-title">Compatibility Checker</h3>
                        <p class="about-vision-desc">Instant verification of PHP, Node.js, and database version compatibility before purchase.</p>
                    </div>
                </div>

                <!-- Vision 8 (Future) -->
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

    <!-- ================================================================
         SECTION 10: FREQUENTLY ASKED QUESTIONS (FAQ)
    ================================================================ -->
    <section id="aboutFaq" class="py-5" aria-labelledby="aboutFaqHeading">
        <div class="container" style="max-width: 900px;">
            <div class="text-center mb-4 mb-md-5">
                <span class="badge bg-primary-subtle text-primary rounded-pill px-3 py-2 mb-2">FAQ</span>
                <h2 id="aboutFaqHeading" class="about-section-title mb-2">Frequently Asked Questions</h2>
                <p class="text-muted mb-0">Everything You Need to Know About DevMarket Lite</p>
            </div>

            <div class="accordion d-flex flex-column gap-3" id="devMarketAboutFaq">
                @php
                    $aboutFaqs = [
                        [
                            'q' => 'What is DevMarket Lite?',
                            'a' => 'DevMarket Lite is a multi-vendor digital software marketplace where developers showcase and sell source-code projects, and buyers discover, purchase, and securely download approved software packages.',
                        ],
                        [
                            'q' => 'Who can use DevMarket Lite?',
                            'a' => 'Anyone can browse approved projects, categories, and technologies as a guest. Registered users can choose a Buyer account (to save wishlists, purchase, review, and download) or a Developer account (to upload projects, track sales, and manage earnings).',
                        ],
                        [
                            'q' => 'How can I sell my project?',
                            'a' => 'Create a Developer account, open your Developer Dashboard, and click Add Project. Upload your source-code ZIP archive directly to private storage, add thumbnails, gallery images, documentation, select your category and technologies, set your price, and submit for review.',
                        ],
                        [
                            'q' => 'Are projects reviewed before publishing?',
                            'a' => 'Yes. Submitted projects remain pending until reviewed and approved by an administrator. Approved projects are also scanned using rule-based manifest technology detection before becoming publicly visible.',
                        ],
                        [
                            'q' => 'How can buyers download purchased projects?',
                            'a' => 'After a verified paid order, buyers can download the private source-code ZIP package directly from their Buyer Dashboard or Orders page. Private storage paths are never exposed publicly, and downloads are tracked per order.',
                        ],
                        [
                            'q' => 'What payment method is supported?',
                            'a' => 'Online checkout payments are processed through Razorpay (operating in test mode in local development). Orders are marked paid only after server-side payment signature or webhook verification.',
                        ],
                        [
                            'q' => 'How do developer earnings work?',
                            'a' => 'For completed third-party sales, DevMarket Lite records gross sales, deducts the configurable marketplace commission (currently ' . number_format((float) config('services.marketplace.commission_rate', 15.00), 2) . '%), and credits net developer earnings to your earnings ledger. Self-purchases do not generate earnings.',
                        ],
                        [
                            'q' => 'How can developers withdraw earnings?',
                            'a' => 'Developers can save encrypted payout account references and submit withdrawal requests from their Developer Dashboard. Every request requires manual admin approval; approval alone does not mark a payout completed, and live RazorpayX bank/UPI payouts are not currently active in this local environment.',
                        ],
                        [
                            'q' => 'Can I preview a project before purchasing?',
                            'a' => 'Yes. Each project listing displays descriptions, thumbnails, gallery images, confirmed technology stacks, and a live demo link whenever the developer has provided one.',
                        ],
                        [
                            'q' => 'How can I contact a developer?',
                            'a' => 'Signed-in buyers can message developers directly using the built-in Messaging feature accessible from project detail pages and the navigation bar.',
                        ],
                    ];
                @endphp

                @foreach($aboutFaqs as $index => $faq)
                    @php $faqId = 'aboutFaqItem' . $index; @endphp
                    <div class="accordion-item border rounded-4 overflow-hidden shadow-sm bg-white">
                        <h3 class="accordion-header">
                            <button
                                class="accordion-button {{ $index === 0 ? '' : 'collapsed' }} fw-semibold py-3 px-4"
                                type="button"
                                data-bs-toggle="collapse"
                                data-bs-target="#{{ $faqId }}"
                                aria-expanded="{{ $index === 0 ? 'true' : 'false' }}"
                                aria-controls="{{ $faqId }}">
                                {{ $faq['q'] }}
                            </button>
                        </h3>
                        <div
                            id="{{ $faqId }}"
                            class="accordion-collapse collapse {{ $index === 0 ? 'show' : '' }}"
                            data-bs-parent="#devMarketAboutFaq">
                            <div class="accordion-body text-muted pt-0 px-4 pb-4" style="line-height: 1.7;">
                                {{ $faq['a'] }}
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

</div>
@endsection
