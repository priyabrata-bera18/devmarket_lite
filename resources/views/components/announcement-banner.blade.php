@php
    $dmActiveAnnouncements = collect();
    try {
        if (\Illuminate\Support\Facades\Schema::hasTable('announcements')) {
            $dmActiveAnnouncements = \Illuminate\Support\Facades\Cache::remember(
                \App\Models\Announcement::CACHE_KEY,
                60,
                fn () => \App\Models\Announcement::activeBanner()->limit(5)->get()
            );
        }
    } catch (\Throwable $e) {
        $dmActiveAnnouncements = collect();
    }
@endphp

@if($dmActiveAnnouncements->isNotEmpty())
    <link rel="stylesheet" href="{{ asset('assets/css/announcement-banner.css') }}?v=2">
    <div id="dmAnnouncementBanner" class="d-none" role="region" aria-label="Site announcements">
        @foreach($dmActiveAnnouncements as $ann)
            <div class="dm-ann-slide dm-ann-bar type-{{ $ann->type }} priority-{{ $ann->priority }} {{ $loop->first ? '' : 'd-none' }}"
                 data-id="{{ $ann->id }}"
                 data-dismissible="{{ $ann->is_dismissible ? '1' : '0' }}">
                <div class="dm-ann-inner">
                    @if($dmActiveAnnouncements->count() > 1)
                        <button type="button" class="dm-ann-btn dm-ann-prev" aria-label="Previous announcement">&lsaquo;</button>
                    @endif
                    <span>
                        <strong>{{ $ann->title }}:</strong> {{ $ann->message }}
                    </span>
                    @if($ann->action_url)
                        <a href="{{ $ann->action_url }}" class="dm-ann-link">View Details &rarr;</a>
                    @endif
                    @if($dmActiveAnnouncements->count() > 1)
                        <button type="button" class="dm-ann-btn dm-ann-next" aria-label="Next announcement">&rsaquo;</button>
                    @endif
                    @if($ann->is_dismissible)
                        <button type="button" class="dm-ann-btn dm-ann-close" aria-label="Dismiss announcement">&times;</button>
                    @endif
                </div>
            </div>
        @endforeach
    </div>
    <script src="{{ asset('assets/js/announcement-banner.js') }}?v=1" defer></script>
@endif
