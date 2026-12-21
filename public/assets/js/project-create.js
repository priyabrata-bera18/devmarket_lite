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
        initGalleryUpload();
        initFormInteractions();
        initDynamicChecklist();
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
     * 3. Multiple Project Gallery Upload (Up to 5 images, max 5MB, Drag & Drop, Primary Image Selector)
     */
    function initGalleryUpload() {
        const dropzone = document.getElementById('projectGalleryDropzone');
        const fileInput = document.getElementById('projectGalleryInput');
        const previewGrid = document.getElementById('galleryPreviewGrid');
        const primaryInput = document.getElementById('primaryImageIndexInput');
        const countBadge = document.getElementById('galleryCountBadge');
        const formatAlert = document.getElementById('galleryFormatAlert');
        const formatAlertText = document.getElementById('galleryFormatAlertText');
        const livePreviewImage = document.getElementById('previewImage');
        const livePreviewPlaceholder = document.getElementById('previewPlaceholder');

        if (!dropzone || !fileInput) return;

        let selectedFiles = []; // Array of File objects
        let primaryIndex = 0;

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

        function showError(msg) {
            if (formatAlert && formatAlertText) {
                formatAlertText.textContent = msg;
                formatAlert.style.display = 'flex';
            }
        }

        function hideError() {
            if (formatAlert) formatAlert.style.display = 'none';
        }

        function syncInputFiles() {
            const dt = new DataTransfer();
            selectedFiles.forEach(file => dt.items.add(file));
            fileInput.files = dt.files;
            if (primaryInput) {
                primaryInput.value = primaryIndex;
            }
            if (countBadge) {
                countBadge.textContent = `${selectedFiles.length}/5 Images`;
                countBadge.classList.toggle('full', selectedFiles.length >= 5);
            }

            // Prevent further selection when reaching max capacity (5 images) without disabling the input,
            // because disabled inputs are excluded from multipart form submissions!
            if (selectedFiles.length >= 5) {
                dropzone.classList.add('dm-dropzone-disabled');
                fileInput.style.pointerEvents = 'none';
            } else {
                dropzone.classList.remove('dm-dropzone-disabled');
                fileInput.style.pointerEvents = '';
            }

            if (window.updateChecklistState) {
                window.updateChecklistState();
            }
        }

        function renderPreviews() {
            if (!previewGrid) return;
            previewGrid.innerHTML = '';

            if (selectedFiles.length === 0) {
                previewGrid.style.display = 'none';
                if (livePreviewImage) {
                    livePreviewImage.src = '';
                    livePreviewImage.style.display = 'none';
                }
                if (livePreviewPlaceholder) {
                    livePreviewPlaceholder.style.display = 'flex';
                }
                syncInputFiles();
                return;
            }

            previewGrid.style.display = 'grid';

            selectedFiles.forEach((file, index) => {
                const isCurrentPrimary = (index === primaryIndex);
                const card = document.createElement('div');
                card.className = `dm-gallery-item-card ${isCurrentPrimary ? 'is-primary' : ''}`;

                const img = document.createElement('img');
                img.className = 'dm-gallery-item-img';
                img.alt = file.name;

                const reader = new FileReader();
                reader.onload = function (e) {
                    img.src = e.target.result;
                    if (index === primaryIndex) {
                        if (livePreviewImage) {
                            livePreviewImage.src = e.target.result;
                            livePreviewImage.style.display = 'block';
                            livePreviewImage.style.opacity = '1';
                        }
                        if (livePreviewPlaceholder) {
                            livePreviewPlaceholder.style.display = 'none';
                        }
                    }
                };
                reader.readAsDataURL(file);

                const overlay = document.createElement('div');
                overlay.className = 'dm-gallery-item-overlay';

                // Order indicator tag (#1, #2, etc.)
                const orderTag = document.createElement('span');
                orderTag.className = 'dm-gallery-order-tag';
                orderTag.textContent = `#${index + 1}`;

                // Action Bar (Set as Primary & Remove)
                const actionBar = document.createElement('div');
                actionBar.className = 'dm-gallery-item-actions';

                const primaryBtn = document.createElement('button');
                primaryBtn.type = 'button';
                primaryBtn.className = `dm-gallery-btn-primary-toggle ${isCurrentPrimary ? 'active' : ''}`;
                primaryBtn.innerHTML = isCurrentPrimary 
                    ? '<i class="bi bi-star-fill text-warning me-1"></i>PRIMARY' 
                    : '<i class="bi bi-star me-1"></i>Set as Primary';
                primaryBtn.title = isCurrentPrimary ? 'Current Primary Cover' : 'Set as Primary Cover';
                primaryBtn.addEventListener('click', (e) => {
                    e.stopPropagation();
                    e.preventDefault();
                    setPrimary(index);
                });

                const removeBtn = document.createElement('button');
                removeBtn.type = 'button';
                removeBtn.className = 'dm-gallery-item-remove-btn';
                removeBtn.innerHTML = '<i class="bi bi-trash3"></i>';
                removeBtn.title = 'Remove this screenshot';
                removeBtn.addEventListener('click', (e) => {
                    e.stopPropagation();
                    e.preventDefault();
                    removeFile(index);
                });

                actionBar.appendChild(primaryBtn);
                actionBar.appendChild(removeBtn);

                // Meta Bar (Filename + File Size)
                const meta = document.createElement('div');
                meta.className = 'dm-gallery-item-meta';
                meta.innerHTML = `
                    <span class="dm-gallery-item-name" title="${file.name}">${file.name}</span>
                    <span class="dm-gallery-item-size">${formatBytes(file.size)}</span>
                `;

                card.appendChild(img);
                card.appendChild(overlay);
                card.appendChild(orderTag);
                card.appendChild(actionBar);
                card.appendChild(meta);

                previewGrid.appendChild(card);
            });

            syncInputFiles();
        }

        function setPrimary(index) {
            primaryIndex = index;
            renderPreviews();
        }

        function removeFile(index) {
            selectedFiles.splice(index, 1);
            if (primaryIndex >= selectedFiles.length) {
                primaryIndex = Math.max(0, selectedFiles.length - 1);
            }
            renderPreviews();
        }

        function handleFiles(files) {
            hideError();
            if (!files || files.length === 0) return;

            const newFiles = Array.from(files);

            for (let f of newFiles) {
                if (!isImageValid(f)) {
                    showError(`"${f.name}" is not a valid format. Please choose JPG, JPEG, PNG, or WEBP.`);
                    return;
                }
                if (f.size > 5 * 1024 * 1024) {
                    showError(`"${f.name}" exceeds the 5 MB limit.`);
                    return;
                }
            }

            if (selectedFiles.length + newFiles.length > 5) {
                showError(`You can upload a maximum of 5 images. You currently have ${selectedFiles.length}.`);
                return;
            }

            selectedFiles = selectedFiles.concat(newFiles);
            renderPreviews();
        }

        // File Input Change
        fileInput.addEventListener('change', function () {
            handleFiles(this.files);
        });

        // Drag & Drop
        ['dragenter', 'dragover'].forEach(eventName => {
            dropzone.addEventListener(eventName, function (e) {
                e.preventDefault();
                e.stopPropagation();
                if (!dropzone.classList.contains('dm-dropzone-disabled')) {
                    dropzone.classList.add('dragover');
                }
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
            if (dropzone.classList.contains('dm-dropzone-disabled')) {
                showError('Maximum 5 images reached. Remove an image to upload a replacement.');
                return;
            }
            const dt = e.dataTransfer;
            const files = dt.files;
            if (files && files.length > 0) {
                handleFiles(files);
            }
        });
    }

    /**
     * 4. Dynamic Creator Checklist
     */
    function initDynamicChecklist() {
        const titleInput = document.getElementById('projectTitleInput');
        const categorySelect = document.getElementById('projectCategorySelect');
        const descInput = document.getElementById('projectDescriptionInput');
        const galleryInput = document.getElementById('projectGalleryInput');
        const thumbInput = document.getElementById('projectThumbnailInput');
        const zipInput = document.getElementById('projectZipInput');
        const demoInput = document.getElementById('projectDemoUrlInput');

        const checkTitle = document.getElementById('checkItemTitle');
        const checkCat = document.getElementById('checkItemCategory');
        const checkDesc = document.getElementById('checkItemDesc');
        const checkThumb = document.getElementById('checkItemThumb');
        const checkCode = document.getElementById('checkItemCode');
        const progressEl = document.getElementById('checklistProgress');

        function updateChecklist() {
            let completed = 0;

            // 1. Title
            const hasTitle = titleInput && titleInput.value.trim().length >= 5;
            if (checkTitle) {
                checkTitle.classList.toggle('checked', hasTitle);
                checkTitle.querySelector('i').className = hasTitle ? 'bi bi-check-circle-fill' : 'bi bi-circle';
            }
            if (hasTitle) completed++;

            // 2. Category
            const hasCat = categorySelect && categorySelect.value !== '';
            if (checkCat) {
                checkCat.classList.toggle('checked', hasCat);
                checkCat.querySelector('i').className = hasCat ? 'bi bi-check-circle-fill' : 'bi bi-circle';
            }
            if (hasCat) completed++;

            // 3. Description
            const hasDesc = descInput && descInput.value.trim().length >= 30;
            if (checkDesc) {
                checkDesc.classList.toggle('checked', hasDesc);
                checkDesc.querySelector('i').className = hasDesc ? 'bi bi-check-circle-fill' : 'bi bi-circle';
            }
            if (hasDesc) completed++;

            // 4. Thumbnail / Gallery
            const hasGalleryFiles = galleryInput && galleryInput.files && galleryInput.files.length > 0;
            const hasLegacyThumb = thumbInput && thumbInput.files && thumbInput.files.length > 0;
            const hasLivePreview = document.getElementById('previewImage') && document.getElementById('previewImage').style.display === 'block';
            const hasThumb = hasGalleryFiles || hasLegacyThumb || hasLivePreview;

            if (checkThumb) {
                checkThumb.classList.toggle('checked', hasThumb);
                checkThumb.querySelector('i').className = hasThumb ? 'bi bi-check-circle-fill' : 'bi bi-circle';
            }
            if (hasThumb) completed++;

            // 5. Code ZIP or Demo URL
            const hasCode = (zipInput && zipInput.files && zipInput.files.length > 0) ||
                            (demoInput && demoInput.value.trim().length > 0);
            if (checkCode) {
                checkCode.classList.toggle('checked', hasCode);
                checkCode.querySelector('i').className = hasCode ? 'bi bi-check-circle-fill' : 'bi bi-circle';
            }
            if (hasCode) completed++;

            if (progressEl) {
                progressEl.textContent = `${completed}/5 Completed`;
                progressEl.style.color = completed === 5 ? '#059669' : '#6366f1';
                progressEl.style.background = completed === 5 ? '#ecfdf5' : '#eef2ff';
            }
        }

        window.updateChecklistState = updateChecklist;

        if (titleInput) titleInput.addEventListener('input', updateChecklist);
        if (categorySelect) categorySelect.addEventListener('change', updateChecklist);
        if (descInput) descInput.addEventListener('input', updateChecklist);
        if (galleryInput) galleryInput.addEventListener('change', updateChecklist);
        if (thumbInput) thumbInput.addEventListener('change', updateChecklist);
        if (zipInput) zipInput.addEventListener('change', updateChecklist);
        if (demoInput) demoInput.addEventListener('input', updateChecklist);

        updateChecklist();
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

// Technology Chip Selection & Filtering in Project Form
function updateTechSelection(checkbox) {
    const label = checkbox.closest('.dm-tech-chip-label');
    if (label) {
        if (checkbox.checked) {
            label.classList.add('selected');
        } else {
            label.classList.remove('selected');
        }
    }
    updateTechCounter();
}

function updateTechCounter() {
    const counter = document.getElementById('dmSelectedTechCounter');
    if (!counter) return;
    const checked = document.querySelectorAll('.dm-tech-checkbox:checked').length;
    counter.textContent = `${checked} selected`;
}

document.addEventListener('DOMContentLoaded', function () {
    const filterInput = document.getElementById('dmTechFilterInput');
    if (filterInput) {
        filterInput.addEventListener('input', function () {
            const query = this.value.toLowerCase().trim();
            const chips = document.querySelectorAll('.dm-tech-chip-label');
            chips.forEach(chip => {
                const name = chip.getAttribute('data-name') || '';
                const cat = chip.getAttribute('data-category') || '';
                if (!query || name.includes(query) || cat.includes(query)) {
                    chip.style.display = 'inline-block';
                } else {
                    chip.style.display = 'none';
                }
            });
        });
    }
    updateTechCounter();
});
