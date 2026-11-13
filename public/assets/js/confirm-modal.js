/**
 * DevMarket Lite - Common Confirmation & Alert Modal System
 * Provides sleek, reusable, Promise-based modal dialogs to replace native window.confirm() and window.alert().
 *
 * Usage:
 *   // 1. Confirm dialog (async/await)
 *   const confirmed = await window.dmConfirm({
 *       title: 'Delete Notification',
 *       message: 'Are you sure you want to delete this notification? This action cannot be undone.',
 *       type: 'danger',        // 'danger' | 'warning' | 'info' | 'primary' | 'success'
 *       confirmText: 'Delete',
 *       cancelText: 'Cancel'
 *   });
 *   if (confirmed) { ... }
 *
 *   // 2. Shorthand Confirm
 *   if (await window.dmConfirm('Are you sure you want to delete this item?')) { ... }
 *
 *   // 3. Alert dialog (async/await)
 *   await window.dmAlert({
 *       title: 'Notice',
 *       message: 'Please select a valid image file.',
 *       type: 'warning',
 *       buttonText: 'Got it'
 *   });
 *
 *   // 4. Shorthand Alert
 *   await window.dmAlert('Changes saved successfully!');
 */

(function () {
    // Standard SVGs
    const ICONS = {
        danger: `<svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>`,
        warning: `<svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" /></svg>`,
        info: `<svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><circle cx="12" cy="12" r="10" /><line x1="12" y1="16" x2="12" y2="12" /><line x1="12" y1="8" x2="12.01" y2="8" /></svg>`,
        primary: `<svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>`,
        success: `<svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>`
    };

    let activeResolver = null;
    let modalEl = null;
    let cardEl = null;
    let iconWrapEl = null;
    let titleEl = null;
    let messageEl = null;
    let cancelBtn = null;
    let confirmBtn = null;
    let closeBtn = null;

    // Helper: Ensure modal exists in DOM
    function ensureModalDOM() {
        modalEl = document.getElementById('dmCommonModal');
        if (!modalEl) {
            const wrapper = document.createElement('div');
            wrapper.innerHTML = `
                <div class="dm-modal-backdrop" id="dmCommonModal" role="dialog" aria-modal="true" tabindex="-1">
                    <div class="dm-modal-card dm-modal-type-danger" id="dmModalCard">
                        <button type="button" class="dm-modal-close-btn" id="dmModalCloseBtn" aria-label="Close dialog">&times;</button>
                        <div class="dm-modal-icon-wrap" id="dmModalIconWrap">
                            ${ICONS.danger}
                        </div>
                        <h3 class="dm-modal-title" id="dmModalTitle">Confirm Action</h3>
                        <p class="dm-modal-message" id="dmModalMessage">Are you sure you want to perform this action?</p>
                        <div class="dm-modal-actions" id="dmModalActions">
                            <button type="button" class="dm-modal-btn dm-modal-btn-cancel" id="dmModalCancelBtn">Cancel</button>
                            <button type="button" class="dm-modal-btn dm-modal-btn-confirm" id="dmModalConfirmBtn">Confirm</button>
                        </div>
                    </div>
                </div>
            `.trim();
            modalEl = wrapper.firstElementChild;
            document.body.appendChild(modalEl);
        }

        cardEl = modalEl.querySelector('#dmModalCard');
        iconWrapEl = modalEl.querySelector('#dmModalIconWrap');
        titleEl = modalEl.querySelector('#dmModalTitle');
        messageEl = modalEl.querySelector('#dmModalMessage');
        cancelBtn = modalEl.querySelector('#dmModalCancelBtn');
        confirmBtn = modalEl.querySelector('#dmModalConfirmBtn');
        closeBtn = modalEl.querySelector('#dmModalCloseBtn');

        bindEvents();
    }

    function closeModal(result) {
        if (!modalEl) return;
        modalEl.classList.remove('dm-modal-active');
        document.body.style.removeProperty('overflow');

        if (activeResolver) {
            activeResolver(result);
            activeResolver = null;
        }
    }

    let eventsBound = false;
    function bindEvents() {
        if (eventsBound || !modalEl) return;
        eventsBound = true;

        if (cancelBtn) {
            cancelBtn.addEventListener('click', (e) => {
                e.preventDefault();
                closeModal(false);
            });
        }

        if (confirmBtn) {
            confirmBtn.addEventListener('click', (e) => {
                e.preventDefault();
                closeModal(true);
            });
        }

        if (closeBtn) {
            closeBtn.addEventListener('click', (e) => {
                e.preventDefault();
                closeModal(false);
            });
        }

        // Close on backdrop click
        modalEl.addEventListener('click', (e) => {
            if (e.target === modalEl) {
                closeModal(false);
            }
        });

        // Close on Escape key
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && modalEl && modalEl.classList.contains('dm-modal-active')) {
                closeModal(false);
            }
        });
    }

    /**
     * Show Modal Dialog (Core function)
     */
    function showModal(opts = {}, isAlert = false) {
        ensureModalDOM();

        return new Promise((resolve) => {
            activeResolver = resolve;

            // Normalize arguments
            let options = {};
            if (typeof opts === 'string') {
                options = { message: opts };
            } else if (typeof opts === 'object' && opts !== null) {
                options = { ...opts };
            }

            const type = options.type || (isAlert ? 'info' : 'danger');
            const title = options.title || (isAlert ? 'Notice' : (type === 'danger' ? 'Confirm Delete' : 'Confirm Action'));
            const message = options.message || '';
            const confirmText = options.confirmText || options.buttonText || (isAlert ? 'OK' : (type === 'danger' ? 'Delete' : 'Confirm'));
            const cancelText = options.cancelText || 'Cancel';

            // Set Card Type class
            cardEl.className = 'dm-modal-card ' + `dm-modal-type-${type}`;

            // Set Icon
            if (options.icon) {
                if (typeof options.icon === 'string' && options.icon.startsWith('<svg')) {
                    iconWrapEl.innerHTML = options.icon;
                } else if (typeof options.icon === 'string' && options.icon.includes('fa-')) {
                    iconWrapEl.innerHTML = `<i class="${options.icon} fa-xl"></i>`;
                } else {
                    iconWrapEl.innerHTML = ICONS[type] || ICONS.info;
                }
            } else {
                iconWrapEl.innerHTML = ICONS[type] || ICONS.info;
            }

            // Set text
            titleEl.textContent = title;
            messageEl.textContent = message;
            confirmBtn.textContent = confirmText;

            // Configure button visibility
            if (isAlert) {
                cancelBtn.style.display = 'none';
                confirmBtn.style.flex = '1';
            } else {
                cancelBtn.style.display = 'inline-flex';
                cancelBtn.textContent = cancelText;
            }

            // Prevent background scrolling while modal is open
            document.body.style.overflow = 'hidden';

            // Open with slight delay to ensure render
            requestAnimationFrame(() => {
                modalEl.classList.add('dm-modal-active');
                if (isAlert) {
                    confirmBtn.focus();
                } else if (type === 'danger') {
                    // For danger actions, default focus on Cancel to prevent accidental deletes
                    cancelBtn.focus();
                } else {
                    confirmBtn.focus();
                }
            });
        });
    }

    /**
     * Confirmation Modal: returns Promise<boolean>
     */
    window.dmConfirm = function (opts, secondaryTitle = null) {
        if (typeof opts === 'string' && secondaryTitle) {
            return showModal({ message: opts, title: secondaryTitle }, false);
        }
        return showModal(opts, false);
    };

    /**
     * Alert Modal: returns Promise<boolean>
     */
    window.dmAlert = function (opts, secondaryTitle = null) {
        if (typeof opts === 'string' && secondaryTitle) {
            return showModal({ message: opts, title: secondaryTitle }, true);
        }
        return showModal(opts, true);
    };

    /**
     * Declarative HTML data-attribute handler:
     * Add `data-dm-confirm="Are you sure you want to delete this?"` to any button or link.
     */
    document.addEventListener('DOMContentLoaded', () => {
        ensureModalDOM();

        document.addEventListener('click', async (e) => {
            const trigger = e.target.closest('[data-dm-confirm]');
            if (!trigger) return;

            e.preventDefault();
            e.stopPropagation();

            const message = trigger.getAttribute('data-dm-confirm');
            const title = trigger.getAttribute('data-dm-confirm-title') || 'Confirm Action';
            const type = trigger.getAttribute('data-dm-confirm-type') || 'danger';
            const confirmText = trigger.getAttribute('data-dm-confirm-text') || (type === 'danger' ? 'Delete' : 'Confirm');

            const confirmed = await window.dmConfirm({
                title: title,
                message: message,
                type: type,
                confirmText: confirmText
            });

            if (confirmed) {
                // If attached to a form submit button or inside a form
                const form = trigger.closest('form');
                if (trigger.tagName === 'BUTTON' && trigger.type === 'submit' && form) {
                    form.submit();
                } else if (trigger.tagName === 'A' && trigger.href) {
                    window.location.href = trigger.href;
                }
            }
        });
    });
})();

