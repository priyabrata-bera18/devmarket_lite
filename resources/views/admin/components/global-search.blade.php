{{-- Admin Global Search / Command Palette Modal --}}
<div id="dmAdminCmdBackdrop" class="d-none" style="position:fixed;inset:0;background:rgba(15,23,42,0.55);backdrop-filter:blur(6px);z-index:1060;"></div>
<div id="dmAdminCmdModal" class="d-none" role="dialog" aria-modal="true" aria-label="Admin Global Search"
    data-endpoint="{{ route('admin.api.global-search') }}"
    style="position:fixed;top:12vh;left:50%;transform:translateX(-50%);width:min(620px,calc(100vw - 24px));max-height:72vh;background:#0f172a;border:1px solid rgba(148,163,184,0.22);border-radius:16px;box-shadow:0 24px 64px rgba(0,0,0,0.45);z-index:1061;overflow:hidden;display:flex;flex-direction:column;">
    <div style="display:flex;align-items:center;gap:10px;padding:14px 16px;border-bottom:1px solid rgba(148,163,184,0.16);">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#818cf8" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
        <input id="dmAdminCmdInput" type="search" autocomplete="off" placeholder="Search orders, users, projects, withdrawals..."
            style="flex:1;background:transparent;border:none;outline:none;color:#f8fafc;font-size:0.95rem;">
        <button type="button" id="dmAdminCmdClose" style="background:rgba(148,163,184,0.14);border:1px solid rgba(148,163,184,0.25);color:#cbd5e1;border-radius:6px;padding:2px 8px;font-size:0.72rem;font-weight:600;cursor:pointer;">ESC</button>
    </div>
    <div id="dmAdminCmdResults" style="overflow-y:auto;padding:10px;max-height:calc(72vh - 60px);"></div>
</div>

<script>
(function () {
    const modal = document.getElementById('dmAdminCmdModal');
    const backdrop = document.getElementById('dmAdminCmdBackdrop');
    const input = document.getElementById('dmAdminCmdInput');
    const results = document.getElementById('dmAdminCmdResults');
    const closeBtn = document.getElementById('dmAdminCmdClose');
    if (!modal || !backdrop || !input || !results) return;

    // Move modal & backdrop to document.body so they escape the topbar stacking context
    if (backdrop.parentElement !== document.body) document.body.appendChild(backdrop);
    if (modal.parentElement !== document.body) document.body.appendChild(modal);

    const endpoint = modal.dataset.endpoint;
    let timer = null;
    let reqSeq = 0;

    function openModal() {
        backdrop.classList.remove('d-none');
        modal.classList.remove('d-none');
        input.focus();
        fetchResults(input.value.trim());
    }

    function closeModal() {
        backdrop.classList.add('d-none');
        modal.classList.add('d-none');
    }

    window.openAdminGlobalSearch = openModal;

    async function fetchResults(q) {
        const mySeq = ++reqSeq;
        results.innerHTML = '<div style="padding:16px;text-align:center;color:#94a3b8;font-size:0.86rem;">Searching...</div>';
        try {
            const res = await fetch(endpoint + '?q=' + encodeURIComponent(q), {
                headers: { 'Accept': 'application/json' },
                credentials: 'same-origin'
            });
            if (mySeq !== reqSeq) return;
            const data = await res.json();
            renderGroups(data.groups || []);
        } catch (e) {
            if (mySeq !== reqSeq) return;
            results.innerHTML = '<div style="padding:16px;text-align:center;color:#f87171;font-size:0.86rem;">Unable to load search results.</div>';
        }
    }

    function esc(str) {
        return String(str ?? '').replace(/[&<>"']/g, (m) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[m]));
    }

    function renderGroups(groups) {
        if (!groups.length) {
            results.innerHTML = '<div style="padding:20px;text-align:center;color:#94a3b8;font-size:0.88rem;">No matching admin records found.</div>';
            return;
        }
        results.innerHTML = groups.map((g) => `
            <div style="margin-bottom:10px;">
                <div style="font-size:0.68rem;font-weight:700;letter-spacing:0.08em;text-transform:uppercase;color:#64748b;padding:6px 10px;">${esc(g.label)}</div>
                ${(g.items || []).map((item) => `
                    <a href="${esc(item.url)}" style="display:flex;align-items:center;justify-content:space-between;gap:10px;padding:10px 12px;border-radius:10px;text-decoration:none;color:#f1f5f9;margin-bottom:2px;"
                       onmouseover="this.style.background='rgba(99,102,241,0.22)'" onmouseout="this.style.background='transparent'">
                        <span style="min-width:0;">
                            <span style="display:block;font-weight:600;font-size:0.9rem;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">${esc(item.title)}</span>
                            <span style="display:block;font-size:0.76rem;color:#94a3b8;">${esc(item.subtitle)}</span>
                        </span>
                        <span style="color:#818cf8;">&rarr;</span>
                    </a>
                `).join('')}
            </div>
        `).join('');
    }

    input.addEventListener('input', () => {
        clearTimeout(timer);
        timer = setTimeout(() => fetchResults(input.value.trim()), 200);
    });

    closeBtn.addEventListener('click', closeModal);
    backdrop.addEventListener('click', closeModal);

    document.addEventListener('keydown', (e) => {
        if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 'k') {
            e.preventDefault();
            openModal();
        } else if (e.key === 'Escape' && !modal.classList.contains('d-none')) {
            closeModal();
        }
    });

    document.getElementById('topbarSearchInput')?.addEventListener('focus', (e) => {
        e.target.blur();
        openModal();
    });
})();
</script>
