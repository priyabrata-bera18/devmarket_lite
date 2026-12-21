(function () {
    'use strict';

    const root = document.getElementById('dmAnnouncementBanner');
    if (!root) return;

    const slides = Array.from(root.querySelectorAll('.dm-ann-slide'));
    if (!slides.length) {
        root.remove();
        return;
    }

    const storageKey = 'dm_dismissed_announcements_v1';
    let dismissed = [];
    try {
        dismissed = JSON.parse(localStorage.getItem(storageKey) || '[]');
    } catch (e) {
        dismissed = [];
    }

    const visibleSlides = slides.filter((el) => {
        const id = el.dataset.id;
        const dismissible = el.dataset.dismissible === '1';
        if (dismissible && dismissed.includes(id)) {
            el.remove();
            return false;
        }
        return true;
    });

    if (!visibleSlides.length) {
        root.remove();
        return;
    }

    let idx = 0;
    let timer = null;

    function show(i) {
        idx = (i + visibleSlides.length) % visibleSlides.length;
        visibleSlides.forEach((s, n) => {
            s.classList.toggle('d-none', n !== idx);
        });
    }

    function startRotation() {
        if (visibleSlides.length <= 1) return;
        const reduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        if (reduced) return;
        stopRotation();
        timer = setInterval(() => show(idx + 1), 6000);
    }

    function stopRotation() {
        if (timer) clearInterval(timer);
        timer = null;
    }

    root.addEventListener('mouseenter', stopRotation);
    root.addEventListener('mouseleave', startRotation);

    root.querySelectorAll('.dm-ann-prev').forEach((btn) => btn.addEventListener('click', () => show(idx - 1)));
    root.querySelectorAll('.dm-ann-next').forEach((btn) => btn.addEventListener('click', () => show(idx + 1)));

    root.querySelectorAll('.dm-ann-close').forEach((btn) => {
        btn.addEventListener('click', () => {
            const slide = btn.closest('.dm-ann-slide');
            if (!slide || slide.dataset.dismissible !== '1') return;
            const id = slide.dataset.id;
            if (!dismissed.includes(id)) {
                dismissed.push(id);
                try { localStorage.setItem(storageKey, JSON.stringify(dismissed)); } catch (e) {}
            }
            const removeIdx = visibleSlides.indexOf(slide);
            if (removeIdx > -1) visibleSlides.splice(removeIdx, 1);
            slide.remove();
            if (!visibleSlides.length) {
                stopRotation();
                root.remove();
            } else {
                show(0);
            }
        });
    });

    show(0);
    root.classList.remove('d-none');
    startRotation();
})();
