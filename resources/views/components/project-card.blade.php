@props(['project', 'variant' => 'default'])

@php
    $thumbUrl = $project->thumbnail_url;
    $curr = strtoupper($project->currency ?? 'INR');
    $symbol = match($curr) {
        'INR' => '₹',
        'USD' => '$',
        'EUR' => '€',
        'GBP' => '£',
        'AED' => 'AED ',
        'AUD' => 'A$',
        'CAD' => 'CA$',
        'SGD' => 'S$',
        'JPY' => '¥',
        default => $curr . ' '
    };

    $priceVal = (float) ($project->price ?? 0);
    $formattedPrice = fmod($priceVal, 1.0) !== 0.0
        ? number_format($priceVal, 2)
        : number_format($priceVal, 0);

    $projectDetailsUrl = route('project.show', $project->slug ?? $project->id);

    $category = $project->category;
    $categoryName = $category?->name ?? 'Software';
    $categorySlug = $category?->slug;
    $categoryUrl = $categorySlug ? route('categories.show', $categorySlug) : route('categories');
    $parentCategoryName = $category?->parent?->name;

    $hasDemo = !empty($project->demo_url);
    $hasSourceZip = !empty($project->source_zip);
    $technologies = $project->relationLoaded('technologies')
        ? $project->technologies
        : $project->technologies()->get();

    $cardClass = 'dm-pcard' . ($variant === 'compact' ? ' dm-pcard--compact' : '');
@endphp

<article class="{{ $cardClass }}" data-project-id="{{ $project->id }}">
    <!-- Top Dynamic Island / Notch Header -->
    <div class="dm-pcard-notch-wrap">
        <div class="dm-pcard-notch">
            <span class="dm-pcard-notch-icon" aria-hidden="true">
                <svg width="12" height="12" viewBox="0 0 24 24" fill="currentColor">
                    <polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"></polygon>
                </svg>
            </span>
            <a href="{{ $categoryUrl }}" class="dm-pcard-notch-title" title="Explore {{ $categoryName }}">
                {{ $categoryName }}
            </a>
            <span class="dm-pcard-notch-badge">
                ✓ Approved
            </span>
        </div>
    </div>

    <!-- 16:9 Landscape Thumbnail with Top-Right Live Preview Overlay -->
    <div class="dm-pcard-thumb-wrap">
        <a href="{{ $projectDetailsUrl }}" class="dm-pcard-thumb-anchor" aria-label="View {{ $project->title }}">
            @if(!empty($thumbUrl))
                <img src="{{ $thumbUrl }}" alt="{{ $project->title }} Preview" class="dm-pcard-thumb-img" loading="lazy">
            @else
                <div class="dm-pcard-fallback">
                    <div class="dm-pcard-fallback-mesh" aria-hidden="true"></div>
                    <div class="dm-pcard-fallback-content">
                        <div class="dm-pcard-fallback-symbol">&lt;/&gt;</div>
                        <span class="dm-pcard-fallback-cat">{{ $categoryName }}</span>
                    </div>
                </div>
            @endif
        </a>

        @if($hasDemo)
            <a href="{{ $project->demo_url }}" target="_blank" rel="noopener noreferrer" class="dm-pcard-live-overlay" title="Open Live Preview">
                <span class="dm-pcard-live-dot" aria-hidden="true"></span>
                <span>Live Preview</span>
            </a>
        @endif
    </div>

    <!-- Card Body -->
    <div class="dm-pcard-body">
        <!-- Confirmed Technology Stack Badges (Max 3 + overflow) -->
        @if($technologies->count() > 0)
            <div class="dm-pcard-tech-row" aria-label="Confirmed technologies">
                @foreach($technologies->take(3) as $tech)
                    @php
                        $techSlugClass = strtolower(preg_replace('/[^a-zA-Z0-9]/', '', $tech->name));
                    @endphp
                    <a href="{{ route('projects.index', ['technology' => $tech->slug]) }}" class="dm-pcard-tech-badge dm-tech-{{ $techSlugClass }}">
                        @if(!empty($tech->icon))
                            <i class="{{ $tech->icon }}" aria-hidden="true"></i>
                        @else
                            <span class="dm-pcard-tech-dot" aria-hidden="true"></span>
                        @endif
                        <span>{{ $tech->name }}</span>
                    </a>
                @endforeach
                @if($technologies->count() > 3)
                    <span class="dm-pcard-tech-more">+{{ $technologies->count() - 3 }}</span>
                @endif
            </div>
        @endif

        <!-- Prominent Selling Price (Multi-Currency Compatible) -->
        <div class="dm-pcard-price-row"
             data-price-container="true"
             data-base-price="{{ $priceVal }}"
             data-base-old-price="0"
             data-base-currency="{{ $curr }}">
            <span class="dm-pcard-price" data-project-price="main">{{ $symbol }}{{ $formattedPrice }}</span>
        </div>

        <!-- Project Title & Clamped Description -->
        <div class="dm-pcard-info">
            <h3 class="dm-pcard-title">
                <a href="{{ $projectDetailsUrl }}">{{ $project->title }}</a>
            </h3>
            <p class="dm-pcard-desc">
                {{ $project->description ?? 'Production-ready software codebase with clean architecture and documentation.' }}
            </p>
        </div>

        <!-- Real Developer & Category Attribution Row -->
        <div class="dm-pcard-meta-row">
            @if($project->developer)
                <a href="{{ route('developers.show', $project->developer->id) }}" class="dm-pcard-dev" title="View developer profile">
                    <i class="bi bi-patch-check-fill text-primary" aria-hidden="true"></i>
                    <span>{{ $project->developer->name }}</span>
                </a>
            @else
                <span class="dm-pcard-dev">
                    <i class="bi bi-code-square text-primary" aria-hidden="true"></i>
                    <span>Verified Listing</span>
                </span>
            @endif

            @if($parentCategoryName)
                <span class="dm-pcard-subcat">{{ $parentCategoryName }}</span>
            @endif
        </div>

        <!-- Real Verified Attributes Checklist -->
        <ul class="dm-pcard-checklist" aria-label="Verified project attributes">
            @if($hasSourceZip)
                <li class="dm-pcard-check-item">
                    <svg class="dm-pcard-check-icon" width="17" height="17" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                        <circle cx="12" cy="12" r="9.5" stroke="#cbd5e1" stroke-width="1.6"/>
                        <path d="M8.5 12.5l2.5 2.5 5-5" stroke="#10b981" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                    <span>Verified source code archive</span>
                </li>
            @endif
            @if($hasDemo)
                <li class="dm-pcard-check-item">
                    <svg class="dm-pcard-check-icon" width="17" height="17" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                        <circle cx="12" cy="12" r="9.5" stroke="#cbd5e1" stroke-width="1.6"/>
                        <path d="M8.5 12.5l2.5 2.5 5-5" stroke="#10b981" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                    <span>Interactive live preview available</span>
                </li>
            @endif
            @if($technologies->count() > 0)
                <li class="dm-pcard-check-item">
                    <svg class="dm-pcard-check-icon" width="17" height="17" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                        <circle cx="12" cy="12" r="9.5" stroke="#cbd5e1" stroke-width="1.6"/>
                        <path d="M8.5 12.5l2.5 2.5 5-5" stroke="#10b981" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                    <span>{{ $technologies->count() }} confirmed {{ Str::plural('technology', $technologies->count()) }}</span>
                </li>
            @endif
        </ul>

        <!-- Bottom Full-Width Dark Pill CTA -->
        <div class="dm-pcard-cta-wrap">
            <a href="{{ $projectDetailsUrl }}" class="dm-pcard-cta-btn" title="View details for {{ $project->title }}">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="currentColor" stroke="none" aria-hidden="true">
                    <polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"></polygon>
                </svg>
                <span>View Project</span>
                <span class="dm-pcard-cta-arrow" aria-hidden="true">→</span>
            </a>
        </div>
    </div>
</article>
