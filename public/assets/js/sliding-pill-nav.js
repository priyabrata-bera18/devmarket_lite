(function () {
    'use strict';

    function initSlidingPillNav() {
        const container = document.querySelector('.dm-project-filter');
        if (!container || container.dataset.pillInitialized) return;
        container.dataset.pillInitialized = '1';

        const indicator = container.querySelector('.dm-pill-indicator');
        const buttons = Array.from(container.querySelectorAll('.dm-project-filter-btn'));
        if (!indicator || !buttons.length) return;

        function moveTo(btn, instant) {
            if (!btn) return;
            if (instant) {
                indicator.style.transition = 'none';
            }
            const x = btn.offsetLeft;
            const w = btn.offsetWidth;
            indicator.style.width = w + 'px';
            indicator.style.transform = `translateX(${x}px)`;
            indicator.classList.add('is-ready');
            if (instant) {
                void indicator.offsetWidth;
                indicator.style.transition = '';
            }
        }

        function syncActive(instant) {
            const active = container.querySelector('.dm-project-filter-btn.active') || buttons[0];
            moveTo(active, instant);
        }

        buttons.forEach((btn) => {
            btn.addEventListener('click', () => {
                if (btn.classList.contains('active')) return;
                buttons.forEach((b) => {
                    b.classList.remove('active');
                    b.setAttribute('aria-selected', 'false');
                });
                btn.classList.add('active');
                btn.setAttribute('aria-selected', 'true');
                moveTo(btn, false);
                if (btn.scrollIntoView) {
                    btn.scrollIntoView({ behavior: 'smooth', inline: 'nearest', block: 'nearest' });
                }
            });
        });

        const resetBtn = document.getElementById('dmResetFilterBtn');
        if (resetBtn) {
            resetBtn.addEventListener('click', () => {
                setTimeout(() => syncActive(false), 30);
            });
        }

        window.addEventListener('resize', () => syncActive(true), { passive: true });
        if (document.fonts && document.fonts.ready) {
            document.fonts.ready.then(() => syncActive(true));
        }

        // Initial position
        requestAnimationFrame(() => syncActive(true));
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initSlidingPillNav);
    } else {
        initSlidingPillNav();
    }
})();
