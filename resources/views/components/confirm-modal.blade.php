{{-- Reusable Common Confirmation & Alert Modal Component --}}
<div class="dm-modal-backdrop" id="dmCommonModal" role="dialog" aria-modal="true" aria-labelledby="dmModalTitle"
    aria-describedby="dmModalMessage" tabindex="-1">
    <div class="dm-modal-card dm-modal-type-danger" id="dmModalCard">
        {{-- Close Corner Button --}}
        <button type="button" class="dm-modal-close-btn" id="dmModalCloseBtn" aria-label="Close dialog">&times;</button>

        {{-- Dynamic Modal Icon --}}
        <div class="dm-modal-icon-wrap" id="dmModalIconWrap">
            {{-- Default danger / trash SVG --}}
            <svg id="dmModalIconSvg" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
            </svg>
        </div>

        {{-- Title --}}
        <h3 class="dm-modal-title" id="dmModalTitle">Confirm Action</h3>

        {{-- Message --}}
        <p class="dm-modal-message" id="dmModalMessage">Are you sure you want to perform this action? This cannot be
            undone.</p>

        {{-- Action Buttons --}}
        <div class="dm-modal-actions" id="dmModalActions">
            <button type="button" class="dm-modal-btn dm-modal-btn-cancel" id="dmModalCancelBtn">Cancel</button>
            <button type="button" class="dm-modal-btn dm-modal-btn-confirm" id="dmModalConfirmBtn">Confirm</button>
        </div>
    </div>
</div>