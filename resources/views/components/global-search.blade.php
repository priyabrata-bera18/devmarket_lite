{{-- Global Search & Command Palette Modal --}}
<style>
@media (max-width: 767.98px) {
    .dm-cmd-modal {
        max-height: 68vh !important;
        width: calc(100vw - 24px) !important;
        overflow: hidden !important;
    }
    .dm-cmd-body {
        max-height: calc(68vh - 64px) !important;
        overflow-y: auto !important;
        -webkit-overflow-scrolling: touch;
    }
}
</style>
<div class="dm-cmd-backdrop" id="dmCmdBackdrop" aria-hidden="true"></div>
<div class="dm-cmd-modal" id="dmCmdModal" role="dialog" aria-modal="true" aria-label="Global Search" aria-hidden="true" data-endpoint="{{ route('api.global-search') }}">
    <div class="dm-cmd-header">
        <span class="dm-cmd-search-icon" aria-hidden="true">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="11" cy="11" r="8"></circle>
                <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
            </svg>
        </span>
        <input
            type="search"
            id="dmCmdInput"
            class="dm-cmd-input"
            placeholder="Search projects, categories, technologies, pages..."
            autocomplete="off"
            spellcheck="false"
            aria-label="Search DevMarket Lite"
            aria-controls="dmCmdResults"
            aria-autocomplete="list"
        >
        <button type="button" class="dm-cmd-clear d-none" id="dmCmdClear" aria-label="Clear search">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                <line x1="18" y1="6" x2="6" y2="18"></line>
                <line x1="6" y1="6" x2="18" y2="18"></line>
            </svg>
        </button>
        <button type="button" class="dm-cmd-esc" id="dmCmdClose" aria-label="Close search">ESC</button>
    </div>

    <div class="dm-cmd-body" id="dmCmdResults" role="listbox">
        <div class="dm-cmd-state dm-cmd-loading d-none" id="dmCmdLoading">
            <span class="dm-cmd-spinner" aria-hidden="true"></span>
            <span>Searching DevMarket Lite...</span>
        </div>
        <div class="dm-cmd-state dm-cmd-empty d-none" id="dmCmdEmpty">
            <div class="dm-cmd-state-title">No results found</div>
            <div class="dm-cmd-state-sub">Try searching by project name, technology, or category.</div>
        </div>
        <div class="dm-cmd-state dm-cmd-error d-none" id="dmCmdError">
            <div class="dm-cmd-state-title">Unable to load search results</div>
            <div class="dm-cmd-state-sub">Please try again in a moment.</div>
        </div>
        <div id="dmCmdGroups"></div>
    </div>

    <div class="dm-cmd-footer">
        <div class="dm-cmd-hints">
            <span><kbd>&uarr;</kbd><kbd>&darr;</kbd> Navigate</span>
            <span><kbd>&crarr;</kbd> Open</span>
            <span><kbd>ESC</kbd> Close</span>
        </div>
        <span class="dm-cmd-brand">DevMarket <strong>Lite</strong></span>
    </div>
</div>
