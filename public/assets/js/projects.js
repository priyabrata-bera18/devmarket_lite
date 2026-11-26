/**
 * DevMarket Lite - Public Projects Marketplace Frontend JS
 * File: public/assets/js/projects.js
 */

(function () {
    'use strict';

    let currentSearch = '';
    let currentCategory = 'all';
    let currentTechnology = 'all';
    let currentSort = 'newest';

    function initProjectsPage() {
        const page = document.querySelector('.dm-projects-page');
        if (!page) return;

        initProjectsAnimations();
        initProjectsSearchAndFilter();
        initProjectsSorting();
        populateCategoriesFilter();
    }

    /**
     * 1. GSAP Hero & Scroll Entrance
     */
    function initProjectsAnimations() {
        const prefersReduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        if (prefersReduced || typeof gsap === 'undefined') return;

        const tl = gsap.timeline({ defaults: { ease: 'power3.out' } });

        if (document.querySelector('.dm-projects-eyebrow')) {
            tl.from('.dm-projects-eyebrow', { opacity: 0, y: 15, duration: 0.5 });
        }

        if (document.querySelector('.dm-projects-hero-title')) {
            tl.from('.dm-projects-hero-title', { opacity: 0, y: 20, duration: 0.6 }, '-=0.3');
        }

        if (document.querySelector('.dm-projects-hero-subtitle')) {
            tl.from('.dm-projects-hero-subtitle', { opacity: 0, y: 15, duration: 0.5 }, '-=0.3');
        }

        if (document.querySelector('.dm-projects-hero-stats')) {
            tl.from('.dm-proj-stat-chip', { opacity: 0, y: 15, stagger: 0.1, duration: 0.5 }, '-=0.3');
        }

        if (document.querySelector('.dm-projects-code-window')) {
            tl.from('.dm-projects-code-window', {
                opacity: 0,
                scale: 0.94,
                y: 25,
                duration: 0.75,
                ease: 'power2.out'
            }, '-=0.5');
        }

        if (document.querySelector('.dm-projects-toolbar-box')) {
            tl.from('.dm-projects-toolbar-box', { opacity: 0, y: 20, duration: 0.5 }, '-=0.2');
        }

        // Stagger Scroll Reveal on Cards
        const cards = gsap.utils.toArray('.dm-project-card-col');
        if (cards.length > 0) {
            if (typeof ScrollTrigger !== 'undefined') {
                gsap.registerPlugin(ScrollTrigger);
                ScrollTrigger.batch('.dm-project-card-col', {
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
                gsap.from(cards, { opacity: 0, y: 30, stagger: 0.08, duration: 0.6, delay: 0.2 });
            }
        }
    }

    /**
     * Dynamically populate the Category dropdown from rendered cards
     */
    function populateCategoriesFilter() {
        const catSelect = document.getElementById('dmProjectsCategorySelect');
        if (!catSelect) return;

        const cards = document.querySelectorAll('.dm-project-card-col');
        const categories = new Set();

        cards.forEach((card) => {
            const cat = card.getAttribute('data-project-category');
            if (cat && cat.trim()) {
                categories.add(cat.trim());
            }
        });

        // Append distinct categories
        Array.from(categories).sort().forEach((catName) => {
            const opt = document.createElement('option');
            opt.value = catName.toLowerCase();
            opt.textContent = catName;
            catSelect.appendChild(opt);
        });
    }

    /**
     * 2. Search & Filter
     */
    function initProjectsSearchAndFilter() {
        const searchInput = document.getElementById('dmProjectsSearchInput');
        const clearBtn = document.getElementById('dmProjectsSearchClear');
        const catSelect = document.getElementById('dmProjectsCategorySelect');
        const techSelect = document.getElementById('dmProjectsTechnologySelect');
        const emptyStateClearBtn = document.getElementById('dmEmptyStateClearSearch');

        if (searchInput) {
            searchInput.addEventListener('input', debounce(() => {
                currentSearch = searchInput.value.trim().toLowerCase();
                if (clearBtn) {
                    clearBtn.style.display = currentSearch.length > 0 ? 'flex' : 'none';
                }
                applyFilterAndRender();
            }, 120));
        }

        if (clearBtn) {
            clearBtn.addEventListener('click', () => {
                searchInput.value = '';
                searchInput.focus();
                currentSearch = '';
                clearBtn.style.display = 'none';
                applyFilterAndRender();
            });
        }

        if (catSelect) {
            catSelect.addEventListener('change', (e) => {
                currentCategory = e.target.value.toLowerCase();
                applyFilterAndRender();
            });
        }

        if (techSelect) {
            currentTechnology = techSelect.value.toLowerCase();
            techSelect.addEventListener('change', (e) => {
                currentTechnology = e.target.value.toLowerCase();
                applyFilterAndRender();
            });
        }

        if (emptyStateClearBtn) {
            emptyStateClearBtn.addEventListener('click', () => {
                if (searchInput) searchInput.value = '';
                if (clearBtn) clearBtn.style.display = 'none';
                if (catSelect) catSelect.value = 'all';
                if (techSelect) techSelect.value = 'all';
                currentSearch = '';
                currentCategory = 'all';
                currentTechnology = 'all';
                applyFilterAndRender();
            });
        }
    }

    /**
     * 3. Sorting
     */
    function initProjectsSorting() {
        const sortSelect = document.getElementById('dmProjectsSortSelect');
        const gridRow = document.getElementById('dmProjectsGridRow');

        if (!sortSelect || !gridRow) return;

        sortSelect.addEventListener('change', (e) => {
            currentSort = e.target.value;
            const cards = Array.from(gridRow.querySelectorAll('.dm-project-card-col'));
            if (cards.length === 0) return;

            cards.sort((a, b) => {
                const priceA = parseFloat(a.getAttribute('data-project-price') || '0');
                const priceB = parseFloat(b.getAttribute('data-project-price') || '0');
                const dateA = parseInt(a.getAttribute('data-project-date') || '0', 10);
                const dateB = parseInt(b.getAttribute('data-project-date') || '0', 10);

                if (currentSort === 'price-low') {
                    return priceA - priceB;
                } else if (currentSort === 'price-high') {
                    return priceB - priceA;
                } else {
                    // Newest
                    return dateB - dateA;
                }
            });

            cards.forEach(card => gridRow.appendChild(card));
            applyFilterAndRender();
        });
    }

    /**
     * Filter & Re-render Visibility
     */
    function applyFilterAndRender() {
        const cards = document.querySelectorAll('.dm-project-card-col');
        const emptySearchState = document.getElementById('dmProjectsEmptySearch');
        const countDisplay = document.getElementById('dmVisibleProjectsCount');

        let matchCount = 0;

        cards.forEach((card) => {
            const title = (card.getAttribute('data-project-title') || '').toLowerCase();
            const desc = (card.getAttribute('data-project-desc') || '').toLowerCase();
            const cat = (card.getAttribute('data-project-category') || '').toLowerCase();
            const techs = (card.getAttribute('data-project-technologies') || '').toLowerCase();

            const matchesText = !currentSearch || title.includes(currentSearch) || desc.includes(currentSearch) || techs.includes(currentSearch);
            const matchesCat = currentCategory === 'all' || cat === currentCategory;
            const matchesTech = currentTechnology === 'all' || techs.includes(currentTechnology);

            if (matchesText && matchesCat && matchesTech) {
                card.style.display = '';
                card.style.opacity = '1';
                matchCount++;
            } else {
                card.style.display = 'none';
                card.style.opacity = '0';
            }
        });

        if (countDisplay) {
            countDisplay.textContent = matchCount;
        }

        if (emptySearchState) {
            emptySearchState.style.display = (matchCount === 0 && cards.length > 0) ? 'block' : 'none';
        }
    }

    function debounce(func, wait) {
        let timeout;
        return function (...args) {
            clearTimeout(timeout);
            timeout = setTimeout(() => func.apply(this, args), wait);
        };
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initProjectsPage);
    } else {
        initProjectsPage();
    }

})();
