@php
    $allCountries = \App\Services\CurrencyService::getCountries();
    $allCurrencies = \App\Services\CurrencyService::getCurrencies();
@endphp

<!-- First-Visit Onboarding Modal Component -->
<div class="dm-currency-modal-backdrop" id="dmCurrencyModalBackdrop" aria-hidden="true" style="display: none;">
    <div class="dm-currency-modal-dialog" role="dialog" aria-modal="true" aria-labelledby="dmCurrencyModalTitle">
        
        <!-- Ambient Decorative Glow -->
        <div class="dm-cmodal-glow dm-cmodal-glow-1" aria-hidden="true"></div>
        <div class="dm-cmodal-glow dm-cmodal-glow-2" aria-hidden="true"></div>

        <!-- Close / Dismiss Cross (Subtle) -->
        <button type="button" class="dm-cmodal-close-btn" id="dmModalSkipCross" aria-label="Skip for now">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                <line x1="18" y1="6" x2="6" y2="18"></line>
                <line x1="6" y1="6" x2="18" y2="18"></line>
            </svg>
        </button>

        <div class="dm-cmodal-content">
            <!-- Icon & Header -->
            <div class="dm-cmodal-header text-center">
                <div class="dm-cmodal-globe-badge">
                    <span class="dm-cmodal-globe-icon">🌍</span>
                </div>
                <h3 class="dm-cmodal-title" id="dmCurrencyModalTitle">
                    Region &amp; <span class="dm-cmodal-brand">Currency</span>
                </h3>
                <p class="dm-cmodal-subtitle">
                    Select your preferred region and currency to display project prices in your local currency.
                </p>
            </div>

            <!-- Form / Selectors -->
            <form id="dmCurrencyOnboardingForm" onsubmit="event.preventDefault(); window.DevMarketCurrency && window.DevMarketCurrency.continueOnboarding();">
                <!-- Country Selection -->
                <div class="dm-cmodal-field">
                    <label for="dmModalCountrySelect" class="dm-cmodal-label">Country</label>
                    <div class="dm-cmodal-select-wrapper">
                        <select id="dmModalCountrySelect" class="dm-cmodal-select" aria-label="Select Country" onchange="window.DevMarketCurrency && window.DevMarketCurrency.onCountryChange(this.value, 'dmModalCurrencySelect')">
                            @foreach($allCountries as $cCode => $country)
                                <option value="{{ $cCode }}" {{ $cCode === 'IN' ? 'selected' : '' }}>
                                    {{ $country['flag'] }} {{ $country['name'] }}
                                </option>
                            @endforeach
                        </select>
                        <span class="dm-cmodal-select-arrow" aria-hidden="true">▼</span>
                    </div>
                </div>

                <!-- Preferred Currency Selection -->
                <div class="dm-cmodal-field">
                    <label for="dmModalCurrencySelect" class="dm-cmodal-label">Preferred Currency</label>
                    <div class="dm-cmodal-select-wrapper">
                        <select id="dmModalCurrencySelect" class="dm-cmodal-select" aria-label="Select Preferred Currency">
                            @foreach($allCurrencies as $curCode => $curr)
                                <option value="{{ $curCode }}" {{ $curCode === 'INR' ? 'selected' : '' }}>
                                    {{ $curr['symbol'] }} {{ $curr['code'] }} — {{ $curr['name'] }}
                                </option>
                            @endforeach
                        </select>
                        <span class="dm-cmodal-select-arrow" aria-hidden="true">▼</span>
                    </div>
                </div>

                <!-- Primary Action: Continue / Save -->
                <div class="dm-cmodal-actions">
                    <button type="submit" class="dm-cmodal-submit-btn" id="dmModalContinueBtn">
                        <span>Save &amp; Apply</span>
                        <span class="dm-cmodal-btn-arrow" aria-hidden="true">→</span>
                    </button>
                    
                    <!-- Secondary Action: Cancel -->
                    <button type="button" class="dm-cmodal-skip-btn" id="dmModalSkipBtn">
                        Cancel
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    window.DevMarketCurrencyRoutes = {
        meta: "{{ route('currency.meta') }}",
        preference: "{{ route('currency.preference') }}"
    };
</script>
