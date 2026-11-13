/**
 * DevMarket Lite - Admin Notifications Management Module
 * Handles AJAX interactions for:
 *  - Mark individual notification as read
 *  - Mark all notifications as read
 *  - Delete notification with browser confirmation dialog
 *  - Real-time unread badge, pulse, and header count updates
 * File: public/assets/js/adminJS/admin-notifications.js
 */

(function () {
    'use strict';

    document.addEventListener('DOMContentLoaded', () => {
        initAdminNotifications();
    });

    function initAdminNotifications() {
        const wrap = document.getElementById('adminNotificationDropdownWrap');
        if (!wrap) return;

        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
        const listScroll = document.getElementById('notificationListScroll');
        const badge = document.getElementById('notificationBadge');
        const pulse = document.getElementById('notificationPulse');
        const headerBadge = document.getElementById('notificationHeaderBadge');
        const headerCountText = document.getElementById('notificationUnreadCountText');
        const btnMarkAll = document.getElementById('btnMarkAllRead');

        /**
         * Update UI counters and badges
         */
        function updateUnreadCount(count) {
            count = Math.max(0, parseInt(count, 10) || 0);

            if (headerCountText) {
                headerCountText.textContent = count;
            }

            if (badge) {
                if (count > 0) {
                    badge.textContent = count > 99 ? '99+' : count;
                    badge.classList.remove('d-none');
                } else {
                    badge.classList.add('d-none');
                }
            }

            if (pulse) {
                if (count > 0) {
                    pulse.classList.remove('d-none');
                } else {
                    pulse.classList.add('d-none');
                }
            }

            if (btnMarkAll) {
                if (count > 0) {
                    btnMarkAll.classList.remove('d-none');
                    btnMarkAll.disabled = false;
                } else {
                    btnMarkAll.classList.add('d-none');
                    btnMarkAll.disabled = true;
                }
            }
        }

        /**
         * Check and render empty state if all items are deleted
         */
        function checkEmptyState() {
            if (!listScroll) return;
            const remainingItems = listScroll.querySelectorAll('.notification-item');
            if (remainingItems.length === 0) {
                listScroll.innerHTML = `
                    <div class="text-center text-muted py-4 px-3" id="notifEmptyState">
                        <i class="bi bi-bell-slash fs-4 d-block mb-2 text-secondary opacity-50"></i>
                        <span class="small fw-semibold">No notifications yet.</span>
                    </div>
                `;
            }
        }

        /**
         * Generic helper to send authenticated AJAX requests
         */
        async function sendNotificationRequest(url, method = 'POST') {
            const headers = {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json',
                'Content-Type': 'application/json',
            };
            if (csrfToken) {
                headers['X-CSRF-TOKEN'] = csrfToken;
            }

            const response = await fetch(url, {
                method: method,
                headers: headers
            });

            if (!response.ok) {
                const errorData = await response.json().catch(() => ({}));
                throw new Error(errorData.message || `Request failed with status ${response.status}`);
            }

            return await response.json();
        }

        /**
         * Close any open Bootstrap dropdown inside an element
         */
        function closeParentDropdown(element) {
            const dropdownEl = element.closest('.dropdown');
            if (dropdownEl && window.bootstrap && window.bootstrap.Dropdown) {
                const toggle = dropdownEl.querySelector('[data-bs-toggle="dropdown"]');
                if (toggle) {
                    const instance = window.bootstrap.Dropdown.getInstance(toggle);
                    if (instance) instance.hide();
                }
            }
        }

        /**
         * Handle "Mark all as read"
         */
        if (btnMarkAll) {
            btnMarkAll.addEventListener('click', async (e) => {
                e.preventDefault();
                e.stopPropagation();

                const readAllUrl = wrap.dataset.readAllUrl;
                if (!readAllUrl || btnMarkAll.disabled) return;

                btnMarkAll.disabled = true;
                const originalHtml = btnMarkAll.innerHTML;
                btnMarkAll.innerHTML = `
                    <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true" style="width: 11px; height: 11px;"></span>
                    <span>Updating...</span>
                `;

                try {
                    const data = await sendNotificationRequest(readAllUrl, 'POST');
                    if (data.success) {
                        // Mark all items visually in the DOM
                        const unreadItems = listScroll.querySelectorAll('.notification-item.unread');
                        unreadItems.forEach((item) => {
                            item.classList.remove('unread');
                            item.classList.add('read');
                            item.dataset.isUnread = '0';

                            const dot = item.querySelector('.notif-dot');
                            if (dot) {
                                dot.classList.remove('unread-dot');
                                dot.classList.add('read-dot');
                            }

                            // Hide mark as read buttons
                            const quickBtn = item.querySelector('.notif-quick-read-btn');
                            if (quickBtn) quickBtn.remove();

                            const menuItem = item.querySelector('.menu-item-mark-read');
                            if (menuItem) menuItem.classList.add('d-none');
                        });

                        updateUnreadCount(0);

                        if (window.showToast) {
                            window.showToast({ message: data.message || 'All notifications marked as read', type: 'success', title: 'Notifications' });
                        }
                    }
                } catch (err) {
                    if (window.showToast) {
                        window.showToast({ message: err.message || 'Failed to update notifications', type: 'error', title: 'Error' });
                    }
                } finally {
                    btnMarkAll.disabled = false;
                    btnMarkAll.innerHTML = originalHtml;
                }
            });
        }

        /**
         * Delegated listener for individual notification actions:
         * Mark as Read & Delete (with confirmation dialog)
         */
        if (listScroll) {
            listScroll.addEventListener('click', async (e) => {
                const targetBtn = e.target.closest('[data-action]');
                if (!targetBtn) return;

                e.preventDefault();
                e.stopPropagation();

                if (targetBtn.disabled) return;

                const action = targetBtn.dataset.action;
                const url = targetBtn.dataset.url;
                const item = targetBtn.closest('.notification-item');
                if (!item || !url) return;

                // Close the contextual menu immediately
                closeParentDropdown(targetBtn);

                // 1. Mark as Read action
                if (action === 'mark-read') {
                    targetBtn.disabled = true;
                    try {
                        const data = await sendNotificationRequest(url, 'POST');
                        if (data.success) {
                            // Update item visually
                            item.classList.remove('unread');
                            item.classList.add('read');
                            item.dataset.isUnread = '0';

                            const dot = item.querySelector('.notif-dot');
                            if (dot) {
                                dot.classList.remove('unread-dot');
                                dot.classList.add('read-dot');
                            }

                            // Remove quick mark-as-read shortcut
                            const quickBtn = item.querySelector('.notif-quick-read-btn');
                            if (quickBtn) quickBtn.remove();

                            // Hide mark-as-read in contextual menu
                            const menuItem = item.querySelector('.menu-item-mark-read');
                            if (menuItem) menuItem.classList.add('d-none');

                            updateUnreadCount(data.unread_count);

                            if (window.showToast) {
                                window.showToast({ message: data.message || 'Notification marked as read', type: 'success', title: 'Notifications' });
                            }
                        }
                    } catch (err) {
                        if (window.showToast) {
                            window.showToast({ message: err.message || 'Failed to mark notification as read', type: 'error', title: 'Error' });
                        }
                    } finally {
                        targetBtn.disabled = false;
                    }
                }

                // 2. Delete action with confirmation
                if (action === 'delete') {
                    const confirmed = window.dmConfirm ? await window.dmConfirm({
                        title: 'Delete Notification',
                        message: 'Are you sure you want to delete this notification? This action cannot be undone.',
                        type: 'danger',
                        confirmText: 'Delete Notification',
                        cancelText: 'Cancel'
                    }) : window.confirm('Are you sure you want to delete this notification?');

                    if (!confirmed) {
                        return;
                    }

                    targetBtn.disabled = true;
                    try {
                        const data = await sendNotificationRequest(url, 'DELETE');
                        if (data.success) {
                            // Smooth removal animation
                            item.style.transition = 'all 0.25s ease';
                            item.style.opacity = '0';
                            item.style.transform = 'translateX(20px)';
                            item.style.height = `${item.offsetHeight}px`;

                            setTimeout(() => {
                                item.remove();
                                checkEmptyState();
                            }, 250);

                            updateUnreadCount(data.unread_count);

                            if (window.showToast) {
                                window.showToast({ message: data.message || 'Notification deleted', type: 'success', title: 'Notifications' });
                            }
                        }
                    } catch (err) {
                        if (window.showToast) {
                            window.showToast({ message: err.message || 'Failed to delete notification', type: 'error', title: 'Error' });
                        }
                        targetBtn.disabled = false;
                    }
                }
            });
        }
    }
})();
