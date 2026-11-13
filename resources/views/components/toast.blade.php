{{-- Common Global Toast Notification Component --}}
<div class="dm-toast-container" id="dmToastContainer" aria-live="polite" aria-atomic="true">
    {{-- Blade Session Messages Auto-Trigger --}}
    @if(session('success'))
    <div class="dm-toast dm-toast-success" role="alert" data-auto-dismiss="4000">
        <div class="dm-toast-icon">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                <polyline points="20 6 9 17 4 12"></polyline>
            </svg>
        </div>
        <div class="dm-toast-content">
            <span class="dm-toast-title">Success</span>
            <span class="dm-toast-message">{{ session('success') }}</span>
        </div>
        <button type="button" class="dm-toast-close" aria-label="Close notification">&times;</button>
        <span class="dm-toast-progress"></span>
    </div>
    @endif

    @if(session('info'))
    <div class="dm-toast dm-toast-info" role="alert" data-auto-dismiss="4000">
        <div class="dm-toast-icon">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="12" cy="12" r="10"></circle>
                <line x1="12" y1="16" x2="12" y2="12"></line>
                <line x1="12" y1="8" x2="12.01" y2="8"></line>
            </svg>
        </div>
        <div class="dm-toast-content">
            <span class="dm-toast-title">Information</span>
            <span class="dm-toast-message">{{ session('info') }}</span>
        </div>
        <button type="button" class="dm-toast-close" aria-label="Close notification">&times;</button>
        <span class="dm-toast-progress"></span>
    </div>
    @endif

    @if(session('failed') || session('error'))
    <div class="dm-toast dm-toast-error" role="alert" data-auto-dismiss="5000">
        <div class="dm-toast-icon">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="12" cy="12" r="10"></circle>
                <line x1="15" y1="9" x2="9" y2="15"></line>
                <line x1="9" y1="9" x2="15" y2="15"></line>
            </svg>
        </div>
        <div class="dm-toast-content">
            <span class="dm-toast-title">Error</span>
            <span class="dm-toast-message">{{ session('failed') ?? session('error') }}</span>
        </div>
        <button type="button" class="dm-toast-close" aria-label="Close notification">&times;</button>
        <span class="dm-toast-progress"></span>
    </div>
    @endif

    @if($errors->any())
    <div class="dm-toast dm-toast-error" role="alert" data-auto-dismiss="5000">
        <div class="dm-toast-icon">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="12" cy="12" r="10"></circle>
                <line x1="12" y1="8" x2="12" y2="12"></line>
                <line x1="12" y1="16" x2="12.01" y2="16"></line>
            </svg>
        </div>
        <div class="dm-toast-content">
            <span class="dm-toast-title">Validation Error</span>
            <span class="dm-toast-message">{{ $errors->first() }}</span>
        </div>
        <button type="button" class="dm-toast-close" aria-label="Close notification">&times;</button>
        <span class="dm-toast-progress"></span>
    </div>
    @endif
</div>
