(function () {
    'use strict';

    const modal = document.getElementById('dmCmdModal');
    const backdrop = document.getElementById('dmCmdBackdrop');
    const input = document.getElementById('dmCmdInput');
    const clearBtn = document.getElementById('dmCmdClear');
    const closeBtn = document.getElementById('dmCmdClose');
    const groupsEl = document.getElementById('dmCmdGroups');
    const loadingEl = document.getElementById('dmCmdLoading');
    const emptyEl = document.getElementById('dmCmdEmpty');
    const errorEl = document.getElementById('dmCmdError');

    if (!modal || !backdrop || !input || !groupsEl) return;

    const endpoint = modal.getAttribute('data-endpoint') || '/api/global-search';
    let isOpen = false;
    let debounceTimer = null;
    let activeController = null;
    let selectedIndex = -1;

    function escapeHtml(str) {
        return String(str ?? '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#39;');
    }

    function formatPrice(price, currency) {
        const symbol = currency === 'USD' ? '$' : '₹';
        return symbol + Number(price || 0).toLocaleString('en-IN', { maximumFractionDigits: 0 });
    }

    function setState(state) {
        loadingEl.classList.toggle('d-none', state !== 'loading');
        emptyEl.classList.toggle('d-none', state !== 'empty');
        errorEl.classList.toggle('d-none', state !== 'error');
        if (state !== 'results') {
            groupsEl.innerHTML = '';
            selectedIndex = -1;
        }
    }

    function getItems() {
        return Array.from(groupsEl.querySelectorAll('.dm-cmd-item'));
    }

    function updateSelection(nextIndex) {
        const items = getItems();
        if (!items.length) {
            selectedIndex = -1;
            return;
        }
        items.forEach(el => el.classList.remove('is-selected'));
        selectedIndex = (nextIndex + items.length) % items.length;
        const target = items[selectedIndex];
        target.classList.add('is-selected');
        target.scrollIntoView({ block: 'nearest' });
    }

    function renderIcon() {
        return '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"></path><path d="m12 5 7 7-7 7"></path></svg>';
    }

    function renderResults(data) {
        let html = '';
        let totalCount = 0;

        if (data.projects && data.projects.length) {
            totalCount += data.projects.length;
            html += '<div class="dm-cmd-group"><div class="dm-cmd-group-title">Projects</div>';
            data.projects.forEach(p => {
                const thumb = p.thumbnail
                    ? `<img src="${escapeHtml(p.thumbnail)}" alt="" class="dm-cmd-item-thumb" loading="lazy">`
                    : `<span class="dm-cmd-item-icon">${renderIcon()}</span>`;
                const tags = (p.technologies || [])
                    .map(t => `<span class="dm-cmd-tag">${escapeHtml(t)}</span>`)
                    .join('');
                html += `
                    <a href="${escapeHtml(p.url)}" class="dm-cmd-item" role="option">
                        ${thumb}
                        <div class="dm-cmd-item-content">
                            <div class="dm-cmd-item-title">${escapeHtml(p.title)}</div>
                            <div class="dm-cmd-item-meta">
                                <span>${escapeHtml(p.category || 'Project')}</span>
                                <span>&middot;</span>
                                <span>${escapeHtml(p.developer)}</span>
                                ${tags}
                            </div>
                        </div>
                        <span class="dm-cmd-price">${formatPrice(p.price, p.currency)}</span>
                    </a>`;
            });
            html += '</div>';
        }

        if (data.categories && data.categories.length) {
            totalCount += data.categories.length;
            html += '<div class="dm-cmd-group"><div class="dm-cmd-group-title">Categories</div>';
            data.categories.forEach(c => {
                html += `
                    <a href="${escapeHtml(c.url)}" class="dm-cmd-item" role="option">
                        <span class="dm-cmd-item-icon">#</span>
                        <div class="dm-cmd-item-content">
                            <div class="dm-cmd-item-title">${escapeHtml(c.name)}</div>
                            <div class="dm-cmd-item-meta">${c.is_subcategory ? 'Subcategory' : 'Category'}</div>
                        </div>
                        <span class="dm-cmd-arrow">&rarr;</span>
                    </a>`;
            });
            html += '</div>';
        }

        if (data.technologies && data.technologies.length) {
            totalCount += data.technologies.length;
            html += '<div class="dm-cmd-group"><div class="dm-cmd-group-title">Technologies</div>';
            data.technologies.forEach(t => {
                html += `
                    <a href="${escapeHtml(t.url)}" class="dm-cmd-item" role="option">
                        <span class="dm-cmd-item-icon">&lt;/&gt;</span>
                        <div class="dm-cmd-item-content">
                            <div class="dm-cmd-item-title">${escapeHtml(t.name)}</div>
                            <div class="dm-cmd-item-meta">Filter projects by technology</div>
                        </div>
                        <span class="dm-cmd-arrow">&rarr;</span>
                    </a>`;
            });
            html += '</div>';
        }

        if (data.navigation && data.navigation.length) {
            totalCount += data.navigation.length;
            html += '<div class="dm-cmd-group"><div class="dm-cmd-group-title">Navigation</div>';
            data.navigation.forEach(n => {
                html += `
                    <a href="${escapeHtml(n.url)}" class="dm-cmd-item" role="option">
                        <span class="dm-cmd-item-icon">${renderIcon()}</span>
                        <div class="dm-cmd-item-content">
                            <div class="dm-cmd-item-title">${escapeHtml(n.label)}</div>
                        </div>
                        <span class="dm-cmd-arrow">&rarr;</span>
                    </a>`;
            });
            html += '</div>';
        }

        if (data.actions && data.actions.length) {
            totalCount += data.actions.length;
            html += '<div class="dm-cmd-group"><div class="dm-cmd-group-title">Quick Actions</div>';
            data.actions.forEach(a => {
                html += `
                    <a href="${escapeHtml(a.url)}" class="dm-cmd-item" role="option">
                        <span class="dm-cmd-item-icon">&#9889;</span>
                        <div class="dm-cmd-item-content">
                            <div class="dm-cmd-item-title">${escapeHtml(a.label)}</div>
                        </div>
                        <span class="dm-cmd-arrow">&rarr;</span>
                    </a>`;
            });
            html += '</div>';
        }

        if (totalCount === 0) {
            setState('empty');
            return;
        }

        setState('results');
        groupsEl.innerHTML = html;
        updateSelection(0);
    }

    async function performSearch(query) {
        if (activeController) {
            activeController.abort();
        }
        activeController = new AbortController();

        setState('loading');

        try {
            const url = endpoint + '?q=' + encodeURIComponent(query);
            const res = await fetch(url, {
                signal: activeController.signal,
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                },
            });
            if (!res.ok) throw new Error('Search request failed');
            const data = await res.json();
            renderResults(data);
        } catch (err) {
            if (err && err.name === 'AbortError') return;
            setState('error');
        }
    }

    function openPalette(initialQuery) {
        isOpen = true;
        modal.classList.add('is-open');
        backdrop.classList.add('is-open');
        modal.setAttribute('aria-hidden', 'false');
        backdrop.setAttribute('aria-hidden', 'false');
        document.body.classList.add('dm-cmd-open');

        if (typeof initialQuery === 'string') {
            input.value = initialQuery;
        }
        clearBtn.classList.toggle('d-none', !input.value.trim());
        setTimeout(() => input.focus(), 20);
        performSearch(input.value.trim());
    }

    function closePalette() {
        isOpen = false;
        modal.classList.remove('is-open');
        backdrop.classList.remove('is-open');
        modal.setAttribute('aria-hidden', 'true');
        backdrop.setAttribute('aria-hidden', 'true');
        document.body.classList.remove('dm-cmd-open');
        if (activeController) activeController.abort();
    }

    window.dmOpenGlobalSearch = openPalette;
    window.dmCloseGlobalSearch = closePalette;

    // Trigger from existing navbar search inputs
    document.querySelectorAll('.nav-search-input, .nav-search-wrapper').forEach(el => {
        el.addEventListener('click', (e) => {
            e.preventDefault();
            openPalette();
        });
        el.addEventListener('focus', (e) => {
            if (el.classList.contains('nav-search-input')) {
                e.preventDefault();
                el.blur();
                openPalette();
            }
        });
    });

    input.addEventListener('input', () => {
        const val = input.value;
        clearBtn.classList.toggle('d-none', !val.trim());
        clearTimeout(debounceTimer);
        debounceTimer = setTimeout(() => performSearch(val.trim()), 280);
    });

    clearBtn.addEventListener('click', () => {
        input.value = '';
        clearBtn.classList.add('d-none');
        input.focus();
        performSearch('');
    });

    closeBtn?.addEventListener('click', closePalette);
    backdrop.addEventListener('click', closePalette);

    // Keyboard shortcuts
    window.addEventListener('keydown', (e) => {
        if ((e.metaKey || e.ctrlKey) && e.key.toLowerCase() === 'k') {
            e.preventDefault();
            if (isOpen) {
                closePalette();
            } else {
                openPalette();
            }
            return;
        }

        if (!isOpen) return;

        if (e.key === 'Escape') {
            e.preventDefault();
            closePalette();
        } else if (e.key === 'ArrowDown') {
            e.preventDefault();
            updateSelection(selectedIndex + 1);
        } else if (e.key === 'ArrowUp') {
            e.preventDefault();
            updateSelection(selectedIndex - 1);
        } else if (e.key === 'Enter') {
            const items = getItems();
            if (selectedIndex >= 0 && items[selectedIndex]) {
                e.preventDefault();
                window.location.href = items[selectedIndex].getAttribute('href');
            }
        }
    });
})();
