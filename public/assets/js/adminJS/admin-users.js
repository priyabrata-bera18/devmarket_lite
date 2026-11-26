/**
 * DevMarket Lite - Admin User Management JavaScript
 * Handles dynamic status activation/deactivation via AJAX, modal confirmations,
 * search clearing, and filter interactions.
 * File: public/assets/js/adminJS/admin-users.js
 */

(function () {
    'use strict';

    document.addEventListener('DOMContentLoaded', function () {
        initSearchControls();
        initStatusToggle();
    });

    /**
     * Search Input Clear Button
     */
    function initSearchControls() {
        const searchInput = document.getElementById('dmUserSearchInput');
        const clearBtn = document.getElementById('dmUserSearchClear');

        if (!searchInput || !clearBtn) return;

        function toggleClearBtn() {
            clearBtn.style.display = searchInput.value.trim().length > 0 ? 'block' : 'none';
        }

        toggleClearBtn();

        searchInput.addEventListener('input', toggleClearBtn);

        clearBtn.addEventListener('click', function () {
            searchInput.value = '';
            toggleClearBtn();
            searchInput.focus();
            // Automatically submit if clearing an active search
            if (window.location.search.includes('search=')) {
                searchInput.closest('form').submit();
            }
        });
    }

    /**
     * Account Status Toggle with dmConfirm & Toast notifications
     */
    function initStatusToggle() {
        document.addEventListener('click', async function (e) {
            const btn = e.target.closest('[data-action="toggle-status"]');
            if (!btn) return;

            e.preventDefault();

            const userId = btn.getAttribute('data-user-id');
            const userName = btn.getAttribute('data-user-name') || 'this user';
            const currentStatus = parseInt(btn.getAttribute('data-current-status'), 10);
            const targetStatus = currentStatus === 1 ? 0 : 1;
            const actionVerb = targetStatus === 1 ? 'activate' : 'deactivate';
            const actionTitle = targetStatus === 1 ? 'Activate Account' : 'Deactivate Account';
            const actionMsg = targetStatus === 1
                ? `Are you sure you want to activate the account for "${userName}"? The user will be able to log in immediately.`
                : `Are you sure you want to deactivate the account for "${userName}"? The user will no longer be able to log in.`;

            // Prompt confirmation using DevMarket common modal or standard confirm
            let confirmed = false;
            if (typeof window.dmConfirm === 'function') {
                confirmed = await window.dmConfirm({
                    title: actionTitle,
                    message: actionMsg,
                    type: targetStatus === 1 ? 'success' : 'danger',
                    confirmText: targetStatus === 1 ? 'Activate' : 'Deactivate',
                    cancelText: 'Cancel'
                });
            } else {
                confirmed = window.confirm(actionMsg);
            }

            if (!confirmed) return;

            // Visual loading state on the button
            const originalHtml = btn.innerHTML;
            btn.disabled = true;
            btn.innerHTML = `<i class="fa-solid fa-spinner fa-spin"></i> <span>Updating...</span>`;

            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
            const url = `/admin/users/${userId}/status`;

            try {
                const response = await fetch(url, {
                    method: 'PATCH',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrfToken || ''
                    },
                    body: JSON.stringify({
                        status: targetStatus
                    })
                });

                const data = await response.json();

                if (response.ok && data.success) {
                    // Update DOM elements on the row or page
                    btn.setAttribute('data-current-status', targetStatus);

                    if (targetStatus === 1) {
                        btn.className = 'dm-user-btn-toggle btn-deactivate';
                        btn.innerHTML = `<i class="fa-solid fa-user-slash"></i> <span>Deactivate</span>`;
                    } else {
                        btn.className = 'dm-user-btn-toggle btn-activate';
                        btn.innerHTML = `<i class="fa-solid fa-user-check"></i> <span>Activate</span>`;
                    }

                    // Update Status Pill if in table row
                    const row = document.getElementById(`userRow_${userId}`);
                    if (row) {
                        const statusPillContainer = row.querySelector('.dm-status-pill-container');
                        if (statusPillContainer) {
                            if (targetStatus === 1) {
                                statusPillContainer.innerHTML = `
                                    <span class="dm-status-pill dm-status-active">
                                        <span class="dm-status-dot"></span>
                                        <span>Active</span>
                                    </span>
                                `;
                            } else {
                                statusPillContainer.innerHTML = `
                                    <span class="dm-status-pill dm-status-inactive">
                                        <span class="dm-status-dot"></span>
                                        <span>Inactive</span>
                                    </span>
                                `;
                            }
                        }
                    }

                    // Update Status Badge if in user details page
                    const detailBadge = document.getElementById('dmUserDetailStatusBadge');
                    if (detailBadge) {
                        if (targetStatus === 1) {
                            detailBadge.className = 'dm-status-pill dm-status-active';
                            detailBadge.innerHTML = `<span class="dm-status-dot"></span><span>Active</span>`;
                        } else {
                            detailBadge.className = 'dm-status-pill dm-status-inactive';
                            detailBadge.innerHTML = `<span class="dm-status-dot"></span><span>Inactive</span>`;
                        }
                    }

                    // Show success Toast
                    if (typeof window.showToast === 'function') {
                        window.showToast({
                            message: data.message || `User account successfully ${actionVerb}d.`,
                            type: 'success',
                            title: 'Status Updated'
                        });
                    }
                } else {
                    throw new Error(data.message || 'Failed to update account status.');
                }
            } catch (err) {
                console.error('Status update error:', err);
                btn.innerHTML = originalHtml;
                btn.disabled = false;

                if (typeof window.showToast === 'function') {
                    window.showToast({
                        message: err.message || 'An error occurred while updating status.',
                        type: 'error',
                        title: 'Error'
                    });
                } else {
                    alert(err.message || 'An error occurred while updating status.');
                }
            } finally {
                btn.disabled = false;
            }
        });
    }
})();

