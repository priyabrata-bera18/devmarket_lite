/**
 * DevMarket Lite — Buyer Wishlist AJAX Handler (No Page Reload)
 */
(function () {
    'use strict';

    function getCsrfToken() {
        return document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
    }

    function showWishlistToast(message, type) {
        if (typeof window.showToast === 'function') {
            window.showToast(message, type || 'success');
        } else if (typeof window.DevMarketToast === 'function') {
            window.DevMarketToast(message, type || 'success');
        }
    }

    function updateHeaderCounters(count) {
        const numericCount = parseInt(count, 10) || 0;
        const badges = document.querySelectorAll('.dm-wishlist-count-badge');
        badges.forEach(badge => {
            badge.textContent = numericCount > 99 ? '99+' : String(numericCount);
            badge.style.display = numericCount > 0 ? '' : 'none';
        });

        const pageCount = document.getElementById('dmWishlistPageTotal');
        if (pageCount) {
            pageCount.textContent = String(numericCount);
        }
    }

    function setButtonState(btn, isWishlisted) {
        btn.setAttribute('data-wishlisted', isWishlisted ? '1' : '0');
        btn.classList.toggle('is-wishlisted', isWishlisted);
        btn.setAttribute('aria-pressed', isWishlisted ? 'true' : 'false');
        btn.setAttribute('title', isWishlisted ? 'Remove from Wishlist' : 'Add to Wishlist');

        const icon = btn.querySelector('i');
        if (icon) {
            icon.className = isWishlisted ? 'bi bi-heart-fill text-danger' : 'bi bi-heart';
        }
    }

    function syncAllButtonsForProject(projectId, isWishlisted) {
        document.querySelectorAll(`.dm-wishlist-toggle-btn[data-project-id="${projectId}"]`).forEach(btn => {
            setButtonState(btn, isWishlisted);
        });
    }

    async function handleWishlistClick(e) {
        const btn = e.target.closest('.dm-wishlist-toggle-btn');
        if (!btn) return;

        e.preventDefault();
        e.stopPropagation();

        if (btn.disabled) return;

        const isGuest = btn.getAttribute('data-guest') === '1';
        if (isGuest) {
            showWishlistToast('Please login as a buyer to save projects to your wishlist.', 'warning');
            return;
        }

        const projectId = btn.getAttribute('data-project-id');
        const currentlyWishlisted = btn.getAttribute('data-wishlisted') === '1';
        const storeUrl = btn.getAttribute('data-store-url');
        const destroyUrl = btn.getAttribute('data-destroy-url');
        const removeCardOnSuccess = btn.getAttribute('data-remove-card') === '1';

        const targetUrl = currentlyWishlisted ? destroyUrl : storeUrl;
        const method = currentlyWishlisted ? 'DELETE' : 'POST';

        // Optimistic update
        btn.disabled = true;
        setButtonState(btn, !currentlyWishlisted);

        try {
            const response = await fetch(targetUrl, {
                method: method,
                headers: {
                    'Accept': 'application/json',
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': getCsrfToken(),
                    'X-Requested-With': 'XMLHttpRequest'
                }
            });

            if (response.status === 401 || response.status === 403) {
                throw new Error('Please login with a buyer account to manage your wishlist.');
            }

            const data = await response.json();
            if (!response.ok || !data.success) {
                throw new Error(data.message || 'Unable to update wishlist.');
            }

            syncAllButtonsForProject(projectId, Boolean(data.is_wishlisted));
            updateHeaderCounters(data.wishlist_count);
            showWishlistToast(data.message || (data.is_wishlisted ? 'Added to wishlist.' : 'Removed from wishlist.'), 'success');

            if (removeCardOnSuccess && !data.is_wishlisted) {
                const cardCol = btn.closest('.dm-wishlist-card-col');
                if (cardCol) {
                    cardCol.remove();
                    const remaining = document.querySelectorAll('.dm-wishlist-card-col').length;
                    const emptyState = document.getElementById('dmWishlistEmptyState');
                    const grid = document.getElementById('dmWishlistGrid');
                    if (remaining === 0 && emptyState && grid) {
                        grid.style.display = 'none';
                        emptyState.style.display = 'block';
                    }
                }
            }
        } catch (err) {
            // Rollback optimistic update on failure
            setButtonState(btn, currentlyWishlisted);
            showWishlistToast(err.message || 'Network error updating wishlist.', 'error');
        } finally {
            btn.disabled = false;
        }
    }

    document.addEventListener('click', handleWishlistClick);
})();
