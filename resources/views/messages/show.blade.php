@extends('layouts.app')

@section('title', 'Chat | DevMarket Lite')
@section('body_class', 'dm-page-messages')

@push('styles')
<link rel="stylesheet" href="{{ asset('assets/css/messages.css') }}">
@endpush

@section('content')
<div class="dm-messages-page dm-view-conversation">
    <div class="dm-messages-wrapper">
        <div class="dm-chat-container" id="dmChatContainer"
            data-conversation-id="{{ $conversation->id }}"
            data-user-id="{{ $user->id }}"
            data-user-name="{{ $user->name }}"
            data-other-user-id="{{ $otherUser->id ?? '' }}"
            data-other-user-name="{{ $otherUser->name ?? 'User' }}"
            data-other-user-image="{{ !empty($otherUser->image) && file_exists(public_path('uploads/' . $otherUser->image)) ? asset('uploads/' . $otherUser->image) : '' }}">

            {{-- Conversations Sidebar --}}
            <aside class="dm-chat-sidebar">
                <div class="dm-chat-sidebar-header">
                    <h2 class="dm-chat-sidebar-title">
                        <span>Messages</span>
                        @if($unreadCount > 0)
                        <span class="dm-chat-sidebar-badge">{{ $unreadCount }} new</span>
                        @endif
                    </h2>
                </div>

                {{-- Search Filter --}}
                <div class="dm-chat-sidebar-search">
                    <div class="dm-chat-search-input-wrap">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                            <circle cx="11" cy="11" r="8"></circle>
                            <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                        </svg>
                        <input type="text" id="dmChatSearchInput" class="dm-chat-search-input" placeholder="Search conversations..." aria-label="Search conversations">
                    </div>
                </div>

                {{-- Conversations List --}}
                <ul class="dm-chat-sidebar-list" id="dmChatSidebarList">
                    @forelse($allConversations as $c)
                    @php
                    $cOther = $c->getOtherParticipant($user->id);
                    $latest = $c->latestMessage;
                    $isActive = (int) $c->id === (int) $conversation->id;
                    $hasUnread = !$isActive && $latest && is_null($latest->read_at) && (int) $latest->recipient_id === (int) $user->id;
                    $cInitial = strtoupper(substr($cOther->name ?? 'U', 0, 1));
                    @endphp

                    <li>
                        <a href="{{ route('messages.show', $c->id) }}"
                            class="dm-conv-item {{ $isActive ? 'active' : '' }} {{ $hasUnread ? 'unread' : '' }}"
                            data-conversation-id="{{ $c->id }}"
                            data-participant-id="{{ $cOther->id ?? '' }}">
                            <div class="dm-conv-avatar-wrap">
                                @if(!empty($cOther->image) && file_exists(public_path('uploads/' . $cOther->image)))
                                <img src="{{ asset('uploads/' . $cOther->image) }}" alt="{{ $cOther->name }}" class="dm-conv-avatar">
                                @else
                                <div class="dm-conv-avatar">{{ $cInitial }}</div>
                                @endif
                                <span class="dm-presence-dot offline" data-presence-user-id="{{ $cOther->id ?? '' }}" title="Offline"></span>
                            </div>

                            <div class="dm-conv-body">
                                <div class="dm-conv-top">
                                    <span class="dm-conv-name">{{ $cOther->name ?? 'User' }}</span>
                                    <span class="dm-conv-time">
                                        {{ $c->last_message_at ? $c->last_message_at->diffForHumans(null, true) : '' }}
                                    </span>
                                </div>

                                <div class="dm-conv-preview-row">
                                    <p class="dm-conv-snippet">
                                        @if($latest)
                                        @if((int) $latest->sender_id === (int) $user->id)
                                        <span class="text-muted">You: </span>
                                        @endif
                                        {{ Str::limit($latest->body, 48) }}
                                        @else
                                        <span class="text-muted">Started a conversation</span>
                                        @endif
                                    </p>

                                    @if($hasUnread)
                                    <span class="dm-conv-unread-pill">1</span>
                                    @endif
                                </div>

                                @if($c->project)
                                <div class="dm-conv-project-tag" title="{{ $c->project->title }}">
                                    <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <polygon points="12 2 2 7 12 12 22 7 12 2"></polygon>
                                        <polyline points="2 17 12 22 22 17"></polyline>
                                        <polyline points="2 12 12 17 22 12"></polyline>
                                    </svg>
                                    <span>{{ Str::limit($c->project->title, 24) }}</span>
                                </div>
                                @endif
                            </div>
                        </a>
                    </li>
                    @empty
                    <li class="dm-messages-empty dm-sidebar-empty">
                        <p class="dm-sidebar-empty-desc">No conversations</p>
                    </li>
                    @endforelse
                </ul>
            </aside>

            {{-- Main Active Chat Pane --}}
            <main class="dm-chat-main">
                {{-- Header --}}
                <div class="dm-chat-header">
                    <div class="dm-chat-header-user">
                        {{-- Mobile Back to Inbox Button --}}
                        <a href="{{ route('messages.index') }}" class="dm-chat-back-btn" title="Back to conversations" aria-label="Back to conversations">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                <polyline points="15 18 9 12 15 6"></polyline>
                            </svg>
                        </a>

                        <div class="dm-conv-avatar-wrap">
                            @if(!empty($otherUser->image) && file_exists(public_path('uploads/' . $otherUser->image)))
                            <img src="{{ asset('uploads/' . $otherUser->image) }}" alt="{{ $otherUser->name }}" class="dm-conv-avatar">
                            @else
                            <div class="dm-conv-avatar">{{ strtoupper(substr($otherUser->name ?? 'U', 0, 1)) }}</div>
                            @endif
                            <span class="dm-presence-dot offline" id="dmHeaderPresenceDot" data-presence-user-id="{{ $otherUser->id ?? '' }}" title="Offline"></span>
                        </div>

                        <div class="dm-chat-header-details">
                            <div class="dm-chat-header-name-row">
                                @if(Route::has('users.show'))
                                <a href="{{ route('users.show', $otherUser->id) }}" class="dm-chat-header-name text-decoration-none text-dark">{{ $otherUser->name ?? 'User' }}</a>
                                @else
                                <h3 class="dm-chat-header-name">{{ $otherUser->name ?? 'User' }}</h3>
                                @endif

                                <span class="dm-chat-header-role role-{{ $otherUser->role ?? 'buyer' }}">
                                    {{ ucfirst($otherUser->role ?? 'Buyer') }}
                                </span>
                            </div>
                            <div class="dm-chat-header-status" id="dmChatHeaderStatus">
                                <span class="dm-chat-header-status-indicator"></span>
                                <span class="dm-chat-header-status-text">Offline</span>
                            </div>
                        </div>
                    </div>

                    {{-- Attached Project Reference (if applicable) --}}
                    @if($conversation->project)
                    <div class="dm-chat-header-actions">
                        <a href="{{ route('project.show', $conversation->project->slug) }}" target="_blank" rel="noopener noreferrer" class="dm-chat-project-ref" title="View Project: {{ $conversation->project->title }}">
                            <div class="dm-chat-project-icon">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <polygon points="12 2 2 7 12 12 22 7 12 2"></polygon>
                                    <polyline points="2 17 12 22 22 17"></polyline>
                                    <polyline points="2 12 12 17 22 12"></polyline>
                                </svg>
                            </div>
                            <div class="dm-chat-project-text">
                                <span class="dm-chat-project-label">Project</span>
                                <span class="dm-chat-project-title">{{ $conversation->project->title }}</span>
                            </div>
                            <svg class="dm-chat-project-arrow" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                                <polyline points="9 18 15 12 9 6"></polyline>
                            </svg>
                        </a>
                    </div>
                    @endif
                </div>

                {{-- Message Thread Body --}}
                <div class="dm-chat-messages-body" id="dmChatMessagesBody">
                    <div class="dm-chat-day-divider">
                        <span class="dm-chat-day-pill">Conversation Started {{ $conversation->created_at->format('M d, Y') }}</span>
                    </div>

                    @php
                    $lastDate = null;
                    @endphp
                    @forelse($messages as $msg)
                    @php
                    $msgDate = $msg->created_at->format('Y-m-d');
                    $isOutgoing = (int) $msg->sender_id === (int) $user->id;
                    $senderInitial = strtoupper(substr($msg->sender->name ?? 'U', 0, 1));
                    @endphp

                    @if($msgDate !== $lastDate)
                        @php
                        $lastDate = $msgDate;
                        if ($msg->created_at->isToday()) {
                            $dateLabel = 'Today';
                        } elseif ($msg->created_at->isYesterday()) {
                            $dateLabel = 'Yesterday';
                        } else {
                            $dateLabel = $msg->created_at->format('M d, Y');
                        }
                        @endphp
                        <div class="dm-chat-day-divider" data-date="{{ $msgDate }}">
                            <span class="dm-chat-day-pill">{{ $dateLabel }}</span>
                        </div>
                    @endif

                    <div class="dm-msg-row {{ $isOutgoing ? 'outgoing' : 'incoming' }}" data-message-id="{{ $msg->id }}">
                        @if(!$isOutgoing)
                        <div class="dm-msg-avatar" title="{{ $msg->sender->name ?? 'User' }}">
                            @if(!empty($msg->sender->image) && file_exists(public_path('uploads/' . $msg->sender->image)))
                            <img src="{{ asset('uploads/' . $msg->sender->image) }}" alt="" style="width:100%;height:100%;border-radius:50%;object-fit:cover;">
                            @else
                            {{ $senderInitial }}
                            @endif
                        </div>
                        @endif

                        <div class="dm-msg-bubble-wrap">
                            <div class="dm-msg-bubble">{{ $msg->body }}</div>
                            <div class="dm-msg-meta">
                                <span>{{ $msg->created_at->format('h:i A') }}</span>
                                @if($isOutgoing)
                                <span class="dm-msg-read-check {{ $msg->isRead() ? 'read' : '' }}" title="{{ $msg->isRead() ? 'Read ' . $msg->read_at->format('M d, h:i A') : 'Sent' }}">
                                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                                        <polyline points="20 6 9 17 4 12"></polyline>
                                    </svg>
                                </span>
                                @endif
                            </div>
                        </div>
                    </div>
                    @empty
                    <div class="dm-messages-empty my-auto">
                        <div class="dm-empty-icon-wrap" style="width: 48px; height: 48px; margin-bottom: 0.75rem;">
                            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path>
                            </svg>
                        </div>
                        <p class="text-muted fs-13 mb-0">No messages yet. Send a message below to start chatting!</p>
                    </div>
                    @endforelse
                </div>

                {{-- Composer --}}
                <div class="dm-typing-indicator-bar" id="dmTypingIndicatorBar" aria-live="polite">
                    <div class="dm-typing-dots">
                        <span class="dm-typing-dot"></span>
                        <span class="dm-typing-dot"></span>
                        <span class="dm-typing-dot"></span>
                    </div>
                    <span id="dmTypingIndicatorText">typing...</span>
                </div>

                <div class="dm-chat-composer">
                    <form action="{{ route('messages.reply', $conversation->id) }}" method="POST" class="dm-chat-composer-form" id="dmChatComposerForm">
                        @csrf
                        <textarea name="body" id="dmChatTextarea" class="dm-chat-textarea" rows="1" placeholder="Type a message... (Press Enter to send, Shift+Enter for new line)" required aria-label="Type message"></textarea>
                        <button type="submit" class="dm-chat-send-btn" id="dmChatSendBtn" title="Send message" aria-label="Send message">
                            <svg class="dm-send-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                <line x1="22" y1="2" x2="11" y2="13"></line>
                                <polygon points="22 2 15 22 11 13 2 9 22 2"></polygon>
                            </svg>
                        </button>
                    </form>
                </div>
            </main>

        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="{{ asset('assets/js/messages.js') }}"></script>
@endpush