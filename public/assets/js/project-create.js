/**
 * DevMarket Lite - Developer Create Project Interactive Script
 * Handles live preview card updates, instant thumbnail preview & drag-drop,
 * currency symbol synchronisation, and subtle GSAP entrance animations.
 * File: public/assets/js/project-create.js
 */

(function () {
    'use strict';

    // Currency Symbol Map
    const CURRENCY_SYMBOLS = {
        INR: '₹',
        USD: '$',
        EUR: '€',
        GBP: '£',
        AUD: 'A$',
        CAD: 'CA$'
    };

    // Valid Image Extensions & MIME types
    const VALID_EXTENSIONS = ['jpg', 'jpeg', 'png', 'webp'];
    const VALID_MIMES = ['image/jpeg', 'image/png', 'image/webp'];

    /**
     * Initialize Page
     */
    function initProjectCreate() {
        const page = document.querySelector('.dm-project-create-page');
        if (!page) return;

        initGSAPAnimations();
        initLivePreview();
        initThumbnailUpload();
        initFormInteractions();
    }

    /**
     * 1. GSAP Entrance Animations (Respects prefers-reduced-motion)
     */
    function initGSAPAnimations() {
        const prefersReduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        if (prefersReduced || typeof gsap === 'undefined') return;

        const tl = gsap.timeline({ defaults: { ease: 'power3.out' } });

        // Header Elements Reveal
        if (document.querySelector('.dm-project-create-breadcrumb-wrap')) {
            tl.from('.dm-project-create-breadcrumb-wrap', {
                opacity: 0,
                y: -10,
                duration: 0.4
            });
        }

        if (document.querySelector('.dm-project-create-eyebrow')) {
            tl.from('.dm-project-create-eyebrow', {
                opacity: 0,
                y: 12,
                duration: 0.4
            }, '-=0.2');
        }

        if (document.querySelector('.dm-project-create-title')) {
            tl.from('.dm-project-create-title', {
                opacity: 0,
                y: 16,
                duration: 0.5
            }, '-=0.25');
        }

        if (document.querySelector('.dm-project-create-subtitle')) {
            tl.from('.dm-project-create-subtitle', {
                opacity: 0,
                y: 12,
                duration: 0.45
            }, '-=0.3');
        }

        // Form Cards Stagger
        const formCards = document.querySelectorAll('.dm-project-form-card');
        if (formCards.length > 0) {
            tl.from(formCards, {
                opacity: 0,
                y: 20,
                stagger: 0.1,
                duration: 0.55
            }, '-=0.2');
        }

        // Preview Browser Mockup Reveal
        if (document.querySelector('.dm-project-preview-browser')) {
            tl.from('.dm-project-preview-browser', {
                opacity: 0,
                scale: 0.96,
                y: 25,
                duration: 0.65,
                ease: 'power2.out'
            }, '-=0.4');
        }

        if (document.querySelector('.dm-project-guide-card')) {
            tl.from('.dm-project-guide-card', {
                opacity: 0,
                y: 15,
                duration: 0.45
            }, '-=0.3');
        }
    }

    /**
     * 2. Live Preview Synchronisation
     */
    function initLivePreview() {
        // Elements in Form
        const titleInput = document.getElementById('projectTitleInput');
        const categorySelect = document.getElementById('projectCategorySelect');
        const descriptionInput = document.getElementById('projectDescriptionInput');
        const priceInput = document.getElementById('projectPriceInput');
        const currencySelect = document.getElementById('projectCurrencySelect');
        const demoUrlInput = document.getElementById('projectDemoUrlInput');
        const currencyAddon = document.getElementById('pricingCurrencyAddon');

        // Elements in Live Preview
        const previewTitle = document.getElementById('previewTitle');
        const previewUrlSlug = document.getElementById('previewUrlSlug');
        const previewCategoryBadge = document.getElementById('previewCategoryBadge');
        const previewDesc = document.getElementById('previewDesc');
        const previewPriceCurrency = document.getElementById('previewPriceCurrency');
        const previewPriceAmount = document.getElementById('previewPriceAmount');
        const previewDemoBadge = document.getElementById('previewDemoBadge');

        // Character Counters
        const titleCounter = document.getElementById('titleCharCounter');
        const descCounter = document.getElementById('descCharCounter');

        // Helper: Slugify title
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

        // Helper: Format Price
        function formatNumber(num) {
            if (num === '' || isNaN(num)) return '0';
            const val = parseFloat(num);
            return val % 1 === 0 ? val.toLocaleString() : val.toFixed(2);
        }

        // Update Title & Slug
        function updateTitle() {
            const val = titleInput ? titleInput.value.trim() : '';
            if (previewTitle) {
                previewTitle.textContent = val !== '' ? val : 'Your Project Title';
            }
            if (previewUrlSlug) {
                const slug = slugify(val);
                previewUrlSlug.textContent = slug !== '' ? slug : 'your-project-slug';
            }
            if (titleCounter && titleInput) {
                const len = titleInput.value.length;
                titleCounter.textContent = `${len}/150`;
                titleCounter.classList.toggle('warning', len >= 120 && len < 150);
                titleCounter.classList.toggle('limit', len >= 150);
            }
        }

        // Update Category
        function updateCategory() {
            if (!categorySelect || !previewCategoryBadge) return;
            const selectedOpt = categorySelect.options[categorySelect.selectedIndex];
            if (selectedOpt && selectedOpt.value !== '') {
                const catName = selectedOpt.getAttribute('data-name') || selectedOpt.text;
                previewCategoryBadge.innerHTML = `<i class="bi bi-folder2-open"></i> ${catName}`;
                previewCategoryBadge.style.display = 'inline-flex';
            } else {
                previewCategoryBadge.innerHTML = `<i class="bi bi-folder2-open"></i> Category`;
            }
        }

        // Update Description
        function updateDescription() {
            const val = descriptionInput ? descriptionInput.value.trim() : '';
            if (previewDesc) {
                previewDesc.textContent = val !== '' 
                    ? val 
                    : 'Enter your project description on the left to see how it renders to prospective buyers on DevMarket Lite.';
            }
            if (descCounter && descriptionInput) {
                const len = descriptionInput.value.length;
                descCounter.textContent = `${len} characters`;
            }
        }

        // Update Pricing & Currency
        function updatePricing() {
            const curVal = currencySelect ? currencySelect.value : 'INR';
            const symbol = CURRENCY_SYMBOLS[curVal] || curVal;

            if (currencyAddon) {
                currencyAddon.textContent = symbol;
            }

            if (previewPriceCurrency) {
                previewPriceCurrency.textContent = symbol;
            }

            if (previewPriceAmount && priceInput) {
                const priceVal = priceInput.value.trim();
                previewPriceAmount.textContent = formatNumber(priceVal);
            }
        }

        // Update Demo Link
        function updateDemoUrl() {
            if (!demoUrlInput || !previewDemoBadge) return;
            const urlVal = demoUrlInput.value.trim();
            if (urlVal !== '') {
                let safeUrl = urlVal;
                if (!/^https?:\/\//i.test(safeUrl)) {
                    safeUrl = 'https://' + safeUrl;
                }
                previewDemoBadge.href = safeUrl;
                previewDemoBadge.style.display = 'inline-flex';
            } else {
                previewDemoBadge.style.display = 'none';
                previewDemoBadge.href = '#';
            }
        }

        // Bind Listeners
        if (titleInput) {
            titleInput.addEventListener('input', updateTitle);
        }
        if (categorySelect) {
            categorySelect.addEventListener('change', updateCategory);
        }
        if (descriptionInput) {
            descriptionInput.addEventListener('input', updateDescription);
        }
        if (priceInput) {
            priceInput.addEventListener('input', updatePricing);
        }
        if (currencySelect) {
            currencySelect.addEventListener('change', updatePricing);
        }
        if (demoUrlInput) {
            demoUrlInput.addEventListener('input', updateDemoUrl);
        }

        // Initial Run (Populates old() values if returning after validation failure)
        updateTitle();
        updateCategory();
        updateDescription();
        updatePricing();
        updateDemoUrl();
    }

    /**
     * 3. Thumbnail Drag & Drop and Instant Live Preview
     */
    function initThumbnailUpload() {
        const dropzone = document.getElementById('projectThumbnailDropzone');
        const fileInput = document.getElementById('projectThumbnailInput');
        const previewImage = document.getElementById('previewImage');
        const previewPlaceholder = document.getElementById('previewPlaceholder');

        // File meta elements inside dropzone
        const fileMetaWrap = document.getElementById('uploadFileMeta');
        const fileNameEl = document.getElementById('uploadFileName');
        const fileSizeEl = document.getElementById('uploadFileSize');
        const removeBtn = document.getElementById('uploadRemoveBtn');
        const formatAlert = document.getElementById('uploadFormatAlert');

        if (!dropzone || !fileInput) return;

        // Visual format validation
        function isImageValid(file) {
            if (!file) return false;
            const ext = file.name.split('.').pop().toLowerCase();
            return VALID_EXTENSIONS.includes(ext) || VALID_MIMES.includes(file.type);
        }

        function formatBytes(bytes) {
            if (bytes === 0) return '0 Bytes';
            const k = 1024;
            const sizes = ['Bytes', 'KB', 'MB', 'GB'];
            const i = Math.floor(Math.log(bytes) / Math.log(k));
            return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
        }

        function handleFile(file) {
            if (!file) return;

            // Check format
            if (!isImageValid(file)) {
                if (formatAlert) {
                    formatAlert.style.display = 'flex';
                    formatAlert.querySelector('span').textContent = 'Please choose a valid image format: JPG, JPEG, PNG, or WEBP.';
                }
                resetThumbnail();
                return;
            }

            // Hide alert if valid
            if (formatAlert) {
                formatAlert.style.display = 'none';
            }

            // Show active file bar
            if (fileMetaWrap && fileNameEl && fileSizeEl) {
                fileNameEl.textContent = file.name;
                fileSizeEl.textContent = formatBytes(file.size);
                fileMetaWrap.style.display = 'flex';
            }

            // Read & Preview Image
            const reader = new FileReader();
            reader.onload = function (e) {
                if (previewImage) {
                    previewImage.src = e.target.result;
                    previewImage.style.display = 'block';
                    previewImage.style.opacity = '1';
                }
                if (previewPlaceholder) {
                    previewPlaceholder.style.display = 'none';
                }
            };
            reader.readAsDataURL(file);
        }

        function resetThumbnail() {
            if (fileInput) fileInput.value = '';
            if (fileMetaWrap) fileMetaWrap.style.display = 'none';
            if (previewImage) {
                previewImage.src = '';
                previewImage.style.display = 'none';
            }
            if (previewPlaceholder) {
                previewPlaceholder.style.display = 'flex';
            }
        }

        // File Input Change
        fileInput.addEventListener('change', function () {
            if (this.files && this.files[0]) {
                handleFile(this.files[0]);
            }
        });

        // Drag & Drop Events
        ['dragenter', 'dragover'].forEach(eventName => {
            dropzone.addEventListener(eventName, function (e) {
                e.preventDefault();
                e.stopPropagation();
                dropzone.classList.add('dragover');
            }, false);
        });

        ['dragleave', 'drop'].forEach(eventName => {
            dropzone.addEventListener(eventName, function (e) {
                e.preventDefault();
                e.stopPropagation();
                dropzone.classList.remove('dragover');
            }, false);
        });

        dropzone.addEventListener('drop', function (e) {
            const dt = e.dataTransfer;
            const files = dt.files;
            if (files && files.length > 0) {
                fileInput.files = files;
                handleFile(files[0]);
            }
        });

        // Remove Button
        if (removeBtn) {
            removeBtn.addEventListener('click', function (e) {
                e.preventDefault();
                e.stopPropagation();
                resetThumbnail();
                if (formatAlert) formatAlert.style.display = 'none';
            });
        }
    }

    /**
     * 4. Form Interactions & Smooth Scroll on Submit
     */
    function initFormInteractions() {
        const form = document.getElementById('dmProjectCreateForm');
        if (!form) return;

        // Visual feedback when submitting
        form.addEventListener('submit', function () {
            const submitBtn = document.getElementById('dmSubmitProjectBtn');
            if (submitBtn) {
                submitBtn.disabled = true;
                submitBtn.innerHTML = `
                    <span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>
                    <span>Submitting Project...</span>
                `;
            }
        });
    }

    // Auto-init on DOMContentLoaded
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initProjectCreate);
    } else {
        initProjectCreate();
    }
})();
