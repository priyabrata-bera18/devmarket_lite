/**
 * DevMarket Lite - Hero Section, Orbit System & Global Custom Cursor
 * Technologies: GSAP 3.12+, Vanilla JavaScript, 3D Trigonometric Matrix Physics
 * File: public/assets/js/index.js
 */

// Global cursor state and hero mouse offsets for layered parallax
const cursorState = {
    mouse: { x: -100, y: -100 },
    dot: { x: -100, y: -100 },
    ring: { x: -100, y: -100 },
    aura: { x: -100, y: -100 },
    heroOffset: { x: 0, y: 0 },
    heroTarget: { x: 0, y: 0 },
    isHeroHovered: false
};

document.addEventListener('DOMContentLoaded', () => {
    // Accessibility check: respect reduced motion preferences
    const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    if (prefersReducedMotion) {
        initReducedMotionState();
        initProjectFilters(); // Keep filtering fully functional even with reduced motion
        initTechnologyFilters();
        initTechnologySelection();
        initHowItWorks(true);
        initSplitSection(true);
        initTestimonials(true);
        return;
    }

    // Initialize full interactive developer workstation ecosystem & global custom cursor
    initHeroAnimations();
    initHeroTextRotation();
    initOrbitEcosystem();
    initWorkstationParallax();
    initIdeSimulation();
    initGlobalCustomCursor();
    initTextRevealInteraction();

    // Initialize Featured Projects Section
    initFeaturedProjectsReveal();
    initProjectFilters();
    initProjectCardInteractions();

    // Initialize Technology Explorer Section
    initTechnologyExplorer();

    // Initialize How DevMarket Lite Works Section
    initHowItWorks(false);

    // Initialize Developer + Buyer Split Section
    initSplitSection(false);

    // Initialize Testimonials Section
    initTestimonials(false);
});

/**
 * Static visible layout when reduced motion is preferred
 */
function initReducedMotionState() {
    const rotatingEl = document.getElementById('heroRotatingText');
    if (rotatingEl) {
        rotatingEl.textContent = 'Next Codebase';
        rotatingEl.style.opacity = '1';
        rotatingEl.style.transform = 'none';
    }

    const heroElements = document.querySelectorAll(
        '.dm-title-word, .dm-hero-eyebrow-wrap, .dm-hero-description, .dm-hero-actions, .dm-hero-trust, .dm-laptop-wrap, .dm-workstation-glow, .dm-orbit-guides, .dm-orb, .dm-glyph'
    );
    heroElements.forEach((el) => {
        el.style.opacity = '1';
        el.style.transform = 'none';
        el.style.visibility = 'visible';
    });

    // Make featured projects immediately visible with no scroll reveal
    const featuredElements = document.querySelectorAll(
        '.dm-featured-header, .dm-project-filter-wrap, .dm-project-col, .dm-featured-cta'
    );
    featuredElements.forEach((el) => {
        el.style.opacity = '1';
        el.style.transform = 'none';
        el.style.visibility = 'visible';
    });

    // Place orbit badges statically in a balanced ring around laptop
    const badges = document.querySelectorAll('.dm-orbit-badge');
    const total = badges.length;
    badges.forEach((badge, index) => {
        badge.style.opacity = '1';
        badge.style.visibility = 'visible';
        const angle = (index / total) * 2 * Math.PI;
        const rx = 210;
        const ry = 135;
        const x = rx * Math.cos(angle);
        const y = ry * Math.sin(angle);
        badge.style.transform = `translate(calc(-50% + ${x.toFixed(1)}px), calc(-50% + ${y.toFixed(1)}px))`;
    });
}

/**
 * Coordinated GSAP Entrance Animation Sequence
 */
function initHeroAnimations() {
    if (typeof gsap === 'undefined') {
        console.warn('[DevMarket Lite] GSAP not loaded. Initializing graceful fallback.');
        initReducedMotionState();
        return;
    }

    // Set initial element states for crisp, stutter-free reveals
    gsap.set('.dm-hero-eyebrow-wrap', { opacity: 0, y: 24 });
    gsap.set('.dm-title-word', { yPercent: 115, opacity: 0 });
    gsap.set('.dm-hero-description', { opacity: 0, y: 26 });
    gsap.set('.dm-btn', { opacity: 0, y: 20, scale: 0.94 });
    gsap.set('.dm-trust-item, .dm-trust-divider', { opacity: 0, y: 16 });

    // Workstation Scene Initial States
    gsap.set('.dm-workstation-glow', { opacity: 0, scale: 0.8 });
    gsap.set('.dm-orbit-guides', { opacity: 0, scale: 0.9 });
    gsap.set('.dm-laptop-wrap', { 
        opacity: 0, 
        y: 40, 
        scale: 0.92,
        rotationY: -10,
        rotationX: 8
    });
    gsap.set('.dm-orbit-badge', { opacity: 0, scale: 0.4 });
    gsap.set('.dm-orb', { opacity: 0 });
    gsap.set('.dm-glyph', { opacity: 0, scale: 0.7 });

    // Master Entrance Timeline
    const masterTl = gsap.timeline({
        defaults: { ease: 'power3.out' }
    });

    masterTl
        // Step 1: Background Ambient Glow Orbs Fade In
        .to('.dm-orb-primary', { opacity: 0.85, duration: 1.2 }, 0)
        .to('.dm-orb-secondary', { opacity: 0.75, duration: 1.4 }, 0.15)
        .to('.dm-orb-accent', { opacity: 0.65, duration: 1.4 }, 0.25)

        // Floating Code Glyphs Fade & Float In
        .to('.dm-glyph', {
            opacity: 1,
            scale: 1,
            stagger: 0.08,
            duration: 1.0,
            ease: 'expo.out'
        }, 0.2)

        // Step 2: Eyebrow Badge Slides In (Left side preserved)
        .to('.dm-hero-eyebrow-wrap', {
            opacity: 1,
            y: 0,
            duration: 0.65,
            ease: 'power3.out'
        }, 0.2)

        // Step 3: Main Headline Words Split/Reveal Upward
        .to('.dm-title-word', {
            yPercent: 0,
            opacity: 1,
            stagger: 0.14,
            duration: 0.9,
            ease: 'expo.out'
        }, 0.35)

        // Step 4: Description Fades Upward
        .to('.dm-hero-description', {
            opacity: 1,
            y: 0,
            duration: 0.75,
            ease: 'power3.out'
        }, 0.6)

        // Step 5: CTA Action Buttons Spring Reveal
        .to('.dm-btn', {
            opacity: 1,
            y: 0,
            scale: 1,
            stagger: 0.12,
            duration: 0.65,
            ease: 'back.out(1.4)'
        }, 0.75)

        // Step 6: Trust / Stats Row Elements Reveal
        .to('.dm-trust-item, .dm-trust-divider', {
            opacity: 1,
            y: 0,
            stagger: 0.08,
            duration: 0.6,
            ease: 'power2.out'
        }, 0.9)

        // Step 7: Workstation Glow & Guides Reveal
        .to('.dm-workstation-glow', {
            opacity: 1,
            scale: 1,
            duration: 1.2,
            ease: 'power2.out'
        }, 0.45)
        .to('.dm-orbit-guides', {
            opacity: 1,
            scale: 1,
            duration: 1.0,
            ease: 'power2.out'
        }, 0.55)

        // Step 8: Main Laptop Mockup 3D Spring & Settle
        .to('.dm-laptop-wrap', {
            opacity: 1,
            y: 0,
            scale: 1,
            rotationY: -5,
            rotationX: 4,
            duration: 1.2,
            ease: 'power3.out'
        }, 0.55)

        // Step 9: Surrounding Technology Orbit Badges Pop In
        .to('.dm-orbit-badge', {
            opacity: 1,
            scale: 1,
            stagger: 0.04,
            duration: 0.7,
            ease: 'back.out(1.6)',
            onComplete: startContinuousBreathing
        }, 0.8);
}

/**
 * Dynamic Rotating Headline Phrase System (GSAP Vertical Motion)
 * Loop: Next Codebase -> Dream Project -> Next SaaS -> Ready-Made Project -> Perfect Solution
 */
function initHeroTextRotation() {
    const rotatingEl = document.getElementById('heroRotatingText');
    if (!rotatingEl) return;

    // Prevent duplicate initialization cycles
    if (rotatingEl.dataset.initialized === 'true') return;
    rotatingEl.dataset.initialized = 'true';

    // Respect user's motion preferences
    const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    if (prefersReducedMotion || typeof gsap === 'undefined') {
        rotatingEl.textContent = 'Next Codebase';
        return;
    }

    const wrapperEl = rotatingEl.closest('.dm-hero-rotating-text') || rotatingEl.parentElement;

    const phrases = [
        'Next Codebase',
        'Dream Project',
        'Next SaaS',
        'Ready-Made Project',
        'Perfect Solution'
    ];

    let currentIndex = 0;
    let rotationDelayedCall = null;

    // Off-screen ruler to accurately measure the target text width
    const ruler = document.createElement('span');
    ruler.style.visibility = 'hidden';
    ruler.style.position = 'absolute';
    ruler.style.top = '-9999px';
    ruler.style.left = '-9999px';
    ruler.style.whiteSpace = 'nowrap';
    ruler.style.pointerEvents = 'none';
    const computed = window.getComputedStyle(rotatingEl);
    ruler.style.fontFamily = computed.fontFamily;
    ruler.style.fontSize = computed.fontSize;
    ruler.style.fontWeight = computed.fontWeight || '850';
    ruler.style.letterSpacing = computed.letterSpacing || '-0.02em';
    document.body.appendChild(ruler);

    function getPhraseWidth(text) {
        const computed = window.getComputedStyle(rotatingEl);
        ruler.style.fontFamily = computed.fontFamily;
        ruler.style.fontSize = computed.fontSize;
        ruler.style.fontWeight = computed.fontWeight || '850';
        ruler.style.letterSpacing = computed.letterSpacing || '-0.02em';
        ruler.textContent = text;
        const naturalWidth = Math.ceil(ruler.getBoundingClientRect().width);

        // Constrain width so it never spills outside mobile viewport
        const titleRow = rotatingEl.closest('.dm-title-row') || rotatingEl.closest('.dm-hero-title');
        if (titleRow) {
            const maxWidthAllowed = Math.floor(titleRow.clientWidth * 0.94);
            if (maxWidthAllowed > 80 && naturalWidth > maxWidthAllowed) {
                return maxWidthAllowed;
            }
        }
        return naturalWidth;
    }

    // Set initial width to fit "Next Codebase"
    if (wrapperEl) {
        gsap.set(wrapperEl, { width: getPhraseWidth(phrases[0]) });
    }

    function rotatePhrase() {
        // Step 1: Current phrase moves slightly upward (y: -22) and fades out (opacity: 0)
        gsap.to(rotatingEl, {
            y: -22,
            opacity: 0,
            duration: 0.32,
            ease: 'power2.in',
            onComplete: () => {
                // Advance phrase index in exact specified order
                currentIndex = (currentIndex + 1) % phrases.length;
                const nextText = phrases[currentIndex];
                rotatingEl.textContent = nextText;

                // Animate background pill width to dynamically match new phrase width
                if (wrapperEl) {
                    const targetWidth = getPhraseWidth(nextText);
                    gsap.to(wrapperEl, {
                        width: targetWidth,
                        duration: 0.38,
                        ease: 'power2.out'
                    });
                }

                // Step 2: New phrase enters from slightly below (y: 22) into center (y: 0) and fades in
                gsap.fromTo(rotatingEl,
                    { y: 22, opacity: 0 },
                    {
                        y: 0,
                        opacity: 1,
                        duration: 0.42,
                        ease: 'power3.out',
                        onComplete: () => {
                            // Display duration: ~2.5 seconds before next rotation
                            rotationDelayedCall = gsap.delayedCall(2.5, rotatePhrase);
                        }
                    }
                );
            }
        });
    }

    // Update ruler font size on window resize so width calculations remain precise
    window.addEventListener('resize', () => {
        if (!rotatingEl || !wrapperEl) return;
        const currentStyle = window.getComputedStyle(rotatingEl);
        ruler.style.fontSize = currentStyle.fontSize;
        ruler.style.fontFamily = currentStyle.fontFamily;
        ruler.style.fontWeight = currentStyle.fontWeight;
        ruler.style.letterSpacing = currentStyle.letterSpacing;
        gsap.set(wrapperEl, { width: getPhraseWidth(phrases[currentIndex]) });
    }, { passive: true });

    // Initial phrase displays for ~2.5 seconds before first transition begins
    rotationDelayedCall = gsap.delayedCall(2.5, rotatePhrase);
}

/**
 * Continuous subtle floating/breathing animation for laptop and background glyphs
 */
function startContinuousBreathing() {
    if (typeof gsap === 'undefined') return;

    // Subtle drift on Code Glyphs
    gsap.utils.toArray('.dm-glyph').forEach((glyph, index) => {
        gsap.to(glyph, {
            y: index % 2 === 0 ? -16 : 14,
            x: index % 2 === 0 ? 8 : -8,
            duration: 6 + index * 1.2,
            repeat: -1,
            yoyo: true,
            ease: 'sine.inOut',
            delay: index * 0.3
        });
    });

    // Workstation Glow Subtle Pulse
    gsap.to('#dmWorkstationGlow', {
        scale: 1.08,
        opacity: 0.85,
        duration: 4.8,
        repeat: -1,
        yoyo: true,
        ease: 'sine.inOut'
    });
}

/**
 * SOLAR SYSTEM CONCENTRIC PLANETARY ORBIT ENGINE (Anticlockwise Motion)
 * Tier 1 (Inner Ring - Core Foundation): HTML5, CSS3, JavaScript (~5px mouse parallax)
 * Tier 2 (Middle Ring - Modern Frameworks): React, Vue, Tailwind, Bootstrap, Flutter (~6.5px)
 * Tier 3 (Outer Ring - Backend & Cloud): PHP, Laravel, MySQL, Node, Python, Git (~8px)
 */
function initOrbitEcosystem() {
    const ecosystem = document.getElementById('dmOrbitEcosystem');
    if (!ecosystem) return;

    const badgeEls = Array.from(document.querySelectorAll('.dm-orbit-badge'));
    if (!badgeEls.length) return;

    // SVG orbit guide paths for interactive highlighting
    const ring1 = document.querySelector('.dm-orbit-path.ring-1');
    const ring2 = document.querySelector('.dm-orbit-path.ring-2');
    const ring3 = document.querySelector('.dm-orbit-path.ring-3');

    // Configuration state for each planetary badge
    const badges = badgeEls.map((el) => {
        const track = parseInt(el.getAttribute('data-track') || '1', 10);
        const initAngleDeg = parseFloat(el.getAttribute('data-angle') || '0');
        const initAngleRad = (initAngleDeg * Math.PI) / 180;

        return {
            el,
            track,
            angle: initAngleRad,
            speedMultiplier: 1.0,
            targetSpeed: 1.0,
            isHovered: false
        };
    });

    // Attach hover micro-interactions & track highlighting
    badges.forEach((b) => {
        b.el.addEventListener('mouseenter', () => {
            b.isHovered = true;
            b.targetSpeed = 0.1; // Slow down on hover for easy inspection

            // Highlight the respective orbital track ring
            const targetRing = b.track === 1 ? ring1 : (b.track === 2 ? ring2 : ring3);
            if (targetRing) {
                targetRing.style.strokeWidth = '2.4px';
                targetRing.style.opacity = '0.9';
            }

            if (typeof gsap !== 'undefined') {
                gsap.to(b.el, {
                    scale: 1.18,
                    duration: 0.25,
                    ease: 'power2.out',
                    overwrite: 'auto'
                });
            }
        });

        b.el.addEventListener('mouseleave', () => {
            b.isHovered = false;
            b.targetSpeed = 1.0; // Resume planetary velocity

            // Restore orbital track ring
            const targetRing = b.track === 1 ? ring1 : (b.track === 2 ? ring2 : ring3);
            if (targetRing) {
                targetRing.style.strokeWidth = '';
                targetRing.style.opacity = '';
            }

            if (typeof gsap !== 'undefined') {
                gsap.to(b.el, {
                    scale: 1.0,
                    duration: 0.3,
                    ease: 'power2.out',
                    overwrite: 'auto'
                });
            }
        });
    });

    // Dynamic viewport-responsive concentric radii (Clear of the 360px laptop)
    function getRadii() {
        const width = window.innerWidth;
        if (width >= 1200) {
            return {
                // All speeds are negative for pure ANTICLOCKWISE (counter-clockwise) rotation
                t1: { rx: 225, ry: 145, speed: -0.00039 }, // ~16s period (inner planet)
                t2: { rx: 285, ry: 185, speed: -0.00025 }, // ~25s period (middle planet)
                t3: { rx: 345, ry: 225, speed: -0.00017 }  // ~36s period (outer planet)
            };
        } else if (width >= 992) {
            return {
                t1: { rx: 200, ry: 130, speed: -0.00039 },
                t2: { rx: 250, ry: 165, speed: -0.00025 },
                t3: { rx: 300, ry: 200, speed: -0.00017 }
            };
        } else if (width >= 768) {
            return {
                t1: { rx: 170, ry: 110, speed: -0.00035 },
                t2: { rx: 215, ry: 140, speed: -0.00022 },
                t3: { rx: 260, ry: 170, speed: -0.00015 }
            };
        } else {
            // Mobile: compact orbits safely constrained
            return {
                t1: { rx: 120, ry: 75, speed: -0.00030 },
                t2: { rx: 155, ry: 95, speed: -0.00020 },
                t3: { rx: 190, ry: 115, speed: -0.00014 }
            };
        }
    }

    let radii = getRadii();
    window.addEventListener('resize', () => {
        radii = getRadii();
    }, { passive: true });

    // GSAP Ticker for smooth 60/120fps anticlockwise planetary loop with subtle parallax shift
    gsap.ticker.add((time, deltaTime) => {
        const dt = Math.min(deltaTime, 50);

        badges.forEach((b) => {
            b.speedMultiplier += (b.targetSpeed - b.speedMultiplier) * 0.1;

            let rx = radii.t1.rx;
            let ry = radii.t1.ry;
            let speed = radii.t1.speed;

            if (b.track === 1) {
                rx = radii.t1.rx;
                ry = radii.t1.ry;
                speed = radii.t1.speed;
            } else if (b.track === 2) {
                rx = radii.t2.rx;
                ry = radii.t2.ry;
                speed = radii.t2.speed;
            } else if (b.track === 3) {
                rx = radii.t3.rx;
                ry = radii.t3.ry;
                speed = radii.t3.speed;
            }

            // Anticlockwise orbital increment
            b.angle += speed * dt * b.speedMultiplier;

            // Pure concentric solar-system planetary coordinates
            const baseX = rx * Math.cos(b.angle);
            const baseY = ry * Math.sin(b.angle);

            // Atmospheric mouse parallax shift (Inner: 5px, Outer: 8px)
            const shiftAmount = b.track === 1 ? 5 : (b.track === 2 ? 6.5 : 8);
            const shiftX = cursorState.heroOffset.x * shiftAmount;
            const shiftY = cursorState.heroOffset.y * (shiftAmount * 0.7);

            const x = baseX + shiftX;
            const y = baseY + shiftY;

            // 3D Depth Layering:
            // When y > 0: in front of laptop (foreground) -> zIndex: 16, full scale & opacity
            // When y < 0: behind laptop (background) -> zIndex: 3, slightly scaled down & lower opacity
            const normY = Math.max(-1, Math.min(1, y / ry));

            if (!b.isHovered) {
                const depthScale = 0.94 + 0.12 * ((normY + 1) / 2);
                const depthOpacity = 0.78 + 0.22 * ((normY + 1) / 2);
                b.el.style.opacity = depthOpacity.toFixed(2);
                b.el.style.transform = `translate(calc(-50% + ${x.toFixed(1)}px), calc(-50% + ${y.toFixed(1)}px)) scale(${depthScale.toFixed(2)})`;
            } else {
                b.el.style.opacity = '1';
                b.el.style.transform = `translate(calc(-50% + ${x.toFixed(1)}px), calc(-50% + ${y.toFixed(1)}px)) scale(1.18)`;
            }

            // Set Z-index relative to laptop (laptop has z-index: 6)
            b.el.style.zIndex = b.isHovered ? '60' : (y >= 0 ? '16' : '3');
        });
    });
}

/**
 * 3D Mouse Parallax on Developer Workstation
 * Moves laptop by 3px, ambient glow by 10px, with smooth tilt in cursor direction
 */
function initWorkstationParallax() {
    const hero = document.getElementById('hero');
    const laptopWrap = document.getElementById('dmLaptopWrap');
    const workstationGlow = document.getElementById('dmWorkstationGlow');
    const spotlight = document.getElementById('dmHeroSpotlight');

    if (!hero || !laptopWrap) return;

    const LERP_FACTOR = 0.08;
    const MAX_TILT_X = 6;  // Degrees pitch
    const MAX_TILT_Y = 8;  // Degrees yaw
    const LAPTOP_SHIFT = 3.5; // ~3px movement for laptop

    function handleHeroMouseMove(e) {
        if (window.innerWidth < 768) return;

        cursorState.isHeroHovered = true;
        const rect = hero.getBoundingClientRect();
        const centerX = rect.left + rect.width / 2;
        const centerY = rect.top + rect.height / 2;

        cursorState.heroTarget.x = (e.clientX - centerX) / (rect.width / 2);
        cursorState.heroTarget.y = (e.clientY - centerY) / (rect.height / 2);

        // Update spotlight position relative to hero
        if (spotlight) {
            const spotX = e.clientX - rect.left;
            const spotY = e.clientY - rect.top;
            spotlight.style.transform = `translate3d(${spotX}px, ${spotY}px, 0)`;
            spotlight.style.opacity = '1';
        }
    }

    function handleHeroMouseLeave() {
        cursorState.isHeroHovered = false;
        cursorState.heroTarget.x = 0;
        cursorState.heroTarget.y = 0;
        if (spotlight) spotlight.style.opacity = '0';
    }

    function updateParallax() {
        if (window.innerWidth >= 768) {
            // Smooth linear interpolation for hero offsets
            cursorState.heroOffset.x += (cursorState.heroTarget.x - cursorState.heroOffset.x) * LERP_FACTOR;
            cursorState.heroOffset.y += (cursorState.heroTarget.y - cursorState.heroOffset.y) * LERP_FACTOR;

            // Laptop translates subtly by ~3px in cursor direction
            const transX = cursorState.heroOffset.x * LAPTOP_SHIFT;
            const transY = cursorState.heroOffset.y * (LAPTOP_SHIFT * 0.7);

            // Laptop tilts in 3D perspective toward the mouse position
            const rotateX = 3 + (-cursorState.heroOffset.y * MAX_TILT_X);
            const rotateY = -4 + (cursorState.heroOffset.x * MAX_TILT_Y);

            laptopWrap.style.transform = `perspective(1200px) rotateY(${rotateY.toFixed(2)}deg) rotateX(${rotateX.toFixed(2)}deg) translate3d(${transX.toFixed(1)}px, ${transY.toFixed(1)}px, 0)`;

            // Ambient background glow tracks cursor by ~10px
            if (workstationGlow) {
                const gx = -50 + cursorState.heroOffset.x * 10;
                const gy = -50 + cursorState.heroOffset.y * 8;
                workstationGlow.style.transform = `translate(${gx.toFixed(1)}%, ${gy.toFixed(1)}%) scale(1.05)`;
            }
        }

        requestAnimationFrame(updateParallax);
    }

    hero.addEventListener('mousemove', handleHeroMouseMove, { passive: true });
    hero.addEventListener('mouseleave', handleHeroMouseLeave);

    updateParallax();
}

/**
 * GLOBAL CUSTOM CURSOR SYSTEM (Ultra-Stylish & High-Tech)
 * Precision Lens Core + Aerodynamic Velocity Morphing Ring + Luminous Atmospheric Aura
 */
function initGlobalCustomCursor() {
    // Only initialize on desktop / devices with fine pointer (mouse)
    const isPointerFine = window.matchMedia('(hover: hover) and (pointer: fine)').matches;
    if (!isPointerFine) return;

    const aura = document.getElementById('dmCursorAura');
    const ring = document.getElementById('dmCursorRing');
    const dot = document.getElementById('dmCursorDot');
    if (!dot || !ring) return;

    let isVisible = false;
    const RING_LERP = 0.32;
    const AURA_LERP = 0.16;

    let prevRingX = -100;
    let prevRingY = -100;
    let smoothSpeed = 0;
    let smoothAngle = 0;

    // Track cursor coordinates across entire viewport
    window.addEventListener('mousemove', (e) => {
        cursorState.mouse.x = e.clientX;
        cursorState.mouse.y = e.clientY;
        cursorState.dot.x = e.clientX;
        cursorState.dot.y = e.clientY;

        // Instantly position the dot directly without waiting for next rAF frame
        dot.style.transform = `translate3d(${e.clientX}px, ${e.clientY}px, 0)`;

        if (!isVisible) {
            isVisible = true;
            dot.style.opacity = '1';
            ring.style.opacity = '1';
            if (aura) aura.style.opacity = '1';
            // Snap ring & aura to cursor on initial entry so they don't slide in from offscreen
            cursorState.ring.x = e.clientX;
            cursorState.ring.y = e.clientY;
            prevRingX = e.clientX;
            prevRingY = e.clientY;
            if (aura) {
                cursorState.aura.x = e.clientX;
                cursorState.aura.y = e.clientY;
            }
        }
    }, { passive: true });

    // Handle cursor leaving / entering window
    document.addEventListener('mouseleave', () => {
        isVisible = false;
        dot.style.opacity = '0';
        ring.style.opacity = '0';
        if (aura) aura.style.opacity = '0';
    });

    document.addEventListener('mouseenter', () => {
        isVisible = true;
        dot.style.opacity = '1';
        ring.style.opacity = '1';
        if (aura) aura.style.opacity = '1';
    });

    // Handle Active Click State
    window.addEventListener('mousedown', () => {
        ring.classList.add('is-active');
        dot.classList.add('is-active');
        if (aura) aura.classList.add('is-active');
    });

    window.addEventListener('mouseup', () => {
        ring.classList.remove('is-active');
        dot.classList.remove('is-active');
        if (aura) aura.classList.remove('is-active');
    });

    // Interactive & Text Hover Elements Delegation
    const interactiveSelector = `
        a, 
        button, 
        .dm-btn, 
        .dm-orbit-badge, 
        .nav-link, 
        .dropdown-item, 
        .category-item,
        .dm-title-sticker-box,
        .dm-title-sticker-pill,
        .dm-hero-eyebrow-v2,
        .form-control,
        [role="button"],
        .dm-ide-tab,
        .dm-tree-item,
        .dm-trust-item,
        .dm-project-card,
        .dm-project-filter-btn,
        .dm-tech-badge,
        .dm-card-anchor,
        .dm-cta-btn,
        .badge,
        .btn
    `;

    document.addEventListener('mouseover', (e) => {
        const target = e.target.closest(interactiveSelector);
        if (target) {
            ring.classList.add('is-hovering');
            dot.classList.add('is-hovering');
            if (aura) aura.classList.add('is-hovering');
        }
    }, { passive: true });

    document.addEventListener('mouseout', (e) => {
        const target = e.target.closest(interactiveSelector);
        if (target) {
            const related = e.relatedTarget;
            if (!related || !target.contains(related)) {
                ring.classList.remove('is-hovering');
                dot.classList.remove('is-hovering');
                if (aura) aura.classList.remove('is-hovering');
            }
        }
    }, { passive: true });

    // Subtle Magnetic Interaction for CTA Buttons
    initMagneticButtons();

    // 60/120fps Cursor Position & Velocity-Based Morphing Loop
    function renderCursor() {
        if (isVisible) {
            // 1. Central Dot follows instantly for razor-sharp targeting
            cursorState.dot.x = cursorState.mouse.x;
            cursorState.dot.y = cursorState.mouse.y;

            // 2. Trailing Ring follows with elastic inertia
            cursorState.ring.x += (cursorState.mouse.x - cursorState.ring.x) * RING_LERP;
            cursorState.ring.y += (cursorState.mouse.y - cursorState.ring.y) * RING_LERP;

            // 3. Ambient Atmospheric Aura floats lazily behind
            if (aura) {
                cursorState.aura.x += (cursorState.mouse.x - cursorState.aura.x) * AURA_LERP;
                cursorState.aura.y += (cursorState.mouse.y - cursorState.aura.y) * AURA_LERP;
                aura.style.transform = `translate3d(${cursorState.aura.x.toFixed(1)}px, ${cursorState.aura.y.toFixed(1)}px, 0)`;
            }

            // 4. Calculate Velocity & Elastic Morphing Stretch
            const vx = cursorState.ring.x - prevRingX;
            const vy = cursorState.ring.y - prevRingY;
            prevRingX = cursorState.ring.x;
            prevRingY = cursorState.ring.y;

            const instSpeed = Math.sqrt(vx * vx + vy * vy);
            smoothSpeed += (instSpeed - smoothSpeed) * 0.22;

            if (instSpeed > 0.4) {
                const targetAngle = Math.atan2(vy, vx) * (180 / Math.PI);
                smoothAngle += (targetAngle - smoothAngle) * 0.25;
            }

            // Dynamic aerodynamic stretch along velocity vector
            const stretch = Math.min(smoothSpeed * 0.038, 0.42);
            const scaleX = 1 + stretch;
            const scaleY = 1 - stretch * 0.65;

            // Apply transforms
            dot.style.transform = `translate3d(${cursorState.dot.x}px, ${cursorState.dot.y}px, 0)`;
            ring.style.transform = `translate3d(${cursorState.ring.x.toFixed(1)}px, ${cursorState.ring.y.toFixed(1)}px, 0) rotate(${smoothAngle.toFixed(1)}deg) scale(${scaleX.toFixed(3)}, ${scaleY.toFixed(3)})`;
        }

        requestAnimationFrame(renderCursor);
    }

    requestAnimationFrame(renderCursor);
}

/**
 * Subtle Magnetic Button Interaction (2-4px displacement)
 */
function initMagneticButtons() {
    const magneticBtns = document.querySelectorAll('.dm-btn');
    if (!magneticBtns.length) return;

    magneticBtns.forEach((btn) => {
        btn.addEventListener('mousemove', (e) => {
            const rect = btn.getBoundingClientRect();
            const btnCenterX = rect.left + rect.width / 2;
            const btnCenterY = rect.top + rect.height / 2;

            // Calculate subtle displacement (capped at 3.5px)
            const deltaX = (e.clientX - btnCenterX) * 0.12;
            const deltaY = (e.clientY - btnCenterY) * 0.12;
            const clampedX = Math.max(-3.5, Math.min(3.5, deltaX));
            const clampedY = Math.max(-3.0, Math.min(3.0, deltaY));

            if (typeof gsap !== 'undefined') {
                gsap.to(btn, {
                    x: clampedX,
                    y: clampedY,
                    duration: 0.25,
                    ease: 'power2.out',
                    overwrite: 'auto'
                });
            }
        });

        btn.addEventListener('mouseleave', () => {
            if (typeof gsap !== 'undefined') {
                gsap.to(btn, {
                    x: 0,
                    y: 0,
                    duration: 0.5,
                    ease: 'elastic.out(1, 0.4)',
                    overwrite: 'auto'
                });
            }
        });
    });
}

/**
 * IDE Screen Coding Simulation & Active Terminal Status Updates
 */
function initIdeSimulation() {
    const termCmdEl = document.querySelector('.term-cmd');
    const termMsgEl = document.querySelector('.term-msg');
    if (!termCmdEl || !termMsgEl) return;

    // Realistic developer workflow cycle
    const terminalLogs = [
        {
            cmd: '<span class="prompt-sym">$</span> php artisan devmarket:serve --hot',
            msg: '✓ 142 modules compiled in 18ms • Ready at <span class="term-link">http://localhost:8000</span>'
        },
        {
            cmd: '<span class="prompt-sym">$</span> git commit -m "feat: real-time developer marketplace engine"',
            msg: '[main 7f8a92c] 6 files changed, 248 insertions(+) • Clean working tree'
        },
        {
            cmd: '<span class="prompt-sym">$</span> php artisan test --filter=MarketplaceEngineTest',
            msg: 'PASS Tests\\Feature\\MarketplaceTest • 18 passed (0.24s)'
        },
        {
            cmd: '<span class="prompt-sym">$</span> npm run build -- --mode=production',
            msg: '✓ Built 38 client bundles in 194ms • Optimized for global CDN'
        }
    ];

    let logIndex = 0;

    // Periodically cycle terminal state every 6.5s to show alive development
    setInterval(() => {
        logIndex = (logIndex + 1) % terminalLogs.length;
        const current = terminalLogs[logIndex];

        if (typeof gsap !== 'undefined') {
            gsap.to([termCmdEl, termMsgEl], {
                opacity: 0,
                y: -3,
                duration: 0.3,
                onComplete: () => {
                    termCmdEl.innerHTML = current.cmd;
                    termMsgEl.innerHTML = current.msg;
                    gsap.to([termCmdEl, termMsgEl], {
                        opacity: 1,
                        y: 0,
                        duration: 0.4,
                        stagger: 0.08,
                        ease: 'power2.out'
                    });
                }
            });
        } else {
            termCmdEl.innerHTML = current.cmd;
            termMsgEl.innerHTML = current.msg;
        }
    }, 6500);
}

/**
 * ==========================================================================
 * PREMIUM MOUSE-FOLLOWING TEXT REVEAL INTERACTION
 * ==========================================================================
 * Renders an animated developer code texture strictly clipped INSIDE
 * the letters of target words ("Sell Projects" & "Discover").
 * 
 * Mechanics:
 * 1. Tracks cursor coordinates relative to the bounding box of target words.
 * 2. Employs fluid Linear Interpolation (LERP = 0.16) for smooth inertia delay.
 * 3. Drives a feathered radial mask via CSS custom properties (--reveal-x, --reveal-y, --reveal-opacity).
 * 4. Integrates seamlessly with global custom cursor (.is-reveal-hover).
 * 5. Automatically adapts radius to viewport and respects prefers-reduced-motion.
 */
function initTextRevealInteraction() {
    const isPointerFine = window.matchMedia('(hover: hover) and (pointer: fine)').matches;
    const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    if (!isPointerFine || prefersReducedMotion) return;

    const targets = document.querySelectorAll('.dm-text-reveal-target');
    if (!targets.length) return;

    const cursorRing = document.getElementById('dmCursorRing');
    const cursorDot = document.getElementById('dmCursorDot');

    // State per target element
    const items = Array.from(targets).map((el) => ({
        el,
        rect: el.getBoundingClientRect(),
        currentX: 0,
        currentY: 0,
        targetX: 0,
        targetY: 0,
        opacity: 0,
        targetOpacity: 0,
        isHovered: false,
        isNear: false
    }));

    // Update bounding rects on resize and scroll
    function updateRects() {
        items.forEach((item) => {
            item.rect = item.el.getBoundingClientRect();
        });
    }
    window.addEventListener('resize', updateRects, { passive: true });
    window.addEventListener('scroll', updateRects, { passive: true });

    // Track mouse across viewport with proximity buffer
    const PROXIMITY_MARGIN = 40; // px

    window.addEventListener('mousemove', (e) => {
        const mouseX = e.clientX;
        const mouseY = e.clientY;
        let anyHovered = false;

        items.forEach((item) => {
            const r = item.rect;
            const insideX = mouseX >= r.left && mouseX <= r.right;
            const insideY = mouseY >= r.top && mouseY <= r.bottom;

            const nearX = mouseX >= (r.left - PROXIMITY_MARGIN) && mouseX <= (r.right + PROXIMITY_MARGIN);
            const nearY = mouseY >= (r.top - PROXIMITY_MARGIN) && mouseY <= (r.bottom + PROXIMITY_MARGIN);

            if (insideX && insideY) {
                item.isHovered = true;
                item.isNear = true;
                item.targetOpacity = 1;
                // Target position relative to element top-left
                item.targetX = mouseX - r.left;
                item.targetY = mouseY - r.top;
                anyHovered = true;
            } else if (nearX && nearY) {
                item.isHovered = false;
                item.isNear = true;
                item.targetOpacity = 0.28; // Subtle proximity glow
                item.targetX = Math.max(0, Math.min(r.width, mouseX - r.left));
                item.targetY = Math.max(0, Math.min(r.height, mouseY - r.top));
            } else {
                item.isHovered = false;
                item.isNear = false;
                item.targetOpacity = 0;
            }
        });

        // Global cursor integration: enhance reticle over reveal targets
        if (cursorRing && cursorDot) {
            if (anyHovered) {
                cursorRing.classList.add('is-reveal-hover');
                cursorDot.classList.add('is-reveal-hover');
            } else {
                cursorRing.classList.remove('is-reveal-hover');
                cursorDot.classList.remove('is-reveal-hover');
            }
        }
    }, { passive: true });

    // When mouse leaves window, fade all reveals smoothly
    document.addEventListener('mouseleave', () => {
        items.forEach((item) => {
            item.isHovered = false;
            item.isNear = false;
            item.targetOpacity = 0;
        });
        if (cursorRing && cursorDot) {
            cursorRing.classList.remove('is-reveal-hover');
            cursorDot.classList.remove('is-reveal-hover');
        }
    });

    // 60/120fps LERP Render Loop
    const LERP_SPEED = 0.16;
    const OPACITY_SPEED = 0.12;

    function renderReveal() {
        items.forEach((item) => {
            // Smooth position interpolation
            item.currentX += (item.targetX - item.currentX) * LERP_SPEED;
            item.currentY += (item.targetY - item.currentY) * LERP_SPEED;

            // Smooth opacity transition
            item.opacity += (item.targetOpacity - item.opacity) * OPACITY_SPEED;

            // Apply to CSS variables only when visible or transitioning to avoid redundant styles
            if (item.opacity > 0.005 || item.targetOpacity > 0) {
                item.el.style.setProperty('--reveal-x', `${item.currentX.toFixed(1)}px`);
                item.el.style.setProperty('--reveal-y', `${item.currentY.toFixed(1)}px`);
                item.el.style.setProperty('--reveal-opacity', item.opacity.toFixed(3));

                if (item.isHovered && !item.el.classList.contains('is-revealed')) {
                    item.el.classList.add('is-revealed');
                } else if (!item.isHovered && item.el.classList.contains('is-revealed')) {
                    item.el.classList.remove('is-revealed');
                }
            } else if (item.opacity <= 0.005 && item.opacity !== 0) {
                item.opacity = 0;
                item.el.style.setProperty('--reveal-opacity', '0');
                item.el.classList.remove('is-revealed');
            }
        });

        requestAnimationFrame(renderReveal);
    }

    renderReveal();
}

/**
 * ==========================================================================
 * FEATURED PROJECTS: GSAP SCROLL REVEAL
 * ==========================================================================
 * Gracefully reveals section header, category filters, project cards (staggered),
 * and bottom CTA once when scrolled into view using ScrollTrigger.
 */
function initFeaturedProjectsReveal() {
    const section = document.getElementById('featured-projects');
    if (!section) return;

    // Check if GSAP is available
    if (typeof gsap === 'undefined') return;

    // Register ScrollTrigger if available
    if (typeof ScrollTrigger !== 'undefined') {
        gsap.registerPlugin(ScrollTrigger);

        const header = section.querySelector('.dm-featured-header');
        const filterWrap = section.querySelector('.dm-project-filter-wrap');
        const cards = section.querySelectorAll('.dm-project-col');
        const cta = section.querySelector('.dm-featured-cta');

        // Set initial state
        if (header) gsap.set(header, { opacity: 0, y: 35 });
        if (filterWrap) gsap.set(filterWrap, { opacity: 0, y: 25 });
        if (cards.length) gsap.set(cards, { opacity: 0, y: 45 });
        if (cta) gsap.set(cta, { opacity: 0, y: 30 });

        // Create ScrollTrigger timeline
        const tl = gsap.timeline({
            scrollTrigger: {
                trigger: section,
                start: 'top 82%',
                once: true
            }
        });

        if (header) {
            tl.to(header, {
                opacity: 1,
                y: 0,
                duration: 0.7,
                ease: 'power2.out'
            });
        }

        if (filterWrap) {
            tl.to(filterWrap, {
                opacity: 1,
                y: 0,
                duration: 0.5,
                ease: 'power2.out'
            }, '-=0.4');
        }

        if (cards.length) {
            tl.to(cards, {
                opacity: 1,
                y: 0,
                duration: 0.75,
                stagger: 0.14,
                ease: 'power2.out'
            }, '-=0.3');
        }

        if (cta) {
            tl.to(cta, {
                opacity: 1,
                y: 0,
                duration: 0.6,
                ease: 'power2.out'
            }, '-=0.35');
        }
    } else {
        // Fallback if ScrollTrigger is not present: IntersectionObserver
        const observer = new IntersectionObserver((entries, obs) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    const header = section.querySelector('.dm-featured-header');
                    const filterWrap = section.querySelector('.dm-project-filter-wrap');
                    const cards = section.querySelectorAll('.dm-project-col');
                    const cta = section.querySelector('.dm-featured-cta');

                    if (header) {
                        header.style.opacity = '1';
                        header.style.transform = 'none';
                    }
                    if (filterWrap) {
                        filterWrap.style.opacity = '1';
                        filterWrap.style.transform = 'none';
                    }
                    cards.forEach((c) => {
                        c.style.opacity = '1';
                        c.style.transform = 'none';
                    });
                    if (cta) {
                        cta.style.opacity = '1';
                        cta.style.transform = 'none';
                    }
                    obs.disconnect();
                }
            });
        }, { threshold: 0.15 });

        observer.observe(section);
    }
}

/**
 * ==========================================================================
 * FEATURED PROJECTS: FRONTEND CATEGORY / STACK FILTERING
 * ==========================================================================
 * Seamlessly filters sample cards by technology tag with smooth opacity/scale transitions.
 */
function initProjectFilters() {
    const filterBtns = document.querySelectorAll('.dm-project-filter-btn');
    const cols = document.querySelectorAll('.dm-project-col');
    const emptyState = document.getElementById('dmFilterEmpty');
    const resetBtn = document.getElementById('dmResetFilterBtn');

    if (!filterBtns.length || !cols.length) return;

    filterBtns.forEach((btn) => {
        btn.addEventListener('click', () => {
            const filter = btn.getAttribute('data-filter');

            // Update active state
            filterBtns.forEach((b) => {
                b.classList.remove('active');
                b.setAttribute('aria-selected', 'false');
            });
            btn.classList.add('active');
            btn.setAttribute('aria-selected', 'true');

            let visibleCount = 0;

            cols.forEach((col) => {
                const techList = (col.getAttribute('data-tech') || '').toLowerCase();
                const targetFilter = filter.toLowerCase();

                const isMatch = (targetFilter === 'all') || techList.includes(targetFilter);

                if (isMatch) {
                    visibleCount++;
                    col.style.display = '';

                    if (typeof gsap !== 'undefined') {
                        gsap.fromTo(col, 
                            { opacity: 0, scale: 0.94, y: 15 },
                            { opacity: 1, scale: 1, y: 0, duration: 0.38, ease: 'power2.out' }
                        );
                    } else {
                        col.style.opacity = '1';
                        col.style.transform = 'none';
                    }
                } else {
                    if (typeof gsap !== 'undefined') {
                        gsap.to(col, {
                            opacity: 0,
                            scale: 0.92,
                            duration: 0.22,
                            ease: 'power2.in',
                            onComplete: () => {
                                col.style.display = 'none';
                            }
                        });
                    } else {
                        col.style.display = 'none';
                    }
                }
            });

            // Toggle empty state if no matches
            if (emptyState) {
                if (visibleCount === 0) {
                    emptyState.classList.remove('d-none');
                    if (typeof gsap !== 'undefined') {
                        gsap.fromTo(emptyState, { opacity: 0, y: 20 }, { opacity: 1, y: 0, duration: 0.4 });
                    }
                } else {
                    emptyState.classList.add('d-none');
                }
            }
        });
    });

    // Reset filter button inside empty state
    if (resetBtn) {
        resetBtn.addEventListener('click', () => {
            const allBtn = document.querySelector('.dm-project-filter-btn[data-filter="all"]');
            if (allBtn) allBtn.click();
        });
    }
}

/**
 * ==========================================================================
 * FEATURED PROJECTS: CARD MICRO-INTERACTIONS & PERSPECTIVE TILT
 * ==========================================================================
 * Adds subtle aerodynamic perspective movement to project mockup windows on hover.
 */
function initProjectCardInteractions() {
    const isPointerFine = window.matchMedia('(hover: hover) and (pointer: fine)').matches;
    const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    if (!isPointerFine || prefersReducedMotion) return;

    const cards = document.querySelectorAll('.dm-project-card');

    cards.forEach((card) => {
        card.addEventListener('mousemove', (e) => {
            const rect = card.getBoundingClientRect();
            const x = (e.clientX - rect.left) / rect.width;
            const y = (e.clientY - rect.top) / rect.height;

            // Gentle high-end subtle 3D card tilt
            const tiltX = (y - 0.5) * -1.8;
            const tiltY = (x - 0.5) * 2.2;

            card.style.transform = `perspective(1000px) rotateX(${tiltX.toFixed(1)}deg) rotateY(${tiltY.toFixed(1)}deg) translateY(-4px)`;
        }, { passive: true });

        card.addEventListener('mouseleave', () => {
            card.style.transform = '';
        });
    });
}

/**
 * ==========================================================================
 * TECHNOLOGY EXPLORER SECTION: DATASET & INTERACTIVE ECOSYSTEM
 * ==========================================================================
 * Architecture: Clean dataset easy to populate from Laravel database,
 * interactive category filtering, live spotlight synchronization,
 * GSAP ScrollTrigger reveals, subtle floating physics, and mouse parallax.
 */

const technologiesData = {
    laravel: {
        name: "Laravel",
        category: "PHP Framework",
        type: "Backend Framework",
        description: "Build powerful web applications with an elegant, expressive syntax and comprehensive ecosystem.",
        projects: "24+ Projects",
        rating: "4.9 / 5.0 ★",
        badgeColor: "#ffe4e6",
        accentColor: "#f43f5e",
        highlight1: "Production-ready boilerplate & clean architecture",
        highlight2: "Authentication, queues, caching & ORM included",
        iconSvg: `<svg width="28" height="28" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5"/></svg>`
    },
    react: {
        name: "React",
        category: "Frontend UI",
        type: "JavaScript Library",
        description: "Build fast, interactive user interfaces with reusable component-based architecture and robust ecosystem.",
        projects: "18+ Projects",
        rating: "4.9 / 5.0 ★",
        badgeColor: "#e0f2fe",
        accentColor: "#0284c7",
        highlight1: "Modern hooks, state machines & lightning-fast rendering",
        highlight2: "Next.js & Vite ready client and server templates",
        iconSvg: `<svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><ellipse cx="12" cy="12" rx="10" ry="4"></ellipse><ellipse cx="12" cy="12" rx="10" ry="4" transform="rotate(60 12 12)"></ellipse><ellipse cx="12" cy="12" rx="10" ry="4" transform="rotate(120 12 12)"></ellipse><circle cx="12" cy="12" r="1.5" fill="currentColor"></circle></svg>`
    },
    python: {
        name: "Python",
        category: "Backend / AI",
        type: "General Purpose",
        description: "Power modern web backends, automation scripts, machine learning models and AI orchestration workflows.",
        projects: "15+ Projects",
        rating: "4.8 / 5.0 ★",
        badgeColor: "#fef3c7",
        accentColor: "#d97706",
        highlight1: "FastAPI, Django & AI pipeline integrations",
        highlight2: "Ready-to-use vector embeddings & automation scripts",
        iconSvg: `<svg width="28" height="28" viewBox="0 0 24 24" fill="currentColor"><circle cx="9" cy="9" r="2"/><circle cx="15" cy="15" r="2"/><path d="M12 2a5 5 0 0 0-5 5v2h6V7a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v4a1 1 0 0 1-1 1h-2v2h2a5 5 0 0 0 5-5V7a5 5 0 0 0-5-5h-6z"/></svg>`
    },
    vue: {
        name: "Vue.js",
        category: "Frontend UI",
        type: "Progressive Framework",
        description: "An approachable, performant and versatile framework for building modern reactive web applications.",
        projects: "12+ Projects",
        rating: "4.8 / 5.0 ★",
        badgeColor: "#dcfce7",
        accentColor: "#16a34a",
        highlight1: "Composition API, Pinia state & Vue Router setups",
        highlight2: "Ultra-lean bundle size and gentle learning curve",
        iconSvg: `<svg width="28" height="28" viewBox="0 0 24 24" fill="currentColor"><polygon points="12 21 1 2 5.5 2 12 13 18.5 2 23 2 12 21"/></svg>`
    },
    nodejs: {
        name: "Node.js",
        category: "Backend Runtime",
        type: "JavaScript Runtime",
        description: "Event-driven asynchronous runtime engineered for scalable network applications and REST/GraphQL microservices.",
        projects: "21+ Projects",
        rating: "4.9 / 5.0 ★",
        badgeColor: "#ecfdf5",
        accentColor: "#059669",
        highlight1: "Express, NestJS & WebSocket realtime servers",
        highlight2: "Comprehensive JWT authentication & API rate limiting",
        iconSvg: `<svg width="28" height="28" viewBox="0 0 24 24" fill="currentColor"><polygon points="12 2 21 7.5 21 16.5 12 22 3 16.5 3 7.5 12 2"></polygon></svg>`
    },
    flutter: {
        name: "Flutter",
        category: "Mobile & Multiplatform",
        type: "UI Software Kit",
        description: "Build natively compiled, beautiful applications for mobile, web, and desktop from a single codebase.",
        projects: "10+ Projects",
        rating: "4.8 / 5.0 ★",
        badgeColor: "#e0f2fe",
        accentColor: "#0284c7",
        highlight1: "Pixel-perfect iOS & Android cross-platform codebases",
        highlight2: "Bloc & Riverpod state management templates",
        iconSvg: `<svg width="28" height="28" viewBox="0 0 24 24" fill="currentColor"><polygon points="14 2 4 12 8 16 18 6 14 2"/><polygon points="8 16 4 20 14 20 18 16 8 16"/></svg>`
    },
    mysql: {
        name: "MySQL",
        category: "Relational Database",
        type: "SQL Data Engine",
        description: "World-class relational database management system trusted by high-concurrency production platforms.",
        projects: "30+ Projects",
        rating: "4.9 / 5.0 ★",
        badgeColor: "#f0fdf4",
        accentColor: "#0284c7",
        highlight1: "Optimized relational schemas & transactional indices",
        highlight2: "Full migration files & database seeding provided",
        iconSvg: `<svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><ellipse cx="12" cy="5" rx="9" ry="3"></ellipse><path d="M21 12c0 1.66-4 3-9 3s-9-1.34-9-3"></path><path d="M3 5v14c0 1.66 4 3 9 3s9-1.34 9-3V5"></path></svg>`
    },
    mongodb: {
        name: "MongoDB",
        category: "Document Database",
        type: "NoSQL Data Store",
        description: "Modern, flexible JSON document database designed for rapid iterations, scalability, and cloud workloads.",
        projects: "14+ Projects",
        rating: "4.7 / 5.0 ★",
        badgeColor: "#d1fae5",
        accentColor: "#10b981",
        highlight1: "Dynamic schemaless architecture & aggregation pipelines",
        highlight2: "Mongoose schemas & index optimizations included",
        iconSvg: `<svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2C12 2 6 8 6 14a6 6 0 0 0 12 0c0-6-6-12-6-12z"></path><path d="M12 2v20"></path></svg>`
    },
    php: {
        name: "PHP 8.3",
        category: "Backend Language",
        type: "Server Scripting",
        description: "Modern PHP with JIT compilation, typed properties, enumerations, and lightning-fast execution speed.",
        projects: "28+ Projects",
        rating: "4.9 / 5.0 ★",
        badgeColor: "#e0e7ff",
        accentColor: "#4338ca",
        highlight1: "Strict types, attributes & match expressions utilized",
        highlight2: "Composer dependency management and PSR standards",
        iconSvg: `<span style="font-weight:900;font-size:0.9rem;letter-spacing:-0.05em;">PHP</span>`
    },
    javascript: {
        name: "JavaScript",
        category: "Fullstack / Web",
        type: "Core Web Language",
        description: "The core language of the modern web. Powers reactive client interfaces, servers, APIs, and rich web applications.",
        projects: "35+ Projects",
        rating: "4.9 / 5.0 ★",
        badgeColor: "#fef9c3",
        accentColor: "#ca8a04",
        highlight1: "Modern ES6+ syntax, asynchronous promises & modules",
        highlight2: "Universal integration with all frontend and backend libraries",
        iconSvg: `<span style="font-weight:900;font-size:0.85rem;">JS</span>`
    },
    tailwind: {
        name: "Tailwind CSS",
        category: "Frontend Styling",
        type: "Utility-First CSS",
        description: "Utility-first CSS framework packed with classes that can be composed to build any custom design directly in markup.",
        projects: "20+ Projects",
        rating: "4.9 / 5.0 ★",
        badgeColor: "#e0f2fe",
        accentColor: "#06b6d4",
        highlight1: "Bespoke design systems with zero custom stylesheet bloat",
        highlight2: "Dark mode support and responsive utility classes ready",
        iconSvg: `<svg width="28" height="28" viewBox="0 0 24 24" fill="currentColor"><path d="M12 6c-3 0-5.5 1.5-6 4.5 1.5-1 3.5-.5 4.5.5 1 1 1.5 2.5 3.5 2.5 3 0 5.5-1.5 6-4.5-1.5 1-3.5.5-4.5-.5-1-1-1.5-2.5-3.5-2.5z"/></svg>`
    },
    bootstrap: {
        name: "Bootstrap 5",
        category: "Frontend UI",
        type: "Component Framework",
        description: "Powerful, extensible, and feature-packed frontend toolkit for fast, mobile-first responsive layouts.",
        projects: "16+ Projects",
        rating: "4.8 / 5.0 ★",
        badgeColor: "#f3e8ff",
        accentColor: "#7c3aed",
        highlight1: "Flexbox and CSS grid layouts with intuitive utilities",
        highlight2: "Accessible modal dialogs, navbars, and interactive components",
        iconSvg: `<span style="font-weight:900;font-size:1.1rem;">B</span>`
    },
    git: {
        name: "Git & GitHub",
        category: "DevOps & Tools",
        type: "Version Control",
        description: "Distributed version control system and collaboration hub with automated CI/CD workflows and release tracking.",
        projects: "35+ Projects",
        rating: "5.0 / 5.0 ★",
        badgeColor: "#fee2e2",
        accentColor: "#ef4444",
        highlight1: "Comprehensive commit history & modular branch workflows",
        highlight2: "GitHub Actions workflows for automated testing and deploy",
        iconSvg: `<svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><circle cx="18" cy="18" r="3"></circle><circle cx="6" cy="6" r="3"></circle><path d="M13 6h3a2 2 0 0 1 2 2v7"></path><line x1="6" y1="9" x2="6" y2="21"></line></svg>`
    }
};

/**
 * Master initializer for Technology Explorer Section
 */
function initTechnologyExplorer() {
    const explorerEl = document.getElementById('technology-explorer');
    if (!explorerEl) return;

    initTechnologyFilters();
    initTechnologySelection();
    initTechnologyAnimations();
    initTechnologyParallax();
    initTechnologyMarquee();
}

/**
 * Filter functionality: Shows/hides technology cards based on selected category tab
 */
function initTechnologyFilters() {
    const categoryBtns = document.querySelectorAll('.dm-tech-category-btn');
    const cards = document.querySelectorAll('.dm-tech-card');
    if (!categoryBtns.length || !cards.length) return;

    categoryBtns.forEach((btn) => {
        btn.addEventListener('click', (e) => {
            e.preventDefault();
            const category = btn.getAttribute('data-category');

            // Update active state across category pill buttons
            categoryBtns.forEach((b) => {
                b.classList.remove('active');
                b.setAttribute('aria-selected', 'false');
            });
            btn.classList.add('active');
            btn.setAttribute('aria-selected', 'true');

            // Filter technology cards smoothly
            cards.forEach((card) => {
                const cardCategory = card.getAttribute('data-category');
                const isMatch = (category === 'all' || cardCategory === category);

                if (isMatch) {
                    card.classList.remove('dm-card-hidden');
                } else {
                    card.classList.add('dm-card-hidden');
                }
            });

            // If the currently active card is hidden by this filter, activate the first visible matching card
            const currentActive = document.querySelector('.dm-tech-card.dm-card-active');
            if (currentActive && currentActive.classList.contains('dm-card-hidden')) {
                const firstVisible = Array.from(cards).find((c) => !c.classList.contains('dm-card-hidden'));
                if (firstVisible) {
                    selectTechnology(firstVisible.getAttribute('data-tech'));
                }
            }
        });
    });
}

/**
 * Interactive Selection: Updates the Left Information Spotlight Panel
 */
function initTechnologySelection() {
    const cards = document.querySelectorAll('.dm-tech-card');
    if (!cards.length) return;

    cards.forEach((card) => {
        card.addEventListener('click', (e) => {
            e.preventDefault();
            const techKey = card.getAttribute('data-tech');
            selectTechnology(techKey);
        });

        // Hover focus dimming of other cards
        card.addEventListener('mouseenter', () => {
            cards.forEach((c) => {
                if (c !== card) c.classList.add('dm-card-dimmed');
            });
        });

        card.addEventListener('mouseleave', () => {
            cards.forEach((c) => c.classList.remove('dm-card-dimmed'));
        });
    });
}

/**
 * Updates the Spotlight Info Panel with Selected Tech Data
 */
function selectTechnology(techKey) {
    const tech = technologiesData[techKey];
    if (!tech) return;

    // Update active state in ecosystem cards
    const cards = document.querySelectorAll('.dm-tech-card');
    cards.forEach((card) => {
        const isMatch = card.getAttribute('data-tech') === techKey;
        card.classList.toggle('dm-card-active', isMatch);
        card.setAttribute('aria-selected', isMatch ? 'true' : 'false');
    });

    // Animate and update Info Panel Elements
    const iconWrap = document.getElementById('dmTechInfoIcon');
    const categoryEl = document.getElementById('dmTechInfoCategory');
    const titleEl = document.getElementById('dmTechInfoTitle');
    const descEl = document.getElementById('dmTechInfoDesc');
    const projectsEl = document.getElementById('dmTechInfoProjects');
    const ratingEl = document.getElementById('dmTechInfoRating');
    const typeEl = document.getElementById('dmTechInfoType');
    const h1El = document.getElementById('dmTechHighlight1');
    const h2El = document.getElementById('dmTechHighlight2');
    const btnNameEl = document.getElementById('dmTechBtnName');
    const actionBtn = document.getElementById('dmTechFilterActionBtn');

    if (window.gsap) {
        gsap.to('#dmTechInfoPanel', {
            scale: 0.98,
            duration: 0.12,
            ease: 'power1.in',
            onComplete: () => {
                // Populate contents
                if (iconWrap) iconWrap.innerHTML = tech.iconSvg;
                if (categoryEl) categoryEl.textContent = tech.category;
                if (titleEl) titleEl.textContent = tech.name;
                if (descEl) descEl.textContent = tech.description;
                if (projectsEl) projectsEl.textContent = tech.projects;
                if (ratingEl) ratingEl.textContent = tech.rating;
                if (typeEl) typeEl.textContent = tech.type;
                if (h1El) h1El.textContent = tech.highlight1;
                if (h2El) h2El.textContent = tech.highlight2;
                if (btnNameEl) btnNameEl.textContent = tech.name;
                if (actionBtn) {
                    actionBtn.href = `#featured-projects`;
                    actionBtn.setAttribute('data-target-filter', tech.name);
                }

                gsap.to('#dmTechInfoPanel', {
                    scale: 1,
                    duration: 0.28,
                    ease: 'back.out(1.5)',
                    clearProps: 'transform'
                });
            }
        });
    } else {
        if (iconWrap) iconWrap.innerHTML = tech.iconSvg;
        if (categoryEl) categoryEl.textContent = tech.category;
        if (titleEl) titleEl.textContent = tech.name;
        if (descEl) descEl.textContent = tech.description;
        if (projectsEl) projectsEl.textContent = tech.projects;
        if (ratingEl) ratingEl.textContent = tech.rating;
        if (typeEl) typeEl.textContent = tech.type;
        if (h1El) h1El.textContent = tech.highlight1;
        if (h2El) h2El.textContent = tech.highlight2;
        if (btnNameEl) btnNameEl.textContent = tech.name;
    }
}

/**
 * GSAP ScrollTrigger Sequence & Floating Card Physics
 */
function initTechnologyAnimations() {
    if (!window.gsap) return;

    const explorerEl = document.getElementById('technology-explorer');
    if (!explorerEl) return;

    // 1. Entrance Sequence with ScrollTrigger
    if (window.ScrollTrigger) {
        const tl = gsap.timeline({
            scrollTrigger: {
                trigger: '#technology-explorer',
                start: 'top 85%',
                once: true
            }
        });

        tl.from('.dm-tech-eyebrow-wrap', {
            opacity: 0,
            y: 20,
            duration: 0.5,
            ease: 'power3.out'
        })
        .from('.dm-tech-title', {
            opacity: 0,
            y: 25,
            duration: 0.6,
            ease: 'power3.out'
        }, '-=0.35')
        .from('.dm-tech-description', {
            opacity: 0,
            y: 18,
            duration: 0.55,
            ease: 'power3.out'
        }, '-=0.4')
        .from('.dm-tech-categories', {
            opacity: 0,
            y: 18,
            duration: 0.5,
            ease: 'power3.out'
        }, '-=0.35')
        .from('#dmTechInfoPanel', {
            opacity: 0,
            y: 24,
            duration: 0.65,
            ease: 'power3.out',
            clearProps: 'all'
        }, '-=0.3')
        .from('#dmTechCore', {
            scale: 0.75,
            opacity: 0,
            duration: 0.7,
            ease: 'back.out(1.7)'
        }, '-=0.55')
        .from('.dm-tech-orbit', {
            scale: 0.85,
            opacity: 0,
            stagger: 0.1,
            duration: 0.6,
            ease: 'power2.out'
        }, '-=0.5')
        .from('.dm-tech-card', {
            opacity: 0,
            stagger: 0.04,
            duration: 0.5,
            ease: 'power2.out',
            clearProps: 'opacity'
        }, '-=0.45');
    }
}

/**
 * Layered Mouse Parallax for Desktop Viewers
 */
function initTechnologyParallax() {
    const isPointerFine = window.matchMedia('(hover: hover) and (pointer: fine)').matches;
    const isDesktop = window.matchMedia('(min-width: 992px)').matches;
    if (!isPointerFine || !isDesktop || !window.gsap) return;

    const section = document.getElementById('technology-explorer');
    const ecosystem = document.getElementById('dmTechEcosystem');
    const cardsStage = document.getElementById('dmTechCardsStage');
    const core = document.getElementById('dmTechCore');
    if (!section || !ecosystem || !cardsStage) return;

    section.addEventListener('mousemove', (e) => {
        const rect = section.getBoundingClientRect();
        const x = (e.clientX - rect.left) / rect.width - 0.5;
        const y = (e.clientY - rect.top) / rect.height - 0.5;

        gsap.to(core, {
            x: x * 8,
            y: y * 8,
            duration: 0.8,
            ease: 'power1.out',
            overwrite: 'auto'
        });

        gsap.to(cardsStage, {
            x: x * 14,
            y: y * 14,
            duration: 0.9,
            ease: 'power1.out',
            overwrite: 'auto'
        });

        gsap.to('.dm-tech-orbit', {
            x: x * 5,
            y: y * 5,
            duration: 1.1,
            ease: 'power1.out',
            overwrite: 'auto'
        });
    }, { passive: true });

    section.addEventListener('mouseleave', () => {
        gsap.to([core, cardsStage, '.dm-tech-orbit'], {
            x: 0,
            y: 0,
            duration: 0.8,
            ease: 'power2.out'
        });
    });
}

/**
 * Infinite Horizontal Marquee Speed & Interaction Handlers
 */
function initTechnologyMarquee() {
    const wrapper = document.querySelector('.dm-tech-marquee-wrapper');
    const track = document.querySelector('.dm-tech-marquee-track');
    if (!wrapper || !track) return;

    // Direct linking or filter trigger when marquee item is clicked
    const marqueeItems = document.querySelectorAll('.dm-marquee-item');
    marqueeItems.forEach((item) => {
        item.style.cursor = 'pointer';
        item.addEventListener('click', () => {
            const name = item.textContent.trim().split(' ')[0].toLowerCase();
            const matchingCard = document.querySelector(`.dm-tech-card[data-tech="${name}"]`);
            if (matchingCard) {
                matchingCard.click();
                // Smooth scroll to showcase
                const showcase = document.querySelector('.dm-tech-showcase');
                if (showcase) {
                    showcase.scrollIntoView({ behavior: 'smooth', block: 'center' });
                }
            }
        });
    });
}

/* ==========================================================================
   HOW DEVMARKET LITE WORKS - INTERACTIVE WORKFLOW LOGIC
   ========================================================================== */

/**
 * Structured workflow steps for both Buyers and Developers
 */
const dmWorkflows = {
    buyer: {
        steps: [
            {
                step: "01",
                icon: `<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>`,
                title: "Discover Projects",
                description: "Explore software projects built by developers and find solutions that match your needs.",
                visual: `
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
                    </div>`
            },
            {
                step: "02",
                icon: `<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle></svg>`,
                title: "Explore & Preview",
                description: "Review project details, technologies, screenshots and available live demos before buying.",
                visual: `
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
                    </div>`
            },
            {
                step: "03",
                icon: `<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="1" y="4" width="22" height="16" rx="2" ry="2"></rect><line x1="1" y1="10" x2="23" y2="10"></line></svg>`,
                title: "Purchase Securely",
                description: "Choose your project and complete the purchase through the marketplace.",
                visual: `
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
                    </div>`
            },
            {
                step: "04",
                icon: `<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path><polyline points="7 10 12 15 17 10"></polyline><line x1="12" y1="15" x2="12" y2="3"></line></svg>`,
                title: "Download & Build",
                description: "Access your purchased source code and start building immediately.",
                visual: `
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
                    </div>`
            }
        ],
        ctaTitle: "Ready to find your next project?",
        ctaBtnText: "Explore Projects",
        ctaBtnLink: "#featured-projects"
    },
    developer: {
        steps: [
            {
                step: "01",
                icon: `<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="16 18 22 12 16 6"></polyline><polyline points="8 6 2 12 8 18"></polyline></svg>`,
                title: "Create Your Project",
                description: "Build a useful software project that solves a real problem.",
                visual: `
                    <div class="dm-mini-code-editor">
                        <span class="line-1">export default function App() {</span>
                        <span class="line-2">const solution = buildSaaS();</span>
                        <span class="line-3">return &lt;Launch solution={solution} /&gt;;</span>
                        <span>}</span>
                    </div>`
            },
            {
                step: "02",
                icon: `<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path><polyline points="17 8 12 3 7 8"></polyline><line x1="12" y1="3" x2="12" y2="15"></line></svg>`,
                title: "Publish Your Project",
                description: "Add your project details, technology stack, screenshots, demo link and documentation.",
                visual: `
                    <div class="dm-mini-upload-form">
                        <div class="dm-mini-form-row">📁 Drag & drop archive .zip</div>
                        <div class="dm-mini-tags" style="margin-top:2px;">
                            <span class="dm-mini-pill active">Stack: PHP + React</span>
                            <span class="dm-mini-pill">Docs ✓</span>
                        </div>
                    </div>`
            },
            {
                step: "03",
                icon: `<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="1" x2="12" y2="23"></line><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path></svg>`,
                title: "Set Your Price",
                description: "Choose a suitable price for your software project.",
                visual: `
                    <div class="dm-mini-pricing-widget">
                        <div>
                            <div style="font-size:0.62rem; color:#64748b; font-weight:600;">Standard License</div>
                            <div style="font-size:0.58rem; color:#10b981;">100% Payout Rate</div>
                        </div>
                        <span class="dm-mini-pricing-currency">$59</span>
                    </div>`
            },
            {
                step: "04",
                icon: `<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="20" x2="18" y2="10"></line><line x1="12" y1="20" x2="12" y2="4"></line><line x1="6" y1="20" x2="6" y2="14"></line></svg>`,
                title: "Reach Buyers",
                description: "Publish your project on DevMarket Lite and let buyers discover and purchase it.",
                visual: `
                    <div class="dm-mini-analytics-widget">
                        <div class="dm-mini-analytics-header">
                            <span>Sales Velocity</span>
                            <span style="color:#10b981;">+34% this wk</span>
                        </div>
                        <div class="dm-mini-stat-chart" style="height:32px;">
                            <span style="height:35%;"></span>
                            <span style="height:60%;"></span>
                            <span style="height:78%;"></span>
                            <span style="height:100%;"></span>
                        </div>
                    </div>`
            }
        ],
        ctaTitle: "Have something worth selling?",
        ctaBtnText: "Start Selling",
        ctaBtnLink: "#"
    }
};

/**
 * Main initialization entry point for How DevMarket Lite Works
 */
function initHowItWorks(isReducedMotion = false) {
    const section = document.querySelector('.dm-how-it-works');
    if (!section) return;

    initWorkflowSwitcher(isReducedMotion);

    if (!isReducedMotion && typeof gsap !== 'undefined') {
        initWorkflowAnimations();
    }
}

/**
 * Switcher interaction logic (Segmented Control tab toggle)
 */
function initWorkflowSwitcher(isReducedMotion) {
    const tabs = document.querySelectorAll('.dm-workflow-tab');
    const grid = document.getElementById('workflowGrid');
    const ctaTitle = document.getElementById('workflowCtaTitle');
    const ctaBtn = document.getElementById('workflowCtaBtn');
    const ctaText = document.getElementById('workflowCtaText');
    const lineGlow = document.querySelector('.dm-workflow-line-glow');

    if (!tabs.length || !grid) return;

    let currentMode = 'buyer';
    let isTransitioning = false;

    tabs.forEach((tab) => {
        tab.addEventListener('click', () => {
            const selectedMode = tab.dataset.mode;
            if (selectedMode === currentMode || isTransitioning) return;

            // Update tab states & aria
            tabs.forEach((t) => {
                t.classList.remove('active');
                t.setAttribute('aria-selected', 'false');
            });
            tab.classList.add('active');
            tab.setAttribute('aria-selected', 'true');

            currentMode = selectedMode;
            switchWorkflowMode(selectedMode, isReducedMotion);
        });

        // Keyboard arrow navigation between tabs
        tab.addEventListener('keydown', (e) => {
            if (e.key === 'ArrowRight' || e.key === 'ArrowDown') {
                e.preventDefault();
                const nextTab = tab.nextElementSibling || tabs[0];
                nextTab.focus();
                nextTab.click();
            } else if (e.key === 'ArrowLeft' || e.key === 'ArrowUp') {
                e.preventDefault();
                const prevTab = tab.previousElementSibling || tabs[tabs.length - 1];
                prevTab.focus();
                prevTab.click();
            }
        });
    });

    function switchWorkflowMode(mode, reducedMotion) {
        const data = dmWorkflows[mode];
        if (!data) return;

        if (reducedMotion || typeof gsap === 'undefined') {
            renderWorkflowGrid(data.steps);
            updateWorkflowCta(data);
            return;
        }

        isTransitioning = true;
        const currentSteps = grid.querySelectorAll('.dm-workflow-step');

        // Smooth fade out & slide up current steps
        gsap.to(currentSteps, {
            opacity: 0,
            y: -15,
            duration: 0.24,
            stagger: 0.03,
            ease: 'power2.in',
            onComplete: () => {
                renderWorkflowGrid(data.steps);
                updateWorkflowCta(data);

                // Reset and re-animate connecting line glow
                if (lineGlow) {
                    lineGlow.style.animation = 'none';
                    lineGlow.offsetHeight; // trigger reflow
                    lineGlow.style.animation = '';
                }

                const newSteps = grid.querySelectorAll('.dm-workflow-step');
                gsap.fromTo(newSteps, 
                    { opacity: 0, y: 22 },
                    {
                        opacity: 1,
                        y: 0,
                        duration: 0.4,
                        stagger: 0.08,
                        ease: 'power3.out',
                        onComplete: () => {
                            isTransitioning = false;
                        }
                    }
                );
            }
        });
    }

    function renderWorkflowGrid(steps) {
        grid.innerHTML = steps.map((s) => `
            <div class="dm-workflow-step" data-step="${s.step}">
                <div class="dm-step-badge-node">
                    <span class="dm-step-node-pulse"></span>
                    <span class="dm-workflow-step-number">${s.step}</span>
                </div>
                <div class="dm-step-card">
                    <div class="dm-workflow-step-icon">
                        ${s.icon}
                    </div>
                    <h3 class="dm-workflow-step-title">${s.title}</h3>
                    <p class="dm-workflow-step-description">${s.description}</p>
                    <div class="dm-workflow-step-visual" aria-hidden="true">
                        ${s.visual}
                    </div>
                </div>
            </div>
        `).join('');
    }

    function updateWorkflowCta(data) {
        if (ctaTitle) ctaTitle.textContent = data.ctaTitle;
        if (ctaText) ctaText.textContent = data.ctaBtnText;
        if (ctaBtn) {
            ctaBtn.setAttribute('href', data.ctaBtnLink);
        }
    }
}

/**
 * GSAP ScrollTrigger Entrance Animation for Section Elements
 */
function initWorkflowAnimations() {
    if (typeof ScrollTrigger === 'undefined') return;

    const section = document.querySelector('.dm-how-it-works');
    if (!section) return;

    const header = section.querySelector('.dm-how-header');
    const switcher = section.querySelector('.dm-workflow-switcher-wrap');
    const track = section.querySelector('.dm-workflow-track');
    const steps = section.querySelectorAll('.dm-workflow-step');
    const cta = section.querySelector('.dm-workflow-cta-wrap');

    // Master Timeline triggered when section enters viewport
    const tl = gsap.timeline({
        scrollTrigger: {
            trigger: section,
            start: 'top 78%',
            toggleActions: 'play none none none'
        }
    });

    if (header) {
        tl.from(header, {
            opacity: 0,
            y: 35,
            duration: 0.65,
            ease: 'power3.out'
        });
    }

    if (switcher) {
        tl.from(switcher, {
            opacity: 0,
            y: 20,
            duration: 0.5,
            ease: 'power2.out'
        }, '-=0.35');
    }

    if (track) {
        tl.from(track, {
            scaleX: 0,
            transformOrigin: 'left center',
            duration: 0.6,
            ease: 'expo.out'
        }, '-=0.25');
    }

    if (steps.length) {
        tl.from(steps, {
            opacity: 0,
            y: 40,
            duration: 0.55,
            stagger: 0.14,
            ease: 'power3.out'
        }, '-=0.3');
    }

    if (cta) {
        tl.from(cta, {
            opacity: 0,
            y: 20,
            duration: 0.45,
            ease: 'power2.out'
        }, '-=0.2');
    }
}

/* ==========================================================================
   DEVELOPER + BUYER SPLIT SECTION - INTERACTIVE GSAP LOGIC
   ========================================================================== */

/**
 * Main initialization entry point for Developer + Buyer Split section
 */
function initSplitSection(isReducedMotion = false) {
    const section = document.querySelector('.dm-split-section');
    if (!section) return;

    if (!isReducedMotion && typeof gsap !== 'undefined') {
        initSplitSectionReveal();
        initSplitPanelInteractions();
        initSplitConnectionAnimation();
    }
}

/**
 * Viewport Entrance Reveal Animation via GSAP ScrollTrigger
 */
function initSplitSectionReveal() {
    if (typeof ScrollTrigger === 'undefined') return;

    const section = document.querySelector('.dm-split-section');
    if (!section) return;

    const header = section.querySelector('.dm-split-header');
    const buyerPanel = section.querySelector('.dm-buyer-panel');
    const devPanel = section.querySelector('.dm-developer-panel');
    const connectionCore = section.querySelector('.dm-connection-core');
    const connectionLines = section.querySelectorAll('.dm-connection-line');
    const bottomWrap = section.querySelector('.dm-split-bottom');

    const tl = gsap.timeline({
        scrollTrigger: {
            trigger: section,
            start: 'top 78%',
            toggleActions: 'play none none none'
        }
    });

    // 1. Header fade up
    if (header) {
        tl.from(header, {
            opacity: 0,
            y: 35,
            duration: 0.65,
            ease: 'power3.out'
        });
    }

    // 2. Both Buyer & Developer panels reveal simultaneously with full clarity (no stagger delay, no dimming)
    if (buyerPanel && devPanel) {
        tl.from([buyerPanel, devPanel], {
            opacity: 0,
            y: 20,
            duration: 0.5,
            ease: 'power2.out',
            clearProps: 'opacity,transform'
        }, '-=0.3');
    }

    // 3. Center Modern VS Badge scales up
    const vsBadge = section.querySelector('.dm-split-vs-badge');
    if (vsBadge) {
        tl.from(vsBadge, {
            scale: 0.6,
            opacity: 0,
            rotation: -10,
            duration: 0.45,
            ease: 'back.out(2)',
            clearProps: 'opacity'
        }, '-=0.3');
    }

    // 4. Feature items entrance
    const featureItems = section.querySelectorAll('.dm-feature-item');
    if (featureItems.length) {
        tl.from(featureItems, {
            opacity: 0,
            x: -6,
            duration: 0.35,
            stagger: 0.03,
            ease: 'power2.out',
            clearProps: 'opacity,transform'
        }, '-=0.25');
    }

    // 5. Bottom message fade
    if (bottomWrap) {
        tl.from(bottomWrap, {
            opacity: 0,
            y: 18,
            duration: 0.5,
            ease: 'power2.out'
        }, '-=0.2');
    }
}

/**
 * Interactive Hover and Subtle Floating UI Animations
 */
function initSplitPanelInteractions() {
    const buyerPanel = document.querySelector('.dm-buyer-panel');
    const devPanel = document.querySelector('.dm-developer-panel');
    const buyerMockup = document.querySelector('.dm-buyer-mockup-card');
    const devMockup = document.querySelector('.dm-dev-mockup-card');
    const floatingChips = document.querySelectorAll('.dm-floating-chip');

    // Subtle continuous floating for UI mockups
    if (buyerMockup && devMockup) {
        gsap.to(buyerMockup, {
            y: -5,
            duration: 3.2,
            repeat: -1,
            yoyo: true,
            ease: 'sine.inOut'
        });

        gsap.to(devMockup, {
            y: 5,
            duration: 3.5,
            repeat: -1,
            yoyo: true,
            ease: 'sine.inOut'
        });
    }

    // Subtle counter-float for micro chips
    if (floatingChips.length) {
        floatingChips.forEach((chip, index) => {
            gsap.to(chip, {
                y: index % 2 === 0 ? -4 : 4,
                duration: 2.8 + index * 0.3,
                repeat: -1,
                yoyo: true,
                ease: 'sine.inOut'
            });
        });
    }

    // Responsive panel focus highlights
    if (buyerPanel && devPanel) {
        buyerPanel.addEventListener('mouseenter', () => {
            gsap.to(buyerPanel.querySelector('.dm-panel-ambient-aura'), { opacity: 1, duration: 0.35 });
        });

        buyerPanel.addEventListener('mouseleave', () => {
            gsap.to(buyerPanel.querySelector('.dm-panel-ambient-aura'), { opacity: 0, duration: 0.35 });
        });

        devPanel.addEventListener('mouseenter', () => {
            gsap.to(devPanel.querySelector('.dm-panel-ambient-aura'), { opacity: 1, duration: 0.35 });
        });

        devPanel.addEventListener('mouseleave', () => {
            gsap.to(devPanel.querySelector('.dm-panel-ambient-aura'), { opacity: 0, duration: 0.35 });
        });
    }
}

/**
 * Continuous Modern "VS" Element Breathing Animation
 */
function initSplitConnectionAnimation() {
    const vsBadge = document.querySelector('.dm-split-vs-badge');
    if (!vsBadge) return;

    // Gentle micro breathing pulse on the VS badge
    gsap.to(vsBadge, {
        scale: 1.06,
        duration: 2.4,
        repeat: -1,
        yoyo: true,
        ease: 'sine.inOut'
    });
}

/* ==========================================================================
   TESTIMONIALS SECTION — HANGING PENDULUM & 3D FLIP PHYSICS
   ========================================================================== */

/**
 * Tweakable Animation Constants for Hanging Testimonials
 */
const TESTIMONIAL_ANIM_CONFIG = {
    SWAY_AMPLITUDE_DEG: [2.1, 1.6, 2.4], // ±1.5° to ±3°
    SWAY_TRANSLATE_X_PX: 3,               // ±3px horizontal drift
    SWAY_PERIODS_S: [4.5, 5.5, 6.5],      // Distinct periods per card
    SWAY_PHASES: [0.0, 2.1, 4.2],         // Phase offsets so cards never sync
    SPRING_STIFFNESS: 120,
    SPRING_DAMPING: 10,
    SPRING_MASS: 1,
    HOVER_LIFT_Y_PX: -8,
    HOVER_SCALE: 1.03,
    FLIP_DELAY_MS: 150,
    FLIP_DURATION_S: 0.7,
    NEIGHBOR_PUSH_X_PX: 14,
    NEIGHBOR_ROT_DEG: 3,
    MAX_CURSOR_ANGLE_DEG: 12,
    STRING_SAG_BASE: 42,                  // 14 + 28px quadratic sag
    STRING_WOBBLE_AMP: 3,                 // ±3px sag wobble
    ENTRANCE_STAGGER_MS: 120,
    GRADIENT_COLORS: ['#3b82f6', '#8b5cf6', '#ec4899'],
};

/**
 * Main initialization entry point for Testimonials section
 */
function initTestimonials(isReducedMotion = false) {
    const section = document.querySelector('.dm-testimonials-section');
    if (!section) return;

    const prefersReduced =
        isReducedMotion ||
        (window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches);

    if (prefersReduced) {
        initTestimonialStaticFallback();
        return;
    }

    initHangingTestimonialsPhysics(section);
}

/**
 * Hanging Pendulum Physics, Entrance Reveal, 3D Flip & Carousel
 */
function initHangingTestimonialsPhysics(section) {
    const stage = document.getElementById('testimonialStage');
    const stringPath = document.getElementById('dmHangingStringPath');
    const codeChip = document.getElementById('testCodeChip');
    const slots = Array.from(section.querySelectorAll('.dm-hang-slot'));
    if (!stage || slots.length === 0) return;

    const isTouchDevice = () =>
        window.matchMedia('(hover: none)').matches || 'ontouchstart' in window && window.innerWidth <= 992;

    // Per-slot physics state
    const states = slots.map((slot, idx) => {
        const pivot = slot.querySelector('.dm-hang-pivot');
        const baseRot = parseFloat(slot.dataset.baseRot || '0');
        const baseY = parseFloat(slot.dataset.baseY || '0');

        // Start above for entrance drop
        slot.style.opacity = '0';
        slot.style.transform = `translate3d(0, ${baseY - 60}px, 0)`;

        return {
            idx,
            slot,
            pivot,
            baseRot,
            baseY,
            angle: 0,
            vel: 0,
            targetAngle: 0,
            pushX: 0,
            pushXVel: 0,
            targetPushX: 0,
            liftY: 0,
            liftYVel: 0,
            targetLiftY: 0,
            scale: 1,
            scaleVel: 0,
            targetScale: 1,
            hovered: false,
            flipTimer: null,
        };
    });

    // Helper: set flipped state on active card inside slot
    function setSlotFlipped(state, flipped) {
        const activeFlip =
            state.slot.querySelector('.dm-flip-card.active') ||
            state.slot.querySelector('.dm-flip-card');
        if (activeFlip) {
            activeFlip.classList.toggle('is-flipped', flipped);
        }
    }

    // Helper: trigger neighbor push (desktop only)
    function updateNeighbors(hoveredIdx) {
        if (isTouchDevice() || window.innerWidth <= 992) return;
        states.forEach((st, i) => {
            if (hoveredIdx === null) {
                st.targetPushX = 0;
                st.targetAngle = 0;
            } else if (i < hoveredIdx) {
                st.targetPushX = -TESTIMONIAL_ANIM_CONFIG.NEIGHBOR_PUSH_X_PX;
                st.targetAngle = -TESTIMONIAL_ANIM_CONFIG.NEIGHBOR_ROT_DEG;
            } else if (i > hoveredIdx) {
                st.targetPushX = TESTIMONIAL_ANIM_CONFIG.NEIGHBOR_PUSH_X_PX;
                st.targetAngle = TESTIMONIAL_ANIM_CONFIG.NEIGHBOR_ROT_DEG;
            } else {
                st.targetPushX = 0;
                st.targetAngle = 0;
            }
        });
    }

    // Hover, Tap & Keyboard Interactions
    states.forEach((st) => {
        st.slot.addEventListener('mouseenter', () => {
            if (isTouchDevice()) return;
            st.hovered = true;
            st.slot.classList.add('is-hovered');
            st.targetLiftY = TESTIMONIAL_ANIM_CONFIG.HOVER_LIFT_Y_PX;
            st.targetScale = TESTIMONIAL_ANIM_CONFIG.HOVER_SCALE;
            st.vel += (st.idx === 0 ? 1 : -1) * 42; // damped spring swing impulse
            updateNeighbors(st.idx);

            clearTimeout(st.flipTimer);
            st.flipTimer = setTimeout(() => {
                if (st.hovered) setSlotFlipped(st, true);
            }, TESTIMONIAL_ANIM_CONFIG.FLIP_DELAY_MS);
        });

        st.slot.addEventListener('mouseleave', () => {
            if (isTouchDevice()) return;
            st.hovered = false;
            st.slot.classList.remove('is-hovered');
            clearTimeout(st.flipTimer);
            setSlotFlipped(st, false);
            st.targetLiftY = 0;
            st.targetScale = 1;
            updateNeighbors(null);
        });

        // Touch tap to toggle flip
        st.slot.addEventListener('click', (e) => {
            if (e.target.closest('a')) return;
            if (!isTouchDevice()) return;
            const activeFlip =
                st.slot.querySelector('.dm-flip-card.active') ||
                st.slot.querySelector('.dm-flip-card');
            if (activeFlip) {
                activeFlip.classList.toggle('is-flipped');
                st.vel += 28;
            }
        });

        // Keyboard accessibility: focus flips, blur/Esc flips back
        st.slot.addEventListener('focus', () => {
            st.slot.classList.add('is-hovered');
            st.targetLiftY = TESTIMONIAL_ANIM_CONFIG.HOVER_LIFT_Y_PX;
            st.targetScale = TESTIMONIAL_ANIM_CONFIG.HOVER_SCALE;
            setSlotFlipped(st, true);
        });

        st.slot.addEventListener('blur', () => {
            st.slot.classList.remove('is-hovered');
            st.targetLiftY = 0;
            st.targetScale = 1;
            setSlotFlipped(st, false);
        });

        st.slot.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                setSlotFlipped(st, false);
                st.slot.blur();
            } else if (e.key === 'Enter' || e.key === ' ') {
                e.preventDefault();
                const activeFlip =
                    st.slot.querySelector('.dm-flip-card.active') ||
                    st.slot.querySelector('.dm-flip-card');
                if (activeFlip) activeFlip.classList.toggle('is-flipped');
            }
        });
    });

    // Cursor velocity angular impulse on nearest card
    let lastMouseX = null;
    let lastMouseTime = 0;
    stage.addEventListener('mousemove', (e) => {
        if (isTouchDevice()) return;
        const now = performance.now();
        if (lastMouseX !== null && now - lastMouseTime > 0) {
            const dx = e.clientX - lastMouseX;
            const dt = Math.max(8, now - lastMouseTime);
            const vx = dx / dt; // px/ms

            // Find nearest slot
            let nearest = null;
            let minDist = Infinity;
            states.forEach((st) => {
                const rect = st.slot.getBoundingClientRect();
                const cx = rect.left + rect.width / 2;
                const d = Math.abs(e.clientX - cx);
                if (d < minDist) {
                    minDist = d;
                    nearest = st;
                }
            });

            if (nearest && minDist < 260) {
                nearest.vel = Math.max(-90, Math.min(90, nearest.vel + vx * 18));
            }
        }
        lastMouseX = e.clientX;
        lastMouseTime = now;
    }, { passive: true });

    // Entrance Animation via IntersectionObserver (plays once)
    let entered = false;
    if (stringPath) {
        const len = stringPath.getTotalLength ? stringPath.getTotalLength() : 1220;
        stringPath.style.strokeDasharray = `${len}`;
        stringPath.style.strokeDashoffset = `${len}`;
    }

    function playEntrance() {
        if (entered) return;
        entered = true;

        if (stringPath) {
            stringPath.style.transition = 'stroke-dashoffset 0.8s cubic-bezier(0.22, 1, 0.36, 1)';
            stringPath.style.strokeDashoffset = '0';
        }

        states.forEach((st, idx) => {
            setTimeout(() => {
                st.slot.style.transition = 'opacity 0.55s ease, transform 0.75s cubic-bezier(0.22, 1, 0.36, 1)';
                st.slot.style.opacity = '1';
                st.slot.style.transform = `translate3d(0, ${st.baseY}px, 0)`;
                st.angle = idx % 2 === 0 ? 6 : -6;
                st.vel = idx % 2 === 0 ? -38 : 38;
                setTimeout(() => {
                    st.slot.style.transition = '';
                }, 800);
            }, 220 + idx * TESTIMONIAL_ANIM_CONFIG.ENTRANCE_STAGGER_MS);
        });
    }

    if ('IntersectionObserver' in window) {
        const observer = new IntersectionObserver(
            (entries) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        playEntrance();
                        observer.disconnect();
                    }
                });
            },
            { threshold: 0.3 }
        );
        observer.observe(section);
    } else {
        playEntrance();
    }

    // 60fps requestAnimationFrame Spring + Idle Pendulum Loop
    let lastFrame = performance.now();
    function tick(now) {
        const dt = Math.min(0.032, (now - lastFrame) / 1000);
        lastFrame = now;
        const t = now / 1000;

        const k = TESTIMONIAL_ANIM_CONFIG.SPRING_STIFFNESS;
        const c = TESTIMONIAL_ANIM_CONFIG.SPRING_DAMPING;
        const m = TESTIMONIAL_ANIM_CONFIG.SPRING_MASS;

        let stringWobbleSum = 0;

        states.forEach((st) => {
            const period = TESTIMONIAL_ANIM_CONFIG.SWAY_PERIODS_S[st.idx] || 5.5;
            const phase = TESTIMONIAL_ANIM_CONFIG.SWAY_PHASES[st.idx] || 0;
            const amp = TESTIMONIAL_ANIM_CONFIG.SWAY_AMPLITUDE_DEG[st.idx] || 2.0;

            const swayWave = Math.sin((2 * Math.PI * t) / period + phase);
            const idleAngle = st.hovered ? 0 : swayWave * amp;
            const idleX = st.hovered ? 0 : swayWave * TESTIMONIAL_ANIM_CONFIG.SWAY_TRANSLATE_X_PX;

            // Damped spring for angle
            const angleForce = -k * (st.angle - st.targetAngle) - c * st.vel;
            st.vel += (angleForce / m) * dt;
            st.angle += st.vel * dt;

            // Clamp total angle to ±MAX_CURSOR_ANGLE_DEG
            const maxDeg = TESTIMONIAL_ANIM_CONFIG.MAX_CURSOR_ANGLE_DEG;
            const totalRot = Math.max(-maxDeg, Math.min(maxDeg, st.baseRot + idleAngle + st.angle));

            // Damped spring for neighbor push X
            const pushForce = -k * (st.pushX - st.targetPushX) - c * st.pushXVel;
            st.pushXVel += (pushForce / m) * dt;
            st.pushX += st.pushXVel * dt;

            // Damped spring for hover lift Y
            const liftForce = -k * (st.liftY - st.targetLiftY) - c * st.liftYVel;
            st.liftYVel += (liftForce / m) * dt;
            st.liftY += st.liftYVel * dt;

            // Damped spring for scale
            const scaleForce = -k * (st.scale - st.targetScale) - c * st.scaleVel;
            st.scaleVel += (scaleForce / m) * dt;
            st.scale += st.scaleVel * dt;

            if (st.pivot) {
                st.pivot.style.transform = `translate3d(${(idleX + st.pushX).toFixed(2)}px, ${st.liftY.toFixed(2)}px, 0) rotate(${totalRot.toFixed(2)}deg) scale(${st.scale.toFixed(4)})`;
            }

            stringWobbleSum += swayWave;
        });

        // Subtle string sag wobble (±3px) synced with cards
        if (stringPath && entered) {
            const sag =
                TESTIMONIAL_ANIM_CONFIG.STRING_SAG_BASE +
                (stringWobbleSum / states.length) * TESTIMONIAL_ANIM_CONFIG.STRING_WOBBLE_AMP;
            stringPath.setAttribute('d', `M 0,14 Q 600,${sag.toFixed(2)} 1200,14`);
        }

        // Decorative workflow.ts code chip float (±10px)
        if (codeChip) {
            const chipY = Math.sin(t * 1.1) * 10;
            const chipRot = Math.cos(t * 0.8) * 1.5;
            codeChip.style.transform = `translate3d(0, ${chipY.toFixed(2)}px, 0) rotate(${chipRot.toFixed(2)}deg)`;
        }

        requestAnimationFrame(tick);
    }

    requestAnimationFrame(tick);

    // Carousel Dots + Auto-Play with Spring Sway on Slide Change
    initHangingTestimonialSlider(states);
}

/**
 * Featured Slide Carousel with Outward Sway & Spring In
 */
function initHangingTestimonialSlider(states) {
    const wrap = document.getElementById('featuredTestimonialWrap');
    if (!wrap) return;

    const slides = wrap.querySelectorAll('.dm-card-featured');
    const dots = document.querySelectorAll('.dm-testimonial-dot');
    if (slides.length <= 1) return;

    let currentIndex = 0;
    let isTransitioning = false;
    let autoPlayTimer = null;
    let isPaused = false;
    const intervalTime = 5500;

    function goToSlide(nextIndex) {
        if (isTransitioning || nextIndex === currentIndex) return;
        isTransitioning = true;

        const currentSlide = slides[currentIndex];
        const nextSlide = slides[nextIndex];

        dots.forEach((dot, idx) => {
            const isActive = idx === nextIndex;
            dot.classList.toggle('active', isActive);
            dot.setAttribute('aria-selected', isActive ? 'true' : 'false');
        });

        // Sway cards outward when slide changes
        states.forEach((st, idx) => {
            if (idx === 0) st.vel -= 45;
            else if (idx === 2) st.vel += 45;
            else st.vel += 55;
        });

        currentSlide.classList.remove('is-flipped');
        currentSlide.style.transition = 'opacity 0.35s ease, transform 0.35s ease';
        currentSlide.style.opacity = '0';
        currentSlide.style.transform = 'translate3d(-18px, 0, 0) scale(0.96)';

        setTimeout(() => {
            currentSlide.style.display = 'none';
            currentSlide.classList.remove('active');
            currentSlide.style.transition = '';
            currentSlide.style.transform = '';

            nextSlide.style.display = 'block';
            nextSlide.classList.add('active');
            nextSlide.classList.remove('is-flipped');
            nextSlide.style.opacity = '0';
            nextSlide.style.transform = 'translate3d(24px, 0, 0) scale(0.97)';

            requestAnimationFrame(() => {
                nextSlide.style.transition = 'opacity 0.45s ease, transform 0.55s cubic-bezier(0.22, 1, 0.36, 1)';
                nextSlide.style.opacity = '1';
                nextSlide.style.transform = 'translate3d(0, 0, 0) scale(1)';

                setTimeout(() => {
                    nextSlide.style.transition = '';
                    nextSlide.style.transform = '';
                    currentIndex = nextIndex;
                    isTransitioning = false;
                }, 480);
            });
        }, 350);
    }

    function startAutoPlay() {
        stopAutoPlay();
        autoPlayTimer = setInterval(() => {
            if (!isPaused) {
                goToSlide((currentIndex + 1) % slides.length);
            }
        }, intervalTime);
    }

    function stopAutoPlay() {
        if (autoPlayTimer) {
            clearInterval(autoPlayTimer);
            autoPlayTimer = null;
        }
    }

    dots.forEach((dot) => {
        dot.addEventListener('click', () => {
            const targetIdx = parseInt(dot.getAttribute('data-index'), 10);
            if (!isNaN(targetIdx)) {
                goToSlide(targetIdx);
                startAutoPlay();
            }
        });
    });

    const interactiveContainers = [
        wrap,
        document.getElementById('testimonialStage'),
        document.querySelector('.dm-testimonial-controls'),
    ];

    interactiveContainers.forEach((container) => {
        if (!container) return;
        container.addEventListener('mouseenter', () => { isPaused = true; });
        container.addEventListener('mouseleave', () => { isPaused = false; });
        container.addEventListener('focusin', () => { isPaused = true; });
        container.addEventListener('focusout', () => { isPaused = false; });
    });

    startAutoPlay();
}

/**
 * Fallback when reduced motion is preferred (simple fade/scale flip, no sway)
 */
function initTestimonialStaticFallback() {
    const dots = document.querySelectorAll('.dm-testimonial-dot');
    const slides = document.querySelectorAll('.dm-card-featured');
    const slots = document.querySelectorAll('.dm-hang-slot');

    slots.forEach((slot) => {
        const flip = () => {
            const card = slot.querySelector('.dm-flip-card.active') || slot.querySelector('.dm-flip-card');
            if (card) card.classList.add('is-flipped');
        };
        const unflip = () => {
            const card = slot.querySelector('.dm-flip-card.active') || slot.querySelector('.dm-flip-card');
            if (card) card.classList.remove('is-flipped');
        };
        slot.addEventListener('mouseenter', flip);
        slot.addEventListener('mouseleave', unflip);
        slot.addEventListener('focus', flip);
        slot.addEventListener('blur', unflip);
    });

    dots.forEach((dot) => {
        dot.addEventListener('click', () => {
            const targetIdx = parseInt(dot.getAttribute('data-index'), 10);
            slides.forEach((slide, idx) => {
                const isActive = idx === targetIdx;
                slide.style.display = isActive ? 'block' : 'none';
                slide.style.opacity = isActive ? '1' : '0';
                slide.classList.toggle('active', isActive);
            });
            dots.forEach((d, idx) => {
                d.classList.toggle('active', idx === targetIdx);
            });
        });
    });
}


