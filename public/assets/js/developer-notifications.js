/**
 * DevMarket Lite - Developer Notifications Client Module
 * Handles AJAX interactions for:
 *   - Desktop Navbar Notification Dropdown
 *   - Dedicated Full-Page Notification Center
 *   - Mark individual notification as read
 *   - Mark all notifications as read
 *   - Delete notification with SaaS confirmation modal (window.dmConfirm)
 *   - Real-time unread badge, radar pulse, and counter synchronization
 *   - Keyboard accessibility (ESC) and outside-click handling
 * File: public/assets/js/developer-notifications.js
 */

(function () {
    'use strict';

    document.addEventListener('DOMContentLoaded', () => {
        initDeveloperNotifications();
    });

    function initDeveloperNotifications() {
        const wrap = document.getElementById('dmDevNotificationDropdownWrap');
        const notifCenterPage = document.getElementById('dmNotifCenterPage');

        // Only proceed if either navbar dropdown or notification page exists
        if (!wrap && !notifCenterPage) return;

        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
        
        // Navbar elements
        const listScroll = document.getElementById('dmDevNotificationList');
        const badge = document.getElementById('dmDevNotificationBadge');
        const pulse = document.getElementById('dmDevNotificationPulse');
        const headerCountText = document.getElementById('dmDevNotificationUnreadCount');
        const btnMarkAll = document.getElementById('dmDevBtnMarkAllRead');

        // Page Center elements
        const pageCardsWrap = document.getElementById('dmNotifCenterCards');
        const pageBtnMarkAll = document.getElementById('dmNotifCenterMarkAllBtn');
        const pageUnreadCountNum = document.getElementById('dmNotifCenterUnreadCountNum');
        const tabUnreadCount = document.getElementById('dmNotifTabUnreadCount');

        // Prevent simultaneous duplicate requests
        const inFlightRequests = new Set();

        /**
         * Update UI counters and badges across navbar, mobile dock, and notification center page
         */
        function updateUnreadCount(count) {
            count = Math.max(0, parseInt(count, 10) || 0);

            // Navbar dropdown counter
            if (headerCountText) {
                headerCountText.textContent = count;
            }

            // Navbar bell badge
            if (badge) {
                if (count > 0) {
                    badge.textContent = count > 99 ? '99+' : count;
                    badge.classList.remove('d-none');
                } else {
                    badge.classList.add('d-none');
                }
            }

            // Navbar radar pulse
            if (pulse) {
                if (count > 0) {
                    pulse.classList.remove('d-none');
                } else {
                    pulse.classList.add('d-none');
                }
            }

            // Navbar mark all button
            if (btnMarkAll) {
                if (count > 0) {
                    btnMarkAll.classList.remove('d-none');
                    btnMarkAll.disabled = false;
                } else {
                    btnMarkAll.classList.add('d-none');
                    btnMarkAll.disabled = true;
                }
            }

            // Page Center header count & pill
            if (pageUnreadCountNum) {
                pageUnreadCountNum.textContent = count;
            }

            if (pageBtnMarkAll) {
                if (count > 0) {
                    pageBtnMarkAll.classList.remove('d-none');
                    pageBtnMarkAll.disabled = false;
                } else {
                    pageBtnMarkAll.classList.add('d-none');
                    pageBtnMarkAll.disabled = true;
                }
            }

            // Page Center tab count
            if (tabUnreadCount) {
                tabUnreadCount.textContent = count;
            }

            // Quick Hub Notification Shortcut Dot (Developer)
            const quickHubNotifDot = document.getElementById('dmQuickHubNotifDot');
            if (quickHubNotifDot) {
                if (count > 0) {
                    quickHubNotifDot.classList.remove('d-none');
                } else {
                    quickHubNotifDot.classList.add('d-none');
                }
            }

            // Quick Hub Notification Shortcut Dot (Buyer)
            const buyerQuickHubNotifDot = document.getElementById('dmBuyerQuickHubNotifDot');
            if (buyerQuickHubNotifDot) {
                if (count > 0) {
                    buyerQuickHubNotifDot.classList.remove('d-none');
                } else {
                    buyerQuickHubNotifDot.classList.add('d-none');
                }
            }
        }

        /**
         * Check and render empty state for navbar dropdown list
         */
        function checkDropdownEmptyState() {
            if (!listScroll) return;
            const remainingItems = listScroll.querySelectorAll('.dm-dev-notif-item');
            if (remainingItems.length === 0) {
                listScroll.innerHTML = `
                    <div class="dm-dev-notif-empty" id="dmDevNotifEmptyState">
                        <div class="dm-dev-notif-empty-icon">
                            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"></path>
                                <path d="M13.73 21a2 2 0 0 1-3.46 0"></path>
                                <line x1="2" y1="2" x2="22" y2="22"></line>
                            </svg>
                        </div>
                        <div class="dm-dev-notif-empty-title">No notifications yet</div>
                        <p class="dm-dev-notif-empty-text">You're all caught up! Updates regarding your projects and proposals will appear here.</p>
                    </div>
                `;
            }
        }

        /**
         * Check and render empty state for full page notification center
         */
        function checkPageEmptyState() {
            if (!pageCardsWrap) return;
            const remainingCards = pageCardsWrap.querySelectorAll('.dm-notif-card');
            if (remainingCards.length === 0) {
                pageCardsWrap.innerHTML = `
                    <div class="dm-notif-page-empty" id="dmNotifCenterEmptyState">
                        <div class="dm-notif-page-empty-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"></path>
                                <path d="M13.73 21a2 2 0 0 1-3.46 0"></path>
                                <line x1="2" y1="2" x2="22" y2="22"></line>
                            </svg>
                        </div>
                        <h2 class="dm-notif-page-empty-title">No Notifications Yet</h2>
                        <p class="dm-notif-page-empty-desc">Your notification center is empty. When your projects are approved or category suggestions are reviewed, you'll see them here.</p>
                        <a href="/developer/dashboard" class="dm-notif-page-empty-btn">
                            <span>Go to Dashboard</span>
                        </a>
                    </div>
                `;
            }
        }

        /**
         * Authenticated AJAX request helper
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

            const data = await response.json();
            if (!response.ok) {
                throw new Error(data.message || `Request failed with status ${response.status}`);
            }

            return data;
        }

        /**
         * Close open context dropdown menus
         */
        function closeAllContextMenus() {
            document.querySelectorAll('.dm-dev-notif-context-menu.show').forEach(m => {
                m.classList.remove('show');
            });
        }

        /**
         * 1. Mark All As Read (Navbar Dropdown)
         */
        if (btnMarkAll && wrap) {
            btnMarkAll.addEventListener('click', async (e) => {
                e.preventDefault();
                e.stopPropagation();

                const url = wrap.dataset.readAllUrl;
                if (!url || inFlightRequests.has('read-all')) return;

                inFlightRequests.add('read-all');
                btnMarkAll.disabled = true;
                const originalText = btnMarkAll.innerHTML;
                btnMarkAll.innerHTML = `
                    <span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true" style="width: 11px; height: 11px;"></span>
                    Marking...
                `;

                try {
                    const data = await sendNotificationRequest(url, 'POST');
                    if (data.success) {
                        if (listScroll) {
                            const unreadItems = listScroll.querySelectorAll('.dm-dev-notif-item.unread');
                            unreadItems.forEach(item => {
                                item.classList.remove('unread');
                                item.classList.add('read');
                                const quickBtn = item.querySelector('.dm-dev-notif-quick-read');
                                if (quickBtn) quickBtn.remove();
                                const markReadCtx = item.querySelector('[data-action="mark-read"]');
                                if (markReadCtx) markReadCtx.remove();
                            });
                        }

                        // Also sync any cards on full page if present
                        if (pageCardsWrap) {
                            pageCardsWrap.querySelectorAll('.dm-notif-card.unread').forEach(c => {
                                c.classList.remove('unread');
                                c.classList.add('read');
                                const quickBtn = c.querySelector('[data-action="mark-read"]');
                                if (quickBtn) quickBtn.remove();
                            });
                        }

                        updateUnreadCount(0);

                        if (window.showToast) {
                            window.showToast({
                                message: data.message || 'All notifications marked as read',
                                type: 'success',
                                title: 'Developer Notifications'
                            });
                        }
                    }
                } catch (err) {
                    if (window.showToast) {
                        window.showToast({
                            message: err.message || 'Failed to update notifications',
                            type: 'error',
                            title: 'Error'
                        });
                    }
                } finally {
                    inFlightRequests.delete('read-all');
                    btnMarkAll.innerHTML = originalText;
                    btnMarkAll.disabled = false;
                }
            });
        }

        /**
         * 2. Mark All As Read (Full Page Notification Center)
         */
        if (pageBtnMarkAll) {
            pageBtnMarkAll.addEventListener('click', async (e) => {
                e.preventDefault();
                e.stopPropagation();

                const url = pageBtnMarkAll.dataset.url;
                if (!url || inFlightRequests.has('page-read-all')) return;

                inFlightRequests.add('page-read-all');
                pageBtnMarkAll.disabled = true;
                const originalText = pageBtnMarkAll.innerHTML;
                pageBtnMarkAll.innerHTML = `
                    <span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true" style="width: 13px; height: 13px;"></span>
                    Marking all read...
                `;

                try {
                    const data = await sendNotificationRequest(url, 'POST');
                    if (data.success) {
                        if (pageCardsWrap) {
                            const unreadCards = pageCardsWrap.querySelectorAll('.dm-notif-card.unread');
                            unreadCards.forEach(card => {
                                card.classList.remove('unread');
                                card.classList.add('read');
                                const quickBtn = card.querySelector('[data-action="mark-read"]');
                                if (quickBtn) quickBtn.remove();
                            });
                        }

                        // Also sync navbar dropdown items if rendered
                        if (listScroll) {
                            listScroll.querySelectorAll('.dm-dev-notif-item.unread').forEach(item => {
                                item.classList.remove('unread');
                                item.classList.add('read');
                                const quickBtn = item.querySelector('.dm-dev-notif-quick-read');
                                if (quickBtn) quickBtn.remove();
                            });
                        }

                        updateUnreadCount(0);

                        if (window.showToast) {
                            window.showToast({
                                message: data.message || 'All notifications marked as read',
                                type: 'success',
                                title: 'Developer Notifications'
                            });
                        }
                    }
                } catch (err) {
                    if (window.showToast) {
                        window.showToast({
                            message: err.message || 'Failed to update notifications',
                            type: 'error',
                            title: 'Error'
                        });
                    }
                } finally {
                    inFlightRequests.delete('page-read-all');
                    pageBtnMarkAll.innerHTML = originalText;
                    pageBtnMarkAll.disabled = false;
                }
            });
        }

        /**
         * 3. Delegated Action Handling inside Dropdown List
         */
        if (listScroll) {
            listScroll.addEventListener('click', async (e) => {
                handleItemAction(e, '.dm-dev-notif-item', checkDropdownEmptyState);
            });
        }

        /**
         * 4. Delegated Action Handling inside Page Center Cards
         */
        if (pageCardsWrap) {
            pageCardsWrap.addEventListener('click', async (e) => {
                handleItemAction(e, '.dm-notif-card', checkPageEmptyState);
            });
        }

        /**
         * Core action handler for individual notification items (Read / Delete)
         */
        async function handleItemAction(e, itemSelector, onEmptyCallback) {
            const targetBtn = e.target.closest('[data-action]');
            const contextTrigger = e.target.closest('[data-bs-toggle="dropdown"]');

            // Allow Bootstrap dropdown trigger
            if (contextTrigger) return;

            if (!targetBtn) return;

            e.preventDefault();
            e.stopPropagation();

            const action = targetBtn.dataset.action;
            const url = targetBtn.dataset.url;
            const item = targetBtn.closest(itemSelector);
            if (!item || !url) return;

            const notificationId = item.dataset.id || url;
            if (inFlightRequests.has(notificationId)) return;

            closeAllContextMenus();

            // Action A: Mark as Read
            if (action === 'mark-read') {
                inFlightRequests.add(notificationId);
                targetBtn.disabled = true;

                try {
                    const data = await sendNotificationRequest(url, 'POST');
                    if (data.success) {
                        item.classList.remove('unread');
                        item.classList.add('read');

                        // Remove all mark-read triggers inside this item
                        const quickBtns = item.querySelectorAll('[data-action="mark-read"]');
                        quickBtns.forEach(btn => btn.remove());

                        updateUnreadCount(data.unread_count);

                        if (window.showToast) {
                            window.showToast({
                                message: data.message || 'Notification marked as read',
                                type: 'success',
                                title: 'Notifications'
                            });
                        }
                    }
                } catch (err) {
                    if (window.showToast) {
                        window.showToast({
                            message: err.message || 'Could not mark notification as read',
                            type: 'error',
                            title: 'Error'
                        });
                    }
                } finally {
                    inFlightRequests.delete(notificationId);
                    targetBtn.disabled = false;
                }
            }

            // Action B: Delete Notification with Confirmation
            if (action === 'delete') {
                let confirmed = false;
                if (window.dmConfirm) {
                    confirmed = await window.dmConfirm({
                        title: 'Delete Notification',
                        message: 'Are you sure you want to delete this notification? This action cannot be undone.',
                        type: 'danger',
                        confirmText: 'Delete Notification',
                        cancelText: 'Cancel'
                    });
                } else {
                    confirmed = window.confirm('Are you sure you want to delete this notification?');
                }

                if (!confirmed) return;

                inFlightRequests.add(notificationId);
                targetBtn.disabled = true;

                try {
                    const data = await sendNotificationRequest(url, 'DELETE');
                    if (data.success) {
                        // Smooth removal animation
                        item.style.transition = 'all 0.22s ease';
                        item.style.opacity = '0';
                        item.style.transform = 'translateX(20px)';
                        item.style.height = `${item.offsetHeight}px`;

                        setTimeout(() => {
                            item.remove();
                            if (typeof onEmptyCallback === 'function') {
                                onEmptyCallback();
                            }
                        }, 220);

                        updateUnreadCount(data.unread_count);

                        if (window.showToast) {
                            window.showToast({
                                message: data.message || 'Notification deleted',
                                type: 'success',
                                title: 'Notifications'
                            });
                        }
                    }
                } catch (err) {
                    if (window.showToast) {
                        window.showToast({
                            message: err.message || 'Failed to delete notification',
                            type: 'error',
                            title: 'Error'
                        });
                    }
                } finally {
                    inFlightRequests.delete(notificationId);
                    targetBtn.disabled = false;
                }
            }
        }

        // Close context menus on ESC key
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                closeAllContextMenus();
            }
        });
    }
})();
