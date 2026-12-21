(function () {
    'use strict';

    function attachImageSkeleton(img) {
        if (!img || img.dataset.dmSkelBound) return;
        img.dataset.dmSkelBound = '1';

        if (img.complete && img.naturalWidth > 0) return;

        img.classList.add('dm-img-loading');
        const clear = () => img.classList.remove('dm-img-loading');
        img.addEventListener('load', clear, { once: true });
        img.addEventListener('error', clear, { once: true });
    }

    function scanImages(root) {
        (root || document).querySelectorAll('img').forEach(attachImageSkeleton);
    }

    window.DevMarketSkeleton = {
        scanImages: scanImages,
        attachImage: attachImageSkeleton
    };

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', () => scanImages(document));
    } else {
        scanImages(document);
    }
})();
