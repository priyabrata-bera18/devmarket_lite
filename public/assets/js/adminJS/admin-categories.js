/**
 * DevMarket Lite - Admin Category Management Interactive Script
 * Handles real-time search filtering, status filtering, dropdown actions,
 * delete confirmation modal, and subtle entrance animations.
 * File: public/assets/js/adminJS/admin-categories.js
 */

(function () {
    'use strict';

    function initAdminCategories() {
        initSearchAndFilter();
        initActionDropdowns();
        initDeleteModal();
        initStatusModal();
        initAddCategoryModal();
        initEditCategoryPage();
        initAnimations();
    }

    /**
     * 1. Search & Status Filtering for Table Rows
     */
    function initSearchAndFilter() {
        const searchInput = document.getElementById('dmCategorySearchInput');
        const clearBtn = document.getElementById('dmCategorySearchClear');
        const statusSelect = document.getElementById('dmCategoryStatusFilter');
        const sortSelect = document.getElementById('dmCategorySortSelect');
        const tableBody = document.getElementById('dmCategoryTableBody');
        const countBadge = document.getElementById('dmCategoryVisibleCount');
        const noResultsRow = document.getElementById('dmCategoryNoResultsRow');

        if (!tableBody) return;

        const rows = Array.from(tableBody.querySelectorAll('tr[data-category-row]'));
        if (rows.length === 0) return;

        function applyFilterAndSort() {
            const query = searchInput ? searchInput.value.toLowerCase().trim() : '';
            const statusFilter = statusSelect ? statusSelect.value.toLowerCase().trim() : 'all';
            const sortFilter = sortSelect ? sortSelect.value : 'default';

            if (clearBtn) {
                clearBtn.style.display = query.length > 0 ? 'block' : 'none';
            }

            let visibleCount = 0;

            rows.forEach(row => {
                const name = (row.getAttribute('data-name') || '').toLowerCase();
                const slug = (row.getAttribute('data-slug') || '').toLowerCase();
                const desc = (row.getAttribute('data-desc') || '').toLowerCase();
                const status = (row.getAttribute('data-status') || '').toLowerCase();

                const matchesQuery = query === '' || name.includes(query) || slug.includes(query) || desc.includes(query);
                const matchesStatus = statusFilter === 'all' || status === statusFilter;

                if (matchesQuery && matchesStatus) {
                    row.style.display = '';
                    visibleCount++;
                } else {
                    row.style.display = 'none';
                }
            });

            // Handle Sorting if needed
            if (sortFilter !== 'default') {
                const sortedRows = rows.slice().sort((a, b) => {
                    const nameA = (a.getAttribute('data-name') || '').toLowerCase();
                    const nameB = (b.getAttribute('data-name') || '').toLowerCase();
                    const dateA = parseInt(a.getAttribute('data-timestamp') || '0', 10);
                    const dateB = parseInt(b.getAttribute('data-timestamp') || '0', 10);

                    if (sortFilter === 'name-asc') return nameA.localeCompare(nameB);
                    if (sortFilter === 'name-desc') return nameB.localeCompare(nameA);
                    if (sortFilter === 'newest') return dateB - dateA;
                    if (sortFilter === 'oldest') return dateA - dateB;
                    return 0;
                });

                sortedRows.forEach(row => {
                    if (row.parentElement === tableBody) {
                        tableBody.appendChild(row);
                    }
                });
            }

            // Update visible counter
            if (countBadge) {
                countBadge.textContent = `${visibleCount} of ${rows.length} visible`;
            }

            // Show or hide "No matching categories" row
            if (noResultsRow) {
                noResultsRow.style.display = visibleCount === 0 ? '' : 'none';
            }
        }

        if (searchInput) {
            searchInput.addEventListener('input', applyFilterAndSort);
        }

        if (clearBtn) {
            clearBtn.addEventListener('click', () => {
                searchInput.value = '';
                applyFilterAndSort();
                searchInput.focus();
            });
        }

        if (statusSelect) {
            statusSelect.addEventListener('change', applyFilterAndSort);
        }

        if (sortSelect) {
            sortSelect.addEventListener('change', applyFilterAndSort);
        }

        // Quick status filter when clicking on summary stat cards
        const statCards = document.querySelectorAll('.dm-category-stat-card[data-status-filter]');
        statCards.forEach(card => {
            card.style.cursor = 'pointer';
            card.addEventListener('click', () => {
                const targetStatus = card.getAttribute('data-status-filter');
                if (statusSelect) {
                    statusSelect.value = targetStatus;
                    applyFilterAndSort();
                    const tableSection = document.querySelector('.dm-category-management-card');
                    if (tableSection) {
                        tableSection.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
                    }
                }
            });
        });
    }

    /**
     * 2. Three-Dot Action Dropdown Menus
     */
    function initActionDropdowns() {
        document.addEventListener('click', (e) => {
            const toggleBtn = e.target.closest('.dm-category-actions-btn');
            const openDropdowns = document.querySelectorAll('.dm-category-actions-dropdown.show');

            if (toggleBtn) {
                e.preventDefault();
                e.stopPropagation();
                const dropdown = toggleBtn.nextElementSibling;
                const isOpen = dropdown && dropdown.classList.contains('show');

                // Close all currently open dropdowns first
                openDropdowns.forEach(dd => {
                    dd.classList.remove('show');
                    if (dd.previousElementSibling) {
                        dd.previousElementSibling.classList.remove('active');
                    }
                });

                if (!isOpen && dropdown) {
                    dropdown.classList.add('show');
                    toggleBtn.classList.add('active');
                }
                return;
            }

            // Click outside closes all dropdowns
            if (!e.target.closest('.dm-category-actions-dropdown')) {
                openDropdowns.forEach(dd => {
                    dd.classList.remove('show');
                    if (dd.previousElementSibling) {
                        dd.previousElementSibling.classList.remove('active');
                    }
                });
            }
        });

        // Close on Escape key
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                const openDropdowns = document.querySelectorAll('.dm-category-actions-dropdown.show');
                openDropdowns.forEach(dd => {
                    dd.classList.remove('show');
                    if (dd.previousElementSibling) {
                        dd.previousElementSibling.classList.remove('active');
                    }
                });
            }
        });
    }

    /**
     * 3. Delete Confirmation Modal
     */
    function initDeleteModal() {
        const modalBackdrop = document.getElementById('dmCategoryDeleteModal');
        const form = document.getElementById('dmCategoryDeleteForm');
        const targetNameBadge = document.getElementById('dmDeleteTargetName');
        const cancelBtn = document.getElementById('dmDeleteCancelBtn');
        const closeBtn = document.getElementById('dmDeleteCloseBtn');
        const confirmBtn = document.getElementById('dmDeleteConfirmBtn');

        if (!modalBackdrop || !form) return;

        function closeModal() {
            modalBackdrop.classList.remove('show');
            setTimeout(() => {
                modalBackdrop.style.display = 'none';
                document.body.style.overflow = '';
            }, 200);
        }

        // Open modal when any delete button is clicked
        document.addEventListener('click', (e) => {
            const deleteBtn = e.target.closest('[data-action="delete-category"]');
            if (deleteBtn) {
                e.preventDefault();
                e.stopPropagation();

                const categoryId = deleteBtn.getAttribute('data-id');
                const categoryName = deleteBtn.getAttribute('data-name');
                const actionUrl = deleteBtn.getAttribute('data-url');

                if (targetNameBadge) {
                    targetNameBadge.textContent = categoryName || `#${categoryId}`;
                }

                if (actionUrl) {
                    form.action = actionUrl;
                }

                // Close any open dropdown menus
                document.querySelectorAll('.dm-category-actions-dropdown.show').forEach(dd => {
                    dd.classList.remove('show');
                });

                // Show modal
                modalBackdrop.style.display = 'flex';
                // Trigger transition
                setTimeout(() => {
                    modalBackdrop.classList.add('show');
                    if (cancelBtn) {
                        cancelBtn.focus();
                    }
                }, 10);
                document.body.style.overflow = 'hidden';
            }
        });

        if (closeBtn) {
            closeBtn.addEventListener('click', closeModal);
        }

        if (cancelBtn) {
            cancelBtn.addEventListener('click', closeModal);
        }

        // Close on clicking backdrop outside dialog
        modalBackdrop.addEventListener('click', (e) => {
            if (e.target === modalBackdrop) {
                closeModal();
            }
        });

        // Close on Escape
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && modalBackdrop.classList.contains('show')) {
                closeModal();
            }
        });

        // Submit button loading state
        form.addEventListener('submit', () => {
            if (confirmBtn) {
                confirmBtn.disabled = true;
                confirmBtn.innerHTML = '<i class="fa-solid fa-circle-notch fa-spin"></i> <span>Deleting...</span>';
            }
        });
    }

    /**
     * 3.1 Change Status Modal
     */
    function initStatusModal() {
        const modalBackdrop = document.getElementById('dmCategoryStatusModal');
        const form = document.getElementById('dmCategoryStatusForm');
        const targetName = document.getElementById('dmStatusTargetName');
        const closeBtn = document.getElementById('dmStatusCloseBtn');
        const cancelBtn = document.getElementById('dmStatusCancelBtn');
        const statusCards = document.querySelectorAll('.dm-status-radio-card');
        const submitBtn = document.getElementById('dmStatusSubmitBtn');

        if (!modalBackdrop || !form) return;

        function closeModal() {
            modalBackdrop.classList.remove('show');
            setTimeout(() => {
                modalBackdrop.style.display = 'none';
            }, 200);
        }

        // Click on Change Status button in three-dot dropdown
        document.addEventListener('click', (e) => {
            const statusBtn = e.target.closest('[data-action="change-status"]');
            if (statusBtn) {
                e.preventDefault();
                e.stopPropagation();

                const categoryId = statusBtn.getAttribute('data-id');
                const categoryName = statusBtn.getAttribute('data-name');
                const currentStatus = (statusBtn.getAttribute('data-status') || 'pending').toLowerCase();
                const actionUrl = statusBtn.getAttribute('data-url');

                if (targetName) {
                    targetName.textContent = categoryName || `#${categoryId}`;
                }

                if (actionUrl) {
                    form.action = actionUrl;
                }

                // Preselect current status and highlight
                statusCards.forEach(card => {
                    const cardStatus = card.getAttribute('data-status-val');
                    const radio = card.querySelector('.dm-status-radio-input');
                    const isCurrent = cardStatus === currentStatus;

                    if (isCurrent) {
                        card.classList.add('is-current', 'active');
                        if (radio) radio.checked = true;
                    } else {
                        card.classList.remove('is-current', 'active');
                        if (radio) radio.checked = false;
                    }
                });

                // Close any open action dropdowns
                document.querySelectorAll('.dm-category-actions-dropdown.show').forEach(dd => {
                    dd.classList.remove('show');
                });

                // Open Modal
                modalBackdrop.style.display = 'flex';
                setTimeout(() => {
                    modalBackdrop.classList.add('show');
                }, 10);
            }
        });

        // Interactive status radio selection
        statusCards.forEach(card => {
            card.addEventListener('click', () => {
                const radio = card.querySelector('.dm-status-radio-input');
                if (radio) radio.checked = true;

                statusCards.forEach(c => c.classList.remove('active'));
                card.classList.add('active');
            });
        });

        if (closeBtn) {
            closeBtn.addEventListener('click', closeModal);
        }

        if (cancelBtn) {
            cancelBtn.addEventListener('click', closeModal);
        }

        modalBackdrop.addEventListener('click', (e) => {
            if (e.target === modalBackdrop) {
                closeModal();
            }
        });

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && modalBackdrop.classList.contains('show')) {
                closeModal();
            }
        });

        // Submit button loading indicator
        form.addEventListener('submit', () => {
            if (submitBtn) {
                submitBtn.disabled = true;
                submitBtn.innerHTML = '<i class="fa-solid fa-circle-notch fa-spin"></i> <span>Updating...</span>';
            }
        });
    }

    /**
     * 4. Add Category Modal (Accessible Dialog, Auto-Slug Generator, Icon Preview)
     */
    function initAddCategoryModal() {
        const modalBackdrop = document.getElementById('dmCategoryAddModal');
        const form = document.getElementById('dmAddCategoryForm');
        const closeBtn = document.getElementById('dmAddCategoryModalCloseBtn');
        const cancelBtn = document.getElementById('dmAddCategoryModalCancelBtn');
        const nameInput = document.getElementById('dmCategoryNameInput');
        const slugInput = document.getElementById('dmCategorySlugInput');
        const slugToggleBtn = document.getElementById('dmCategorySlugToggleBtn');
        const iconInput = document.getElementById('dmCategoryIconInput');
        const iconPreview = document.getElementById('dmCategoryIconPreviewIcon');
        const iconPills = document.querySelectorAll('.dm-icon-pill');
        const descInput = document.getElementById('dmCategoryDescInput');
        const descCountSpan = document.getElementById('dmCategoryDescCount');

        if (!modalBackdrop) return;

        let isSlugManuallyEdited = false;

        function stringToSlug(str) {
            return str
                .toLowerCase()
                .trim()
                .replace(/[^\w\s-]/g, '')
                .replace(/[\s_-]+/g, '-')
                .replace(/^-+|-+$/g, '');
        }

        function openModal() {
            // Close any open action dropdowns
            document.querySelectorAll('.dm-category-actions-dropdown.show').forEach(dd => {
                dd.classList.remove('show');
            });

            modalBackdrop.style.display = 'flex';
            setTimeout(() => {
                modalBackdrop.classList.add('show');
                if (nameInput) {
                    nameInput.focus();
                }
            }, 10);
            document.body.style.overflow = 'hidden';
        }

        function closeModal() {
            modalBackdrop.classList.remove('show');
            setTimeout(() => {
                modalBackdrop.style.display = 'none';
                document.body.style.overflow = '';
            }, 200);
        }

        // Trigger open via Add Category buttons
        document.addEventListener('click', (e) => {
            const openTrigger = e.target.closest('[data-action="open-add-category-modal"], #dmAddCategoryBtn');
            if (openTrigger) {
                e.preventDefault();
                openModal();
            }
        });

        if (closeBtn) {
            closeBtn.addEventListener('click', closeModal);
        }

        if (cancelBtn) {
            cancelBtn.addEventListener('click', closeModal);
        }

        // Backdrop click to close
        modalBackdrop.addEventListener('click', (e) => {
            if (e.target === modalBackdrop) {
                closeModal();
            }
        });

        // Escape key to close
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && modalBackdrop.classList.contains('show')) {
                closeModal();
            }
        });

        // 1. Slug Generation
        if (nameInput && slugInput) {
            // If already filled (e.g. from old input after validation fail)
            if (nameInput.value.trim() && !slugInput.value) {
                slugInput.value = stringToSlug(nameInput.value);
            }

            nameInput.addEventListener('input', () => {
                if (!isSlugManuallyEdited) {
                    slugInput.value = stringToSlug(nameInput.value);
                }
            });

            if (slugToggleBtn) {
                slugToggleBtn.addEventListener('click', () => {
                    const isReadOnly = slugInput.hasAttribute('readonly');
                    if (isReadOnly) {
                        slugInput.removeAttribute('readonly');
                        slugInput.removeAttribute('tabindex');
                        slugInput.focus();
                        slugToggleBtn.innerHTML = '<i class="fa-solid fa-lock"></i> <span>Lock Slug</span>';
                        isSlugManuallyEdited = true;
                    } else {
                        slugInput.setAttribute('readonly', 'readonly');
                        slugInput.setAttribute('tabindex', '-1');
                        slugToggleBtn.innerHTML = '<i class="fa-solid fa-pencil"></i> <span>Edit Slug</span>';
                    }
                });
            }

            slugInput.addEventListener('input', () => {
                isSlugManuallyEdited = true;
                slugInput.value = stringToSlug(slugInput.value);
            });
        }

        // 2. Image File Upload Preview & Drag-and-Drop
        const imageInput = document.getElementById('dmCategoryImageInput');
        const imageDropzone = document.getElementById('dmCategoryImageDropzone');
        const imagePreviewImg = document.getElementById('dmCategoryImagePreviewImg');
        const imagePlaceholderIcon = document.getElementById('dmCategoryImagePlaceholderIcon');
        const imageFileName = document.getElementById('dmCategoryImageFileName');
        const removeImageBtn = document.getElementById('dmCategoryRemoveImageBtn');

        function handleImageFile(file) {
            if (!file) return;

            // Validate file type
            if (!file.type.match(/^image\/(png|jpe?g|webp|svg\+xml)$/i)) {
                alert('Please upload a valid image file (PNG, JPG, WebP, SVG).');
                return;
            }

            // Validate file size (max 2MB)
            if (file.size > 2 * 1024 * 1024) {
                alert('File size exceeds 2MB limit. Please choose a smaller image.');
                return;
            }

            const reader = new FileReader();
            reader.onload = function (e) {
                if (imagePreviewImg) {
                    imagePreviewImg.src = e.target.result;
                    imagePreviewImg.style.display = 'block';
                }
                if (imagePlaceholderIcon) {
                    imagePlaceholderIcon.style.display = 'none';
                }
                if (imageFileName) {
                    imageFileName.textContent = file.name + ' (' + (file.size / 1024).toFixed(1) + ' KB)';
                }
                if (removeImageBtn) {
                    removeImageBtn.style.display = 'inline-flex';
                }
            };
            reader.readAsDataURL(file);
        }

        if (imageInput) {
            imageInput.addEventListener('change', function () {
                if (this.files && this.files[0]) {
                    handleImageFile(this.files[0]);
                }
            });
        }

        if (removeImageBtn && imageInput) {
            removeImageBtn.addEventListener('click', function () {
                imageInput.value = '';
                if (imagePreviewImg) {
                    imagePreviewImg.src = '';
                    imagePreviewImg.style.display = 'none';
                }
                if (imagePlaceholderIcon) {
                    imagePlaceholderIcon.style.display = 'block';
                }
                if (imageFileName) {
                    imageFileName.textContent = 'Recommended square aspect ratio (e.g. 128x128px or 256x256px)';
                }
                removeImageBtn.style.display = 'none';
            });
        }

        // Drag & drop visual feedback
        if (imageDropzone) {
            ['dragenter', 'dragover'].forEach(evt => {
                imageDropzone.addEventListener(evt, (e) => {
                    e.preventDefault();
                    e.stopPropagation();
                    imageDropzone.classList.add('dragover');
                });
            });

            ['dragleave', 'drop'].forEach(evt => {
                imageDropzone.addEventListener(evt, (e) => {
                    e.preventDefault();
                    e.stopPropagation();
                    imageDropzone.classList.remove('dragover');
                });
            });

            imageDropzone.addEventListener('drop', (e) => {
                const dt = e.dataTransfer;
                if (dt && dt.files && dt.files[0]) {
                    if (imageInput) {
                        imageInput.files = dt.files;
                    }
                    handleImageFile(dt.files[0]);
                }
            });
        }

        // 3. Description Character Counter
        if (descInput && descCountSpan) {
            descCountSpan.textContent = descInput.value.length;
            descInput.addEventListener('input', () => {
                descCountSpan.textContent = descInput.value.length;
            });
        }

        // 4. Form Submit Loading Indicator
        if (form) {
            form.addEventListener('submit', () => {
                const submitBtn = document.getElementById('dmAddCategorySubmitBtn');
                if (submitBtn) {
                    submitBtn.disabled = true;
                    submitBtn.innerHTML = '<i class="fa-solid fa-circle-notch fa-spin"></i> <span>Saving...</span>';
                }
            });
        }

        // If modal was opened automatically due to validation errors, lock body scroll & set focus
        if (modalBackdrop.classList.contains('show')) {
            document.body.style.overflow = 'hidden';
            setTimeout(() => {
                const firstInvalid = form ? form.querySelector('.is-invalid') : null;
                if (firstInvalid) {
                    firstInvalid.focus();
                } else if (nameInput) {
                    nameInput.focus();
                }
            }, 50);
        }
    }

    /**
     * 5. Edit Category Dedicated Page Functionality
     */
    function initEditCategoryPage() {
        const form = document.getElementById('dmEditCategoryForm');
        if (!form) return;

        const nameInput = document.getElementById('dmEditCategoryNameInput');
        const slugInput = document.getElementById('dmEditCategorySlugInput');
        const slugGenerateBtn = document.getElementById('dmEditCategorySlugGenerateBtn');
        const imageInput = document.getElementById('dmEditCategoryImageInput');
        const imageDropzone = document.getElementById('dmEditCategoryImageDropzone');
        const imagePreviewImg = document.getElementById('dmEditCategoryImagePreviewImg');
        const imagePlaceholderIcon = document.getElementById('dmEditCategoryImagePlaceholderIcon');
        const imageFileName = document.getElementById('dmEditCategoryImageFileName');
        const removeImageBtn = document.getElementById('dmEditCategoryRemoveImageBtn');
        const originalImgSrc = imagePreviewImg ? imagePreviewImg.getAttribute('src') : '';
        const originalFileNameText = imageFileName ? imageFileName.textContent : '';

        const descInput = document.getElementById('dmEditCategoryDescInput');
        const descCountSpan = document.getElementById('dmEditCategoryDescCount');

        function stringToSlug(str) {
            return str
                .toLowerCase()
                .trim()
                .replace(/[^\w\s-]/g, '')
                .replace(/[\s_-]+/g, '-')
                .replace(/^-+|-+$/g, '');
        }

        // Suggest new slug button
        if (slugGenerateBtn && nameInput && slugInput) {
            slugGenerateBtn.addEventListener('click', () => {
                const generated = stringToSlug(nameInput.value);
                if (generated) {
                    slugInput.value = generated;
                    slugInput.focus();
                }
            });
        }

        // Live slug formatting as the user types in the slug input
        if (slugInput) {
            slugInput.addEventListener('input', () => {
                slugInput.value = stringToSlug(slugInput.value);
            });
        }

        // Edit Image Upload & Preview
        function handleEditImageFile(file) {
            if (!file) return;

            if (!file.type.match(/^image\/(png|jpe?g|webp|svg\+xml)$/i)) {
                alert('Please upload a valid image file (PNG, JPG, WebP, SVG).');
                return;
            }

            if (file.size > 2 * 1024 * 1024) {
                alert('File size exceeds 2MB limit. Please choose a smaller image.');
                return;
            }

            const reader = new FileReader();
            reader.onload = function (e) {
                if (imagePreviewImg) {
                    imagePreviewImg.src = e.target.result;
                    imagePreviewImg.style.display = 'block';
                }
                if (imagePlaceholderIcon) {
                    imagePlaceholderIcon.style.display = 'none';
                }
                if (imageFileName) {
                    imageFileName.textContent = 'Selected: ' + file.name + ' (' + (file.size / 1024).toFixed(1) + ' KB)';
                }
                if (removeImageBtn) {
                    removeImageBtn.style.display = 'inline-flex';
                }
            };
            reader.readAsDataURL(file);
        }

        if (imageInput) {
            imageInput.addEventListener('change', function () {
                if (this.files && this.files[0]) {
                    handleEditImageFile(this.files[0]);
                }
            });
        }

        if (removeImageBtn && imageInput) {
            removeImageBtn.addEventListener('click', function () {
                imageInput.value = '';
                if (originalImgSrc) {
                    if (imagePreviewImg) {
                        imagePreviewImg.src = originalImgSrc;
                        imagePreviewImg.style.display = 'block';
                    }
                    if (imagePlaceholderIcon) {
                        imagePlaceholderIcon.style.display = 'none';
                    }
                } else {
                    if (imagePreviewImg) {
                        imagePreviewImg.src = '';
                        imagePreviewImg.style.display = 'none';
                    }
                    if (imagePlaceholderIcon) {
                        imagePlaceholderIcon.style.display = 'block';
                    }
                }
                if (imageFileName) {
                    imageFileName.textContent = originalFileNameText;
                }
                removeImageBtn.style.display = 'none';
            });
        }

        // Drag & drop for edit page
        if (imageDropzone) {
            ['dragenter', 'dragover'].forEach(evt => {
                imageDropzone.addEventListener(evt, (e) => {
                    e.preventDefault();
                    e.stopPropagation();
                    imageDropzone.classList.add('dragover');
                });
            });

            ['dragleave', 'drop'].forEach(evt => {
                imageDropzone.addEventListener(evt, (e) => {
                    e.preventDefault();
                    e.stopPropagation();
                    imageDropzone.classList.remove('dragover');
                });
            });

            imageDropzone.addEventListener('drop', (e) => {
                const dt = e.dataTransfer;
                if (dt && dt.files && dt.files[0]) {
                    if (imageInput) {
                        imageInput.files = dt.files;
                    }
                    handleEditImageFile(dt.files[0]);
                }
            });
        }

        // Description char counter
        if (descInput && descCountSpan) {
            descCountSpan.textContent = descInput.value.length;
            descInput.addEventListener('input', () => {
                descCountSpan.textContent = descInput.value.length;
            });
        }

        // Submit loading indicator
        form.addEventListener('submit', () => {
            const submitBtn = document.getElementById('dmEditCategorySubmitBtn');
            if (submitBtn) {
                submitBtn.disabled = true;
                submitBtn.innerHTML = '<i class="fa-solid fa-circle-notch fa-spin"></i> <span>Updating Category...</span>';
            }
        });
    }

    /**
     * 6. Subtle Entrance Animations (with GSAP if present, respecting prefers-reduced-motion)
     */
    function initAnimations() {
        const prefersReduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        if (prefersReduced) return;

        if (typeof gsap !== 'undefined') {
            const tl = gsap.timeline({ defaults: { ease: 'power3.out' } });

            if (document.querySelector('.dm-admin-categories-header')) {
                tl.from('.dm-admin-categories-header', { opacity: 0, y: -12, duration: 0.4 });
            }

            const statCards = document.querySelectorAll('.dm-category-stat-card');
            if (statCards.length > 0) {
                tl.from(statCards, {
                    opacity: 0,
                    y: 15,
                    stagger: 0.08,
                    duration: 0.45
                }, '-=0.2');
            }

            if (document.querySelector('.dm-category-management-card')) {
                tl.from('.dm-category-management-card', {
                    opacity: 0,
                    y: 20,
                    duration: 0.5
                }, '-=0.2');
            }
        }
    }

    // Auto-init on DOMContentLoaded
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initAdminCategories);
    } else {
        initAdminCategories();
    }
})();
