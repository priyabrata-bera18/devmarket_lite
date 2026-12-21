/**
 * DevMarket Lite - Developer Projects Management Interactive Script
 * Features:
 * - GSAP Entrance Stagger Animations (if loaded)
 * - Table / Grid View Switching with localStorage persistence
 * - Client-side instant filter & search support
 * - Accessible custom action dropdowns
 * - Interactive Delete Confirmation Modal with CSRF-protected form submission
 * File: public/assets/js/developer-projects.js
 */

(function () {
    'use strict';

    document.addEventListener('DOMContentLoaded', () => {
        initGSAPAnimations();
        initViewToggle();
        initCustomDropdowns();
        initDeleteModal();
        initFilterInteractions();
    });

    /**
     * 1. GSAP Stagger Entrance Animations
     */
    function initGSAPAnimations() {
        const prefersReduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        if (prefersReduced || typeof gsap === 'undefined') return;

        const tl = gsap.timeline({ defaults: { ease: 'power3.out' } });

        // Breadcrumb
        if (document.querySelector('.dm-dev-breadcrumb-wrap')) {
            tl.from('.dm-dev-breadcrumb-wrap', {
                opacity: 0,
                y: -10,
                duration: 0.35
            });
        }

        // Hero Card
        if (document.querySelector('.dm-dev-hero-card')) {
            tl.from('.dm-dev-hero-card', {
                opacity: 0,
                y: 18,
                duration: 0.5
            }, '-=0.2');
        }

        // Metric Stat Cards Stagger
        if (document.querySelectorAll('.dm-stat-card').length) {
            tl.from('.dm-stat-card', {
                opacity: 0,
                y: 18,
                duration: 0.4,
                stagger: 0.08
            }, '-=0.25');
        }

        // Main Card
        if (document.querySelector('.dm-dev-card')) {
            tl.from('.dm-dev-card', {
                opacity: 0,
                y: 22,
                duration: 0.45
            }, '-=0.2');
        }
    }

    /**
     * 2. Table / Grid View Toggle
     */
    function initViewToggle() {
        const btnTableView = document.getElementById('btnTableView');
        const btnGridView = document.getElementById('btnGridView');
        const tableView = document.getElementById('projectsTableView');
        const gridView = document.getElementById('projectsGridView');

        if (!btnTableView || !btnGridView || !tableView || !gridView) return;

        const savedView = localStorage.getItem('dm_dev_projects_view') || 'table';

        function setView(view) {
            if (view === 'grid') {
                tableView.style.display = 'none';
                gridView.style.display = 'grid';
                btnGridView.classList.add('active');
                btnTableView.classList.remove('active');
                localStorage.setItem('dm_dev_projects_view', 'grid');
            } else {
                gridView.style.display = 'none';
                tableView.style.display = 'block';
                btnTableView.classList.add('active');
                btnGridView.classList.remove('active');
                localStorage.setItem('dm_dev_projects_view', 'table');
            }
        }

        setView(savedView);

        btnTableView.addEventListener('click', (e) => {
            e.preventDefault();
            setView('table');
        });

        btnGridView.addEventListener('click', (e) => {
            e.preventDefault();
            setView('grid');
        });
    }

    /**
     * 3. Accessible Custom Action Dropdowns
     */
    function initCustomDropdowns() {
        const triggers = document.querySelectorAll('.dm-dropdown-toggle-custom');

        triggers.forEach((trigger) => {
            trigger.addEventListener('click', (e) => {
                e.stopPropagation();
                const parent = trigger.closest('.dm-dropdown-wrap');
                const menu = parent ? parent.querySelector('.dm-dropdown-menu-custom') : null;

                // Close any other open menus
                document.querySelectorAll('.dm-dropdown-menu-custom.show').forEach((m) => {
                    if (m !== menu) m.classList.remove('show');
                });

                if (menu) {
                    menu.classList.toggle('show');
                }
            });
        });

        // Close dropdown on outside click
        document.addEventListener('click', () => {
            document.querySelectorAll('.dm-dropdown-menu-custom.show').forEach((m) => {
                m.classList.remove('show');
            });
        });

        // Close on ESC key
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                document.querySelectorAll('.dm-dropdown-menu-custom.show').forEach((m) => {
                    m.classList.remove('show');
                });
            }
        });
    }

    /**
     * 4. Delete Confirmation Dialog
     */
    function initDeleteModal() {
        const modal = document.getElementById('deleteProjectModal');
        const closeBtn = document.getElementById('btnCancelDeleteModal');
        const dismissBtn = document.getElementById('btnCloseDeleteModal');
        const deleteForm = document.getElementById('confirmDeleteForm');
        const titleSpan = document.getElementById('deleteProjectTitle');
        const deleteBtns = document.querySelectorAll('.btn-trigger-delete');

        if (!modal || !deleteForm) return;

        function openDeleteModal(title, actionUrl) {
            if (titleSpan) titleSpan.textContent = title;
            deleteForm.setAttribute('action', actionUrl);
            modal.classList.add('show', 'dm-modal-active');
            modal.setAttribute('aria-hidden', 'false');
            document.body.style.overflow = 'hidden';
        }

        function closeDeleteModal() {
            modal.classList.remove('show', 'dm-modal-active');
            modal.setAttribute('aria-hidden', 'true');
            document.body.style.overflow = '';
        }

        deleteBtns.forEach((btn) => {
            btn.addEventListener('click', (e) => {
                e.preventDefault();
                const projectTitle = btn.getAttribute('data-project-title') || 'this project';
                const actionUrl = btn.getAttribute('data-action-url') || '';
                if (actionUrl) {
                    openDeleteModal(projectTitle, actionUrl);
                }
            });
        });

        if (closeBtn) closeBtn.addEventListener('click', closeDeleteModal);
        if (dismissBtn) dismissBtn.addEventListener('click', closeDeleteModal);

        modal.addEventListener('click', (e) => {
            if (e.target === modal) closeDeleteModal();
        });
    }

    /**
     * 5. Filter Toolbar Instant Interactions
     */
    function initFilterInteractions() {
        const searchInput = document.getElementById('projectSearchInput');
        const clearBtn = document.getElementById('btnClearSearch');

        if (searchInput && clearBtn) {
            function toggleClear() {
                if (searchInput.value.trim().length > 0) {
                    clearBtn.style.display = 'block';
                } else {
                    clearBtn.style.display = 'none';
                }
            }

            toggleClear();
            searchInput.addEventListener('input', toggleClear);

            clearBtn.addEventListener('click', () => {
                searchInput.value = '';
                toggleClear();
                searchInput.focus();
                // If submitted via form, submit when cleared
                const form = searchInput.closest('form');
                if (form) form.submit();
            });
        }
    }

    /**
     * 6. Edit Project Live Preview & Form Synchronisation
     */
    function initProjectEditForm() {
        const form = document.getElementById('dmProjectEditForm');
        if (!form) return;

        const titleInput = document.getElementById('projectTitleInput');
        const categorySelect = document.getElementById('projectCategorySelect');
        const descriptionInput = document.getElementById('projectDescriptionInput');
        const priceInput = document.getElementById('projectPriceInput');
        const currencySelect = document.getElementById('projectCurrencySelect');
        const demoUrlInput = document.getElementById('projectDemoUrlInput');
        const currencyAddon = document.getElementById('pricingCurrencyAddon');

        const previewTitle = document.getElementById('previewTitle');
        const previewUrlSlug = document.getElementById('previewUrlSlug');
        const previewCategoryBadge = document.getElementById('previewCategoryBadge');
        const previewDesc = document.getElementById('previewDesc');
        const previewPriceCurrency = document.getElementById('previewPriceCurrency');
        const previewPriceAmount = document.getElementById('previewPriceAmount');
        const previewDemoBadge = document.getElementById('previewDemoBadge');

        const titleCounter = document.getElementById('titleCharCounter');
        const descCounter = document.getElementById('descCharCounter');

        const CURRENCY_SYMBOLS = {
            INR: '₹',
            USD: '$',
            EUR: '€',
            GBP: '£',
            AUD: 'A$',
            CAD: 'CA$'
        };

        function slugify(text) {
            return text
                .toString()
                .toLowerCase()
                .trim()
                .replace(/\s+/g, '-')
                .replace(/[^\w\-]+/g, '')
                .replace(/\-\-+/g, '-')
                .substring(0, 35);
        }

        function formatNumber(num) {
            if (num === '' || isNaN(num)) return '0';
            const val = parseFloat(num);
            return val % 1 === 0 ? val.toLocaleString() : val.toFixed(2);
        }

        function updateTitle() {
            if (!titleInput) return;
            const val = titleInput.value.trim();
            if (previewTitle) {
                previewTitle.textContent = val !== '' ? val : 'Your Project Title';
            }
            if (previewUrlSlug) {
                const existingSlug = previewUrlSlug.getAttribute('data-initial-slug') || '';
                const newSlug = slugify(val);
                previewUrlSlug.textContent = newSlug !== '' ? newSlug : existingSlug;
            }
            if (titleCounter) {
                const len = titleInput.value.length;
                titleCounter.textContent = `${len}/150`;
                titleCounter.classList.toggle('warning', len >= 120 && len < 150);
                titleCounter.classList.toggle('limit', len >= 150);
            }
        }

        function updateCategory() {
            if (!categorySelect || !previewCategoryBadge) return;
            const opt = categorySelect.options[categorySelect.selectedIndex];
            if (opt && opt.value !== '') {
                const catName = opt.getAttribute('data-name') || opt.text;
                previewCategoryBadge.innerHTML = `<i class="bi bi-folder2-open"></i> ${catName}`;
            }
        }

        function updateDescription() {
            if (!descriptionInput) return;
            const val = descriptionInput.value.trim();
            if (previewDesc) {
                previewDesc.textContent = val !== '' ? val : 'Describe your software project highlights and capabilities.';
            }
            if (descCounter) {
                descCounter.textContent = `${descriptionInput.value.length} characters`;
            }
        }

        function updatePricing() {
            const curVal = currencySelect ? currencySelect.value : 'INR';
            const symbol = CURRENCY_SYMBOLS[curVal] || curVal;
            if (currencyAddon) currencyAddon.textContent = symbol;
            if (previewPriceCurrency) previewPriceCurrency.textContent = symbol;
            if (previewPriceAmount && priceInput) {
                previewPriceAmount.textContent = formatNumber(priceInput.value.trim());
            }
        }

        function updateDemoUrl() {
            if (!demoUrlInput || !previewDemoBadge) return;
            const urlVal = demoUrlInput.value.trim();
            if (urlVal !== '') {
                let safeUrl = urlVal;
                if (!/^https?:\/\//i.test(safeUrl)) safeUrl = 'https://' + safeUrl;
                previewDemoBadge.href = safeUrl;
                previewDemoBadge.style.display = 'inline-flex';
            } else {
                previewDemoBadge.style.display = 'none';
                previewDemoBadge.href = '#';
            }
        }

        // Thumbnail upload handling with existing image preservation
        const fileInput = document.getElementById('projectThumbnailInput');
        const previewImage = document.getElementById('previewImage');
        const previewPlaceholder = document.getElementById('previewPlaceholder');
        const fileMetaWrap = document.getElementById('uploadFileMeta');
        const fileNameEl = document.getElementById('uploadFileName');
        const fileSizeEl = document.getElementById('uploadFileSize');
        const removeBtn = document.getElementById('uploadRemoveBtn');
        const dropzone = document.getElementById('projectThumbnailDropzone');
        const initialImgSrc = previewImage ? previewImage.getAttribute('data-initial-src') || '' : '';

        function formatBytes(bytes) {
            if (bytes === 0) return '0 Bytes';
            const k = 1024;
            const sizes = ['Bytes', 'KB', 'MB', 'GB'];
            const i = Math.floor(Math.log(bytes) / Math.log(k));
            return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
        }

        function handleFile(file) {
            if (!file) return;
            if (fileMetaWrap && fileNameEl && fileSizeEl) {
                fileNameEl.textContent = file.name;
                fileSizeEl.textContent = formatBytes(file.size);
                fileMetaWrap.style.display = 'flex';
            }
            const reader = new FileReader();
            reader.onload = function (e) {
                if (previewImage) {
                    previewImage.src = e.target.result;
                    previewImage.style.display = 'block';
                    previewImage.style.opacity = '1';
                }
                if (previewPlaceholder) previewPlaceholder.style.display = 'none';
            };
            reader.readAsDataURL(file);
        }

        function resetFile() {
            if (fileInput) fileInput.value = '';
            if (fileMetaWrap) fileMetaWrap.style.display = 'none';
            if (initialImgSrc !== '') {
                if (previewImage) {
                    previewImage.src = initialImgSrc;
                    previewImage.style.display = 'block';
                }
                if (previewPlaceholder) previewPlaceholder.style.display = 'none';
            } else {
                if (previewImage) {
                    previewImage.src = '';
                    previewImage.style.display = 'none';
                }
                if (previewPlaceholder) previewPlaceholder.style.display = 'flex';
            }
        }

        if (fileInput) {
            fileInput.addEventListener('change', function () {
                if (this.files && this.files[0]) handleFile(this.files[0]);
            });
        }

        if (removeBtn) {
            removeBtn.addEventListener('click', function (e) {
                e.preventDefault();
                resetFile();
            });
        }

        if (dropzone) {
            ['dragenter', 'dragover'].forEach(name => {
                dropzone.addEventListener(name, (e) => {
                    e.preventDefault();
                    dropzone.classList.add('dragover');
                });
            });
            ['dragleave', 'drop'].forEach(name => {
                dropzone.addEventListener(name, (e) => {
                    e.preventDefault();
                    dropzone.classList.remove('dragover');
                });
            });
            dropzone.addEventListener('drop', (e) => {
                const dt = e.dataTransfer;
                if (dt && dt.files && dt.files.length > 0) {
                    if (fileInput) fileInput.files = dt.files;
                    handleFile(dt.files[0]);
                }
            });
        }

        if (titleInput) titleInput.addEventListener('input', updateTitle);
        if (categorySelect) categorySelect.addEventListener('change', updateCategory);
        if (descriptionInput) descriptionInput.addEventListener('input', updateDescription);
        if (priceInput) priceInput.addEventListener('input', updatePricing);
        if (currencySelect) currencySelect.addEventListener('change', updatePricing);
        if (demoUrlInput) demoUrlInput.addEventListener('input', updateDemoUrl);

        // Submit state
        form.addEventListener('submit', function () {
            const btn = document.getElementById('dmSubmitEditBtn');
            if (btn) {
                btn.disabled = true;
                btn.innerHTML = `
                    <span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>
                    <span>Saving Changes...</span>
                `;
            }
        });

        // Initialize state on load
        updateTitle();
        updateCategory();
        updateDescription();
        updatePricing();
        updateDemoUrl();
    }

    // Auto-init on DOMContentLoaded
    document.addEventListener('DOMContentLoaded', initProjectEditForm);
})();
