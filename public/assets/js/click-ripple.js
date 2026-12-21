(function () {
    'use strict';

    if (window.__dmClickRippleInitialized) return;
    window.__dmClickRippleInitialized = true;

    function spawnRipple(x, y) {
        if (typeof x !== 'number' || typeof y !== 'number') return;

        const ring = document.createElement('span');
        ring.className = 'dm-click-ripple';
        ring.style.left = x + 'px';
        ring.style.top = y + 'px';
        ring.setAttribute('aria-hidden', 'true');
        document.body.appendChild(ring);
        setTimeout(() => ring.remove(), 600);

        // 6 subtle radial burst particles
        const count = 6;
        const dist = 28;
        for (let i = 0; i < count; i++) {
            const rad = ((360 / count) * i + (Math.random() * 18 - 9)) * (Math.PI / 180);
            const p = document.createElement('span');
            p.className = 'dm-click-particle';
            p.style.left = x + 'px';
            p.style.top = y + 'px';
            p.style.setProperty('--dx', Math.round(Math.cos(rad) * dist) + 'px');
            p.style.setProperty('--dy', Math.round(Math.sin(rad) * dist) + 'px');
            p.setAttribute('aria-hidden', 'true');
            document.body.appendChild(p);
            setTimeout(() => p.remove(), 550);
        }
    }

    document.addEventListener('pointerdown', (e) => {
        if (e.pointerType === 'mouse' && e.button !== 0) return;
        spawnRipple(e.clientX, e.clientY);
    }, { passive: true, capture: true });
})();
