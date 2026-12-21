@php
    $devoraAdmin = \Illuminate\Support\Facades\Auth::guard('admin')->user();
    $devoraUser = \Illuminate\Support\Facades\Auth::guard('test')->user();
    $devoraRole = $devoraAdmin ? 'admin' : ($devoraUser?->role ?? 'guest');
    $devoraActorKey = $devoraAdmin
        ? 'admin_' . $devoraAdmin->id
        : ($devoraUser ? 'test_' . $devoraUser->id : 'guest');
    $mascotUrl = asset('assets/images/devora-mascot.svg');
    $mascotHappyUrl = asset('assets/images/devora-mascot-happy.svg');
@endphp

<div id="dmAiAssistantRoot" class="dm-ai-root" data-csrf="{{ csrf_token() }}" data-actor-key="{{ $devoraActorKey }}" data-mascot="{{ $mascotUrl }}" data-mascot-happy="{{ $mascotHappyUrl }}">
    {{-- Floating Launcher (Icon-only with "Ask Devora" tooltip) --}}
    <button type="button" id="dmAiToggleBtn" class="dm-ai-fab" data-tooltip="Ask Devora" aria-label="Ask Devora AI Assistant" aria-expanded="false" aria-controls="dmAiWindow">
        <span class="dm-ai-fab-mascot-wrap" aria-hidden="true">
            <img src="{{ $mascotUrl }}" alt="" id="dmAiFabMascot" class="dm-ai-fab-mascot">
            <svg class="dm-ai-wave-hand" viewBox="0 0 28 28" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M10 18L6.2 12.2C5.4 11 5.8 9.4 7 8.8C8.1 8.2 9.5 8.6 10.2 9.7L12 12.5V6.5C12 5.1 13.1 4 14.5 4C15.9 4 17 5.1 17 6.5V12L19 9.5C19.8 8.5 21.3 8.4 22.2 9.3C23.1 10.1 23.1 11.5 22.3 12.4L18.5 18.5C17.2 20.6 14.9 22 12.4 22C10.9 22 9.6 21.4 8.6 20.4L10 18Z" fill="#FFFFFF" stroke="#6366F1" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
        </span>
    </button>

    {{-- Devora AI Chat Window --}}
    <section id="dmAiWindow" class="dm-ai-window" role="dialog"
        aria-label="Devora AI — Your Smart Marketplace Companion" aria-hidden="true">
        <header class="dm-ai-header">
            <div class="dm-ai-brand">
                <div class="dm-ai-avatar-wrap">
                    <img src="{{ $mascotUrl }}" alt="Devora AI Mascot" class="dm-ai-avatar-img">
                </div>
                <div>
                    <div class="dm-ai-title-row">
                        <span class="dm-ai-title">Devora AI</span>
                        <span class="dm-ai-dot" title="Online"></span>
                    </div>
                    <div class="dm-ai-status">Your Marketplace Assistant</div>
                </div>
            </div>
            <div class="dm-ai-header-actions">
                <button type="button" id="dmAiHistoryBtn" class="dm-ai-icon-btn" title="Conversation History"
                    aria-label="Conversation History">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                        stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="10"></circle>
                        <polyline points="12 6 12 12 16 14"></polyline>
                    </svg>
                </button>
                <button type="button" id="dmAiNewChatBtn" class="dm-ai-icon-btn" title="New Chat" aria-label="New Chat">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                        stroke-linecap="round" stroke-linejoin="round">
                        <line x1="12" y1="5" x2="12" y2="19"></line>
                        <line x1="5" y1="12" x2="19" y2="12"></line>
                    </svg>
                </button>
                <button type="button" id="dmAiCloseBtn" class="dm-ai-icon-btn" title="Close" aria-label="Close">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                        stroke-linecap="round" stroke-linejoin="round">
                        <line x1="18" y1="6" x2="6" y2="18"></line>
                        <line x1="6" y1="6" x2="18" y2="18"></line>
                    </svg>
                </button>
            </div>
        </header>

        {{-- History Drawer --}}
        <div id="dmAiHistoryDrawer" class="dm-ai-history" hidden>
            <div class="dm-ai-history-head">
                <span>Conversation History</span>
                <button type="button" id="dmAiCloseHistoryBtn" class="dm-ai-close-hist">Back</button>
            </div>
            <div id="dmAiHistoryList" class="dm-ai-history-list"></div>
        </div>

        {{-- Messages Body --}}
        <div id="dmAiMessages" class="dm-ai-messages">
            <div class="dm-ai-welcome" id="dmAiWelcome">
                <div class="dm-ai-welcome-mascot-wrap">
                    <img src="{{ $mascotUrl }}" alt="Devora AI" class="dm-ai-welcome-mascot">
                </div>
                <h3 class="dm-ai-welcome-title">Hello! I'm Devora.</h3>
                <p class="dm-ai-welcome-sub">Your intelligent companion for discovering software, exploring
                    technologies, and navigating DevMarket Lite.</p>
                <div class="dm-ai-suggestions">
                    <button type="button" class="dm-ai-chip" data-prompt="Find Laravel projects">Find Laravel
                        projects</button>
                    <button type="button" class="dm-ai-chip" data-prompt="Show projects with live demos">Projects with
                        live demos</button>
                    <button type="button" class="dm-ai-chip" data-prompt="Explore marketplace technologies">Explore
                        technologies</button>
                    <button type="button" class="dm-ai-chip" data-prompt="How does buying and downloading work?">How
                        buying works</button>
                    @if($devoraRole === 'developer')
                        <button type="button" class="dm-ai-chip dm-ai-chip-role"
                            data-prompt="Check my earnings and available balance">Check my earnings</button>
                        <button type="button" class="dm-ai-chip dm-ai-chip-role"
                            data-prompt="Summarize my recent sales">Recent sales</button>
                        <button type="button" class="dm-ai-chip dm-ai-chip-role"
                            data-prompt="Give summary of notifications in my account">My notifications</button>
                    @elseif($devoraRole === 'buyer')
                        <button type="button" class="dm-ai-chip dm-ai-chip-role" data-prompt="Show my orders">Show my
                            orders</button>
                        <button type="button" class="dm-ai-chip dm-ai-chip-role"
                            data-prompt="Check my download status">Download status</button>
                        <button type="button" class="dm-ai-chip dm-ai-chip-role"
                            data-prompt="Give summary of notifications in my account">My notifications</button>
                    @elseif($devoraRole === 'admin')
                        <button type="button" class="dm-ai-chip dm-ai-chip-role"
                            data-prompt="Give summary of notifications in my account">My notifications</button>
                    @endif
                </div>
            </div>
        </div>

        {{-- Typing Indicator --}}
        <div id="dmAiTyping" class="dm-ai-typing" hidden>
            <img src="{{ $mascotUrl }}" alt="" class="dm-ai-typing-avatar" aria-hidden="true">
            <div class="dm-ai-typing-dots" aria-hidden="true">
                <span></span><span></span><span></span>
            </div>
            <small>Devora is thinking...</small>
        </div>

        {{-- Composer --}}
        <div class="dm-ai-composer-wrap">
            <form id="dmAiForm" class="dm-ai-composer">
                <textarea id="dmAiInput" class="dm-ai-input" rows="1" placeholder="Ask Devora anything..."
                    maxlength="1000" aria-label="Message Devora AI" required></textarea>
                <button type="submit" id="dmAiSendBtn" class="dm-ai-send" aria-label="Send message">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"
                        stroke-linecap="round" stroke-linejoin="round">
                        <line x1="22" y1="2" x2="11" y2="13"></line>
                        <polygon points="22 2 15 22 11 13 2 9 22 2"></polygon>
                    </svg>
                </button>
            </form>
            <!-- <div class="dm-ai-footer-note">Powered by Google Gemini</div> -->
        </div>
    </section>
</div>