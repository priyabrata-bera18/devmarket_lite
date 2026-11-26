/**
 * DevMarket Lite - Admin Technology Management Script
 * Handles real-time search, modals for Add & Edit, status toggling, and delete protection.
 * File: public/assets/js/adminJS/admin-technologies.js
 */

(function () {
    'use strict';

    document.addEventListener('DOMContentLoaded', function () {
        initSearchControls();
        initAddModal();
        initEditModal();
        initStatusToggle();
        initDeleteConfirmation();
    });

    /**
     * Search Input Clear Control
     */
    function initSearchControls() {
        const searchInput = document.getElementById('dmTechSearchInput');
        const clearBtn = document.getElementById('dmTechSearchClear');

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
            if (window.location.search.includes('search=')) {
                searchInput.closest('form').submit();
            }
        });
    }

    /**
     * Add Technology Modal
     */
    function initAddModal() {
        const addBtn = document.getElementById('dmAddTechBtn');
        const modalEl = document.getElementById('dmAddTechModal');
        if (!addBtn || !modalEl) return;

        const modal = new bootstrap.Modal(modalEl);

        addBtn.addEventListener('click', function () {
            modal.show();
        });

        // Quick icon preset pills
        modalEl.querySelectorAll('.dm-icon-preset-pill').forEach(pill => {
            pill.addEventListener('click', function () {
                const iconVal = this.getAttribute('data-icon');
                const input = modalEl.querySelector('#dmTechIconInput');
                if (input) {
                    input.value = iconVal;
                    updateIconPreview(modalEl, iconVal);
                }
            });
        });

        const iconInput = modalEl.querySelector('#dmTechIconInput');
        if (iconInput) {
            iconInput.addEventListener('input', function () {
                updateIconPreview(modalEl, this.value.trim());
            });
        }
    }

    /**
     * Edit Technology Modal
     */
    function initEditModal() {
        const modalEl = document.getElementById('dmEditTechModal');
        if (!modalEl) return;

        const modal = new bootstrap.Modal(modalEl);
        const form = document.getElementById('dmEditTechForm');
        const nameInput = document.getElementById('dmEditTechName');
        const categoryInput = document.getElementById('dmEditTechCategory');
        const iconInput = document.getElementById('dmEditTechIcon');
        const descInput = document.getElementById('dmEditTechDesc');
        const statusSelect = document.getElementById('dmEditTechStatus');

        document.addEventListener('click', function (e) {
            const btn = e.target.closest('[data-action="edit-tech"]');
            if (!btn) return;

            e.preventDefault();

            const id = btn.getAttribute('data-id');
            const name = btn.getAttribute('data-name');
            const category = btn.getAttribute('data-category') || '';
            const icon = btn.getAttribute('data-icon') || 'fa-solid fa-code';
            const desc = btn.getAttribute('data-description') || '';
            const status = btn.getAttribute('data-status') || 'active';

            form.action = `/admin/technologies/${id}`;
            nameInput.value = name;
            categoryInput.value = category;
            iconInput.value = icon;
            descInput.value = desc;
            statusSelect.value = status;

            updateIconPreview(modalEl, icon);

            modal.show();
        });

        // Icon input listeners for edit modal
        if (iconInput) {
            iconInput.addEventListener('input', function () {
                updateIconPreview(modalEl, this.value.trim());
            });
        }

        modalEl.querySelectorAll('.dm-icon-preset-pill').forEach(pill => {
            pill.addEventListener('click', function () {
                const iconVal = this.getAttribute('data-icon');
                if (iconInput) {
                    iconInput.value = iconVal;
                    updateIconPreview(modalEl, iconVal);
                }
            });
        });
    }

    function updateIconPreview(container, iconClass) {
        const preview = container.querySelector('.dm-tech-modal-icon-preview i');
        if (preview) {
            preview.className = iconClass || 'fa-solid fa-code';
        }
    }

    /**
     * Activate / Deactivate Toggle
     */
    function initStatusToggle() {
        document.addEventListener('click', async function (e) {
            const btn = e.target.closest('[data-action="toggle-tech-status"]');
            if (!btn) return;

            e.preventDefault();

            const id = btn.getAttribute('data-id');
            const name = btn.getAttribute('data-name');
            const currentStatus = btn.getAttribute('data-current-status');
            const targetStatus = currentStatus === 'active' ? 'inactive' : 'active';
            const actionVerb = targetStatus === 'active' ? 'activate' : 'deactivate';

            const confirmed = typeof window.dmConfirm === 'function'
                ? await window.dmConfirm({
                    title: `${targetStatus === 'active' ? 'Activate' : 'Deactivate'} Technology`,
                    message: `Are you sure you want to ${actionVerb} "${name}"? ${targetStatus === 'inactive' ? 'Developers will not be able to select it for new projects, but existing projects will retain their associations.' : 'It will immediately become selectable for developer projects.'}`,
                    type: targetStatus === 'active' ? 'success' : 'warning',
                    confirmText: targetStatus === 'active' ? 'Activate' : 'Deactivate',
                })
                : window.confirm(`Are you sure you want to ${actionVerb} "${name}"?`);

            if (!confirmed) return;

            const originalHtml = btn.innerHTML;
            btn.disabled = true;
            btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i>';

            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

            try {
                const response = await fetch(`/admin/technologies/${id}/status`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrfToken || ''
                    },
                    body: JSON.stringify({ status: targetStatus })
                });

                const data = await response.json();

                if (response.ok && data.success) {
                    btn.setAttribute('data-current-status', targetStatus);

                    // Update Table Row Status Pill
                    const row = document.getElementById(`techRow_${id}`);
                    if (row) {
                        const pillContainer = row.querySelector('.dm-tech-status-container');
                        if (pillContainer) {
                            if (targetStatus === 'active') {
                                pillContainer.innerHTML = `
                                    <span class="dm-tech-status-pill dm-tech-status-active">
                                        <span class="dm-tech-status-dot"></span>
                                        <span>Active</span>
                                    </span>
                                `;
                            } else {
                                pillContainer.innerHTML = `
                                    <span class="dm-tech-status-pill dm-tech-status-inactive">
                                        <span class="dm-tech-status-dot"></span>
                                        <span>Inactive</span>
                                    </span>
                                `;
                            }
                        }
                    }

                    if (typeof window.showToast === 'function') {
                        window.showToast({
                            message: data.message || `Technology ${actionVerb}d successfully.`,
                            type: 'success',
                            title: 'Status Updated'
                        });
                    }
                } else {
                    throw new Error(data.message || 'Status update failed.');
                }
            } catch (err) {
                console.error(err);
                if (typeof window.showToast === 'function') {
                    window.showToast({ message: err.message || 'Failed to update status.', type: 'error' });
                } else {
                    alert(err.message || 'Failed to update status.');
                }
            } finally {
                btn.innerHTML = originalHtml;
                btn.disabled = false;
            }
        });
    }

    /**
     * Delete Confirmation
     */
    function initDeleteConfirmation() {
        document.addEventListener('submit', async function (e) {
            const form = e.target.closest('.dm-tech-delete-form');
            if (!form) return;

            e.preventDefault();

            const name = form.getAttribute('data-name');
            const projectsCount = parseInt(form.getAttribute('data-projects-count') || '0', 10);

            if (projectsCount > 0) {
                if (typeof window.dmAlert === 'function') {
                    await window.dmAlert({
                        title: 'Cannot Delete Technology',
                        message: `"${name}" is associated with ${projectsCount} project(s). To preserve project history, please deactivate this technology instead.`,
                        type: 'warning'
                    });
                } else {
                    alert(`"${name}" is associated with ${projectsCount} project(s). Please deactivate it instead.`);
                }
                return;
            }

            const confirmed = typeof window.dmConfirm === 'function'
                ? await window.dmConfirm({
                    title: 'Delete Technology',
                    message: `Are you sure you want to permanently delete "${name}"? This action cannot be undone.`,
                    type: 'danger',
                    confirmText: 'Delete'
                })
                : window.confirm(`Are you sure you want to delete "${name}"?`);

            if (confirmed) {
                form.submit();
            }
        });
    }
})();
