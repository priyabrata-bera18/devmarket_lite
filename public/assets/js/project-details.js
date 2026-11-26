/**
 * DevMarket Lite — Product Details Gallery & Lightbox Script
 * File: public/assets/js/project-details.js
 */
(function () {
    'use strict';

    function initProjectDetails() {
        const galleryRoot = document.getElementById('dmPdpGallery');
        if (!galleryRoot) return;

        const mainImg = document.getElementById('mainProjectPreviewImage');
        const counterEl = document.getElementById('dmPdpCounter');
        const thumbButtons = Array.from(galleryRoot.querySelectorAll('.dm-pdp-thumb-btn'));
        const prevBtn = document.getElementById('dmPdpPrevBtn');
        const nextBtn = document.getElementById('dmPdpNextBtn');

        const lightbox = document.getElementById('dmPdpLightbox');
        const lightboxImg = document.getElementById('dmPdpLightboxImg');
        const lightboxCounter = document.getElementById('dmPdpLightboxCounter');
        const lightboxTrigger = document.getElementById('dmPdpLightboxTrigger');
        const lightboxClose = document.getElementById('dmPdpLightboxClose');
        const lightboxBackdrop = document.getElementById('dmPdpLightboxBackdrop');
        const lightboxPrev = document.getElementById('dmPdpLightboxPrev');
        const lightboxNext = document.getElementById('dmPdpLightboxNext');

        const items = thumbButtons.length > 0
            ? thumbButtons.map((btn) => ({
                src: btn.getAttribute('data-gallery-src'),
                alt: btn.getAttribute('data-gallery-alt') || 'Project Preview',
            }))
            : (mainImg ? [{ src: mainImg.src, alt: mainImg.alt }] : []);

        let currentIndex = Math.max(0, thumbButtons.findIndex((b) => b.classList.contains('is-active')));

        function updateActiveImage(index) {
            if (!items.length || !mainImg) return;
            currentIndex = (index + items.length) % items.length;
            const active = items[currentIndex];

            mainImg.style.opacity = '0.35';
            setTimeout(() => {
                mainImg.src = active.src;
                mainImg.alt = active.alt;
                mainImg.style.opacity = '1';
            }, 110);

            if (counterEl) {
                counterEl.textContent = (currentIndex + 1) + ' / ' + items.length;
            }

            thumbButtons.forEach((btn, idx) => {
                const isSelected = idx === currentIndex;
                btn.classList.toggle('is-active', isSelected);
                btn.setAttribute('aria-pressed', isSelected ? 'true' : 'false');
            });

            if (lightbox && !lightbox.hidden && lightboxImg) {
                lightboxImg.src = active.src;
                lightboxImg.alt = active.alt;
                if (lightboxCounter) {
                    lightboxCounter.textContent = (currentIndex + 1) + ' / ' + items.length;
                }
            }
        }

        thumbButtons.forEach((btn, idx) => {
            btn.addEventListener('click', () => updateActiveImage(idx));
        });

        if (prevBtn) {
            prevBtn.addEventListener('click', (e) => {
                e.stopPropagation();
                updateActiveImage(currentIndex - 1);
            });
        }

        if (nextBtn) {
            nextBtn.addEventListener('click', (e) => {
                e.stopPropagation();
                updateActiveImage(currentIndex + 1);
            });
        }

        function openLightbox() {
            if (!lightbox || !lightboxImg || !items.length) return;
            const active = items[currentIndex];
            lightboxImg.src = active.src;
            lightboxImg.alt = active.alt;
            if (lightboxCounter) {
                lightboxCounter.textContent = items.length > 1 ? ((currentIndex + 1) + ' / ' + items.length) : '';
            }
            lightbox.hidden = false;
            document.body.style.overflow = 'hidden';
            if (lightboxClose) lightboxClose.focus();
        }

        function closeLightbox() {
            if (!lightbox) return;
            lightbox.hidden = true;
            document.body.style.overflow = '';
            if (lightboxTrigger) lightboxTrigger.focus();
        }

        if (lightboxTrigger) {
            lightboxTrigger.addEventListener('click', openLightbox);
        }
        if (lightboxClose) {
            lightboxClose.addEventListener('click', closeLightbox);
        }
        if (lightboxBackdrop) {
            lightboxBackdrop.addEventListener('click', closeLightbox);
        }
        if (lightboxPrev) {
            lightboxPrev.addEventListener('click', () => updateActiveImage(currentIndex - 1));
        }
        if (lightboxNext) {
            lightboxNext.addEventListener('click', () => updateActiveImage(currentIndex + 1));
        }

        document.addEventListener('keydown', (e) => {
            if (!lightbox || lightbox.hidden) return;
            if (e.key === 'Escape') {
                closeLightbox();
            } else if (e.key === 'ArrowLeft' && items.length > 1) {
                updateActiveImage(currentIndex - 1);
            } else if (e.key === 'ArrowRight' && items.length > 1) {
                updateActiveImage(currentIndex + 1);
            }
        });
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initProjectDetails);
    } else {
        initProjectDetails();
    }
})();
