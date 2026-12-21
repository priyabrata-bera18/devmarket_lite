(function () {
    'use strict';

    const overlay = document.getElementById('dmGlobalLoader');
    if (!overlay) return;

    let safetyTimer = null;

    function showLoader() {
        overlay.classList.remove('is-hidden');
        overlay.setAttribute('aria-hidden', 'false');
        clearTimeout(safetyTimer);
        // Safety fallback so the loader can never remain permanently stuck
        safetyTimer = setTimeout(hideLoader, 5000);
    }

    function hideLoader() {
        clearTimeout(safetyTimer);
        overlay.classList.add('is-hidden');
        overlay.setAttribute('aria-hidden', 'true');
    }

    window.DevMarketLoader = {
        show: showLoader,
        hide: hideLoader,
    };

    // Keep visible until the entire page (images, styles, scripts) finishes loading
    function hideWhenReady() {
        // Double rAF gives the browser one smooth painted frame before fading out
        requestAnimationFrame(() => {
            requestAnimationFrame(hideLoader);
        });
    }

    // Safety fallback so a hung third-party asset never traps the user
    safetyTimer = setTimeout(hideLoader, 8000);

    if (document.readyState === 'complete') {
        hideWhenReady();
    } else {
        window.addEventListener('load', hideWhenReady, { once: true });
    }

    // Hide cleanly on Back/Forward bfcache restore
    window.addEventListener('pageshow', function (e) {
        if (e.persisted || document.readyState === 'complete') {
            hideLoader();
        }
    });

    // Show smoothly on genuine same-origin full-page link navigation
    document.addEventListener('click', function (e) {
        if (e.defaultPrevented || e.button !== 0 || e.metaKey || e.ctrlKey || e.shiftKey || e.altKey) {
            return;
        }

        const link = e.target.closest('a[href]');
        if (!link) return;

        // Skip explicit opt-outs, downloads, new tabs, dropdown toggles, modal triggers
        if (
            link.hasAttribute('download') ||
            link.hasAttribute('data-no-loader') ||
            link.hasAttribute('data-bs-toggle') ||
            (link.target && link.target.toLowerCase() !== '_self')
        ) {
            return;
        }

        const rawHref = (link.getAttribute('href') || '').trim();
        if (
            !rawHref ||
            rawHref === '#' ||
            rawHref.startsWith('#') ||
            rawHref.startsWith('javascript:') ||
            rawHref.startsWith('mailto:') ||
            rawHref.startsWith('tel:')
        ) {
            return;
        }

        let targetUrl;
        try {
            targetUrl = new URL(link.href, window.location.href);
        } catch {
            return;
        }

        // Skip external origins and same-page hash changes
        if (targetUrl.origin !== window.location.origin) return;
        if (
            targetUrl.pathname === window.location.pathname &&
            targetUrl.search === window.location.search &&
            targetUrl.hash
        ) {
            return;
        }

        // Skip download/export/checkout endpoints
        if (/\/(download|export|razorpay|webhook)/i.test(targetUrl.pathname)) {
            return;
        }

        showLoader();
    });
})();
