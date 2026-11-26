/**
 * DevMarket Lite - Admin Projects JavaScript
 * Asset: public/assets/js/adminJS/admin-projects.js
 */

document.addEventListener('DOMContentLoaded', function () {
    // Search clear button helper if present
    const searchInput = document.getElementById('dmProjectSearchInput');
    const searchClear = document.getElementById('dmProjectSearchClear');

    if (searchInput && searchClear) {
        function toggleClearBtn() {
            searchClear.style.display = searchInput.value.trim() ? 'block' : 'none';
        }

        searchInput.addEventListener('input', toggleClearBtn);
        searchClear.addEventListener('click', function () {
            searchInput.value = '';
            toggleClearBtn();
            searchInput.focus();
            searchInput.closest('form').submit();
        });

        toggleClearBtn();
    }

    // Dynamic Rejection Modal Population for listing table
    const rejectModal = document.getElementById('dmRejectProjectModal');
    if (rejectModal) {
        const rejectForm = document.getElementById('dmRejectProjectForm');
        const projectTitleEl = document.getElementById('dmRejectModalProjectTitle');
        const reasonInput = document.getElementById('dmRejectionReasonInput');
        const charCountEl = document.getElementById('dmRejectionCharCount');

        rejectModal.addEventListener('show.bs.modal', function (event) {
            const triggerBtn = event.relatedTarget;
            if (!triggerBtn) return;

            const actionUrl = triggerBtn.getAttribute('data-action-url');
            const projectTitle = triggerBtn.getAttribute('data-project-title');

            if (rejectForm && actionUrl) {
                rejectForm.setAttribute('action', actionUrl);
            }
            if (projectTitleEl && projectTitle) {
                projectTitleEl.textContent = projectTitle;
            }
            if (reasonInput) {
                reasonInput.value = '';
                if (charCountEl) charCountEl.textContent = '0 / 500';
            }
        });

        if (reasonInput && charCountEl) {
            reasonInput.addEventListener('input', function () {
                charCountEl.textContent = this.value.length + ' / 500';
            });
        }

        const reasonShowInput = document.getElementById('dmRejectionReasonShowInput');
        const charCountShowEl = document.getElementById('dmRejectionCharCountShow');
        if (reasonShowInput && charCountShowEl) {
            charCountShowEl.textContent = reasonShowInput.value.length + ' / 500';
            reasonShowInput.addEventListener('input', function () {
                charCountShowEl.textContent = this.value.length + ' / 500';
            });
        }
    }

    // Dynamic Delete Modal Population for listing table
    const deleteModal = document.getElementById('dmDeleteProjectModal');
    if (deleteModal) {
        const deleteForm = document.getElementById('dmDeleteProjectForm');
        const deleteTitleEl = document.getElementById('dmDeleteModalProjectTitle');

        deleteModal.addEventListener('show.bs.modal', function (event) {
            const triggerBtn = event.relatedTarget;
            if (!triggerBtn) return;

            const actionUrl = triggerBtn.getAttribute('data-action-url');
            const projectTitle = triggerBtn.getAttribute('data-project-title');

            if (deleteForm && actionUrl) {
                deleteForm.setAttribute('action', actionUrl);
            }
            if (deleteTitleEl && projectTitle) {
                deleteTitleEl.textContent = projectTitle;
            }
        });
    }
});
