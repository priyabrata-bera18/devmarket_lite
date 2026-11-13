/**
 * DevMarket Lite - Category Explorer Frontend Interactions & GSAP Animations
 * File: public/assets/js/category.js
 */

(function () {
    'use strict';

    // State Tracking
    let activeFilter = 'all';
    let currentSort = 'default';
    let currentSearchQuery = '';

    /**
     * Main Category Page Initialization
     */
    function initCategoryPage() {
        const categoryPage = document.querySelector('.dm-category-page');
        if (!categoryPage) return;

        // Common Reveal & Parallax
        initCategoryReveal();
        initCategoryCardInteractions();

        // Check if on category details page
        if (categoryPage.classList.contains('dm-category-details')) {
            initCategoryDetails();
        } else {
            initCategorySearch();
            initCategorySorting();
        }
    }

    /**
     * 1. GSAP Hero Entrance & Scroll Reveal
     */
    function initCategoryReveal() {
        const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        if (prefersReducedMotion) return;

        if (typeof gsap === 'undefined') return;

        // Timeline for Hero Entrance
        const tl = gsap.timeline({ defaults: { ease: 'power3.out' } });

        if (document.querySelector('.dm-category-breadcrumb')) {
            tl.from('.dm-category-breadcrumb', {
                opacity: 0,
                y: -10,
                duration: 0.5
            });
        }

        if (document.querySelector('.dm-hero-eyebrow-pill')) {
            tl.from('.dm-hero-eyebrow-pill', {
                opacity: 0,
                y: 15,
                duration: 0.5
            }, '-=0.3');
        }

        if (document.querySelector('.dm-category-hero-title')) {
            tl.from('.dm-category-hero-title', {
                opacity: 0,
                y: 20,
                duration: 0.6
            }, '-=0.3');
        }

        if (document.querySelector('.dm-category-hero-subtitle')) {
            tl.from('.dm-category-hero-subtitle', {
                opacity: 0,
                y: 15,
                duration: 0.5
            }, '-=0.3');
        }

        if (document.querySelector('.dm-category-hero-stats')) {
            tl.from('.dm-cat-stat-chip', {
                opacity: 0,
                y: 15,
                stagger: 0.1,
                duration: 0.5
            }, '-=0.3');
        }

        if (document.querySelector('.dm-floating-browser-window')) {
            tl.from('.dm-floating-browser-window', {
                opacity: 0,
                scale: 0.94,
                y: 25,
                duration: 0.75,
                ease: 'power2.out'
            }, '-=0.5');
        }

        // Category Cards Scroll Stagger Reveal
        const cards = gsap.utils.toArray('.dm-category-card-col');
        if (cards.length > 0) {
            if (typeof ScrollTrigger !== 'undefined') {
                gsap.registerPlugin(ScrollTrigger);
                ScrollTrigger.batch('.dm-category-card-col', {
                    start: 'top 85%',
                    onEnter: (batch) => {
                        gsap.fromTo(batch, 
                            { opacity: 0, y: 30 },
                            { opacity: 1, y: 0, stagger: 0.08, duration: 0.6, ease: 'power3.out', overwrite: true }
                        );
                    },
                    once: true
                });
            } else {
                gsap.from(cards, {
                    opacity: 0,
                    y: 30,
                    stagger: 0.08,
                    duration: 0.6,
                    delay: 0.2
                });
            }
        }
    }

    /**
     * 2. Instant Frontend Search & Filtering
     */
    function initCategorySearch() {
        const searchInput = document.getElementById('dmCategorySearchInput');
        const clearBtn = document.getElementById('dmCategorySearchClear');
        const emptySearchState = document.getElementById('dmCategoryEmptySearch');
        const emptyStateClearBtn = document.getElementById('dmEmptyStateClearSearch');

        if (!searchInput) return;

        function handleSearch() {
            currentSearchQuery = searchInput.value.trim().toLowerCase();

            if (clearBtn) {
                clearBtn.style.display = currentSearchQuery.length > 0 ? 'flex' : 'none';
            }

            filterAndRenderCards();
        }

        searchInput.addEventListener('input', debounce(handleSearch, 120));

        if (clearBtn) {
            clearBtn.addEventListener('click', () => {
                searchInput.value = '';
                searchInput.focus();
                handleSearch();
            });
        }

        if (emptyStateClearBtn) {
            emptyStateClearBtn.addEventListener('click', () => {
                searchInput.value = '';
                searchInput.focus();
                handleSearch();
            });
        }
    }

    /**
     * 3. Sorting & Pill Filter Controls
     */
    function initCategorySorting() {
        const filterPills = document.querySelectorAll('.dm-filter-pill-btn');
        const sortSelect = document.getElementById('dmCategorySortSelect');

        filterPills.forEach((pill) => {
            pill.addEventListener('click', () => {
                filterPills.forEach(p => p.classList.remove('active'));
                pill.classList.add('active');
                activeFilter = pill.getAttribute('data-filter') || 'all';
                filterAndRenderCards();
            });
        });

        if (sortSelect) {
            sortSelect.addEventListener('change', (e) => {
                currentSort = e.target.value;
                sortAndRearrangeCards();
            });
        }
    }

    /**
     * Filter & Re-render Cards Visibility
     */
    function filterAndRenderCards() {
        const cardCols = document.querySelectorAll('.dm-category-card-col');
        const emptySearchState = document.getElementById('dmCategoryEmptySearch');
        const visibleCountSpan = document.getElementById('dmVisibleCategoryCount');

        let matchCount = 0;

        cardCols.forEach((col) => {
            const cardName = (col.getAttribute('data-category-name') || '').toLowerCase();
            const cardDesc = (col.getAttribute('data-category-description') || '').toLowerCase();

            const matchesSearch = !currentSearchQuery || 
                                  cardName.includes(currentSearchQuery) || 
                                  cardDesc.includes(currentSearchQuery);

            if (matchesSearch) {
                col.style.display = '';
                col.style.opacity = '1';
                matchCount++;
            } else {
                col.style.display = 'none';
                col.style.opacity = '0';
            }
        });

        if (visibleCountSpan) {
            visibleCountSpan.textContent = matchCount;
        }

        if (emptySearchState) {
            emptySearchState.style.display = (matchCount === 0 && cardCols.length > 0) ? 'block' : 'none';
        }
    }

    /**
     * Sort & DOM Rearrangement
     */
    function sortAndRearrangeCards() {
        const gridRow = document.getElementById('dmCategoryGridRow');
        if (!gridRow) return;

        const cardCols = Array.from(gridRow.querySelectorAll('.dm-category-card-col'));
        if (cardCols.length === 0) return;

        cardCols.sort((a, b) => {
            const nameA = (a.getAttribute('data-category-name') || '').toLowerCase();
            const nameB = (b.getAttribute('data-category-name') || '').toLowerCase();
            const dateA = parseInt(a.getAttribute('data-category-created') || '0', 10);
            const dateB = parseInt(b.getAttribute('data-category-created') || '0', 10);

            if (currentSort === 'az') {
                return nameA.localeCompare(nameB);
            } else if (currentSort === 'za') {
                return nameB.localeCompare(nameA);
            } else if (currentSort === 'newest') {
                return dateB - dateA;
            } else {
                return 0;
            }
        });

        cardCols.forEach(col => gridRow.appendChild(col));

        // Re-run filter in case active search is applied
        filterAndRenderCards();
    }

    /**
     * 4. Micro Mouse Parallax on Browser Window Mockup
     */
    function initCategoryCardInteractions() {
        const browserMockup = document.querySelector('.dm-floating-browser-window');
        const visualWrap = document.querySelector('.dm-category-hero-visual-wrap');

        if (browserMockup && visualWrap && !window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
            visualWrap.addEventListener('mousemove', (e) => {
                const rect = visualWrap.getBoundingClientRect();
                const relX = (e.clientX - rect.left) / rect.width - 0.5;
                const relY = (e.clientY - rect.top) / rect.height - 0.5;

                const moveX = relX * 12;
                const moveY = relY * 12;
                browserMockup.style.transform = `translate3d(${moveX}px, ${moveY}px, 0)`;
            });

            visualWrap.addEventListener('mouseleave', () => {
                browserMockup.style.transform = 'translate3d(0, 0, 0)';
            });
        }
    }

    /**
     * =========================================================================
     * SINGLE CATEGORY DETAILS HANDLERS
     * =========================================================================
     */
    function initCategoryDetails() {
        initCategoryProjectSearch();
        initCategoryProjectSorting();
        initCategoryProjectReveal();
    }

    /**
     * Project Search for Category Details
     */
    function initCategoryProjectSearch() {
        const searchInput = document.getElementById('dmProjectSearchInput');
        const clearBtn = document.getElementById('dmProjectSearchClear');
        const emptyStateClearBtn = document.getElementById('dmProjectEmptyClearBtn');

        if (!searchInput) return;

        function handleProjectSearch() {
            const query = searchInput.value.trim().toLowerCase();

            if (clearBtn) {
                clearBtn.style.display = query.length > 0 ? 'flex' : 'none';
            }

            filterProjects(query);
        }

        searchInput.addEventListener('input', debounce(handleProjectSearch, 120));

        if (clearBtn) {
            clearBtn.addEventListener('click', () => {
                searchInput.value = '';
                searchInput.focus();
                handleProjectSearch();
            });
        }

        if (emptyStateClearBtn) {
            emptyStateClearBtn.addEventListener('click', () => {
                searchInput.value = '';
                searchInput.focus();
                handleProjectSearch();
            });
        }
    }

    /**
     * Filter Projects on Category Details
     */
    function filterProjects(query) {
        const projectCards = document.querySelectorAll('.dm-category-project-card-col');
        const emptySearchState = document.getElementById('dmProjectEmptySearch');
        const countDisplay = document.getElementById('dmProjectCountDisplay');

        let matchCount = 0;

        projectCards.forEach((card) => {
            const title = (card.getAttribute('data-project-title') || '').toLowerCase();
            const desc = (card.getAttribute('data-project-desc') || '').toLowerCase();

            const isMatch = !query || title.includes(query) || desc.includes(query);

            if (isMatch) {
                card.style.display = '';
                card.style.opacity = '1';
                matchCount++;
            } else {
                card.style.display = 'none';
                card.style.opacity = '0';
            }
        });

        if (countDisplay) {
            countDisplay.innerHTML = `<strong>${matchCount}</strong>`;
        }

        if (emptySearchState) {
            emptySearchState.style.display = (matchCount === 0 && projectCards.length > 0) ? 'block' : 'none';
        }
    }

    /**
     * Project Sorting for Category Details
     */
    function initCategoryProjectSorting() {
        const sortSelect = document.getElementById('dmProjectSortSelect');
        const gridRow = document.getElementById('dmProjectGridRow');

        if (!sortSelect || !gridRow) return;

        sortSelect.addEventListener('change', (e) => {
            const mode = e.target.value;
            const projectCards = Array.from(gridRow.querySelectorAll('.dm-category-project-card-col'));
            if (projectCards.length === 0) return;

            projectCards.sort((a, b) => {
                const titleA = (a.getAttribute('data-project-title') || '').toLowerCase();
                const titleB = (b.getAttribute('data-project-title') || '').toLowerCase();
                const priceA = parseFloat(a.getAttribute('data-project-price') || '0');
                const priceB = parseFloat(b.getAttribute('data-project-price') || '0');
                const dateA = parseInt(a.getAttribute('data-project-date') || '0', 10);
                const dateB = parseInt(b.getAttribute('data-project-date') || '0', 10);

                if (mode === 'price-low') {
                    return priceA - priceB;
                } else if (mode === 'price-high') {
                    return priceB - priceA;
                } else if (mode === 'title') {
                    return titleA.localeCompare(titleB);
                } else if (mode === 'newest') {
                    return dateB - dateA;
                } else {
                    return 0;
                }
            });

            projectCards.forEach(card => gridRow.appendChild(card));
        });
    }

    /**
     * Project Cards Staggered Scroll Reveal
     */
    function initCategoryProjectReveal() {
        const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        if (prefersReducedMotion || typeof gsap === 'undefined') return;

        const cards = gsap.utils.toArray('.dm-category-project-card-col');
        if (cards.length > 0) {
            if (typeof ScrollTrigger !== 'undefined') {
                gsap.registerPlugin(ScrollTrigger);
                ScrollTrigger.batch('.dm-category-project-card-col', {
                    start: 'top 85%',
                    onEnter: (batch) => {
                        gsap.fromTo(batch,
                            { opacity: 0, y: 30 },
                            { opacity: 1, y: 0, stagger: 0.08, duration: 0.6, ease: 'power3.out', overwrite: true }
                        );
                    },
                    once: true
                });
            }
        }
    }

    /**
     * Debounce Helper
     */
    function debounce(func, wait) {
        let timeout;
        return function (...args) {
            clearTimeout(timeout);
            timeout = setTimeout(() => func.apply(this, args), wait);
        };
    }

    // Initialize when DOM is ready
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initCategoryPage);
    } else {
        initCategoryPage();
    }

})();
