/**
 * DevMarket Lite - About Page Interactive Animations
 * Uses GSAP 3.12+ (loaded globally) with graceful fallbacks
 * File: public/assets/js/about.js
 */

document.addEventListener('DOMContentLoaded', () => {
    const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    if (prefersReducedMotion) return;

    // 1. Hero Subtle Mouse Parallax on Studio Stage
    const studioStage = document.getElementById('aboutStudioStage');
    const terminalWindow = document.querySelector('.studio-terminal-window');
    const productCard = document.querySelector('.studio-product-card');
    const floatPills = document.querySelectorAll('.studio-float-pill');

    if (studioStage && (terminalWindow || productCard)) {
        studioStage.addEventListener('mousemove', (e) => {
            const rect = studioStage.getBoundingClientRect();
            const relX = (e.clientX - rect.left) / rect.width - 0.5;
            const relY = (e.clientY - rect.top) / rect.height - 0.5;

            if (terminalWindow) {
                const moveX = relX * -12;
                const moveY = relY * -12;
                terminalWindow.style.transform = `translate3d(${moveX}px, ${moveY}px, 0) rotate(-1.5deg)`;
            }

            if (productCard) {
                const moveX = relX * 18;
                const moveY = relY * 18;
                productCard.style.transform = `translate3d(${moveX}px, ${moveY}px, 0) rotate(2deg)`;
            }

            floatPills.forEach((pill, idx) => {
                const factor = (idx % 2 === 0 ? 1 : -1) * 15;
                const pX = relX * factor;
                const pY = relY * factor;
                pill.style.transform = `translate3d(${pX}px, ${pY}px, 0)`;
            });
        });

        studioStage.addEventListener('mouseleave', () => {
            if (terminalWindow) {
                terminalWindow.style.transform = 'translate3d(0, 0, 0) rotate(-1.5deg)';
            }
            if (productCard) {
                productCard.style.transform = 'translate3d(0, 0, 0) rotate(2deg)';
            }
            floatPills.forEach((pill) => {
                pill.style.transform = 'translate3d(0, 0, 0)';
            });
        });
    }

    // 2. Scroll Reveal Animations with GSAP ScrollTrigger
    if (typeof gsap !== 'undefined' && typeof ScrollTrigger !== 'undefined') {
        gsap.registerPlugin(ScrollTrigger);

        // Hero Left Entrance
        gsap.from('.about-hero-badge, .about-hero-title, .about-hero-subtitle, .about-hero-highlights, .about-hero-actions, .about-metric-card', {
            opacity: 0,
            y: 28,
            duration: 0.8,
            stagger: 0.1,
            ease: 'power3.out'
        });

        // Hero Right Studio Stage Entrance
        gsap.from('.studio-terminal-window, .studio-product-card, .studio-float-pill', {
            opacity: 0,
            scale: 0.92,
            y: 35,
            duration: 1,
            stagger: 0.15,
            delay: 0.2,
            ease: 'back.out(1.2)'
        });

        // Staggered Sections Cards
        const sections = [
            '.about-problem-card',
            '.about-timeline-step',
            '.about-hub-card',
            '.about-vision-card'
        ];

        sections.forEach(selector => {
            const elements = document.querySelectorAll(selector);
            if (elements.length) {
                gsap.from(elements, {
                    scrollTrigger: {
                        trigger: elements[0].closest('section'),
                        start: 'top 80%',
                    },
                    opacity: 0,
                    y: 28,
                    duration: 0.6,
                    stagger: 0.08,
                    ease: 'power2.out'
                });
            }
        });
    }

    // 3. Interactive Role Switcher in Unified Marketplace Section
    const hubTabs = document.querySelectorAll('.about-hub-tab');
    const hubCols = document.querySelectorAll('.about-hub-col');

    if (hubTabs.length && hubCols.length) {
        hubTabs.forEach(tab => {
            tab.addEventListener('click', () => {
                const filter = tab.getAttribute('data-role-filter');

                hubTabs.forEach(t => {
                    t.classList.remove('active');
                    t.setAttribute('aria-selected', 'false');
                });
                tab.classList.add('active');
                tab.setAttribute('aria-selected', 'true');

                hubCols.forEach(col => {
                    const cardRole = col.getAttribute('data-role-card');
                    if (filter === 'all' || filter === cardRole) {
                        col.classList.remove('is-dimmed');
                        if (window.innerWidth < 992 && filter !== 'all') {
                            col.style.display = 'block';
                        } else if (window.innerWidth < 992) {
                            col.style.display = 'block';
                        }
                    } else {
                        col.classList.add('is-dimmed');
                        if (window.innerWidth < 992) {
                            col.style.display = 'none';
                        }
                    }
                });
            });
        });
    }
});
