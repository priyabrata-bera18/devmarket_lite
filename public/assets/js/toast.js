/**
 * DevMarket Lite - Global Toast Notification Manager
 * Usage in JS anywhere:
 *   window.showToast({ message: 'Profile updated!', type: 'success', title: 'Success', duration: 4000 });
 *   window.showToast('Project deleted successfully', 'error');
 */

(function () {
    function initToast(toastEl, duration = 4000) {
        if (!toastEl) return;

        const progressBar = toastEl.querySelector('.dm-toast-progress');
        if (progressBar) {
            progressBar.style.animationDuration = `${duration}ms`;
        }

        let isDismissed = false;

        function dismiss() {
            if (isDismissed) return;
            isDismissed = true;
            toastEl.classList.add('hiding');
            setTimeout(() => {
                toastEl.remove();
            }, 320);
        }

        // Close on close button click
        const closeBtn = toastEl.querySelector('.dm-toast-close');
        if (closeBtn) {
            closeBtn.addEventListener('click', (e) => {
                e.stopPropagation();
                dismiss();
            });
        }

        // Auto dismiss after specified duration
        let timer = setTimeout(dismiss, duration);

        // Pause countdown on hover, resume on mouseleave
        toastEl.addEventListener('mouseenter', () => {
            clearTimeout(timer);
            if (progressBar) progressBar.style.animationPlayState = 'paused';
        });

        toastEl.addEventListener('mouseleave', () => {
            if (!isDismissed) {
                timer = setTimeout(dismiss, 1500); // 1.5s grace after unhover
                if (progressBar) progressBar.style.animationPlayState = 'running';
            }
        });
    }

    // Automatically initialize server-rendered session toasts
    document.addEventListener('DOMContentLoaded', () => {
        const existingToasts = document.querySelectorAll('.dm-toast');
        existingToasts.forEach((t) => {
            const autoDismiss = parseInt(t.getAttribute('data-auto-dismiss') || '4000', 10);
            initToast(t, autoDismiss);
        });
    });

    // Global programmatic showToast function
    window.showToast = function (optionsOrMessage, optionalType = 'info', duration = 4000) {
        let message = '';
        let type = optionalType;
        let title = '';

        if (typeof optionsOrMessage === 'object') {
            message = optionsOrMessage.message || '';
            type = optionsOrMessage.type || 'info';
            title = optionsOrMessage.title || (type.charAt(0).toUpperCase() + type.slice(1));
            duration = optionsOrMessage.duration || duration;
        } else {
            message = optionsOrMessage;
            title = type.charAt(0).toUpperCase() + type.slice(1);
        }

        let container = document.getElementById('dmToastContainer');
        if (!container) {
            container = document.createElement('div');
            container.id = 'dmToastContainer';
            container.className = 'dm-toast-container';
            document.body.appendChild(container);
        }

        // Icons SVG definitions
        let iconSvg = '';
        if (type === 'success') {
            iconSvg = `<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg>`;
        } else if (type === 'error' || type === 'danger') {
            type = 'error';
            iconSvg = `<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><line x1="15" y1="9" x2="9" y2="15"></line><line x1="9" y1="9" x2="15" y2="15"></line></svg>`;
        } else if (type === 'warning') {
            iconSvg = `<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"></path><line x1="12" y1="9" x2="12" y2="13"></line><line x1="12" y1="17" x2="12.01" y2="17"></line></svg>`;
        } else {
            type = 'info';
            iconSvg = `<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="16" x2="12" y2="12"></line><line x1="12" y1="8" x2="12.01" y2="8"></line></svg>`;
        }

        const toastEl = document.createElement('div');
        toastEl.className = `dm-toast dm-toast-${type}`;
        toastEl.setAttribute('role', 'alert');
        toastEl.innerHTML = `
            <div class="dm-toast-icon">
                ${iconSvg}
            </div>
            <div class="dm-toast-content">
                <span class="dm-toast-title">${title}</span>
                <span class="dm-toast-message">${message}</span>
            </div>
            <button type="button" class="dm-toast-close" aria-label="Close notification">&times;</button>
            <span class="dm-toast-progress"></span>
        `;

        container.appendChild(toastEl);
        initToast(toastEl, duration);
    };
})();
