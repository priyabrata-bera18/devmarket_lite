@extends('layouts.app')

@section('title', 'DevMarket Lite — The Marketplace for Developers & Software Projects')
@section('body_class', 'dm-page-home')

@section('content')
<!-- ==========================================================================
     DevMarket Lite - Premium Developer Marketplace Hero Section
     ========================================================================== -->
<section class="dm-hero" id="hero" aria-label="DevMarket Lite Hero Section">

    <!-- Ambient Animated Background Layers -->
    <div class="dm-hero-bg" aria-hidden="true">
        <!-- Subtle Dynamic Cursor Radial Spotlight Glow -->
        <div class="dm-hero-spotlight" id="dmHeroSpotlight"></div>

        <!-- Radial Gradient Glow Orbs -->
        <div class="dm-orb dm-orb-primary" id="dmOrbPrimary"></div>
        <div class="dm-orb dm-orb-secondary" id="dmOrbSecondary"></div>
        <div class="dm-orb dm-orb-accent" id="dmOrbAccent"></div>

        <!-- Subtle Cybernetic Grid Mesh Overlay -->
        <div class="dm-grid-mesh"></div>

        <!-- Developer / Code Decorative Floating Glyphs -->
        <div class="dm-code-glyphs-layer">
            <span class="dm-glyph glyph-1" data-depth="0.08">{ }</span>
            <span class="dm-glyph glyph-2" data-depth="0.12">&lt;/&gt;</span>
            <span class="dm-glyph glyph-3" data-depth="0.06">//</span>
            <span class="dm-glyph glyph-4" data-depth="0.10">$</span>
            <span class="dm-glyph glyph-5" data-depth="0.07">#</span>
        </div>
    </div>

    <!-- Main Content Container -->
    <div class="container-xl position-relative z-2 pt-3 pb-2 pt-lg-4 pb-lg-1">
        <div class="row align-items-center gy-4 min-vh-hero">

            <!-- ============================================================
                 LEFT COLUMN: Content, Typography, CTAs, and Trust Row
                 ============================================================ -->
            <div class="col-lg-6 dm-hero-content">

                <!-- Eyebrow Badge (Matching Reference Image Pill Structure) -->
                <div class="dm-hero-eyebrow-wrap">
                    <div class="dm-hero-eyebrow dm-hero-eyebrow-v2">
                        <span class="dm-eyebrow-badge-pill">Top 1%</span>
                        <span class="dm-eyebrow-badge-label">The Marketplace for Developers</span>
                        <span class="dm-eyebrow-badge-tag">v2.0</span>
                    </div>
                </div>

                <!-- Main Impressive Headline (Matching Reference Image 1 Layout & Stickers) -->
                <h1 class="dm-hero-title dm-hero-title-v2">
                    <span class="dm-title-row dm-title-row-1">
                        <span class="dm-title-line"><span class="dm-title-word dm-word-neutral">Build &amp;</span></span>
                        <span class="dm-title-line dm-title-line-sell">
                            <span class="dm-title-word dm-word-gradient-sell dm-text-reveal-target" data-reveal-text="Sell Projects">
                                <span class="dm-reveal-base">Sell Projects</span>
                                <span class="dm-reveal-overlay" aria-hidden="true">Sell Projects</span>
                            </span>
                            <span class="dm-title-word dm-title-sticker-box" aria-label="Fast &amp; Powerful" title="High Velocity Development">
                                <svg class="dm-sticker-bolt" width="22" height="22" viewBox="0 0 24 24" fill="currentColor">
                                    <polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"></polygon>
                                </svg>
                            </span>
                        </span>
                    </span>
                    <span class="dm-title-row">
                        <span class="dm-title-line"><span class="dm-title-word dm-word-neutral">and</span></span>
                        <span class="dm-title-line">
                            <span class="dm-title-word dm-word-gradient-discover dm-text-reveal-target" data-reveal-text="Discover">
                                <span class="dm-reveal-base">Discover</span>
                                <span class="dm-reveal-overlay" aria-hidden="true">Discover</span>
                            </span>
                        </span>
                        <span class="dm-title-line"><span class="dm-title-word dm-word-neutral">your</span></span>
                        <span class="dm-title-line"><span class="dm-title-word dm-title-sticker-pill"><span class="dm-hero-rotating-text"><span id="heroRotatingText" class="dm-rotating-phrase">Next Codebase</span></span></span></span>
                        <span class="dm-title-line"><span class="dm-title-word dm-word-neutral">in One Place</span></span>
                    </span>
                </h1>

                <!-- Supporting Description (Matching Reference Image 2-Line Cadence) -->
                <p class="dm-hero-description dm-hero-description-v2">
                    <span class="dm-desc-line-1">Discover verified, ready-to-use software projects or turn your code into revenue.</span>
                    <span class="dm-desc-line-2">Everything you need: source code, live demos, and instant commercial licenses.</span>
                </p>

                <!-- Action Buttons Group -->
                <div class="dm-hero-actions">
                    <!-- Primary CTA -->
                    <a href="{{ route('projects.index') }}" class="dm-btn dm-btn-primary" id="dmPrimaryCta" aria-label="Explore Projects on DevMarket Lite">
                        <span class="dm-btn-text">Explore Projects</span>
                        <span class="dm-btn-icon" aria-hidden="true">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                <line x1="5" y1="12" x2="19" y2="12"></line>
                                <polyline points="12 5 19 12 12 19"></polyline>
                            </svg>
                        </span>
                        <span class="dm-btn-glow" aria-hidden="true"></span>
                    </a>

                    <!-- Secondary CTA -->
                    @if(auth('test')->check() && auth('test')->user()->role === 'developer')
                        <a href="{{ route('projects.create') }}" class="dm-btn dm-btn-secondary" id="dmSecondaryCta" aria-label="Start Selling on DevMarket Lite">
                    @else
                        <a href="javascript:void(0)" onclick="if(window.showToast){ window.showToast('You need to be a developer to start selling.', 'warning'); } else if(window.DevMarketToast){ window.DevMarketToast('You need to be a developer to start selling.', 'warning'); } else { alert('You need to be a developer to start selling.'); }" class="dm-btn dm-btn-secondary" id="dmSecondaryCta" aria-label="Start Selling on DevMarket Lite">
                    @endif
                        <span class="dm-btn-icon-left" aria-hidden="true">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                <rect x="2" y="3" width="20" height="14" rx="2" ry="2"></rect>
                                <line x1="8" y1="21" x2="16" y2="21"></line>
                                <line x1="12" y1="17" x2="12" y2="21"></line>
                            </svg>
                        </span>
                        <span class="dm-btn-text">Start Selling</span>
                    </a>
                </div>

                <!-- Compact Trust / Stats Row (Dynamic Live Counts + Animated Counter) -->
                @php
                    $dmHeroProjectsCount = \App\Models\Project::where('status', 'approved')->count();
                    $dmHeroDevelopersCount = \App\Models\Registration::where('role', 'developer')->count();
                @endphp
                <div class="dm-hero-trust">
                    <div class="dm-trust-item">
                        <div class="dm-trust-val"><span class="dm-counter" data-target="{{ $dmHeroProjectsCount }}">0</span><span>+</span></div>
                        <div class="dm-trust-lbl">Projects</div>
                    </div>
                    <div class="dm-trust-divider" aria-hidden="true"></div>
                    <div class="dm-trust-item">
                        <div class="dm-trust-val"><span class="dm-counter" data-target="{{ $dmHeroDevelopersCount }}">0</span><span>+</span></div>
                        <div class="dm-trust-lbl">Developers</div>
                    </div>
                    <div class="dm-trust-divider" aria-hidden="true"></div>
                    <div class="dm-trust-item">
                        <div class="dm-trust-val"><span class="dm-counter" data-target="100">0</span><span>%</span></div>
                        <div class="dm-trust-lbl">Secure Downloads</div>
                    </div>
                </div>
                <script>
                (function () {
                    const counters = document.querySelectorAll('.dm-counter');
                    if (!counters.length) return;
                    const reduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
                    const animate = (el) => {
                        const target = parseInt(el.dataset.target || '0', 10);
                        if (reduced || target <= 0) {
                            el.textContent = target.toLocaleString();
                            return;
                        }
                        const duration = 1200;
                        const start = performance.now();
                        const step = (now) => {
                            const progress = Math.min(1, (now - start) / duration);
                            const eased = 1 - Math.pow(1 - progress, 3);
                            el.textContent = Math.round(eased * target).toLocaleString();
                            if (progress < 1) requestAnimationFrame(step);
                        };
                        requestAnimationFrame(step);
                    };
                    if ('IntersectionObserver' in window) {
                        const obs = new IntersectionObserver((entries) => {
                            entries.forEach((entry) => {
                                if (entry.isIntersecting) {
                                    animate(entry.target);
                                    obs.unobserve(entry.target);
                                }
                            });
                        }, { threshold: 0.2 });
                        counters.forEach((c) => obs.observe(c));
                    } else {
                        counters.forEach(animate);
                    }
                })();
                </script>

            </div>

            <!-- ============================================================
                 RIGHT COLUMN: Developer Workstation Laptop & Orbiting Tech Ecosystem
                 ============================================================ -->
            <div class="col-lg-6 dm-hero-visual-col" id="dmVisualCol">
                <div class="dm-workstation-scene" id="dmWorkstationScene">

                    <!-- Ambient Glow Behind Workstation -->
                    <div class="dm-workstation-glow" id="dmWorkstationGlow" aria-hidden="true"></div>

                    <!-- Solar System Concentric Orbital Path Guides & Hierarchical Connector Spokes -->
                    <svg class="dm-orbit-guides" viewBox="0 0 720 500" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                        <defs>
                            <radialGradient id="sunGlow" cx="50%" cy="50%" r="50%">
                                <stop offset="0%" stop-color="#6366f1" stop-opacity="0.22" />
                                <stop offset="60%" stop-color="#06b6d4" stop-opacity="0.08" />
                                <stop offset="100%" stop-color="#06b6d4" stop-opacity="0" />
                            </radialGradient>
                            <linearGradient id="ringGrad1" x1="0%" y1="0%" x2="100%" y2="100%">
                                <stop offset="0%" stop-color="#06b6d4" stop-opacity="0.45" />
                                <stop offset="50%" stop-color="#38bdf8" stop-opacity="0.25" />
                                <stop offset="100%" stop-color="#06b6d4" stop-opacity="0.45" />
                            </linearGradient>
                            <linearGradient id="ringGrad2" x1="0%" y1="100%" x2="100%" y2="0%">
                                <stop offset="0%" stop-color="#6366f1" stop-opacity="0.4" />
                                <stop offset="50%" stop-color="#818cf8" stop-opacity="0.2" />
                                <stop offset="100%" stop-color="#6366f1" stop-opacity="0.4" />
                            </linearGradient>
                            <linearGradient id="ringGrad3" x1="100%" y1="0%" x2="0%" y2="100%">
                                <stop offset="0%" stop-color="#a855f7" stop-opacity="0.38" />
                                <stop offset="50%" stop-color="#c084fc" stop-opacity="0.18" />
                                <stop offset="100%" stop-color="#a855f7" stop-opacity="0.38" />
                            </linearGradient>
                        </defs>

                        <!-- Solar Corona Center Glow -->
                        <ellipse cx="360" cy="250" rx="195" ry="125" fill="url(#sunGlow)" />

                        <!-- Hierarchical Radial Connector Spokes (Connecting Inner -> Middle -> Outer tracks) -->
                        <g class="dm-orbit-spokes" opacity="0.32">
                            <line x1="145" y1="110" x2="575" y2="390" stroke="#6366f1" stroke-width="1" stroke-dasharray="3 6" />
                            <line x1="145" y1="390" x2="575" y2="110" stroke="#6366f1" stroke-width="1" stroke-dasharray="3 6" />
                            <line x1="360" y1="25" x2="360" y2="475" stroke="#06b6d4" stroke-width="0.8" stroke-dasharray="2 5" />
                            <line x1="15" y1="250" x2="705" y2="250" stroke="#a855f7" stroke-width="0.8" stroke-dasharray="2 5" />
                        </g>

                        <!-- Concentric Planetary Orbit Rings -->
                        <!-- Ring 1: Core Foundation Orbit (HTML, CSS, JS) -->
                        <ellipse cx="360" cy="250" rx="225" ry="145" class="dm-orbit-path ring-1" stroke="url(#ringGrad1)" stroke-width="1.4" stroke-dasharray="4 8" />

                        <!-- Ring 2: Frameworks Orbit (React, Vue, Tailwind, Bootstrap, Flutter) -->
                        <ellipse cx="360" cy="250" rx="285" ry="185" class="dm-orbit-path ring-2" stroke="url(#ringGrad2)" stroke-width="1.3" stroke-dasharray="5 9" />

                        <!-- Ring 3: Backend & Cloud Ecosystem Orbit (PHP, Laravel, Node, Python, MySQL, Git) -->
                        <ellipse cx="360" cy="250" rx="345" ry="225" class="dm-orbit-path ring-3" stroke="url(#ringGrad3)" stroke-width="1.2" stroke-dasharray="6 10" />

                        <!-- Hierarchical Alignment Celestial Node Markers -->
                        <circle cx="585" cy="250" r="3.5" fill="#06b6d4" opacity="0.8" />
                        <circle cx="135" cy="250" r="3.5" fill="#06b6d4" opacity="0.8" />
                        <circle cx="645" cy="250" r="3.5" fill="#6366f1" opacity="0.8" />
                        <circle cx="75" cy="250" r="3.5" fill="#6366f1" opacity="0.8" />
                        <circle cx="705" cy="250" r="4" fill="#a855f7" opacity="0.8" />
                        <circle cx="15" cy="250" r="4" fill="#a855f7" opacity="0.8" />
                    </svg>

                    <!-- Laptop 3D Mockup Container -->
                    <div class="dm-laptop-wrap" id="dmLaptopWrap">
                        <!-- Contact Shadow Under Laptop -->
                        <div class="dm-laptop-shadow" aria-hidden="true"></div>

                        <!-- Laptop Upper Display Lid -->
                        <div class="dm-laptop-display-lid">
                            <!-- Metallic Bezel Outer Frame -->
                            <div class="dm-laptop-bezel">
                                <!-- Top Bezel: Camera & Sensor -->
                                <div class="dm-laptop-camera" aria-hidden="true">
                                    <span class="cam-lens"></span>
                                    <span class="cam-indicator"></span>
                                </div>

                                <!-- Screen Display (IDE Code Interface) -->
                                <div class="dm-laptop-screen">
                                    <!-- IDE Top Title / Tab Bar -->
                                    <div class="dm-ide-topbar">
                                        <div class="dm-ide-controls" aria-hidden="true">
                                            <span class="ctrl-dot dot-red"></span>
                                            <span class="ctrl-dot dot-yellow"></span>
                                            <span class="ctrl-dot dot-green"></span>
                                        </div>
                                        <div class="dm-ide-tabs">
                                            <div class="dm-ide-tab active">
                                                <svg class="tab-lang-icon" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="#ef4444" stroke-width="2.5">
                                                    <polygon points="12 2 22 8.5 22 15.5 12 22 2 15.5 2 8.5 12 2"></polygon>
                                                </svg>
                                                <span>index.blade.php</span>
                                                <span class="tab-close">×</span>
                                            </div>
                                            <div class="dm-ide-tab inactive">
                                                <svg class="tab-lang-icon" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="#6366f1" stroke-width="2">
                                                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                                                </svg>
                                                <span>Marketplace.php</span>
                                            </div>
                                        </div>
                                        <div class="dm-ide-brand-tag">
                                            <span class="ide-live-dot"></span>
                                            <span>DevMarket Studio</span>
                                        </div>
                                    </div>

                                    <!-- IDE Breadcrumbs -->
                                    <div class="dm-ide-breadcrumbs">
                                        <span>devmarket</span>
                                        <span class="crumb-sep">›</span>
                                        <span>resources</span>
                                        <span class="crumb-sep">›</span>
                                        <span>views</span>
                                        <span class="crumb-sep">›</span>
                                        <span class="crumb-active">index.blade.php</span>
                                    </div>

                                    <!-- IDE Main Body: Mini Explorer + Code Area -->
                                    <div class="dm-ide-body">
                                        <!-- Mini Explorer Sidebar -->
                                        <div class="dm-ide-sidebar">
                                            <div class="dm-tree-item is-folder">
                                                <span class="folder-arrow">▾</span>
                                                <span>app</span>
                                            </div>
                                            <div class="dm-tree-item is-folder">
                                                <span class="folder-arrow">▾</span>
                                                <span>resources</span>
                                            </div>
                                            <div class="dm-tree-item is-file active">
                                                <span class="file-icon">⚡</span>
                                                <span>index.blade.php</span>
                                            </div>
                                            <div class="dm-tree-item is-file">
                                                <span class="file-icon">📄</span>
                                                <span>app.css</span>
                                            </div>
                                            <div class="dm-tree-item is-folder">
                                                <span class="folder-arrow">▸</span>
                                                <span>routes</span>
                                            </div>
                                        </div>

                                        <!-- Code Editor Lines -->
                                        <div class="dm-ide-editor">
                                            <div class="dm-code-lines">
                                                <div class="code-line"><span class="line-num">1</span><span class="c-keyword">&#64;extends</span><span class="c-brace">(</span><span class="c-string">'app'</span><span class="c-brace">)</span></div>
                                                <div class="code-line"><span class="line-num">2</span><span class="c-keyword">&#64;section</span><span class="c-brace">(</span><span class="c-string">'content'</span><span class="c-brace">)</span></div>
                                                <div class="code-line"><span class="line-num">3</span><span class="c-tag">&lt;div</span> <span class="c-attr">class</span>=<span class="c-string">"marketplace"</span><span class="c-tag">&gt;</span></div>
                                                <div class="code-line"><span class="line-num">4</span> <span class="c-tag">&lt;h1&gt;</span>DevMarket Lite<span class="c-tag">&lt;/h1&gt;</span></div>
                                                <div class="code-line active-line"><span class="line-num">5</span> <span class="c-tag">&lt;x-project-feed</span> <span class="c-attr">:live</span>=<span class="c-bool">"true"</span> <span class="c-tag">/&gt;</span><span class="dm-code-cursor">|</span></div>
                                                <div class="code-line"><span class="line-num">6</span><span class="c-tag">&lt;/div&gt;</span></div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Bottom Integrated Terminal -->
                                    <div class="dm-ide-terminal">
                                        <div class="term-header">
                                            <div class="term-title">
                                                <span class="term-prompt-icon">⌘</span>
                                                <span>TERMINAL</span>
                                                <span class="term-active-pill">bash</span>
                                            </div>
                                            <div class="term-actions">
                                                <span class="term-action-dot"></span>
                                                <span>Running</span>
                                            </div>
                                        </div>
                                        <div class="term-output">
                                            <span class="term-cmd"><span class="prompt-sym">$</span> php artisan devmarket:serve --hot</span>
                                            <span class="term-msg">✓ 142 modules compiled in 18ms • Ready at <span class="term-link">http://localhost:8000</span></span>
                                        </div>
                                    </div>

                                    <!-- IDE Status Bar -->
                                    <div class="dm-ide-statusbar">
                                        <div class="status-left">
                                            <span class="status-item"><span class="git-icon">⎇</span> main*</span>
                                            <span class="status-item">PHP 8.3</span>
                                        </div>
                                        <div class="status-right">
                                            <span class="status-item">UTF-8</span>
                                            <span class="status-item">Blade</span>
                                            <span class="status-item status-ok">Prettier ✓</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Laptop Bottom Chassis / Keyboard Deck Base -->
                        <div class="dm-laptop-base">
                            <div class="dm-laptop-base-top">
                                <div class="dm-laptop-notch"></div>
                            </div>
                            <div class="dm-laptop-base-lip"></div>
                        </div>
                    </div>

                    <!-- ========================================================
                         Solar System Orbiting Technology Ecosystem (Hierarchically Organized)
                         ======================================================== -->
                    <div class="dm-orbit-ecosystem" id="dmOrbitEcosystem">

                        <!-- Tier 1: Core Foundation Orbit (Inner Ring - HTML5, CSS3, JS) -->
                        <div class="dm-orbit-badge badge-html track-1" data-track="1" data-angle="0">
                            <span class="dm-badge-icon icon-html"><span class="tag-sym">&lt;&gt;</span></span>
                            <span class="dm-badge-text">HTML5</span>
                        </div>

                        <div class="dm-orbit-badge badge-css track-1" data-track="1" data-angle="120">
                            <span class="dm-badge-icon icon-css">#</span>
                            <span class="dm-badge-text">CSS3</span>
                        </div>

                        <div class="dm-orbit-badge badge-javascript track-1" data-track="1" data-angle="240">
                            <span class="dm-badge-icon icon-js"><span class="js-box">JS</span></span>
                            <span class="dm-badge-text">JavaScript</span>
                        </div>

                        <!-- Tier 2: Modern Frameworks & UI (Middle Ring - React, Vue, Tailwind, Bootstrap, Flutter) -->
                        <div class="dm-orbit-badge badge-react track-2" data-track="2" data-angle="0">
                            <span class="dm-badge-icon icon-react">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <ellipse cx="12" cy="12" rx="10" ry="4"></ellipse>
                                    <ellipse cx="12" cy="12" rx="10" ry="4" transform="rotate(60 12 12)"></ellipse>
                                    <ellipse cx="12" cy="12" rx="10" ry="4" transform="rotate(120 12 12)"></ellipse>
                                    <circle cx="12" cy="12" r="1.5" fill="currentColor"></circle>
                                </svg>
                            </span>
                            <span class="dm-badge-text">React</span>
                        </div>

                        <div class="dm-orbit-badge badge-vue track-2" data-track="2" data-angle="72">
                            <span class="dm-badge-icon icon-vue">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor">
                                    <polygon points="12 21 1 2 5.5 2 12 13 18.5 2 23 2 12 21" />
                                </svg>
                            </span>
                            <span class="dm-badge-text">Vue.js</span>
                        </div>

                        <div class="dm-orbit-badge badge-tailwind track-2" data-track="2" data-angle="144">
                            <span class="dm-badge-icon icon-tailwind">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor">
                                    <path d="M12 6c-3 0-5.5 1.5-6 4.5 1.5-1 3.5-.5 4.5.5 1 1 1.5 2.5 3.5 2.5 3 0 5.5-1.5 6-4.5-1.5 1-3.5.5-4.5-.5-1-1-1.5-2.5-3.5-2.5z" />
                                </svg>
                            </span>
                            <span class="dm-badge-text">Tailwind</span>
                        </div>

                        <div class="dm-orbit-badge badge-bootstrap track-2" data-track="2" data-angle="216">
                            <span class="dm-badge-icon icon-bootstrap">B</span>
                            <span class="dm-badge-text">Bootstrap</span>
                        </div>

                        <div class="dm-orbit-badge badge-flutter track-2" data-track="2" data-angle="288">
                            <span class="dm-badge-icon icon-flutter">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor">
                                    <polygon points="14 2 4 12 8 16 18 6 14 2" />
                                    <polygon points="8 16 4 20 14 20 18 16 8 16" />
                                </svg>
                            </span>
                            <span class="dm-badge-text">Flutter</span>
                        </div>

                        <!-- Tier 3: Backend, DB & Cloud Tools (Outer Ring - PHP, Laravel, MySQL, Node, Python, Git) -->
                        <div class="dm-orbit-badge badge-php track-3" data-track="3" data-angle="0">
                            <span class="dm-badge-icon icon-php">PHP</span>
                            <span class="dm-badge-text">PHP 8.3</span>
                        </div>

                        <div class="dm-orbit-badge badge-laravel track-3" data-track="3" data-angle="60">
                            <span class="dm-badge-icon icon-laravel">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor">
                                    <path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5" />
                                </svg>
                            </span>
                            <span class="dm-badge-text">Laravel</span>
                        </div>

                        <div class="dm-orbit-badge badge-mysql track-3" data-track="3" data-angle="120">
                            <span class="dm-badge-icon icon-mysql">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <ellipse cx="12" cy="5" rx="9" ry="3"></ellipse>
                                    <path d="M21 12c0 1.66-4 3-9 3s-9-1.34-9-3"></path>
                                    <path d="M3 5v14c0 1.66 4 3 9 3s9-1.34 9-3V5"></path>
                                </svg>
                            </span>
                            <span class="dm-badge-text">MySQL</span>
                        </div>

                        <div class="dm-orbit-badge badge-node track-3" data-track="3" data-angle="180">
                            <span class="dm-badge-icon icon-node">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor">
                                    <polygon points="12 2 21 7.5 21 16.5 12 22 3 16.5 3 7.5 12 2"></polygon>
                                </svg>
                            </span>
                            <span class="dm-badge-text">Node.js</span>
                        </div>

                        <div class="dm-orbit-badge badge-python track-3" data-track="3" data-angle="240">
                            <span class="dm-badge-icon icon-python">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor">
                                    <circle cx="9" cy="9" r="2" />
                                    <circle cx="15" cy="15" r="2" />
                                    <path d="M12 2a5 5 0 0 0-5 5v2h6V7a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v4a1 1 0 0 1-1 1h-2v2h2a5 5 0 0 0 5-5V7a5 5 0 0 0-5-5h-6z" />
                                </svg>
                            </span>
                            <span class="dm-badge-text">Python</span>
                        </div>

                        <div class="dm-orbit-badge badge-git track-3" data-track="3" data-angle="300">
                            <span class="dm-badge-icon icon-git">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                                    <circle cx="18" cy="18" r="3"></circle>
                                    <circle cx="6" cy="6" r="3"></circle>
                                    <path d="M13 6h3a2 2 0 0 1 2 2v7"></path>
                                    <line x1="6" y1="9" x2="6" y2="21"></line>
                                </svg>
                            </span>
                            <span class="dm-badge-text">Git</span>
                        </div>

                    </div>

                </div>
            </div>

        </div>
    </div>

</section>

<section class="dm-featured-projects" id="featured-projects" aria-labelledby="featured-projects-heading">
    <!-- Ambient Section Lighting & Soft Glows -->
    <div class="dm-featured-glow-orb dm-featured-glow-left" aria-hidden="true"></div>
    <div class="dm-featured-glow-orb dm-featured-glow-right" aria-hidden="true"></div>

    <!-- Unique Stylish Coding Watermarks for Featured Projects -->
    <div class="dm-featured-bg-symbols" aria-hidden="true">
        <span class="dm-featured-symbol feat-sym-const">const marketplace = new DevMarket();</span>
        <span class="dm-featured-symbol feat-sym-brackets">[...projects]</span>
        <span class="dm-featured-symbol feat-sym-query">SELECT * FROM software_projects WHERE status = 'verified'</span>
        <span class="dm-featured-symbol feat-sym-arrow">=&gt;</span>
        <span class="dm-featured-symbol feat-sym-async">async function fetchVerifiedCode()</span>
        <span class="dm-featured-symbol feat-sym-tag">&lt;/codebase&gt;</span>
        <span class="dm-featured-symbol feat-sym-git">git clone https://devmarket.lite/repo</span>
    </div>

    <div class="container dm-featured-container">
        <!-- Section Header -->
        <div class="dm-featured-header text-center">
            <div class="dm-featured-eyebrow-wrap">
                <span class="dm-featured-eyebrow">
                    <span class="dm-eyebrow-sparkle">✦</span>
                    EXPLORE THE MARKETPLACE
                </span>
            </div>
            <h2 class="dm-featured-title" id="featured-projects-heading">
                Featured <span class="dm-featured-title-gradient">Projects</span>
            </h2>
            <p class="dm-featured-description">
                Discover ready-to-use software projects built by developers, ready to accelerate your next idea.
            </p>
        </div>

        <!-- Filter / Category Bar (Dynamic Active Technologies) -->
        <link rel="stylesheet" href="{{ asset('assets/css/sliding-pill-nav.css') }}?v=1">
        <div class="dm-project-filter-wrap" role="toolbar" aria-label="Project Technology Filters">
            <div class="dm-project-filter" role="tablist">
                <span class="dm-pill-indicator" aria-hidden="true"></span>
                <button type="button" class="dm-project-filter-btn active" data-filter="all" role="tab" aria-selected="true">
                    All <span class="dm-filter-count">{{ isset($featuredProjects) ? $featuredProjects->count() : 0 }}</span>
                </button>
                @if(isset($activeTechnologies))
                    @foreach($activeTechnologies->take(6) as $tech)
                        <button type="button" class="dm-project-filter-btn" data-filter="{{ $tech->name }}" role="tab" aria-selected="false">
                            {{ $tech->name }}
                        </button>
                    @endforeach
                @endif
            </div>
        </div>
        <script src="{{ asset('assets/js/sliding-pill-nav.js') }}?v=1" defer></script>

        <!-- Projects Horizontal Carousel (Desktop: max 3 visible cards) / Responsive Grid (Mobile & Tablet) -->
        <div class="dm-project-carousel-wrap" id="dmProjectCarouselWrap">
            <button type="button" class="dm-carousel-nav dm-carousel-prev" id="dmCarouselPrev" aria-label="Scroll projects left" disabled>
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M15 18l-6-6 6-6"/>
                </svg>
            </button>

            <div class="dm-marketplace-grid dm-project-grid dm-project-carousel" id="dmProjectGrid">
                @if(isset($featuredProjects) && $featuredProjects->count() > 0)
                    @foreach($featuredProjects as $project)
                        <div class="dm-marketplace-grid-item dm-project-col" data-tech="{{ $project->technologies->pluck('name')->implode(',') }}">
                            <x-project-card :project="$project" variant="featured" />
                        </div>
                    @endforeach
                @else
                    <div style="grid-column: 1 / -1; width: 100%;">
                        <div class="text-center py-5 px-4 bg-white rounded-4 border border-light shadow-sm">
                            <div class="mb-3 fs-1 text-muted"><i class="bi bi-code-slash"></i></div>
                            <h4 class="fw-bold text-dark">No Software Projects Published Yet</h4>
                            <p class="text-secondary small mb-3">Our catalog is updating with verified codebases. Check back soon or explore our technology stack.</p>
                            <a href="{{ route('projects.index') }}" class="btn btn-primary rounded-pill px-4 py-2">Browse All Projects</a>
                        </div>
                    </div>
                @endif
            </div>

            <button type="button" class="dm-carousel-nav dm-carousel-next" id="dmCarouselNext" aria-label="Scroll projects right">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M9 18l6-6-6-6"/>
                </svg>
            </button>

            <!-- Scroll Progress Bar (Desktop) -->
            <div class="dm-carousel-progress-wrap" id="dmCarouselProgressWrap" aria-hidden="true">
                <div class="dm-carousel-progress-track">
                    <div class="dm-carousel-progress-bar" id="dmCarouselProgressBar"></div>
                </div>
            </div>
        </div>

        <!-- Filter Empty State (Hidden by Default) -->
        <div class="dm-filter-empty text-center d-none" id="dmFilterEmpty">
            <div class="dm-empty-icon">🔍</div>
            <h4 class="dm-empty-title">No projects found for this stack yet</h4>
            <p class="dm-empty-desc">We are frequently adding verified developer codebases. Try viewing All or another stack.</p>
            <button type="button" class="dm-btn dm-btn-outline dm-btn-sm" id="dmResetFilterBtn">Reset Filter</button>
        </div>

        <!-- Bottom Section CTA -->
        <div class="dm-featured-cta">
            <div class="dm-featured-cta-card">
                <div class="dm-cta-left">
                    <h3 class="dm-cta-title">Can't find what you're looking for?</h3>
                    <p class="dm-cta-subtext">Browse the full marketplace and discover more developer-built projects.</p>
                </div>
                <div class="dm-cta-right">
                    <a href="{{ route('projects.index') }}" class="dm-btn dm-btn-primary dm-cta-btn" id="dmFeaturedCtaBtn">
                        <span class="dm-btn-text">Explore All Projects</span>
                        <svg class="dm-btn-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="5" y1="12" x2="19" y2="12"></line>
                            <polyline points="12 5 19 12 12 19"></polyline>
                        </svg>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ==========================================================================
     DevMarket Lite - Premium Technology Explorer Section
     Architecture: Interactive Developer Tech Stack Ecosystem & Deep Exploration
     ========================================================================== -->
<section class="dm-tech-explorer" id="technology-explorer" aria-labelledby="tech-explorer-heading">
    <!-- Ambient Section Lighting & Soft Glows -->
    <div class="dm-tech-glow-orb dm-tech-glow-1" aria-hidden="true"></div>
    <div class="dm-tech-glow-orb dm-tech-glow-2" aria-hidden="true"></div>

    <!-- Subtle Developer Watermark Background Glyphs -->
    <div class="dm-tech-watermark-glyphs" aria-hidden="true">
        <span class="dm-tech-glyph glyph-c1">&lt;/&gt;</span>
        <span class="dm-tech-glyph glyph-c2">{ }</span>
        <span class="dm-tech-glyph glyph-c3">//</span>
        <span class="dm-tech-glyph glyph-c4">$</span>
        <span class="dm-tech-glyph glyph-c5">#</span>
    </div>

    <div class="container dm-tech-container">
        <!-- Section Header -->
        <div class="dm-tech-header text-center">
            <div class="dm-tech-eyebrow-wrap">
                <span class="dm-tech-eyebrow">
                    <span class="dm-eyebrow-sparkle">✦</span>
                    EXPLORE THE TECH STACK
                </span>
            </div>
            <h2 class="dm-tech-title" id="tech-explorer-heading">
                Built With The <span class="dm-tech-title-gradient">Technologies You Love</span>
            </h2>
            <p class="dm-tech-description">
                Explore software projects built with modern technologies and find the stack that fits your next idea.
            </p>
        </div>

        <!-- Technology Category Navigation Tabs -->
        <div class="dm-tech-categories-wrap" role="toolbar" aria-label="Technology Categories">
            <div class="dm-tech-categories" role="tablist">
                <button type="button" class="dm-tech-category-btn active" data-category="all" role="tab" aria-selected="true">
                    All
                </button>
                <button type="button" class="dm-tech-category-btn" data-category="backend" role="tab" aria-selected="false">
                    Backend
                </button>
                <button type="button" class="dm-tech-category-btn" data-category="frontend" role="tab" aria-selected="false">
                    Frontend
                </button>
                <button type="button" class="dm-tech-category-btn" data-category="mobile" role="tab" aria-selected="false">
                    Mobile
                </button>
                <button type="button" class="dm-tech-category-btn" data-category="database" role="tab" aria-selected="false">
                    Database
                </button>
                <button type="button" class="dm-tech-category-btn" data-category="tools" role="tab" aria-selected="false">
                    Tools
                </button>
            </div>
        </div>

        <!-- Main Interactive Technology Showcase: Two-Part Split Layout -->
        <div class="dm-tech-showcase">
            <div class="row g-4 align-items-center">
                <!-- Left: Technology Information Spotlight Card -->
                <div class="col-12 col-lg-5 dm-tech-info-col">
                    <div class="dm-tech-info" id="dmTechInfoPanel">
                        <!-- Header with dynamic icon badge & category tag -->
                        <div class="dm-tech-info-top">
                            <div class="dm-tech-info-icon-wrap" id="dmTechInfoIcon">
                                <svg width="28" height="28" viewBox="0 0 24 24" fill="currentColor">
                                    <path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5" />
                                </svg>
                            </div>
                            <div class="dm-tech-info-badge-group">
                                <span class="dm-tech-info-category" id="dmTechInfoCategory">PHP Framework</span>
                                <span class="dm-tech-info-pulse-dot" aria-hidden="true"></span>
                            </div>
                        </div>

                        <!-- Main title and description -->
                        <h3 class="dm-tech-info-title" id="dmTechInfoTitle">Laravel</h3>
                        <p class="dm-tech-info-description" id="dmTechInfoDesc">
                            Build powerful web applications with an elegant and expressive PHP framework.
                        </p>

                        <!-- Key Metric & Metadata Cards -->
                        <div class="dm-tech-info-meta">
                            <div class="dm-tech-meta-card">
                                <span class="dm-tech-meta-label">Approved Projects</span>
                                <strong class="dm-tech-meta-val" id="dmTechInfoProjects">{{ $totalApprovedProjects ?? 0 }} Projects</strong>
                            </div>
                            <div class="dm-tech-meta-card">
                                <span class="dm-tech-meta-label">Active Developers</span>
                                <strong class="dm-tech-meta-val" id="dmTechInfoRating">{{ $totalActiveDevelopers ?? 0 }} Verified</strong>
                            </div>
                            <div class="dm-tech-meta-card">
                                <span class="dm-tech-meta-label">Primary Stack</span>
                                <strong class="dm-tech-meta-val" id="dmTechInfoType">PHP Framework</strong>
                            </div>
                        </div>

                        <!-- Highlights list -->
                        <div class="dm-tech-info-highlights">
                            <div class="dm-tech-highlight-item">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#10b981" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="20 6 9 17 4 12"></polyline></svg>
                                <span id="dmTechHighlight1">Production-ready boilerplate &amp; clean architecture</span>
                            </div>
                            <div class="dm-tech-highlight-item">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#10b981" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="20 6 9 17 4 12"></polyline></svg>
                                <span id="dmTechHighlight2">Authentication, queues, caching &amp; ORM included</span>
                            </div>
                        </div>

                        <!-- Direct action CTA button -->
                        <div class="dm-tech-info-action">
                            <a href="{{ route('home.index') }}#featured-projects" class="dm-btn dm-tech-view-btn" id="dmTechFilterActionBtn">
                                <span>Browse <span id="dmTechBtnName">Laravel</span> Projects</span>
                                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <line x1="5" y1="12" x2="19" y2="12"></line>
                                    <polyline points="12 5 19 12 12 19"></polyline>
                                </svg>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Right: Interactive Technology Ecosystem Canvas -->
                <div class="col-12 col-lg-7 dm-tech-ecosystem-col">
                    <div class="dm-tech-ecosystem" id="dmTechEcosystem">
                        <!-- Orbit Track Guidelines -->
                        <div class="dm-tech-orbit dm-tech-orbit-inner" aria-hidden="true"></div>
                        <div class="dm-tech-orbit dm-tech-orbit-outer" aria-hidden="true"></div>

                        <!-- Central Glassmorphism Core -->
                        <div class="dm-tech-core" id="dmTechCore">
                            <div class="dm-core-glow" aria-hidden="true"></div>
                            <div class="dm-core-inner">
                                <span class="dm-core-code">&lt;/&gt;</span>
                                <span class="dm-core-title">TECH STACK</span>
                                <span class="dm-core-sub">DEV MARKET</span>
                            </div>
                        </div>

                        <!-- Interactive Floating Technology Cards Arranged in Balanced Orbital Pattern -->
                        <div class="dm-tech-cards-stage" id="dmTechCardsStage">
                            <!-- 1. Laravel (Active default) -->
                            <button type="button" class="dm-tech-card dm-card-active" data-tech="laravel" data-category="backend" style="--tx: -130px; --ty: -145px;" aria-label="Explore Laravel technology" aria-selected="true">
                                <span class="dm-tech-card-icon icon-laravel">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor">
                                        <path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5" />
                                    </svg>
                                </span>
                                <span class="dm-tech-card-details">
                                    <span class="dm-tech-card-name">Laravel</span>
                                    <span class="dm-tech-card-tag">Backend</span>
                                </span>
                            </button>

                            <!-- 2. React -->
                            <button type="button" class="dm-tech-card" data-tech="react" data-category="frontend" style="--tx: 135px; --ty: -140px;" aria-label="Explore React technology" aria-selected="false">
                                <span class="dm-tech-card-icon icon-react">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <ellipse cx="12" cy="12" rx="10" ry="4"></ellipse>
                                        <ellipse cx="12" cy="12" rx="10" ry="4" transform="rotate(60 12 12)"></ellipse>
                                        <ellipse cx="12" cy="12" rx="10" ry="4" transform="rotate(120 12 12)"></ellipse>
                                        <circle cx="12" cy="12" r="1.5" fill="currentColor"></circle>
                                    </svg>
                                </span>
                                <span class="dm-tech-card-details">
                                    <span class="dm-tech-card-name">React</span>
                                    <span class="dm-tech-card-tag">Frontend</span>
                                </span>
                            </button>

                            <!-- 3. Python -->
                            <button type="button" class="dm-tech-card" data-tech="python" data-category="backend" style="--tx: 220px; --ty: -30px;" aria-label="Explore Python technology" aria-selected="false">
                                <span class="dm-tech-card-icon icon-python">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor">
                                        <circle cx="9" cy="9" r="2" />
                                        <circle cx="15" cy="15" r="2" />
                                        <path d="M12 2a5 5 0 0 0-5 5v2h6V7a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v4a1 1 0 0 1-1 1h-2v2h2a5 5 0 0 0 5-5V7a5 5 0 0 0-5-5h-6z" />
                                    </svg>
                                </span>
                                <span class="dm-tech-card-details">
                                    <span class="dm-tech-card-name">Python</span>
                                    <span class="dm-tech-card-tag">Backend / AI</span>
                                </span>
                            </button>

                            <!-- 4. Vue.js -->
                            <button type="button" class="dm-tech-card" data-tech="vue" data-category="frontend" style="--tx: 180px; --ty: 105px;" aria-label="Explore Vue.js technology" aria-selected="false">
                                <span class="dm-tech-card-icon icon-vue">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor">
                                        <polygon points="12 21 1 2 5.5 2 12 13 18.5 2 23 2 12 21" />
                                    </svg>
                                </span>
                                <span class="dm-tech-card-details">
                                    <span class="dm-tech-card-name">Vue.js</span>
                                    <span class="dm-tech-card-tag">Frontend</span>
                                </span>
                            </button>

                            <!-- 5. Node.js -->
                            <button type="button" class="dm-tech-card" data-tech="nodejs" data-category="backend" style="--tx: 30px; --ty: 175px;" aria-label="Explore Node.js technology" aria-selected="false">
                                <span class="dm-tech-card-icon icon-node">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor">
                                        <polygon points="12 2 21 7.5 21 16.5 12 22 3 16.5 3 7.5 12 2"></polygon>
                                    </svg>
                                </span>
                                <span class="dm-tech-card-details">
                                    <span class="dm-tech-card-name">Node.js</span>
                                    <span class="dm-tech-card-tag">Backend</span>
                                </span>
                            </button>

                            <!-- 6. Flutter -->
                            <button type="button" class="dm-tech-card" data-tech="flutter" data-category="mobile" style="--tx: -130px; --ty: 155px;" aria-label="Explore Flutter technology" aria-selected="false">
                                <span class="dm-tech-card-icon icon-flutter">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor">
                                        <polygon points="14 2 4 12 8 16 18 6 14 2" />
                                        <polygon points="8 16 4 20 14 20 18 16 8 16" />
                                    </svg>
                                </span>
                                <span class="dm-tech-card-details">
                                    <span class="dm-tech-card-name">Flutter</span>
                                    <span class="dm-tech-card-tag">Mobile</span>
                                </span>
                            </button>

                            <!-- 7. MySQL -->
                            <button type="button" class="dm-tech-card" data-tech="mysql" data-category="database" style="--tx: -225px; --ty: 40px;" aria-label="Explore MySQL technology" aria-selected="false">
                                <span class="dm-tech-card-icon icon-mysql">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <ellipse cx="12" cy="5" rx="9" ry="3"></ellipse>
                                        <path d="M21 12c0 1.66-4 3-9 3s-9-1.34-9-3"></path>
                                        <path d="M3 5v14c0 1.66 4 3 9 3s9-1.34 9-3V5"></path>
                                    </svg>
                                </span>
                                <span class="dm-tech-card-details">
                                    <span class="dm-tech-card-name">MySQL</span>
                                    <span class="dm-tech-card-tag">Database</span>
                                </span>
                            </button>

                            <!-- 8. MongoDB -->
                            <button type="button" class="dm-tech-card" data-tech="mongodb" data-category="database" style="--tx: -205px; --ty: -75px;" aria-label="Explore MongoDB technology" aria-selected="false">
                                <span class="dm-tech-card-icon icon-mongodb">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path d="M12 2C12 2 6 8 6 14a6 6 0 0 0 12 0c0-6-6-12-6-12z"></path>
                                        <path d="M12 2v20"></path>
                                    </svg>
                                </span>
                                <span class="dm-tech-card-details">
                                    <span class="dm-tech-card-name">MongoDB</span>
                                    <span class="dm-tech-card-tag">NoSQL DB</span>
                                </span>
                            </button>

                            <!-- 9. PHP -->
                            <button type="button" class="dm-tech-card" data-tech="php" data-category="backend" style="--tx: 0px; --ty: -185px;" aria-label="Explore PHP technology" aria-selected="false">
                                <span class="dm-tech-card-icon icon-php">PHP</span>
                                <span class="dm-tech-card-details">
                                    <span class="dm-tech-card-name">PHP 8.3</span>
                                    <span class="dm-tech-card-tag">Backend</span>
                                </span>
                            </button>

                            <!-- 10. JavaScript -->
                            <button type="button" class="dm-tech-card" data-tech="javascript" data-category="frontend" style="--tx: -10px; --ty: -95px;" aria-label="Explore JavaScript technology" aria-selected="false">
                                <span class="dm-tech-card-icon icon-js">JS</span>
                                <span class="dm-tech-card-details">
                                    <span class="dm-tech-card-name">JavaScript</span>
                                    <span class="dm-tech-card-tag">Frontend</span>
                                </span>
                            </button>

                            <!-- 11. Tailwind CSS -->
                            <button type="button" class="dm-tech-card" data-tech="tailwind" data-category="frontend" style="--tx: 90px; --ty: -70px;" aria-label="Explore Tailwind CSS technology" aria-selected="false">
                                <span class="dm-tech-card-icon icon-tailwind">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor">
                                        <path d="M12 6c-3 0-5.5 1.5-6 4.5 1.5-1 3.5-.5 4.5.5 1 1 1.5 2.5 3.5 2.5 3 0 5.5-1.5 6-4.5-1.5 1-3.5.5-4.5-.5-1-1-1.5-2.5-3.5-2.5z" />
                                    </svg>
                                </span>
                                <span class="dm-tech-card-details">
                                    <span class="dm-tech-card-name">Tailwind</span>
                                    <span class="dm-tech-card-tag">CSS Library</span>
                                </span>
                            </button>

                            <!-- 12. Bootstrap -->
                            <button type="button" class="dm-tech-card" data-tech="bootstrap" data-category="frontend" style="--tx: -85px; --ty: 80px;" aria-label="Explore Bootstrap technology" aria-selected="false">
                                <span class="dm-tech-card-icon icon-bootstrap">B</span>
                                <span class="dm-tech-card-details">
                                    <span class="dm-tech-card-name">Bootstrap</span>
                                    <span class="dm-tech-card-tag">UI Framework</span>
                                </span>
                            </button>

                            <!-- 13. Git & GitHub -->
                            <button type="button" class="dm-tech-card" data-tech="git" data-category="tools" style="--tx: 95px; --ty: 75px;" aria-label="Explore Git Tools technology" aria-selected="false">
                                <span class="dm-tech-card-icon icon-git">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                                        <circle cx="18" cy="18" r="3"></circle>
                                        <circle cx="6" cy="6" r="3"></circle>
                                        <path d="M13 6h3a2 2 0 0 1 2 2v7"></path>
                                        <line x1="6" y1="9" x2="6" y2="21"></line>
                                    </svg>
                                </span>
                                <span class="dm-tech-card-details">
                                    <span class="dm-tech-card-name">Git &amp; GitHub</span>
                                    <span class="dm-tech-card-tag">DevOps / Tools</span>
                                </span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Technology Infinite Marquee -->
        <div class="dm-tech-marquee-section">
            <div class="dm-tech-marquee-wrapper" aria-label="Available marketplace technologies">
                <div class="dm-tech-marquee-track">
                    <!-- Set 1 -->
                    <span class="dm-marquee-item">Laravel</span>
                    <span class="dm-marquee-sep">✦</span>
                    <span class="dm-marquee-item">React</span>
                    <span class="dm-marquee-sep">✦</span>
                    <span class="dm-marquee-item">Vue.js</span>
                    <span class="dm-marquee-sep">✦</span>
                    <span class="dm-marquee-item">Node.js</span>
                    <span class="dm-marquee-sep">✦</span>
                    <span class="dm-marquee-item">Python</span>
                    <span class="dm-marquee-sep">✦</span>
                    <span class="dm-marquee-item">PHP 8.3</span>
                    <span class="dm-marquee-sep">✦</span>
                    <span class="dm-marquee-item">Flutter</span>
                    <span class="dm-marquee-sep">✦</span>
                    <span class="dm-marquee-item">MySQL</span>
                    <span class="dm-marquee-sep">✦</span>
                    <span class="dm-marquee-item">MongoDB</span>
                    <span class="dm-marquee-sep">✦</span>
                    <span class="dm-marquee-item">Tailwind CSS</span>
                    <span class="dm-marquee-sep">✦</span>
                    <span class="dm-marquee-item">Bootstrap</span>
                    <span class="dm-marquee-sep">✦</span>
                    <span class="dm-marquee-item">Git &amp; GitHub</span>
                    <span class="dm-marquee-sep">✦</span>

                    <!-- Set 2 (Infinite duplicate) -->
                    <span class="dm-marquee-item">Laravel</span>
                    <span class="dm-marquee-sep">✦</span>
                    <span class="dm-marquee-item">React</span>
                    <span class="dm-marquee-sep">✦</span>
                    <span class="dm-marquee-item">Vue.js</span>
                    <span class="dm-marquee-sep">✦</span>
                    <span class="dm-marquee-item">Node.js</span>
                    <span class="dm-marquee-sep">✦</span>
                    <span class="dm-marquee-item">Python</span>
                    <span class="dm-marquee-sep">✦</span>
                    <span class="dm-marquee-item">PHP 8.3</span>
                    <span class="dm-marquee-sep">✦</span>
                    <span class="dm-marquee-item">Flutter</span>
                    <span class="dm-marquee-sep">✦</span>
                    <span class="dm-marquee-item">MySQL</span>
                    <span class="dm-marquee-sep">✦</span>
                    <span class="dm-marquee-item">MongoDB</span>
                    <span class="dm-marquee-sep">✦</span>
                    <span class="dm-marquee-item">Tailwind CSS</span>
                    <span class="dm-marquee-sep">✦</span>
                    <span class="dm-marquee-item">Bootstrap</span>
                    <span class="dm-marquee-sep">✦</span>
                    <span class="dm-marquee-item">Git &amp; GitHub</span>
                    <span class="dm-marquee-sep">✦</span>
                </div>
            </div>
        </div>

        <!-- Bottom Section CTA -->
        <div class="dm-tech-cta">
            <div class="dm-tech-cta-card">
                <div class="dm-tech-cta-left">
                    <span class="dm-tech-cta-eyebrow">READY TO LAUNCH?</span>
                    <h3 class="dm-tech-cta-title">Explore Projects By Technology</h3>
                    <p class="dm-tech-cta-subtext">Find complete starter templates, SaaS boilerplates, and production codebases built on your favorite stack.</p>
                </div>
                <div class="dm-tech-cta-right">
                    <a href="{{ route('home.index') }}#featured-projects" class="dm-btn dm-btn-primary dm-tech-cta-btn">
                        <span class="dm-btn-text">Browse Projects</span>
                        <svg class="dm-btn-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <line x1="5" y1="12" x2="19" y2="12"></line>
                            <polyline points="12 5 19 12 12 19"></polyline>
                        </svg>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ==========================================================================
     HOW DEVMARKET LITE WORKS SECTION
     ========================================================================== -->
<section class="dm-how-it-works" id="how-it-works" aria-labelledby="howItWorksTitle">
    <!-- Ambient Backdrop Effects & Attractive Developer Coding Watermarks -->
    <div class="dm-how-bg-glow" aria-hidden="true"></div>
    <div class="dm-how-bg-glow-bottom" aria-hidden="true"></div>
    <div class="dm-how-bg-grid" aria-hidden="true"></div>
    <div class="dm-how-bg-symbols" aria-hidden="true">
        <span class="dm-how-symbol sym-tag">&lt;/&gt;</span>
        <span class="dm-how-symbol sym-fn">function()</span>
        <span class="dm-how-symbol sym-git">git checkout -b main</span>
        <span class="dm-how-symbol sym-curly">{...}</span>
        <span class="dm-how-symbol sym-comment">// build. test. deploy.</span>
        <span class="dm-how-symbol sym-prompt">$ npm run dev</span>
        <span class="dm-how-symbol sym-return">return true;</span>
        <span class="dm-how-symbol sym-arrow">=&gt;</span>
    </div>

    <!-- SVG Filter for Electric Plasma Lightning Border Effect -->
    <svg class="dm-electric-filter-def" width="0" height="0" style="position: absolute; width: 0; height: 0; pointer-events: none;" aria-hidden="true">
        <defs>
            <filter id="electricFilter" x="-20%" y="-20%" width="140%" height="140%">
                <feTurbulence type="fractalNoise" baseFrequency="0.045 0.045" numOctaves="3" result="warp">
                    <animate attributeName="baseFrequency" dur="1.8s" values="0.04 0.04; 0.06 0.05; 0.035 0.045; 0.04 0.04" repeatCount="indefinite" />
                </feTurbulence>
                <feDisplacementMap in="SourceGraphic" in2="warp" scale="9" xChannelSelector="R" yChannelSelector="G" />
            </filter>
        </defs>
    </svg>

    <div class="container dm-how-container">
        <!-- Section Header -->
        <div class="dm-how-header text-center">
            <div class="dm-how-eyebrow-wrap">
                <span class="dm-how-eyebrow-dot"></span>
                <span class="dm-how-eyebrow">HOW DEVMARKET LITE WORKS</span>
            </div>
            <h2 class="dm-how-title" id="howItWorksTitle">
                From Idea to Software, <span class="dm-how-title-gradient">Made Simple</span>
            </h2>
            <p class="dm-how-description">
                Whether you're looking for your next project or ready to sell your own, DevMarket Lite keeps the journey simple.
            </p>
        </div>

        <!-- Mode Switcher -->
        <div class="dm-workflow-switcher-wrap">
            <div class="dm-workflow-switcher" role="tablist" aria-label="Workflow Mode Selection">
                <button type="button" 
                        class="dm-workflow-tab active" 
                        id="tabBuyer" 
                        role="tab" 
                        aria-selected="true" 
                        aria-controls="workflowContent" 
                        data-mode="buyer">
                    <svg class="dm-tab-icon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="9" cy="21" r="1"></circle>
                        <circle cx="20" cy="21" r="1"></circle>
                        <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path>
                    </svg>
                    <span>For Buyers</span>
                </button>
                <button type="button" 
                        class="dm-workflow-tab" 
                        id="tabDeveloper" 
                        role="tab" 
                        aria-selected="false" 
                        aria-controls="workflowContent" 
                        data-mode="developer">
                    <svg class="dm-tab-icon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <polyline points="16 18 22 12 16 6"></polyline>
                        <polyline points="8 6 2 12 8 18"></polyline>
                    </svg>
                    <span>For Developers</span>
                </button>
            </div>
        </div>

        <!-- Interactive Workflow Experience -->
        <div class="dm-workflow-wrapper">
            <!-- Progression Track with Traveling Glow -->
            <div class="dm-workflow-track" aria-hidden="true">
                <div class="dm-workflow-line"></div>
                <div class="dm-workflow-line-glow"></div>
            </div>

            <!-- Workflow Content Container (Swapped dynamically or animated) -->
            <div class="dm-workflow-viewport" id="workflowViewport">
                <div class="dm-workflow-grid" id="workflowGrid" role="tabpanel" aria-labelledby="tabBuyer">
                    <!-- Rendered dynamically via JS for ultra-smooth transitions, with initial Buyer markup pre-rendered for SEO -->
                    <div class="dm-workflow-step" data-step="1">
                        <div class="dm-step-badge-node">
                            <span class="dm-step-node-pulse"></span>
                            <span class="dm-workflow-step-number">01</span>
                        </div>
                        <div class="dm-step-card">
                            <div class="dm-workflow-step-icon">
                                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <circle cx="11" cy="11" r="8"></circle>
                                    <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                                </svg>
                            </div>
                            <h3 class="dm-workflow-step-title">Discover Projects</h3>
                            <p class="dm-workflow-step-description">
                                Explore software projects built by developers and find solutions that match your needs.
                            </p>
                            <!-- Mini Visual: Floating Search Window & Filter Pills -->
                            <div class="dm-workflow-step-visual" aria-hidden="true">
                                <div class="dm-mini-search-window">
                                    <div class="dm-mini-header-bar">
                                        <div class="dm-mini-dots"><span></span><span></span><span></span></div>
                                        <span class="dm-mini-title">Marketplace</span>
                                    </div>
                                    <div class="dm-mini-search-input">
                                        <span class="dm-mini-search-icon">🔍</span>
                                        <span class="dm-mini-search-placeholder">SaaS dashboard...</span>
                                    </div>
                                    <div class="dm-mini-tags">
                                        <span class="dm-mini-pill active">Laravel</span>
                                        <span class="dm-mini-pill">React</span>
                                        <span class="dm-mini-pill">Vue</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="dm-workflow-step" data-step="2">
                        <div class="dm-step-badge-node">
                            <span class="dm-step-node-pulse"></span>
                            <span class="dm-workflow-step-number">02</span>
                        </div>
                        <div class="dm-step-card">
                            <div class="dm-workflow-step-icon">
                                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                                    <circle cx="12" cy="12" r="3"></circle>
                                </svg>
                            </div>
                            <h3 class="dm-workflow-step-title">Explore & Preview</h3>
                            <p class="dm-workflow-step-description">
                                Review project details, technologies, screenshots and available live demos before buying.
                            </p>
                            <!-- Mini Visual: Browser Preview Window -->
                            <div class="dm-workflow-step-visual" aria-hidden="true">
                                <div class="dm-mini-browser-preview">
                                    <div class="dm-mini-browser-bar">
                                        <span class="dm-mini-browser-url">demo.devmarket.io</span>
                                        <span class="dm-mini-badge-live">LIVE</span>
                                    </div>
                                    <div class="dm-mini-browser-screen">
                                        <div class="dm-mini-screen-sidebar"></div>
                                        <div class="dm-mini-screen-main">
                                            <div class="dm-mini-stat-card"></div>
                                            <div class="dm-mini-stat-chart">
                                                <span></span><span></span><span></span><span></span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="dm-workflow-step" data-step="3">
                        <div class="dm-step-badge-node">
                            <span class="dm-step-node-pulse"></span>
                            <span class="dm-workflow-step-number">03</span>
                        </div>
                        <div class="dm-step-card">
                            <div class="dm-workflow-step-icon">
                                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <rect x="1" y="4" width="22" height="16" rx="2" ry="2"></rect>
                                    <line x1="1" y1="10" x2="23" y2="10"></line>
                                </svg>
                            </div>
                            <h3 class="dm-workflow-step-title">Purchase Securely</h3>
                            <p class="dm-workflow-step-description">
                                Choose your project and complete the purchase through the marketplace.
                            </p>
                            <!-- Mini Visual: Secure Checkout Panel -->
                            <div class="dm-workflow-step-visual" aria-hidden="true">
                                <div class="dm-mini-checkout-panel">
                                    <div class="dm-mini-checkout-row">
                                        <span class="dm-mini-label">License</span>
                                        <span class="dm-mini-price">$49.00</span>
                                    </div>
                                    <div class="dm-mini-card-chip">
                                        <span class="dm-mini-chip"></span>
                                        <span class="dm-mini-card-num">•••• 4242</span>
                                    </div>
                                    <div class="dm-mini-btn-complete">
                                        <span>Instant Purchase</span>
                                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><polyline points="20 6 9 17 4 12"></polyline></svg>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="dm-workflow-step" data-step="4">
                        <div class="dm-step-badge-node">
                            <span class="dm-step-node-pulse"></span>
                            <span class="dm-workflow-step-number">04</span>
                        </div>
                        <div class="dm-step-card">
                            <div class="dm-workflow-step-icon">
                                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                                    <polyline points="7 10 12 15 17 10"></polyline>
                                    <line x1="12" y1="15" x2="12" y2="3"></line>
                                </svg>
                            </div>
                            <h3 class="dm-workflow-step-title">Download & Build</h3>
                            <p class="dm-workflow-step-description">
                                Access your purchased source code and start building immediately.
                            </p>
                            <!-- Mini Visual: Repo Download Card -->
                            <div class="dm-workflow-step-visual" aria-hidden="true">
                                <div class="dm-mini-download-panel">
                                    <div class="dm-mini-repo-tag">
                                        <span class="dm-mini-repo-zip">📦</span>
                                        <div class="dm-mini-repo-meta">
                                            <span class="dm-mini-repo-name">project-v1.0.zip</span>
                                            <span class="dm-mini-repo-size">14.2 MB • Full Stack</span>
                                        </div>
                                    </div>
                                    <div class="dm-mini-progress-bar">
                                        <div class="dm-mini-progress-fill"></div>
                                    </div>
                                    <div class="dm-mini-download-ready">
                                        <span>Ready to deploy</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Micro CTA -->
        <div class="dm-workflow-cta-wrap text-center">
            <div class="dm-workflow-cta">
                <span class="dm-workflow-cta-title" id="workflowCtaTitle">Ready to find your next project?</span>
                <a href="{{ route('home.index') }}#featured-projects" class="dm-btn dm-btn-primary dm-workflow-cta-btn" id="workflowCtaBtn">
                    <span class="dm-btn-text" id="workflowCtaText">Explore Projects</span>
                    <svg class="dm-btn-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <line x1="5" y1="12" x2="19" y2="12"></line>
                        <polyline points="12 5 19 12 12 19"></polyline>
                    </svg>
                </a>
            </div>
        </div>
    </div>
</section>

<!-- ==========================================================================
     DEVELOPER + BUYER SPLIT SECTION (BUILT FOR BOTH SIDES)
     ========================================================================== -->
<section class="dm-split-section" id="developer-buyer-split" aria-labelledby="splitSectionTitle">
    <!-- Ambient Background Effects -->
    <div class="dm-split-bg-orb dm-split-orb-buyer" aria-hidden="true"></div>
    <div class="dm-split-bg-orb dm-split-orb-dev" aria-hidden="true"></div>
    <div class="dm-split-bg-orb dm-split-orb-center" aria-hidden="true"></div>
    <div class="dm-split-bg-grid" aria-hidden="true"></div>

    <!-- Unique Stylish Coding Watermarks for Where Ideas Meet Code -->
    <div class="dm-split-bg-symbols" aria-hidden="true">
        <span class="dm-split-symbol split-sym-ide">IDE.connect(Buyer, Creator)</span>
        <span class="dm-split-symbol split-sym-api">POST /api/v1/projects/publish</span>
        <span class="dm-split-symbol split-sym-binary">01000100 01001101</span>
        <span class="dm-split-symbol split-sym-export">export default defineMarketplace();</span>
        <span class="dm-split-symbol split-sym-zip">archive.createZipStream()</span>
        <span class="dm-split-symbol split-sym-curly">{ ideas: true, code: true }</span>
        <span class="dm-split-symbol split-sym-commit">git push origin main:production</span>
    </div>

    <div class="container dm-split-container">
        <!-- Section Header -->
        <div class="dm-split-header text-center">
            <div class="dm-split-eyebrow-wrap">
                <span class="dm-split-eyebrow-pulse"></span>
                <span class="dm-split-eyebrow">BUILT FOR BOTH SIDES</span>
            </div>
            <h2 class="dm-split-title" id="splitSectionTitle">
                Where Ideas Meet <span class="dm-split-title-gradient">Code</span>
            </h2>
            <p class="dm-split-subtitle">
                Whether you’re looking for your next project or ready to turn your code into a product, DevMarket Lite connects both sides of the marketplace.
            </p>
        </div>

        <!-- Main Interactive Split Ecosystem Wrapper -->
        <div class="dm-split-wrapper">
            <!-- Central Modern "VS" Element -->
            <div class="dm-split-vs-badge" aria-hidden="true">
                <span class="dm-vs-ring"></span>
                <span class="dm-vs-text">VS</span>
            </div>

            <!-- Two Interactive Panels (Buyer Left / Developer Right) -->
            <div class="dm-split-grid">
                <!-- LEFT PANEL: FOR BUYERS -->
                <div class="dm-split-panel dm-buyer-panel" id="buyerPanel">
                    <div class="dm-panel-ambient-aura"></div>
                    <div class="dm-panel-header">
                        <div class="dm-panel-badge dm-buyer-badge">
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <circle cx="9" cy="21" r="1"></circle>
                                <circle cx="20" cy="21" r="1"></circle>
                                <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path>
                            </svg>
                            <span>FOR BUYERS</span>
                        </div>
                        <span class="dm-panel-micro-tag">Find your next codebase</span>
                    </div>

                    <h3 class="dm-panel-title">Find Projects That Move Your Ideas Forward</h3>
                    <p class="dm-panel-desc">
                        Discover ready-to-use software projects, explore their technology stack, compare solutions and get the code you need to build faster.
                    </p>

                    <!-- Interactive Floating Buyer Mockup Window -->
                    <div class="dm-buyer-mockup-stage" aria-hidden="true">
                        <div class="dm-buyer-mockup-card">
                            <div class="dm-mockup-browser-bar">
                                <div class="dm-mockup-dots"><span></span><span></span><span></span></div>
                                <div class="dm-mockup-search-chip">
                                    <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
                                    <span>Search projects...</span>
                                </div>
                            </div>

                            <div class="dm-mockup-projects-row">
                                <div class="dm-mockup-item">
                                    <div class="dm-mockup-item-header">
                                        <span class="dm-mockup-item-tag">SaaS</span>
                                        <span class="dm-mockup-item-verified">✓ Verified</span>
                                    </div>
                                    <div class="dm-mockup-item-body">
                                        <div class="dm-mockup-item-title">CloudDesk ERP</div>
                                        <div class="dm-mockup-item-price" data-project-price="main" data-base-price="2499" data-base-currency="INR">₹2,499</div>
                                    </div>
                                </div>
                                <div class="dm-mockup-item">
                                    <div class="dm-mockup-item-header">
                                        <span class="dm-mockup-item-tag">Shop</span>
                                        <span class="dm-mockup-item-live">● Live Demo</span>
                                    </div>
                                    <div class="dm-mockup-item-body">
                                        <div class="dm-mockup-item-title">MartFlow Store</div>
                                        <div class="dm-mockup-item-price" data-project-price="main" data-base-price="3499" data-base-currency="INR">₹3,499</div>
                                    </div>
                                </div>
                            </div>

                            <div class="dm-mockup-stack-bar">
                                <span class="dm-mockup-tech">Laravel</span>
                                <span class="dm-mockup-tech-sep">•</span>
                                <span class="dm-mockup-tech">PHP</span>
                                <span class="dm-mockup-tech-sep">•</span>
                                <span class="dm-mockup-tech">MySQL</span>
                                <span class="dm-mockup-rating">★ 4.9 (128 reviews)</span>
                            </div>
                        </div>

                        <!-- Floating Badges around Buyer Mockup -->
                        <div class="dm-floating-chip chip-demo">
                            <span class="chip-dot"></span>
                            <span>Live Demo Ready</span>
                        </div>
                        <div class="dm-floating-chip chip-download">
                            <span>⚡ Instant ZIP</span>
                        </div>
                    </div>

                    <!-- Buyer Feature Checklist -->
                    <ul class="dm-split-features">
                        <li class="dm-feature-item">
                            <span class="dm-feature-check">
                                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg>
                            </span>
                            <span class="dm-feature-text">Discover ready-made projects</span>
                        </li>
                        <li class="dm-feature-item">
                            <span class="dm-feature-check">
                                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg>
                            </span>
                            <span class="dm-feature-text">Compare technologies and solutions</span>
                        </li>
                        <li class="dm-feature-item">
                            <span class="dm-feature-check">
                                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg>
                            </span>
                            <span class="dm-feature-text">Preview live demos</span>
                        </li>
                        <li class="dm-feature-item">
                            <span class="dm-feature-check">
                                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg>
                            </span>
                            <span class="dm-feature-text">Buy securely</span>
                        </li>
                        <li class="dm-feature-item">
                            <span class="dm-feature-check">
                                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg>
                            </span>
                            <span class="dm-feature-text">Download instantly</span>
                        </li>
                    </ul>

                    <!-- Buyer Action & Micro Stats -->
                    <div class="dm-panel-footer">
                        <a href="{{ route('home.index') }}#featured-projects" class="dm-btn dm-btn-primary dm-split-cta dm-buyer-cta">
                            <span class="dm-btn-text">Explore Projects</span>
                            <svg class="dm-btn-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <line x1="5" y1="12" x2="19" y2="12"></line>
                                <polyline points="12 5 19 12 12 19"></polyline>
                            </svg>
                        </a>
                        <div class="dm-panel-micro-stats">
                            <span>Ready-to-use Projects</span>
                            <span class="stat-dot">•</span>
                            <span>Live Demos</span>
                            <span class="stat-dot">•</span>
                            <span>Instant Downloads</span>
                        </div>
                    </div>
                </div>

                <!-- RIGHT PANEL: FOR DEVELOPERS -->
                <div class="dm-split-panel dm-developer-panel" id="developerPanel">
                    <div class="dm-panel-ambient-aura"></div>
                    <div class="dm-panel-header">
                        <div class="dm-panel-badge dm-dev-badge">
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <polyline points="16 18 22 12 16 6"></polyline>
                                <polyline points="8 6 2 12 8 18"></polyline>
                            </svg>
                            <span>FOR DEVELOPERS</span>
                        </div>
                        <span class="dm-panel-micro-tag">Build. Publish. Earn.</span>
                    </div>

                    <h3 class="dm-panel-title">Turn Your Code Into Something Valuable</h3>
                    <p class="dm-panel-desc">
                        Publish your software projects, showcase your skills, set your own price and reach people looking for ready-to-use solutions.
                    </p>

                    <!-- Interactive Floating Developer Dashboard Mockup -->
                    <div class="dm-dev-mockup-stage" aria-hidden="true">
                        <div class="dm-dev-mockup-card">
                            <div class="dm-mockup-ide-bar">
                                <div class="dm-mockup-dots"><span></span><span></span><span></span></div>
                                <span class="dm-mockup-file-label">project_manifest.json</span>
                                <span class="dm-mockup-status-live">Published</span>
                            </div>

                            <div class="dm-mockup-ide-content">
                                <div class="dm-mockup-project-info">
                                    <div class="dm-mockup-project-label">PROJECT NAME</div>
                                    <div class="dm-mockup-project-value">Laravel SaaS Starter Kit</div>
                                </div>
                                
                                <div class="dm-mockup-tech-pills">
                                    <span class="dm-pill-tag active">Laravel 11</span>
                                    <span class="dm-pill-tag">PHP 8.3</span>
                                    <span class="dm-pill-tag">MySQL</span>
                                    <span class="dm-pill-tag">Tailwind</span>
                                </div>

                                <div class="dm-mockup-publish-row">
                                    <div class="dm-mockup-price-box">
                                        <span class="dm-price-label">AUTHOR PRICE</span>
                                        <span class="dm-price-amount">₹2,499</span>
                                    </div>
                                    <div class="dm-mockup-btn-fake">
                                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"></polyline></svg>
                                        <span>Published</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Floating Badges around Developer Mockup -->
                        <div class="dm-floating-chip chip-revenue">
                            <span>📈 100% Payout Rate</span>
                        </div>
                        <div class="dm-floating-chip chip-git">
                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="18" cy="18" r="3"></circle><circle cx="6" cy="6" r="3"></circle><path d="M18 9a9 9 0 0 1-9 9"></path></svg>
                            <span>main branch</span>
                        </div>
                    </div>

                    <!-- Developer Feature Checklist -->
                    <ul class="dm-split-features">
                        <li class="dm-feature-item">
                            <span class="dm-feature-check">
                                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg>
                            </span>
                            <span class="dm-feature-text">Publish your projects</span>
                        </li>
                        <li class="dm-feature-item">
                            <span class="dm-feature-check">
                                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg>
                            </span>
                            <span class="dm-feature-text">Showcase your technology stack</span>
                        </li>
                        <li class="dm-feature-item">
                            <span class="dm-feature-check">
                                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg>
                            </span>
                            <span class="dm-feature-text">Set your own price</span>
                        </li>
                        <li class="dm-feature-item">
                            <span class="dm-feature-check">
                                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg>
                            </span>
                            <span class="dm-feature-text">Reach potential buyers</span>
                        </li>
                        <li class="dm-feature-item">
                            <span class="dm-feature-check">
                                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg>
                            </span>
                            <span class="dm-feature-text">Grow your developer portfolio</span>
                        </li>
                    </ul>

                    <!-- Developer Action & Micro Stats -->
                    <div class="dm-panel-footer">
                        <a href="#" class="dm-btn dm-btn-primary dm-split-cta dm-developer-cta">
                            <span class="dm-btn-text">Start Selling</span>
                            <svg class="dm-btn-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <line x1="5" y1="12" x2="19" y2="12"></line>
                                <polyline points="12 5 19 12 12 19"></polyline>
                            </svg>
                        </a>
                        <div class="dm-panel-micro-stats">
                            <span>Publish Projects</span>
                            <span class="stat-dot">•</span>
                            <span>Set Your Price</span>
                            <span class="stat-dot">•</span>
                            <span>Reach Buyers</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Section Bottom Unifying Note & Dual Micro CTAs -->
        <div class="dm-split-bottom text-center">
            <p class="dm-split-bottom-msg">
                Whatever side you’re on, there’s a place for you at DevMarket Lite.
            </p>
            <div class="dm-split-bottom-links">
                <a href="{{ route('home.index') }}#featured-projects" class="dm-split-link link-buyer">
                    <span>Explore Projects</span>
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
                </a>
                <span class="dm-split-link-divider">•</span>
                <a href="#" class="dm-split-link link-dev">
                    <span>Start Selling</span>
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
                </a>
            </div>
        </div>
    </div>
</section>

<!-- ==========================================================================
     TESTIMONIALS SECTION (FROM THE DEVMARKET COMMUNITY)
     Theme: Trust, Developers & Buyers Community Showcase
     Section: #testimonials
     ========================================================================== -->
<section class="dm-testimonials-section" id="testimonials" aria-labelledby="testimonialsTitle">
    <!-- Ambient Background Lighting & Subtle Glows -->
    <div class="dm-test-bg-orb dm-test-orb-1" aria-hidden="true"></div>
    <div class="dm-test-bg-orb dm-test-orb-2" aria-hidden="true"></div>
    <div class="dm-test-bg-grid" aria-hidden="true"></div>

    <!-- Very Faint Floating Coding Watermarks & Developer Symbols -->
    <div class="dm-test-bg-symbols" aria-hidden="true">
        <span class="dm-test-symbol sym-curly">{ community }</span>
        <span class="dm-test-symbol sym-tag">&lt;feedback /&gt;</span>
        <span class="dm-test-symbol sym-prompt">$ git log -1 --pretty=format:"%s"</span>
        <span class="dm-test-symbol sym-rating">★★★★★</span>
        <span class="dm-test-symbol sym-commit">// 100% verified developer codebases</span>
    </div>

    <div class="container dm-testimonials-container">
        <!-- Section Header -->
        <div class="dm-testimonials-header text-center">
            <div class="dm-testimonial-eyebrow-wrap">
                <span class="dm-testimonial-eyebrow-pulse"></span>
                <span class="dm-testimonial-eyebrow">FROM THE DEVMARKET COMMUNITY</span>
            </div>
            <h2 class="dm-testimonial-title" id="testimonialsTitle">
                Built by Developers. <span class="dm-testimonial-title-gradient">Loved by Builders.</span>
            </h2>
            <p class="dm-testimonial-subtitle">
                See how developers and buyers are using DevMarket Lite to discover, build and share better software.
            </p>
        </div>

        @php
            $dynReviews = $dynamicReviews ?? collect();
            $dynLeft = $dynReviews->get(0);
            $dynCenter = $dynReviews->get(1);
            $dynRight = $dynReviews->get(2);
        @endphp

        <!-- Layered Asymmetric Testimonials Showcase Stage -->
        <div class="dm-testimonial-stage dm-hanging-stage" id="testimonialStage">

            <!-- Hanging String SVG across top of stage -->
            <svg class="dm-hanging-string-svg" id="dmHangingStringSvg" viewBox="0 0 1200 60" preserveAspectRatio="none" aria-hidden="true">
                <path id="dmHangingStringPath" d="M 0,14 Q 600,42 1200,14" fill="none" stroke="rgba(100,110,150,0.35)" stroke-width="1.5" stroke-linecap="round" />
            </svg>

            <!-- Left Hanging Slot (Rahul Sen - Buyer Focus) -->
            <div class="dm-hang-slot dm-hang-left" data-slot="0" data-thread-len="40" data-base-rot="-1.6" data-base-y="0" tabindex="0" aria-label="Buyer Review by Rahul Sen — press Enter or hover to flip">
                <span class="dm-hang-dot" aria-hidden="true"></span>
                <span class="dm-hang-thread" style="height: 40px;" aria-hidden="true"></span>
                <div class="dm-hang-pivot">
                    <span class="dm-hang-clip" aria-hidden="true"></span>
                    <aside class="dm-testimonial-card dm-card-side dm-card-left dm-flip-card" id="testCardSideLeft">
                        <div class="dm-flip-inner">
                            <div class="dm-flip-face dm-flip-front">
                                <div class="dm-card-accent-bar bar-buyer"></div>
                                <div class="dm-card-header">
                                    <div class="dm-card-quote-icon">
                                        <svg width="22" height="22" viewBox="0 0 24 24" fill="currentColor">
                                            <path d="M14.017 21v-7.391c0-5.704 3.731-9.57 8.983-10.609l.995 2.151c-2.432.917-3.995 3.638-3.995 5.849h4v10h-9.983zm-14.017 0v-7.391c0-5.704 3.748-9.57 9-10.609l.996 2.151c-2.433.917-3.996 3.638-3.996 5.849h3.983v10h-9.983z"/>
                                        </svg>
                                    </div>
                                    <div class="dm-card-rating" aria-label="{{ $dynLeft ? $dynLeft->rating : 5 }} out of 5 stars">
                                        @for($s = 1; $s <= 5; $s++)
                                            <span style="{{ $dynLeft && $s > $dynLeft->rating ? 'opacity:0.25;' : '' }}">★</span>
                                        @endfor
                                    </div>
                                </div>
                                <blockquote class="dm-card-quote">
                                    “{{ $dynLeft ? $dynLeft->comment : 'I found a Laravel project that gave me a huge head start. Instead of building everything from scratch, I could focus on customizing it for my idea.' }}”
                                </blockquote>
                                <div class="dm-card-tech-tags">
                                    @if($dynLeft && $dynLeft->project && $dynLeft->project->technologies->count() > 0)
                                        @foreach($dynLeft->project->technologies->take(3) as $tech)
                                            <span class="dm-tech-pill">{{ $tech->name }}</span>
                                        @endforeach
                                    @else
                                        <span class="dm-tech-pill">Laravel</span>
                                        <span class="dm-tech-pill">PHP</span>
                                        <span class="dm-tech-pill">MySQL</span>
                                    @endif
                                </div>
                                <div class="dm-card-footer">
                                    @php
                                        $leftName = $dynLeft?->buyer?->name ?? 'Rahul Sen';
                                        $leftInitials = collect(explode(' ', trim($leftName)))->filter()->map(fn($p) => strtoupper(substr($p, 0, 1)))->take(2)->implode('');
                                    @endphp
                                    <div class="dm-avatar-circle avatar-buyer" aria-hidden="true">
                                        <span>{{ $leftInitials ?: 'RS' }}</span>
                                    </div>
                                    <div class="dm-author-info">
                                        <h4 class="dm-author-name">{{ $leftName }}</h4>
                                        <p class="dm-author-role">{{ $dynLeft?->project?->title ?? 'Software Developer' }}</p>
                                    </div>
                                    <span class="dm-badge-type badge-buyer">Buyer</span>
                                </div>
                            </div>
                            <div class="dm-flip-face dm-flip-back">
                                <div class="dm-back-top">
                                    <div class="dm-avatar-circle dm-back-avatar" aria-hidden="true"><span>{{ $leftInitials ?: 'RS' }}</span></div>
                                    <div class="dm-back-author">
                                        <strong>{{ $leftName }}</strong>
                                        <span>{{ $dynLeft?->project?->title ?? 'Software Developer' }} · Buyer</span>
                                    </div>
                                </div>
                                <p class="dm-back-quote">“{{ $dynLeft ? $dynLeft->comment : 'I found a Laravel project that gave me a huge head start. Instead of building everything from scratch, I could focus on customizing it for my idea.' }}”</p>
                                <div class="dm-back-bottom">
                                    <div class="dm-back-tags">
                                        @if($dynLeft && $dynLeft->project && $dynLeft->project->technologies->count() > 0)
                                            @foreach($dynLeft->project->technologies->take(3) as $tech)
                                                <span class="dm-back-pill">{{ $tech->name }}</span>
                                            @endforeach
                                        @else
                                            <span class="dm-back-pill">Laravel</span>
                                            <span class="dm-back-pill">PHP</span>
                                            <span class="dm-back-pill">MySQL</span>
                                        @endif
                                    </div>
                                    <a href="{{ $dynLeft?->project ? route('project.show', $dynLeft->project->slug) : route('projects.index') }}" class="dm-back-action-btn" aria-label="View project">
                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="7" y1="17" x2="17" y2="7"></line><polyline points="7 7 17 7 17 17"></polyline></svg>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </aside>
                </div>
            </div>

            <!-- Center Hanging Slot (Featured Testimonial Carousel) -->
            <div class="dm-hang-slot dm-hang-center" data-slot="1" data-thread-len="34" data-base-rot="0" data-base-y="0" tabindex="0" aria-label="Featured Testimonial — press Enter or hover to flip">
                <span class="dm-hang-dot" aria-hidden="true"></span>
                <span class="dm-hang-thread" style="height: 34px;" aria-hidden="true"></span>
                <div class="dm-hang-pivot">
                    <span class="dm-hang-clip" aria-hidden="true"></span>
                    <div class="dm-testimonial-featured-wrap" id="featuredTestimonialWrap">

                        <!-- Slide Item 0 (Sneha Chatterjee - Featured Buyer Highlight) -->
                        <article class="dm-testimonial-card dm-card-featured dm-flip-card active" data-index="0" id="featuredSlide0">
                            <div class="dm-flip-inner">
                                <div class="dm-flip-face dm-flip-front">
                                    <div class="dm-featured-top-glow"></div>
                                    <div class="dm-card-header">
                                        <div class="dm-card-quote-icon main-quote">
                                            <svg width="32" height="32" viewBox="0 0 24 24" fill="currentColor">
                                                <path d="M14.017 21v-7.391c0-5.704 3.731-9.57 8.983-10.609l.995 2.151c-2.432.917-3.995 3.638-3.995 5.849h4v10h-9.983zm-14.017 0v-7.391c0-5.704 3.748-9.57 9-10.609l.996 2.151c-2.433.917-3.996 3.638-3.996 5.849h3.983v10h-9.983z"/>
                                            </svg>
                                        </div>
                                        <div class="dm-card-rating rating-lg" aria-label="{{ $dynCenter ? $dynCenter->rating : 5 }} out of 5 stars">
                                            @for($s = 1; $s <= 5; $s++)
                                                <span style="{{ $dynCenter && $s > $dynCenter->rating ? 'opacity:0.25;' : '' }}">★</span>
                                            @endfor
                                            <span class="dm-rating-text">{{ number_format((float) ($dynCenter?->rating ?? 5.0), 1) }}</span>
                                        </div>
                                    </div>
                                    <blockquote class="dm-card-quote quote-featured">
                                        “{{ $dynCenter ? $dynCenter->comment : 'The quality of clean architecture and documented APIs here is incredible. It saved our engineering team weeks of foundational boilerplate work.' }}”
                                    </blockquote>
                                    <div class="dm-card-tech-tags">
                                        @if($dynCenter && $dynCenter->project && $dynCenter->project->technologies->count() > 0)
                                            @foreach($dynCenter->project->technologies->take(4) as $tech)
                                                <span class="dm-tech-pill {{ $loop->first ? 'active' : '' }}">{{ $tech->name }}</span>
                                            @endforeach
                                        @else
                                            <span class="dm-tech-pill active">Laravel 11</span>
                                            <span class="dm-tech-pill">Bootstrap 5</span>
                                            <span class="dm-tech-pill">MySQL</span>
                                            <span class="dm-tech-pill">REST APIs</span>
                                        @endif
                                    </div>
                                    <div class="dm-card-footer">
                                        @php
                                            $centerName = $dynCenter?->buyer?->name ?? 'Sneha Chatterjee';
                                            $centerInitials = collect(explode(' ', trim($centerName)))->filter()->map(fn($p) => strtoupper(substr($p, 0, 1)))->take(2)->implode('');
                                        @endphp
                                        <div class="dm-avatar-circle avatar-buyer" aria-hidden="true">
                                            <span>{{ $centerInitials ?: 'SC' }}</span>
                                        </div>
                                        <div class="dm-author-info">
                                            <h3 class="dm-author-name">{{ $centerName }}</h3>
                                            <p class="dm-author-role">{{ $dynCenter?->project?->title ?? 'Product Engineer & Founder' }}</p>
                                        </div>
                                        <span class="dm-badge-type badge-buyer">Buyer</span>
                                    </div>
                                </div>
                                <div class="dm-flip-face dm-flip-back">
                                    <div class="dm-back-top">
                                        <div class="dm-avatar-circle dm-back-avatar" aria-hidden="true"><span>{{ $centerInitials ?: 'SC' }}</span></div>
                                        <div class="dm-back-author">
                                            <strong>{{ $centerName }}</strong>
                                            <span>{{ $dynCenter?->project?->title ?? 'Product Engineer & Founder' }} · ★ {{ number_format((float) ($dynCenter?->rating ?? 5.0), 1) }}</span>
                                        </div>
                                    </div>
                                    <p class="dm-back-quote">“{{ $dynCenter ? $dynCenter->comment : 'The quality of clean architecture and documented APIs here is incredible. It saved our engineering team weeks of foundational boilerplate work.' }}”</p>
                                    <div class="dm-back-bottom">
                                        <div class="dm-back-tags">
                                            @if($dynCenter && $dynCenter->project && $dynCenter->project->technologies->count() > 0)
                                                @foreach($dynCenter->project->technologies->take(4) as $tech)
                                                    <span class="dm-back-pill">{{ $tech->name }}</span>
                                                @endforeach
                                            @else
                                                <span class="dm-back-pill">Laravel 11</span>
                                                <span class="dm-back-pill">Bootstrap 5</span>
                                                <span class="dm-back-pill">MySQL</span>
                                                <span class="dm-back-pill">REST APIs</span>
                                            @endif
                                        </div>
                                        <a href="{{ $dynCenter?->project ? route('project.show', $dynCenter->project->slug) : route('projects.index') }}" class="dm-back-action-btn" aria-label="Explore projects">
                                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="7" y1="17" x2="17" y2="7"></line><polyline points="7 7 17 7 17 17"></polyline></svg>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </article>

                        <!-- Slide Item 1 (Arjun Mehta) -->
                        <article class="dm-testimonial-card dm-card-featured dm-flip-card" data-index="1" id="featuredSlide1" style="display: none; opacity: 0;">
                            <div class="dm-flip-inner">
                                <div class="dm-flip-face dm-flip-front">
                                    <div class="dm-featured-top-glow"></div>
                                    <div class="dm-card-header">
                                        <div class="dm-card-quote-icon main-quote">
                                            <svg width="32" height="32" viewBox="0 0 24 24" fill="currentColor">
                                                <path d="M14.017 21v-7.391c0-5.704 3.731-9.57 8.983-10.609l.995 2.151c-2.432.917-3.995 3.638-3.995 5.849h4v10h-9.983zm-14.017 0v-7.391c0-5.704 3.748-9.57 9-10.609l.996 2.151c-2.433.917-3.996 3.638-3.996 5.849h3.983v10h-9.983z"/>
                                            </svg>
                                        </div>
                                        <div class="dm-card-rating rating-lg" aria-label="5 out of 5 stars">
                                            <span>★</span><span>★</span><span>★</span><span>★</span><span>★</span>
                                            <span class="dm-rating-text">5.0</span>
                                        </div>
                                    </div>
                                    <blockquote class="dm-card-quote quote-featured">
                                        “DevMarket Lite made it much easier to showcase my project and reach people who were actually looking for a ready-to-use solution.”
                                    </blockquote>
                                    <div class="dm-card-tech-tags">
                                        <span class="dm-tech-pill active">Vue.js</span>
                                        <span class="dm-tech-pill">Tailwind</span>
                                        <span class="dm-tech-pill">Node.js</span>
                                        <span class="dm-tech-pill">SaaS Starter</span>
                                    </div>
                                    <div class="dm-card-footer">
                                        <div class="dm-avatar-circle avatar-featured" aria-hidden="true">
                                            <span>AM</span>
                                        </div>
                                        <div class="dm-author-info">
                                            <h3 class="dm-author-name">Arjun Mehta</h3>
                                            <p class="dm-author-role">Full-Stack Developer</p>
                                        </div>
                                        <span class="dm-badge-type badge-dev">Developer</span>
                                    </div>
                                </div>
                                <div class="dm-flip-face dm-flip-back">
                                    <div class="dm-back-top">
                                        <div class="dm-avatar-circle dm-back-avatar" aria-hidden="true"><span>AM</span></div>
                                        <div class="dm-back-author">
                                            <strong>Arjun Mehta</strong>
                                            <span>Full-Stack Developer · ★ 5.0</span>
                                        </div>
                                    </div>
                                    <p class="dm-back-quote">“DevMarket Lite made it much easier to showcase my project and reach people who were actually looking for a ready-to-use solution.”</p>
                                    <div class="dm-back-bottom">
                                        <div class="dm-back-tags">
                                            <span class="dm-back-pill">Vue.js</span>
                                            <span class="dm-back-pill">Tailwind</span>
                                            <span class="dm-back-pill">Node.js</span>
                                        </div>
                                        <a href="{{ route('projects.index') }}" class="dm-back-action-btn" aria-label="Explore projects">
                                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="7" y1="17" x2="17" y2="7"></line><polyline points="7 7 17 7 17 17"></polyline></svg>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </article>

                        <!-- Slide Item 2 (Vikram Karmakar) -->
                        <article class="dm-testimonial-card dm-card-featured dm-flip-card" data-index="2" id="featuredSlide2" style="display: none; opacity: 0;">
                            <div class="dm-flip-inner">
                                <div class="dm-flip-face dm-flip-front">
                                    <div class="dm-featured-top-glow"></div>
                                    <div class="dm-card-header">
                                        <div class="dm-card-quote-icon main-quote">
                                            <svg width="32" height="32" viewBox="0 0 24 24" fill="currentColor">
                                                <path d="M14.017 21v-7.391c0-5.704 3.731-9.57 8.983-10.609l.995 2.151c-2.432.917-3.995 3.638-3.995 5.849h4v10h-9.983zm-14.017 0v-7.391c0-5.704 3.748-9.57 9-10.609l.996 2.151c-2.433.917-3.996 3.638-3.996 5.849h3.983v10h-9.983z"/>
                                            </svg>
                                        </div>
                                        <div class="dm-card-rating rating-lg" aria-label="5 out of 5 stars">
                                            <span>★</span><span>★</span><span>★</span><span>★</span><span>★</span>
                                            <span class="dm-rating-text">5.0</span>
                                        </div>
                                    </div>
                                    <blockquote class="dm-card-quote quote-featured">
                                        “Setting prices and uploading project assets is frictionless. It’s genuinely empowering to see other developers build real business products from my code.”
                                    </blockquote>
                                    <div class="dm-card-tech-tags">
                                        <span class="dm-tech-pill active">Python</span>
                                        <span class="dm-tech-pill">FastAPI</span>
                                        <span class="dm-tech-pill">Docker</span>
                                        <span class="dm-tech-pill">PostgreSQL</span>
                                    </div>
                                    <div class="dm-card-footer">
                                        <div class="dm-avatar-circle avatar-dev" aria-hidden="true">
                                            <span>VK</span>
                                        </div>
                                        <div class="dm-author-info">
                                            <h3 class="dm-author-name">Vikram Karmakar</h3>
                                            <p class="dm-author-role">Backend &amp; DevOps Specialist</p>
                                        </div>
                                        <span class="dm-badge-type badge-dev">Developer</span>
                                    </div>
                                </div>
                                <div class="dm-flip-face dm-flip-back">
                                    <div class="dm-back-top">
                                        <div class="dm-avatar-circle dm-back-avatar" aria-hidden="true"><span>VK</span></div>
                                        <div class="dm-back-author">
                                            <strong>Vikram Karmakar</strong>
                                            <span>Backend &amp; DevOps · ★ 5.0</span>
                                        </div>
                                    </div>
                                    <p class="dm-back-quote">“Setting prices and uploading project assets is frictionless. It’s genuinely empowering to see other developers build real business products from my code.”</p>
                                    <div class="dm-back-bottom">
                                        <div class="dm-back-tags">
                                            <span class="dm-back-pill">Python</span>
                                            <span class="dm-back-pill">FastAPI</span>
                                            <span class="dm-back-pill">Docker</span>
                                        </div>
                                        <a href="{{ route('projects.index') }}" class="dm-back-action-btn" aria-label="Explore projects">
                                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="7" y1="17" x2="17" y2="7"></line><polyline points="7 7 17 7 17 17"></polyline></svg>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </article>

                    </div>
                </div>
            </div>

            <!-- Right Hanging Slot (Ananya Roy - Developer Focus) -->
            <div class="dm-hang-slot dm-hang-right" data-slot="2" data-thread-len="38" data-base-rot="1.6" data-base-y="0" tabindex="0" aria-label="Developer Review by Ananya Roy — press Enter or hover to flip">
                <span class="dm-hang-dot" aria-hidden="true"></span>
                <span class="dm-hang-thread" style="height: 38px;" aria-hidden="true"></span>
                <div class="dm-hang-pivot">
                    <span class="dm-hang-clip" aria-hidden="true"></span>
                    <aside class="dm-testimonial-card dm-card-side dm-card-right dm-flip-card" id="testCardSideRight">
                        <div class="dm-flip-inner">
                            <div class="dm-flip-face dm-flip-front">
                                <div class="dm-card-accent-bar bar-dev"></div>
                                <div class="dm-card-header">
                                    <div class="dm-card-quote-icon">
                                        <svg width="22" height="22" viewBox="0 0 24 24" fill="currentColor">
                                            <path d="M14.017 21v-7.391c0-5.704 3.731-9.57 8.983-10.609l.995 2.151c-2.432.917-3.995 3.638-3.995 5.849h4v10h-9.983zm-14.017 0v-7.391c0-5.704 3.748-9.57 9-10.609l.996 2.151c-2.433.917-3.996 3.638-3.996 5.849h3.983v10h-9.983z"/>
                                        </svg>
                                    </div>
                                    <div class="dm-card-rating" aria-label="{{ $dynRight ? $dynRight->rating : 5 }} out of 5 stars">
                                        @for($s = 1; $s <= 5; $s++)
                                            <span style="{{ $dynRight && $s > $dynRight->rating ? 'opacity:0.25;' : '' }}">★</span>
                                        @endfor
                                    </div>
                                </div>
                                <blockquote class="dm-card-quote">
                                    “{{ $dynRight ? $dynRight->comment : 'DevMarket Lite gives developers a place to turn useful side projects into products while showcasing the technologies behind them.' }}”
                                </blockquote>
                                <div class="dm-card-tech-tags">
                                    @if($dynRight && $dynRight->project && $dynRight->project->technologies->count() > 0)
                                        @foreach($dynRight->project->technologies->take(3) as $tech)
                                            <span class="dm-tech-pill">{{ $tech->name }}</span>
                                        @endforeach
                                    @else
                                        <span class="dm-tech-pill">React</span>
                                        <span class="dm-tech-pill">Node.js</span>
                                        <span class="dm-tech-pill">Tailwind</span>
                                    @endif
                                </div>
                                <div class="dm-card-footer">
                                    @php
                                        $rightName = $dynRight?->buyer?->name ?? 'Ananya Roy';
                                        $rightInitials = collect(explode(' ', trim($rightName)))->filter()->map(fn($p) => strtoupper(substr($p, 0, 1)))->take(2)->implode('');
                                    @endphp
                                    <div class="dm-avatar-circle avatar-dev" aria-hidden="true">
                                        <span>{{ $rightInitials ?: 'AR' }}</span>
                                    </div>
                                    <div class="dm-author-info">
                                        <h4 class="dm-author-name">{{ $rightName }}</h4>
                                        <p class="dm-author-role">{{ $dynRight?->project?->title ?? 'Independent Developer' }}</p>
                                    </div>
                                    <span class="dm-badge-type {{ $dynRight ? 'badge-buyer' : 'badge-dev' }}">{{ $dynRight ? 'Buyer' : 'Developer' }}</span>
                                </div>
                            </div>
                            <div class="dm-flip-face dm-flip-back">
                                <div class="dm-back-top">
                                    <div class="dm-avatar-circle dm-back-avatar" aria-hidden="true"><span>{{ $rightInitials ?: 'AR' }}</span></div>
                                    <div class="dm-back-author">
                                        <strong>{{ $rightName }}</strong>
                                        <span>{{ $dynRight?->project?->title ?? 'Independent Developer' }}</span>
                                    </div>
                                </div>
                                <p class="dm-back-quote">“{{ $dynRight ? $dynRight->comment : 'DevMarket Lite gives developers a place to turn useful side projects into products while showcasing the technologies behind them.' }}”</p>
                                <div class="dm-back-bottom">
                                    <div class="dm-back-tags">
                                        @if($dynRight && $dynRight->project && $dynRight->project->technologies->count() > 0)
                                            @foreach($dynRight->project->technologies->take(3) as $tech)
                                                <span class="dm-back-pill">{{ $tech->name }}</span>
                                            @endforeach
                                        @else
                                            <span class="dm-back-pill">React</span>
                                            <span class="dm-back-pill">Node.js</span>
                                            <span class="dm-back-pill">Tailwind</span>
                                        @endif
                                    </div>
                                    <a href="{{ $dynRight?->project ? route('project.show', $dynRight->project->slug) : route('projects.index') }}" class="dm-back-action-btn" aria-label="View project">
                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="7" y1="17" x2="17" y2="7"></line><polyline points="7 7 17 7 17 17"></polyline></svg>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </aside>
                </div>
            </div>

        </div>

        <!-- Interactive Pagination Indicators -->
        <nav class="dm-testimonial-controls text-center" aria-label="Testimonial Navigation">
            <div class="dm-testimonial-indicators" role="tablist">
                <button type="button" class="dm-testimonial-dot active" role="tab" aria-selected="true" aria-label="Show testimonial 1: Sneha Chatterjee" data-index="0">
                    <span class="dot-inner"></span>
                </button>
                <button type="button" class="dm-testimonial-dot" role="tab" aria-selected="false" aria-label="Show testimonial 2: Arjun Mehta" data-index="1">
                    <span class="dot-inner"></span>
                </button>
                <button type="button" class="dm-testimonial-dot" role="tab" aria-selected="false" aria-label="Show testimonial 3: Vikram Karmakar" data-index="2">
                    <span class="dot-inner"></span>
                </button>
            </div>
        </nav>

        <!-- Subtle Community Trust Micro Element -->
        <div class="dm-testimonial-trust text-center">
            <div class="dm-trust-badge">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
                    <polyline points="9 12 11 14 15 10"/>
                </svg>
                <span class="dm-trust-primary">Real projects. Real developers. Real ideas.</span>
                <span class="dm-trust-sep">•</span>
                <span class="dm-trust-secondary">Built for Developers &amp; Buyers</span>
            </div>
        </div>

    </div>
</section>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const wrap = document.getElementById('dmProjectCarouselWrap');
    const track = document.getElementById('dmProjectGrid');
    const prevBtn = document.getElementById('dmCarouselPrev');
    const nextBtn = document.getElementById('dmCarouselNext');
    const progressBar = document.getElementById('dmCarouselProgressBar');

    if (!wrap || !track || !prevBtn || !nextBtn || !progressBar) return;

    function updateCarouselUI() {
        const isDesktop = window.innerWidth >= 992;
        if (!isDesktop) {
            wrap.classList.remove('can-scroll-left', 'can-scroll-right', 'is-not-scrollable');
            return;
        }

        const maxScroll = Math.max(0, track.scrollWidth - track.clientWidth);
        const isScrollable = maxScroll > 4;

        wrap.classList.toggle('is-not-scrollable', !isScrollable);
        wrap.classList.toggle('can-scroll-left', isScrollable && track.scrollLeft > 4);
        wrap.classList.toggle('can-scroll-right', isScrollable && track.scrollLeft < maxScroll - 4);

        prevBtn.disabled = !isScrollable || track.scrollLeft <= 4;
        nextBtn.disabled = !isScrollable || track.scrollLeft >= maxScroll - 4;

        if (isScrollable) {
            const visibleRatio = Math.max(0.2, Math.min(1, track.clientWidth / track.scrollWidth));
            const progress = Math.max(0, Math.min(1, track.scrollLeft / maxScroll));
            const barWidthPct = visibleRatio * 100;
            const maxTranslatePct = ((100 - barWidthPct) / barWidthPct) * 100;
            progressBar.style.width = barWidthPct.toFixed(2) + '%';
            progressBar.style.transform = 'translateX(' + (progress * maxTranslatePct).toFixed(2) + '%)';
        }
    }

    function scrollByCard(direction) {
        const firstCard = track.querySelector('.dm-project-col:not(.d-none)');
        const step = firstCard ? firstCard.getBoundingClientRect().width + 24 : track.clientWidth / 3;
        track.scrollBy({ left: direction * step, behavior: 'smooth' });
    }

    prevBtn.addEventListener('click', function () { scrollByCard(-1); });
    nextBtn.addEventListener('click', function () { scrollByCard(1); });

    track.addEventListener('scroll', updateCarouselUI, { passive: true });
    window.addEventListener('resize', updateCarouselUI);

    document.querySelectorAll('.dm-project-filter-btn, #dmResetFilterBtn').forEach(function (btn) {
        btn.addEventListener('click', function () {
            track.scrollTo({ left: 0, behavior: 'smooth' });
            setTimeout(updateCarouselUI, 120);
        });
    });

    updateCarouselUI();
});
</script>
@endpush

