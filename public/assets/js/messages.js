/**
 * DevMarket Lite – Messaging Module Client Script
 * Features:
 * - Immediate Real-Time message delivery via Laravel Echo & Reverb
 * - Real-Time Presence (online/offline tracking for participants)
 * - Real-Time Whisper Typing Indicators (throttled, auto-expiring)
 * - Message Delivery States: Sending, Sent, Failed with Retry, Read
 * - Smart Auto-Scroll preserving reading position
 * - Sidebar Live Previews, Timestamps, and Live Search Filtering
 * - Clean Cleanup on Page Transition to prevent duplicate listeners
 */
document.addEventListener('DOMContentLoaded', function () {
    const pageWrapper = document.getElementById('dmMessagesPage');
    const chatContainer = document.getElementById('dmChatContainer');
    const messagesBody = document.getElementById('dmChatMessagesBody');
    const composerForm = document.getElementById('dmChatComposerForm');
    const textarea = document.getElementById('dmChatTextarea');
    const sendBtn = document.getElementById('dmChatSendBtn');
    const searchInput = document.getElementById('dmChatSearchInput');
    const typingBar = document.getElementById('dmTypingIndicatorBar');
    const typingText = document.getElementById('dmTypingIndicatorText');
    const headerStatus = document.getElementById('dmChatHeaderStatus');
    const headerPresenceDot = document.getElementById('dmHeaderPresenceDot');

    const conversationId = chatContainer?.dataset.conversationId;
    const currentUserId = parseInt(chatContainer?.dataset.userId || pageWrapper?.dataset.userId || 0, 10);
    const currentUserName = chatContainer?.dataset.userName || 'User';
    const otherUserId = parseInt(chatContainer?.dataset.otherUserId || 0, 10);
    const otherUserName = chatContainer?.dataset.otherUserName || 'User';
    const otherUserImage = chatContainer?.dataset.otherUserImage || '';

    let onlineUserIds = new Set();
    let typingTimeout = null;
    let isTypingActive = false;
    let lastWhisperTime = 0;

    // Check if user is scrolled near bottom of chat area
    function isScrolledNearBottom(threshold = 140) {
        if (!messagesBody) return true;
        return (messagesBody.scrollHeight - messagesBody.scrollTop - messagesBody.clientHeight) <= threshold;
    }

    // Scroll chat to bottom
    function scrollToBottom(smooth = false) {
        if (!messagesBody) return;
        messagesBody.scrollTo({
            top: messagesBody.scrollHeight,
            behavior: smooth ? 'smooth' : 'auto'
        });
    }

    // Initial scroll on page load
    scrollToBottom(false);

    // Auto-resize textarea as user types
    if (textarea) {
        textarea.addEventListener('input', function () {
            this.style.height = 'auto';
            this.style.height = Math.min(this.scrollHeight, 120) + 'px';

            // Send whisper typing event throttled to once per 1.5 seconds
            handleSendTypingWhisper();
        });

        // Submit on Enter (Shift+Enter for newline)
        textarea.addEventListener('keydown', function (e) {
            if (e.key === 'Enter' && !e.shiftKey) {
                e.preventDefault();
                if (composerForm) {
                    composerForm.dispatchEvent(new Event('submit', { cancelable: true, bubbles: true }));
                }
            }
        });
    }

    // Remove empty state message inside messages body
    function removeEmptyState() {
        if (!messagesBody) return;
        const emptyState = messagesBody.querySelector('.dm-messages-empty');
        if (emptyState) {
            emptyState.remove();
        }
    }

    // Format readable timestamp
    function formatTime(timestamp) {
        if (!timestamp) return 'Just now';
        try {
            const date = new Date(timestamp);
            if (isNaN(date.getTime())) return 'Just now';
            return date.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
        } catch (e) {
            return 'Just now';
        }
    }

    // =========================================================================
    // PRESENCE CHANNEL: Online / Offline Tracking
    // =========================================================================
    function updatePresenceUI() {
        // Update sidebar dots
        document.querySelectorAll('.dm-presence-dot[data-presence-user-id]').forEach(function (dot) {
            const uid = parseInt(dot.getAttribute('data-presence-user-id'), 10);
            if (uid && onlineUserIds.has(uid)) {
                dot.classList.remove('offline');
                dot.classList.add('online');
                dot.setAttribute('title', 'Online');
            } else {
                dot.classList.remove('online');
                dot.classList.add('offline');
                dot.setAttribute('title', 'Offline');
            }
        });

        // Update active chat header
        if (otherUserId && headerStatus) {
            if (onlineUserIds.has(otherUserId)) {
                headerStatus.classList.add('is-online');
                const statusText = headerStatus.querySelector('.dm-chat-header-status-text');
                if (statusText) statusText.textContent = 'Active now';
                if (headerPresenceDot) {
                    headerPresenceDot.classList.remove('offline');
                    headerPresenceDot.classList.add('online');
                }
            } else {
                headerStatus.classList.remove('is-online');
                const statusText = headerStatus.querySelector('.dm-chat-header-status-text');
                if (statusText) statusText.textContent = 'Offline';
                if (headerPresenceDot) {
                    headerPresenceDot.classList.remove('online');
                    headerPresenceDot.classList.add('offline');
                }
            }
        }
    }

    function setupPresenceListener() {
        if (!window.Echo) return;

        try {
            window.Echo.join('online')
                .here(function (users) {
                    onlineUserIds.clear();
                    users.forEach(function (u) {
                        if (u && u.id) onlineUserIds.add(parseInt(u.id, 10));
                    });
                    updatePresenceUI();
                })
                .joining(function (user) {
                    if (user && user.id) {
                        onlineUserIds.add(parseInt(user.id, 10));
                        updatePresenceUI();
                    }
                })
                .leaving(function (user) {
                    if (user && user.id) {
                        onlineUserIds.delete(parseInt(user.id, 10));
                        updatePresenceUI();
                    }
                })
                .error(function (err) {
                    console.warn('Presence channel notice:', err);
                });
        } catch (e) {
            console.warn('Could not join presence channel:', e);
        }
    }

    // =========================================================================
    // TYPING INDICATOR (Client Whisper)
    // =========================================================================
    function handleSendTypingWhisper() {
        if (!conversationId || !window.Echo) return;
        const now = Date.now();
        if (now - lastWhisperTime > 1500) {
            lastWhisperTime = now;
            try {
                const channel = window.Echo.private(`conversation.${conversationId}`);
                if (channel && typeof channel.whisper === 'function') {
                    channel.whisper('typing', {
                        userId: currentUserId,
                        userName: currentUserName,
                        conversationId: conversationId
                    });
                }
            } catch (err) {}
        }
    }

    function handleReceiveTypingWhisper(event) {
        if (!event || parseInt(event.userId, 10) === currentUserId) return;
        if (!typingBar) return;

        if (typingText) {
            typingText.textContent = `${event.userName || otherUserName} is typing...`;
        }
        typingBar.classList.add('active');

        if (typingTimeout) {
            clearTimeout(typingTimeout);
        }

        // Hide typing indicator after 2.5 seconds of inactivity
        typingTimeout = setTimeout(function () {
            typingBar.classList.remove('active');
        }, 2500);
    }

    function hideTypingIndicator() {
        if (typingTimeout) clearTimeout(typingTimeout);
        if (typingBar) typingBar.classList.remove('active');
    }

    // =========================================================================
    // MESSAGE DISPATCH: Sending States, Failure Handling, Retries
    // =========================================================================

    // Append outgoing message bubble to chat with pending/failed state
    function appendOutgoingBubble(bodyText, tempId) {
        if (!messagesBody) return null;

        removeEmptyState();

        const row = document.createElement('div');
        row.className = 'dm-msg-row outgoing sending';
        row.dataset.tempId = tempId;

        const bubbleWrap = document.createElement('div');
        bubbleWrap.className = 'dm-msg-bubble-wrap';

        const bubble = document.createElement('div');
        bubble.className = 'dm-msg-bubble';
        bubble.textContent = bodyText;

        const meta = document.createElement('div');
        meta.className = 'dm-msg-meta';
        meta.innerHTML = `
            <span class="dm-msg-time-label">Sending...</span>
            <span class="dm-msg-read-check">
                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                    <polyline points="20 6 9 17 4 12"></polyline>
                </svg>
            </span>
        `;

        bubbleWrap.appendChild(bubble);
        bubbleWrap.appendChild(meta);
        row.appendChild(bubbleWrap);
        messagesBody.appendChild(row);

        scrollToBottom(true);
        return row;
    }

    // Mark temp outgoing message as sent
    function markOutgoingSuccess(tempId, messageId, formattedTime) {
        if (!messagesBody) return;
        const row = messagesBody.querySelector(`.dm-msg-row[data-temp-Id="${tempId}"]`);
        if (!row) return;

        row.classList.remove('sending');
        if (messageId) {
            row.dataset.messageId = messageId;
            row.removeAttribute('data-temp-id');
        }

        const timeLabel = row.querySelector('.dm-msg-time-label');
        if (timeLabel) {
            timeLabel.textContent = formattedTime || 'Just now';
        }
    }

    // Mark temp outgoing message as failed with retry action
    function markOutgoingFailed(tempId, originalBody) {
        if (!messagesBody) return;
        const row = messagesBody.querySelector(`.dm-msg-row[data-temp-Id="${tempId}"]`);
        if (!row) return;

        row.classList.remove('sending');
        row.classList.add('failed');

        const meta = row.querySelector('.dm-msg-meta');
        if (meta) {
            meta.innerHTML = `
                <span class="text-danger fw-semibold">Failed to send</span>
                <button type="button" class="dm-msg-retry-btn" data-retry-temp-id="${tempId}">
                    <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                        <polyline points="1 4 1 10 7 10"></polyline>
                        <path d="M3.51 15a9 9 0 1 0 2.13-9.36L1 10"></path>
                    </svg>
                    Retry
                </button>
            `;

            const retryBtn = meta.querySelector('.dm-msg-retry-btn');
            if (retryBtn) {
                retryBtn.addEventListener('click', function () {
                    row.remove();
                    submitMessagePayload(originalBody);
                });
            }
        }
    }

    // Perform AJAX message submission
    async function submitMessagePayload(bodyText) {
        if (!composerForm) return;

        const url = composerForm.getAttribute('action');
        const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
        const tempId = 'temp_' + Date.now() + '_' + Math.random().toString(36).substr(2, 6);

        // Render outgoing bubble with "Sending..." immediately
        appendOutgoingBubble(bodyText, tempId);

        // Hide typing indicator immediately
        hideTypingIndicator();

        // Update sidebar preview immediately for sender
        updateSidebarPreview(conversationId, bodyText, 'Just now', true);

        // Form state
        if (sendBtn) {
            sendBtn.disabled = true;
            sendBtn.innerHTML = `
                <svg class="dm-spin-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                    <line x1="12" y1="2" x2="12" y2="6"></line>
                    <line x1="12" y1="18" x2="12" y2="22"></line>
                    <line x1="4.93" y1="4.93" x2="7.76" y2="7.76"></line>
                    <line x1="16.24" y1="16.24" x2="19.07" y2="19.07"></line>
                    <line x1="2" y1="12" x2="6" y2="12"></line>
                    <line x1="18" y1="12" x2="22" y2="12"></line>
                    <line x1="4.93" y1="19.07" x2="7.76" y2="16.24"></line>
                    <line x1="16.24" y1="7.76" x2="19.07" y2="4.93"></line>
                </svg>
            `;
        }
        if (textarea) {
            textarea.value = '';
            textarea.style.height = 'auto';
        }

        try {
            const response = await fetch(url, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': token || ''
                },
                body: JSON.stringify({ body: bodyText })
            });

            const data = await response.json();

            if (response.ok && data.success) {
                const messageId = data.data?.id || (data.data?.message_id ?? null);
                const formattedTime = formatTime(data.data?.created_at);
                markOutgoingSuccess(tempId, messageId, formattedTime);
            } else {
                markOutgoingFailed(tempId, bodyText);
                if (window.showToast) {
                    window.showToast(data.message || 'Failed to send message.', 'danger');
                }
            }
        } catch (err) {
            console.error('Error sending message:', err);
            markOutgoingFailed(tempId, bodyText);
            if (window.showToast) {
                window.showToast('Network error while sending message. Click retry.', 'danger');
            }
        } finally {
            if (sendBtn) {
                sendBtn.disabled = false;
                sendBtn.innerHTML = `
                    <svg class="dm-send-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="22" y1="2" x2="11" y2="13"></line>
                        <polygon points="22 2 15 22 11 13 2 9 22 2"></polygon>
                    </svg>
                `;
            }
            if (textarea) {
                textarea.focus();
            }
        }
    }

    if (composerForm && textarea) {
        composerForm.addEventListener('submit', function (e) {
            e.preventDefault();
            const body = textarea.value.trim();
            if (!body) return;
            submitMessagePayload(body);
        });
    }

    // =========================================================================
    // INCOMING MESSAGE HANDLER (Real-Time Echo Listener)
    // =========================================================================
    function handleIncomingMessage(event) {
        if (!event || !messagesBody) return;

        // Ignore messages sent by current user to avoid duplicate self-echo
        if (parseInt(event.sender_id, 10) === currentUserId) {
            return;
        }

        // Prevent duplicate rendering by message ID
        const msgId = event.id || event.message_id;
        if (msgId && messagesBody.querySelector(`[data-message-id="${msgId}"]`)) {
            return;
        }

        removeEmptyState();
        hideTypingIndicator();

        const shouldScroll = isScrolledNearBottom();

        const row = document.createElement('div');
        row.className = 'dm-msg-row incoming';
        if (msgId) {
            row.dataset.messageId = msgId;
        }

        // Avatar
        const avatarWrap = document.createElement('div');
        avatarWrap.className = 'dm-msg-avatar';
        avatarWrap.title = event.sender_name || otherUserName;

        const effectiveAvatar = event.sender_image || otherUserImage;
        if (effectiveAvatar) {
            avatarWrap.innerHTML = `<img src="${effectiveAvatar}" alt="" style="width:100%;height:100%;border-radius:50%;object-fit:cover;">`;
        } else {
            const senderInitial = (event.sender_name || otherUserName).charAt(0).toUpperCase();
            avatarWrap.textContent = senderInitial || 'U';
        }
        row.appendChild(avatarWrap);

        // Bubble Wrap
        const bubbleWrap = document.createElement('div');
        bubbleWrap.className = 'dm-msg-bubble-wrap';

        const bubble = document.createElement('div');
        bubble.className = 'dm-msg-bubble';
        bubble.textContent = event.body || '';

        const meta = document.createElement('div');
        meta.className = 'dm-msg-meta';
        const timeSpan = document.createElement('span');
        timeSpan.textContent = formatTime(event.created_at || event.created_timestamp);
        meta.appendChild(timeSpan);

        bubbleWrap.appendChild(bubble);
        bubbleWrap.appendChild(meta);
        row.appendChild(bubbleWrap);

        messagesBody.appendChild(row);

        // Auto-scroll only if user was already at or near bottom
        if (shouldScroll) {
            scrollToBottom(true);
        }

        // Update sidebar preview
        updateSidebarPreview(conversationId, event.body, 'Just now', false);
    }

    // Update conversation sidebar preview snippet & timestamp
    function updateSidebarPreview(targetConvId, text, timeLabel, isSelf) {
        const convItem = document.querySelector(`.dm-conv-item[data-conversation-id="${targetConvId}"]`)
            || document.querySelector('.dm-conv-item.active');
        if (convItem) {
            const snippet = convItem.querySelector('.dm-conv-snippet');
            if (snippet) {
                snippet.textContent = isSelf ? `You: ${text}` : text;
            }
            const timeEl = convItem.querySelector('.dm-conv-time');
            if (timeEl) {
                timeEl.textContent = timeLabel || 'Just now';
            }

            // Move this conversation item to the top of the sidebar list
            const parentLi = convItem.closest('li');
            const parentUl = parentLi?.parentElement;
            if (parentLi && parentUl && parentUl.firstElementChild !== parentLi) {
                parentUl.prepend(parentLi);
            }
        }
    }

    // =========================================================================
    // SETUP LARAVEL ECHO LISTENERS
    // =========================================================================
    function setupEchoListeners() {
        if (!window.Echo) return;

        // 1. Join Presence Channel for entire messaging page
        setupPresenceListener();

        // 2. Subscribe to current private conversation channel if on conversation view
        if (conversationId) {
            try {
                window.Echo.leave(`conversation.${conversationId}`);

                const convChannel = window.Echo.private(`conversation.${conversationId}`);

                // Real-Time Incoming Message
                convChannel.listen('.message.sent', function (event) {
                    handleIncomingMessage(event);
                });

                // Real-Time Typing Whisper
                if (typeof convChannel.listenForWhisper === 'function') {
                    convChannel.listenForWhisper('typing', function (e) {
                        handleReceiveTypingWhisper(e);
                    });
                }

                convChannel.error(function (err) {
                    console.warn('Echo conversation channel authorization error:', err);
                });
            } catch (e) {
                console.warn('Could not setup conversation channel:', e);
            }
        }
    }

    // Check if Echo is available or wait for it
    if (window.Echo) {
        setupEchoListeners();
    } else {
        let attempts = 0;
        const checkEcho = setInterval(function () {
            attempts++;
            if (window.Echo) {
                clearInterval(checkEcho);
                setupEchoListeners();
            } else if (attempts > 60) {
                clearInterval(checkEcho);
            }
        }, 50);
    }

    // Leave channels on page unload
    window.addEventListener('beforeunload', function () {
        if (window.Echo) {
            if (conversationId) {
                window.Echo.leave(`conversation.${conversationId}`);
            }
            window.Echo.leave('online');
        }
    });

    // =========================================================================
    // SIDEBAR SEARCH FILTER
    // =========================================================================
    if (searchInput) {
        const sidebarList = document.getElementById('dmChatSidebarList');

        searchInput.addEventListener('input', function () {
            const query = this.value.toLowerCase().trim();
            const items = document.querySelectorAll('.dm-chat-sidebar-list .dm-conv-item');
            let matchCount = 0;

            items.forEach(function (item) {
                const parentLi = item.closest('li');
                const name = item.querySelector('.dm-conv-name')?.textContent.toLowerCase() || '';
                const snippet = item.querySelector('.dm-conv-snippet')?.textContent.toLowerCase() || '';
                const project = item.querySelector('.dm-conv-project-tag')?.textContent.toLowerCase() || '';

                if (!query || name.includes(query) || snippet.includes(query) || project.includes(query)) {
                    if (parentLi) parentLi.style.display = '';
                    matchCount++;
                } else {
                    if (parentLi) parentLi.style.display = 'none';
                }
            });

            // Clean empty search state
            let emptySearch = document.getElementById('dmSearchEmptyState');
            if (query && matchCount === 0) {
                if (!emptySearch && sidebarList) {
                    emptySearch = document.createElement('li');
                    emptySearch.id = 'dmSearchEmptyState';
                    emptySearch.className = 'dm-search-empty-state';
                    emptySearch.textContent = `No conversations found for "${query}"`;
                    sidebarList.appendChild(emptySearch);
                } else if (emptySearch) {
                    emptySearch.textContent = `No conversations found for "${query}"`;
                }
            } else if (emptySearch) {
                emptySearch.remove();
            }
        });
    }

    // -------------------------------------------------------------------------
    // Real-Time Read Receipts & Message Sync Polling (No Refresh Needed)
    // -------------------------------------------------------------------------
    if (typeof conversationId !== 'undefined' && conversationId && messagesBody) {
        let syncInFlight = false;

        async function syncConversationState() {
            if (syncInFlight || document.visibilityState !== 'visible') return;
            syncInFlight = true;

            try {
                const msgNodes = messagesBody.querySelectorAll('.dm-msg-row[data-message-id]');
                let afterId = 0;
                msgNodes.forEach((node) => {
                    const id = parseInt(node.getAttribute('data-message-id') || '0', 10);
                    if (!Number.isNaN(id) && id > afterId) afterId = id;
                });

                const res = await fetch(`/messages/${conversationId}/sync?after_id=${afterId}`, {
                    headers: { 'Accept': 'application/json' },
                    credentials: 'same-origin'
                });
                if (!res.ok) return;

                const data = await res.json();
                if (!data || !data.success) return;

                // Update read receipts on outgoing messages
                if (Array.isArray(data.read_ids)) {
                    data.read_ids.forEach((id) => {
                        const row = messagesBody.querySelector(`.dm-msg-row[data-message-id="${id}"]`);
                        if (!row) return;
                        const check = row.querySelector('.dm-msg-read-check');
                        if (check && !check.classList.contains('read')) {
                            check.classList.add('read');
                            check.setAttribute('title', 'Read');
                        }
                    });
                }

                // Append any new messages if not already rendered
                if (Array.isArray(data.new_messages) && data.new_messages.length > 0) {
                    data.new_messages.forEach((msg) => {
                        if (messagesBody.querySelector(`.dm-msg-row[data-message-id="${msg.id}"]`)) {
                            return;
                        }
                        if (typeof appendIncomingMessage === 'function' && Number(msg.sender_id) !== Number(currentUserId)) {
                            appendIncomingMessage(msg);
                        }
                    });
                }
            } catch (e) {
                // Ignore transient network errors during background sync
            } finally {
                syncInFlight = false;
            }
        }

        setInterval(syncConversationState, 3000);
    }
});
