document.addEventListener('DOMContentLoaded', function () {
    const root = document.getElementById('dmAiAssistantRoot');
    if (!root) return;

    const csrf = root.dataset.csrf || '';
    const actorKey = root.dataset.actorKey || 'guest';
    const storageKey = `dm_ai_active_conv_${actorKey}`;
    const mascotUrl = root.dataset.mascot || '/assets/images/devora-mascot.svg';
    const mascotHappyUrl = root.dataset.mascotHappy || '/assets/images/devora-mascot-happy.svg';
    const toggleBtn = document.getElementById('dmAiToggleBtn');
    const fabMascot = document.getElementById('dmAiFabMascot');
    const win = document.getElementById('dmAiWindow');
    const closeBtn = document.getElementById('dmAiCloseBtn');
    const newChatBtn = document.getElementById('dmAiNewChatBtn');
    const historyBtn = document.getElementById('dmAiHistoryBtn');
    const historyDrawer = document.getElementById('dmAiHistoryDrawer');
    const historyList = document.getElementById('dmAiHistoryList');
    const closeHistoryBtn = document.getElementById('dmAiCloseHistoryBtn');
    const messagesEl = document.getElementById('dmAiMessages');
    const welcomeEl = document.getElementById('dmAiWelcome');
    const typingEl = document.getElementById('dmAiTyping');
    const form = document.getElementById('dmAiForm');
    const input = document.getElementById('dmAiInput');
    const sendBtn = document.getElementById('dmAiSendBtn');

    let currentConversationId = null;
    let isBusy = false;

    function getStoredConversationId() {
        try {
            return sessionStorage.getItem(storageKey);
        } catch (e) {
            return null;
        }
    }

    function setStoredConversationId(id) {
        currentConversationId = id ? String(id) : null;
        try {
            if (currentConversationId) {
                sessionStorage.setItem(storageKey, currentConversationId);
            } else {
                sessionStorage.removeItem(storageKey);
            }
        } catch (e) {
            // Ignore storage errors in restricted contexts
        }
    }

    async function restoreActiveConversation() {
        const savedId = getStoredConversationId();
        if (!savedId) return;

        try {
            const res = await fetch(`/ai-assistant/conversations/${savedId}`, {
                headers: { 'Accept': 'application/json' },
                credentials: 'same-origin',
            });

            if (!res.ok) {
                setStoredConversationId(null);
                return;
            }

            const data = await res.json();
            if (!data || !data.success || !Array.isArray(data.messages)) {
                setStoredConversationId(null);
                return;
            }

            setStoredConversationId(savedId);
            if (data.messages.length > 0) {
                messagesEl.querySelectorAll('.dm-ai-msg-row, .dm-ai-projects').forEach((n) => n.remove());
                data.messages.forEach((m) => appendBubble(m.sender_type, m.message, m.metadata?.projects || []));
            }
        } catch (e) {
            // Network error during restore: keep welcome state without crashing
        }
    }

    function toggleWindow(open) {
        const isOpen = typeof open === 'boolean' ? open : !win.classList.contains('is-open');
        win.classList.toggle('is-open', isOpen);
        win.setAttribute('aria-hidden', isOpen ? 'false' : 'true');
        toggleBtn.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
        if (fabMascot) {
            fabMascot.src = isOpen ? mascotHappyUrl : mascotUrl;
        }
        if (isOpen) input.focus();
    }

    function escapeHtml(str) {
        const div = document.createElement('div');
        div.textContent = str ?? '';
        return div.innerHTML;
    }

    function formatSafeMessage(text) {
        let safe = escapeHtml(text);
        safe = safe.replace(/\*\*(.+?)\*\*/g, '<strong>$1</strong>');
        safe = safe.replace(/(https?:\/\/[^\s<]+)/g, '<a href="$1" target="_blank" rel="noopener noreferrer">$1</a>');
        safe = safe.replace(/\n/g, '<br>');
        return safe;
    }

    function appendBubble(type, text, projects = []) {
        if (welcomeEl) welcomeEl.hidden = true;

        const row = document.createElement('div');
        row.className = `dm-ai-msg-row ${type}`;

        if (type === 'assistant') {
            const avatar = document.createElement('img');
            avatar.src = mascotUrl;
            avatar.alt = 'Devora';
            avatar.className = 'dm-ai-msg-avatar';
            row.appendChild(avatar);
        }

        const bubble = document.createElement('div');
        bubble.className = `dm-ai-bubble ${type}`;
        if (type === 'assistant') {
            bubble.innerHTML = formatSafeMessage(text);
        } else {
            bubble.textContent = text;
        }
        row.appendChild(bubble);
        messagesEl.appendChild(row);

        if (Array.isArray(projects) && projects.length > 0) {
            const list = document.createElement('div');
            list.className = 'dm-ai-projects';
            projects.forEach((p) => {
                const a = document.createElement('a');
                a.className = 'dm-ai-proj-card';
                a.href = p.url || '#';
                a.innerHTML = `
                    <div>
                        <div class="dm-ai-proj-title">${escapeHtml(p.title)}</div>
                        <div class="dm-ai-proj-meta">${escapeHtml(p.category || 'Software')}</div>
                    </div>
                    <div class="dm-ai-proj-price">${escapeHtml((p.currency || 'INR') + ' ' + Number(p.price || 0).toFixed(2))}</div>
                `;
                list.appendChild(a);
            });
            messagesEl.appendChild(list);
        }

        messagesEl.scrollTop = messagesEl.scrollHeight;
    }

    async function ensureConversation() {
        if (currentConversationId) return currentConversationId;
        const res = await fetch('/ai-assistant/conversations', {
            method: 'POST',
            headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': csrf },
            credentials: 'same-origin',
        });
        const data = await res.json();
        if (res.ok && data.conversation) {
            setStoredConversationId(data.conversation.id);
        }
        return currentConversationId;
    }

    async function sendPrompt(text) {
        if (isBusy || !text.trim()) return;
        isBusy = true;
        if (sendBtn) sendBtn.disabled = true;
        appendBubble('user', text.trim());
        input.value = '';
        input.style.height = 'auto';
        typingEl.hidden = false;

        try {
            const convId = await ensureConversation();
            if (!convId) throw new Error('Could not start conversation.');

            const pathMatch = window.location.pathname.match(/^\/projects\/([^/]+)/);
            const pageContext = {
                path: window.location.pathname,
                project_slug: pathMatch ? decodeURIComponent(pathMatch[1]) : null,
            };

            const res = await fetch(`/ai-assistant/conversations/${convId}/messages`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrf,
                },
                credentials: 'same-origin',
                body: JSON.stringify({ message: text.trim(), page_context: pageContext }),
            });
            const data = await res.json();
            if (res.ok && data.assistant_message) {
                const projs = data.assistant_message.metadata?.projects || [];
                appendBubble('assistant', data.assistant_message.message, projs);
            } else {
                appendBubble('assistant', data.message || 'Unable to process your request right now.');
            }
        } catch (err) {
            appendBubble('assistant', 'Network error while contacting Devora AI. Please try again.');
        } finally {
            typingEl.hidden = true;
            isBusy = false;
            if (sendBtn) sendBtn.disabled = false;
        }
    }

    async function loadHistory() {
        const res = await fetch('/ai-assistant/conversations', {
            headers: { 'Accept': 'application/json' },
            credentials: 'same-origin',
        });
        const data = await res.json();
        historyList.innerHTML = '';

        const convs = data.conversations || [];
        if (convs.length === 0) {
            historyList.innerHTML = '<p class="text-muted small mb-0">No previous conversations yet.</p>';
            return;
        }

        convs.forEach((c) => {
            const item = document.createElement('div');
            item.className = 'dm-ai-history-item' + (Number(currentConversationId) === Number(c.id) ? ' is-active' : '');
            item.innerHTML = `
                <div>
                    <div class="fw-semibold">${escapeHtml(c.title || 'AI Chat')}</div>
                    <div class="dm-ai-history-meta">${c.last_message_at ? escapeHtml(new Date(c.last_message_at).toLocaleString()) : ''}</div>
                </div>
                <button type="button" class="dm-ai-history-del" title="Delete conversation" aria-label="Delete conversation">&times;</button>
            `;

            item.querySelector('.dm-ai-history-del').addEventListener('click', async (e) => {
                e.stopPropagation();
                const ok = window.dmConfirm
                    ? await window.dmConfirm({ title: 'Delete Conversation', message: 'Delete this AI conversation?', type: 'danger', confirmText: 'Delete' })
                    : true;
                if (!ok) return;

                const delRes = await fetch(`/ai-assistant/conversations/${c.id}`, {
                    method: 'DELETE',
                    headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': csrf },
                    credentials: 'same-origin',
                });
                if (delRes.ok) {
                    if (Number(currentConversationId) === Number(c.id)) {
                        setStoredConversationId(null);
                        messagesEl.querySelectorAll('.dm-ai-msg-row, .dm-ai-projects').forEach((n) => n.remove());
                        if (welcomeEl) welcomeEl.hidden = false;
                    }
                    loadHistory();
                }
            });

            item.addEventListener('click', async () => {
                const r = await fetch(`/ai-assistant/conversations/${c.id}`, {
                    headers: { 'Accept': 'application/json' },
                    credentials: 'same-origin',
                });
                const d = await r.json();
                if (r.ok && d.messages) {
                    setStoredConversationId(c.id);
                    messagesEl.querySelectorAll('.dm-ai-msg-row, .dm-ai-projects').forEach((n) => n.remove());
                    if (d.messages.length > 0) {
                        d.messages.forEach((m) => appendBubble(m.sender_type, m.message, m.metadata?.projects || []));
                    } else if (welcomeEl) {
                        welcomeEl.hidden = false;
                    }
                    historyDrawer.hidden = true;
                    messagesEl.hidden = false;
                }
            });
            historyList.appendChild(item);
        });
    }

    toggleBtn?.addEventListener('click', () => toggleWindow());
    closeBtn?.addEventListener('click', () => toggleWindow(false));
    newChatBtn?.addEventListener('click', () => {
        setStoredConversationId(null);
        historyDrawer.hidden = true;
        messagesEl.hidden = false;
        messagesEl.querySelectorAll('.dm-ai-msg-row, .dm-ai-projects').forEach((n) => n.remove());
        if (welcomeEl) welcomeEl.hidden = false;
    });
    historyBtn?.addEventListener('click', () => {
        messagesEl.hidden = true;
        historyDrawer.hidden = false;
        loadHistory();
    });
    closeHistoryBtn?.addEventListener('click', () => {
        historyDrawer.hidden = true;
        messagesEl.hidden = false;
    });
    input?.addEventListener('keydown', (e) => {
        if (e.key === 'Enter' && !e.shiftKey) {
            e.preventDefault();
            sendPrompt(input.value);
        }
    });
    form?.addEventListener('submit', (e) => {
        e.preventDefault();
        sendPrompt(input.value);
    });
    root.querySelectorAll('.dm-ai-chip').forEach((chip) => {
        chip.addEventListener('click', () => sendPrompt(chip.dataset.prompt || ''));
    });

    document.addEventListener('click', (e) => {
        if (win.classList.contains('is-open') && !root.contains(e.target)) {
            toggleWindow(false);
        }
    });

    restoreActiveConversation();
});
