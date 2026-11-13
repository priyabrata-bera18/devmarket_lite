@extends('layouts.app')

@section('title', 'Messages – DevMarket Lite')
@section('body_class', 'dm-page-messages')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/messages.css') }}">
@endpush

@section('content')
    <div class="dm-messages-page dm-view-inbox"
        id="dmMessagesPage"
        data-user-id="{{ $user->id }}">
        <div class="dm-messages-wrapper">
            <div class="dm-chat-container">

                {{-- Conversations Sidebar / Inbox List --}}
                <aside class="dm-chat-sidebar">
                    <div class="dm-chat-sidebar-header">
                        <h2 class="dm-chat-sidebar-title">
                            <span>Messages</span>
                            @if($unreadCount > 0)
                                <span class="dm-chat-sidebar-badge">{{ $unreadCount }} new</span>
                            @endif
                        </h2>
                    </div>

                    {{-- Quick Filter / Search --}}
                    <div class="dm-chat-sidebar-search">
                        <div class="dm-chat-search-input-wrap">
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                                <circle cx="11" cy="11" r="8"></circle>
                                <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                            </svg>
                            <input type="text" id="dmChatSearchInput" class="dm-chat-search-input" placeholder="Search conversations..." aria-label="Search conversations">
                        </div>
                    </div>

                    {{-- Conversation List --}}
                    <ul class="dm-chat-sidebar-list" id="dmChatSidebarList">
                        @forelse($conversations as $conv)
                            @php
                                $other = $conv->getOtherParticipant($user->id);
                                $latestMsg = $conv->latestMessage;
                                $hasUnread = $latestMsg && is_null($latestMsg->read_at) && (int) $latestMsg->recipient_id === (int) $user->id;
                                $initial = strtoupper(substr($other->name ?? 'U', 0, 1));
                            @endphp

                            <li>
                                <a href="{{ route('messages.show', $conv->id) }}"
                                    class="dm-conv-item {{ $hasUnread ? 'unread' : '' }}"
                                    data-conversation-id="{{ $conv->id }}"
                                    data-participant-id="{{ $other->id ?? '' }}">
                                    <div class="dm-conv-avatar-wrap">
                                        @if(!empty($other->image) && file_exists(public_path('uploads/' . $other->image)))
                                            <img src="{{ asset('uploads/' . $other->image) }}" alt="{{ $other->name }}" class="dm-conv-avatar">
                                        @else
                                            <div class="dm-conv-avatar">{{ $initial }}</div>
                                        @endif
                                        <span class="dm-presence-dot offline" data-presence-user-id="{{ $other->id ?? '' }}" title="Offline"></span>
                                    </div>

                                    <div class="dm-conv-body">
                                        <div class="dm-conv-top">
                                            <span class="dm-conv-name">{{ $other->name ?? 'User' }}</span>
                                            <span class="dm-conv-time">
                                                {{ $conv->last_message_at ? $conv->last_message_at->diffForHumans(null, true) : '' }}
                                            </span>
                                        </div>

                                        <div class="dm-conv-preview-row">
                                            <p class="dm-conv-snippet">
                                                @if($latestMsg)
                                                    @if((int) $latestMsg->sender_id === (int) $user->id)
                                                        <span class="text-muted">You: </span>
                                                    @endif
                                                    {{ Str::limit($latestMsg->body, 48) }}
                                                @else
                                                    <span class="text-muted">Started a conversation</span>
                                                @endif
                                            </p>

                                            @if($hasUnread)
                                                <span class="dm-conv-unread-pill">1</span>
                                            @endif
                                        </div>

                                        @if($conv->project)
                                            <div class="dm-conv-project-tag" title="{{ $conv->project->title }}">
                                                <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                    <polygon points="12 2 2 7 12 12 22 7 12 2"></polygon>
                                                    <polyline points="2 17 12 22 22 17"></polyline>
                                                    <polyline points="2 12 12 17 22 12"></polyline>
                                                </svg>
                                                <span>{{ Str::limit($conv->project->title, 24) }}</span>
                                            </div>
                                        @endif
                                    </div>
                                </a>
                            </li>
                        @empty
                            <li class="dm-messages-empty dm-sidebar-empty">
                                <div class="dm-empty-icon-wrap">
                                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path>
                                    </svg>
                                </div>
                                <h4 class="dm-sidebar-empty-title">No conversations</h4>
                                <p class="dm-sidebar-empty-desc">You don't have any direct messages yet.</p>
                            </li>
                        @endforelse
                    </ul>

                    @if($conversations->hasPages())
                        <div class="p-2 border-top">
                            {{ $conversations->links() }}
                        </div>
                    @endif
                </aside>

                {{-- Main Chat Pane (Placeholder for index on desktop) --}}
                <main class="dm-chat-main">
                    <div class="dm-messages-empty">
                        <div class="dm-empty-icon-wrap">
                            <svg width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path>
                            </svg>
                        </div>
                        <h3>Direct Marketplace Messaging</h3>
                        <p>Select a conversation from the sidebar to view your message history and reply directly, or explore developer projects to start a conversation.</p>
                        <a href="{{ route('home.index') }}#featured-projects" class="btn btn-sm btn-primary rounded-pill px-4 py-2 fw-semibold">
                            Explore Projects
                        </a>
                    </div>
                </main>

            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="{{ asset('assets/js/messages.js') }}"></script>
@endpush
