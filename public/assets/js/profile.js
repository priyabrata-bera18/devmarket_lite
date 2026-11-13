/**
 * DevMarket Lite - Profile Page Dashboard Animations & Interactions
 * File: public/assets/js/profile.js
 */

document.addEventListener('DOMContentLoaded', () => {
    // Respect user's motion preferences
    const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    if (prefersReducedMotion) return;

    if (typeof gsap !== 'undefined') {
        const tl = gsap.timeline({ defaults: { ease: 'power3.out' } });

        // 1. Icon Navigation Dock Entrance
        tl.from('.profile-nav-dock', {
            opacity: 0,
            x: -25,
            duration: 0.6
        });

        // 2. Left ID Card Entrance
        tl.from('.profile-id-card', {
            opacity: 0,
            y: 25,
            duration: 0.65,
            clearProps: 'all'
        }, '-=0.4');

        // 3. Top Summary Stat Cards Stagger Entrance
        tl.from('.profile-stat-card', {
            opacity: 0,
            y: 20,
            duration: 0.5,
            stagger: 0.08,
            clearProps: 'all'
        }, '-=0.35');

        // 4. Main Details Card Entrance
        tl.from('.profile-details-card, .profile-details-cta-card', {
            opacity: 0,
            y: 24,
            duration: 0.6,
            stagger: 0.1,
            clearProps: 'all'
        }, '-=0.25');
    }

    // Tab Switching Functionality
    const tabs = document.querySelectorAll('.details-tab');
    const panes = document.querySelectorAll('.profile-tab-pane');

    function switchTab(targetSelector) {
        if (!targetSelector) return;
        const targetPane = document.querySelector(targetSelector);
        if (!targetPane) return;

        // Update tabs active state
        tabs.forEach(t => {
            const matches = t.getAttribute('data-tab-target') === targetSelector;
            t.classList.toggle('active', matches);
            t.setAttribute('aria-selected', matches ? 'true' : 'false');
        });

        // Update panes active state
        panes.forEach(p => p.classList.remove('active'));
        targetPane.classList.add('active');

        // Scroll to details card smoothly if needed
        const card = document.getElementById('profileDetailsCard');
        if (card && window.innerWidth < 992) {
            card.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }
    }

    if (tabs.length) {
        tabs.forEach(tab => {
            tab.addEventListener('click', (e) => {
                e.preventDefault();
                const target = tab.getAttribute('data-tab-target');
                switchTab(target);
            });
        });
    }

    // Avatar preview handler function
    function handleAvatarPreview(file) {
        if (!file) return;

        // Ensure valid image type
        if (!file.type.match('image.*')) {
            if (window.dmAlert) {
                window.dmAlert({
                    title: 'Invalid File Format',
                    message: 'Please select a valid image file (PNG, JPG, JPEG, WEBP).',
                    type: 'warning'
                });
            } else {
                alert('Please select a valid image file (PNG, JPG, JPEG, WEBP).');
            }
            return;
        }

        const reader = new FileReader();
        reader.onload = (e) => {
            const previewUrl = e.target.result;

            // 1. Update Left Column Avatar Card Preview
            const avatarDisplayWrap = document.getElementById('profileAvatarDisplayWrap');
            let avatarImg = document.getElementById('profileAvatarImg');
            const avatarInitials = document.getElementById('profileAvatarInitials');

            if (avatarInitials) {
                avatarInitials.style.display = 'none';
            }

            if (!avatarImg && avatarDisplayWrap) {
                avatarImg = document.createElement('img');
                avatarImg.id = 'profileAvatarImg';
                avatarImg.className = 'profile-id-avatar';
                avatarImg.alt = 'New Profile Avatar';
                avatarDisplayWrap.appendChild(avatarImg);
            }

            if (avatarImg) {
                avatarImg.src = previewUrl;
                avatarImg.style.display = 'block';
                // Add a smooth pop effect
                avatarImg.classList.add('avatar-preview-pulse');
                setTimeout(() => avatarImg.classList.remove('avatar-preview-pulse'), 400);
            }

            // 2. Update Edit Tab Dropzone Preview & Title
            const dropzonePreviewWrap = document.getElementById('dropzonePreviewWrap');
            const dropzonePreviewImg = document.getElementById('dropzonePreviewImg');
            const dropzoneIcon = document.getElementById('dropzoneIcon');
            const titleEl = document.querySelector('.dropzone-title');
            const subEl = document.querySelector('.dropzone-sub');

            if (dropzonePreviewWrap && dropzonePreviewImg) {
                dropzonePreviewImg.src = previewUrl;
                dropzonePreviewWrap.style.display = 'block';
                if (dropzoneIcon) dropzoneIcon.style.display = 'none';
            }

            if (titleEl) {
                titleEl.textContent = file.name;
            }
            if (subEl) {
                const sizeKb = Math.round(file.size / 1024);
                subEl.textContent = `${sizeKb} KB • Ready to save`;
            }

            // Also switch to Edit Profile tab so the user can easily review and save
            switchTab('#tabPaneEditProfile');
        };

        reader.readAsDataURL(file);
    }

    // Trigger Edit Profile tab from Left Card CTA Button
    const btnTriggerEdit = document.getElementById('btnTriggerEditProfile');
    if (btnTriggerEdit) {
        btnTriggerEdit.addEventListener('click', (e) => {
            e.preventDefault();
            switchTab('#tabPaneEditProfile');
        });
    }

    // Trigger file chooser directly when clicking the marked Avatar Badge/Pencil Icon
    const btnAvatarEdit = document.getElementById('btnAvatarEditTrigger');
    const fileInput = document.getElementById('edit_image');
    if (btnAvatarEdit && fileInput) {
        btnAvatarEdit.addEventListener('click', (e) => {
            e.preventDefault();
            e.stopPropagation();
            fileInput.click();
        });
    }

    // Trigger Edit Profile tab from Bottom CTA Button
    const btnBottomTriggerEdit = document.getElementById('btnBottomTriggerEdit');
    if (btnBottomTriggerEdit) {
        btnBottomTriggerEdit.addEventListener('click', (e) => {
            e.preventDefault();
            switchTab('#tabPaneEditProfile');
        });
    }

    // Cancel Edit Button switches back to Account Details
    const btnCancelEdit = document.getElementById('btnCancelEdit');
    if (btnCancelEdit) {
        btnCancelEdit.addEventListener('click', (e) => {
            e.preventDefault();
            switchTab('#tabPaneAccount');
        });
    }

    // Form Change Detection (Enable Save button only if input/avatar has changed)
    const editForm = document.querySelector('.profile-edit-form');
    const saveBtn = editForm ? editForm.querySelector('.btn-edit-save') : null;
    const nameInput = document.getElementById('edit_name');
    const phoneInput = document.getElementById('edit_phone');
    const countrySelect = document.getElementById('edit_country');
    const currencySelect = document.getElementById('edit_currency');

    if (editForm && saveBtn) {
        // Record initial values
        const initialValues = {
            name: (nameInput ? nameInput.value.trim() : ''),
            phone: (phoneInput ? phoneInput.value.trim() : ''),
            country: (countrySelect ? countrySelect.value : ''),
            currency: (currencySelect ? currencySelect.value : ''),
        };

        function hasFormChanged() {
            const currentName = nameInput ? nameInput.value.trim() : '';
            const currentPhone = phoneInput ? phoneInput.value.trim() : '';
            const currentCountry = countrySelect ? countrySelect.value : '';
            const currentCurrency = currencySelect ? currencySelect.value : '';
            const hasNewImage = fileInput && fileInput.files && fileInput.files.length > 0;

            return (
                currentName !== initialValues.name ||
                currentPhone !== initialValues.phone ||
                currentCountry !== initialValues.country ||
                currentCurrency !== initialValues.currency ||
                hasNewImage
            );
        }

        function updateSaveButtonState() {
            const changed = hasFormChanged();
            saveBtn.disabled = !changed;
        }

        // Initially disable save button because nothing has been edited yet
        updateSaveButtonState();

        // Listen for changes across all form fields
        [nameInput, phoneInput, countrySelect, currencySelect].forEach(input => {
            if (input) {
                input.addEventListener('input', updateSaveButtonState);
                input.addEventListener('change', updateSaveButtonState);
            }
        });

        if (fileInput) {
            fileInput.addEventListener('change', () => {
                if (fileInput.files && fileInput.files[0]) {
                    handleAvatarPreview(fileInput.files[0]);
                }
                updateSaveButtonState();
            });
        }

        // Prevent submit if user somehow triggers it without changing anything
        editForm.addEventListener('submit', (e) => {
            if (!hasFormChanged()) {
                e.preventDefault();
                if (window.dmAlert) {
                    window.dmAlert({
                        title: 'No Changes Detected',
                        message: 'Please make changes before saving.',
                        type: 'info',
                        buttonText: 'Got it'
                    });
                } else {
                    alert('Please make changes before saving.');
                }
            }
        });
    }
});
