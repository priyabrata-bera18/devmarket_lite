/**
 * DevMarket Lite - Project Details Interactive Script
 * File: public/assets/js/project-details.js
 */

(function () {
    'use strict';

    function initProjectDetails() {
        const page = document.querySelector('.dm-project-details-page');
        if (!page) return;

        initGSAPAnimations();
        initPurchaseAnchorScroll();
        initInteractiveButtons();
    }

    /**
     * GSAP Animations (Respects prefers-reduced-motion)
     */
    function initGSAPAnimations() {
        const prefersReduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        if (prefersReduced || typeof gsap === 'undefined') return;

        const tl = gsap.timeline({ defaults: { ease: 'power3.out' } });

        // 1. Breadcrumb reveal
        if (document.querySelector('.dm-project-details-breadcrumb-wrap')) {
            tl.from('.dm-project-details-breadcrumb-wrap', {
                opacity: 0,
                y: -10,
                duration: 0.4
            });
        }

        // 2. Hero Preview window reveal
        if (document.querySelector('.dm-project-preview-window')) {
            tl.from('.dm-project-preview-window', {
                opacity: 0,
                scale: 0.96,
                y: 20,
                duration: 0.65
            }, '-=0.2');
        }

        // 3. Hero content fade-up
        if (document.querySelector('.dm-project-details-hero-content')) {
            tl.from('.dm-project-details-eyebrow-wrap', { opacity: 0, y: 15, duration: 0.4 }, '-=0.45')
              .from('.dm-project-details-title', { opacity: 0, y: 20, duration: 0.5 }, '-=0.3')
              .from('.dm-project-details-short-desc', { opacity: 0, y: 15, duration: 0.4 }, '-=0.3')
              .from('.dm-project-details-hero-price-wrap', { opacity: 0, scale: 0.95, duration: 0.4 }, '-=0.25')
              .from('.dm-project-details-hero-actions', { opacity: 0, y: 15, duration: 0.4 }, '-=0.2')
              .from('.dm-project-details-hero-trust', { opacity: 0, y: 10, duration: 0.35 }, '-=0.2');
        }

        // 4. Stagger reveal on main content sections & Purchase Card via ScrollTrigger if available
        if (typeof ScrollTrigger !== 'undefined') {
            gsap.registerPlugin(ScrollTrigger);

            // Information pills stagger
            const infoPills = document.querySelectorAll('.dm-project-info-pill');
            if (infoPills.length > 0) {
                gsap.from(infoPills, {
                    scrollTrigger: {
                        trigger: '.dm-project-info-grid',
                        start: 'top 88%'
                    },
                    opacity: 0,
                    y: 20,
                    stagger: 0.08,
                    duration: 0.5,
                    ease: 'power2.out'
                });
            }

            // Purchase Card entrance
            const purchaseCard = document.querySelector('.dm-project-purchase-card');
            if (purchaseCard) {
                gsap.from(purchaseCard, {
                    scrollTrigger: {
                        trigger: purchaseCard,
                        start: 'top 90%'
                    },
                    opacity: 0,
                    y: 25,
                    duration: 0.6,
                    ease: 'power3.out'
                });
            }

            // Description, Details, Developer cards entrance
            const contentCards = document.querySelectorAll('.dm-project-details-card, .dm-project-developer-card');
            if (contentCards.length > 0) {
                contentCards.forEach((card) => {
                    gsap.from(card, {
                        scrollTrigger: {
                            trigger: card,
                            start: 'top 88%'
                        },
                        opacity: 0,
                        y: 25,
                        duration: 0.55,
                        ease: 'power3.out'
                    });
                });
            }

            // Bottom CTA Card entrance
            const ctaCard = document.querySelector('.dm-project-cta-card');
            if (ctaCard) {
                gsap.from(ctaCard, {
                    scrollTrigger: {
                        trigger: ctaCard,
                        start: 'top 85%'
                    },
                    opacity: 0,
                    scale: 0.97,
                    y: 30,
                    duration: 0.7,
                    ease: 'power3.out'
                });
            }
        }
    }

    /**
     * Smooth scroll to Purchase Card when clicking Hero "Buy This Project" CTA
     */
    function initPurchaseAnchorScroll() {
        const heroBuyBtn = document.getElementById('dmHeroBuyBtn');
        const purchaseCard = document.getElementById('dmProjectPurchaseCard');

        if (heroBuyBtn && purchaseCard) {
            heroBuyBtn.addEventListener('click', function (e) {
                e.preventDefault();
                purchaseCard.scrollIntoView({ behavior: 'smooth', block: 'center' });

                // Subtle attention animation on the purchase card
                purchaseCard.classList.add('dm-purchase-pulse');
                setTimeout(() => {
                    purchaseCard.classList.remove('dm-purchase-pulse');
                }, 1200);
            });
        }
    }

    /**
     * Interactive button listeners (Wishlist, Buy Now) with user-friendly notices
     */
    function initInteractiveButtons() {
        const wishlistBtn = document.getElementById('dmWishlistBtn');
        if (wishlistBtn) {
            wishlistBtn.addEventListener('click', function (e) {
                e.preventDefault();
                const icon = wishlistBtn.querySelector('svg');
                if (icon) {
                    icon.style.transform = 'scale(1.25)';
                    setTimeout(() => { icon.style.transform = 'scale(1)'; }, 250);
                }

                if (typeof window.showToast === 'function') {
                    window.showToast({
                        title: 'Wishlist',
                        message: 'Wishlist functionality is coming soon!',
                        type: 'info'
                    });
                }
            });
        }

        const buyNowBtn = document.getElementById('dmBuyNowBtn');
        if (buyNowBtn) {
            buyNowBtn.addEventListener('click', function (e) {
                // If there's no actual form action yet, provide friendly feedback
                if (buyNowBtn.getAttribute('data-action') === 'placeholder') {
                    e.preventDefault();
                    if (typeof window.showToast === 'function') {
                        window.showToast({
                            title: 'Checkout',
                            message: 'Checkout gateway integration is in progress.',
                            type: 'info'
                        });
                    }
                }
            });
        }
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initProjectDetails);
    } else {
        initProjectDetails();
    }
})();
