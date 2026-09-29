@php
    $currentCountryCode = session('preferred_country') ?? (auth()->guard('test')->user()->country_code ?? 'IN');
    $currentCurrencyCode = session('preferred_currency') ?? (auth()->guard('test')->user()->currency_code ?? 'INR');

    $allCountries = \App\Services\CurrencyService::getCountries();
    $allCurrencies = \App\Services\CurrencyService::getCurrencies();

    $activeCountry = $allCountries[$currentCountryCode] ?? $allCountries['IN'];
    $activeCurrency = $allCurrencies[$currentCurrencyCode] ?? $allCurrencies['INR'];
@endphp

<!-- Desktop Navbar Currency & Region Dropdown Control -->
<div class="dropdown dm-currency-nav-dropdown d-none d-lg-inline-block" id="dmNavbarCurrencyContainer">
    <button type="button" 
            class="dm-nav-currency-btn dropdown-toggle" 
            id="dmNavCurrencyTrigger" 
            data-bs-toggle="dropdown" 
            data-bs-auto-close="outside"
            aria-expanded="false" 
            aria-label="Select Region and Currency"
            title="Region & Preferred Currency">
        <span class="dm-currency-flag" id="dmNavCurrentFlag">{{ $activeCountry['flag'] }}</span>
        <span class="dm-currency-symbol" id="dmNavCurrentSymbol">{{ $activeCurrency['symbol'] }}</span>
        <span class="dm-currency-code" id="dmNavCurrentCode">{{ $activeCurrency['code'] }}</span>
        <svg class="dm-currency-chevron" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <polyline points="6 9 12 15 18 9"></polyline>
        </svg>
    </button>

    <div class="dropdown-menu dropdown-menu-end dm-currency-popover-menu shadow-lg" aria-labelledby="dmNavCurrencyTrigger">
        <div class="dm-popover-header">
            <div class="dm-popover-title-row">
                <span class="dm-popover-icon">🌍</span>
                <span class="dm-popover-title">Region &amp; Currency</span>
            </div>
            <p class="dm-popover-subtitle">Choose your display preference</p>
        </div>

        <form class="dm-popover-body" id="dmNavbarCurrencyForm" onsubmit="event.preventDefault(); window.DevMarketCurrency && window.DevMarketCurrency.saveNavbarPreference();">
            <!-- Country Field -->
            <div class="dm-popover-field">
                <label for="dmNavCountrySelect" class="dm-popover-label">Country</label>
                <div class="dm-select-wrapper">
                    <select id="dmNavCountrySelect" class="dm-custom-select" aria-label="Select Country" onchange="window.DevMarketCurrency && window.DevMarketCurrency.onCountryChange(this.value, 'dmNavCurrencySelect')">
                        @foreach($allCountries as $cCode => $country)
                            <option value="{{ $cCode }}" {{ $cCode === $currentCountryCode ? 'selected' : '' }}>
                                {{ $country['flag'] }} {{ $country['name'] }}
                            </option>
                        @endforeach
                    </select>
                    <span class="dm-select-arrow" aria-hidden="true">▼</span>
                </div>
            </div>

            <!-- Currency Field -->
            <div class="dm-popover-field">
                <label for="dmNavCurrencySelect" class="dm-popover-label">Currency</label>
                <div class="dm-select-wrapper">
                    <select id="dmNavCurrencySelect" class="dm-custom-select" aria-label="Select Preferred Currency">
                        @foreach($allCurrencies as $curCode => $curr)
                            <option value="{{ $curCode }}" {{ $curCode === $currentCurrencyCode ? 'selected' : '' }}>
                                {{ $curr['symbol'] }} {{ $curr['code'] }} — {{ $curr['name'] }}
                            </option>
                        @endforeach
                    </select>
                    <span class="dm-select-arrow" aria-hidden="true">▼</span>
                </div>
            </div>

            <!-- Save Action Button -->
            <button type="submit" class="dm-popover-save-btn" id="dmNavSavePrefBtn">
                <span>Save Preference</span>
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <polyline points="20 6 9 17 4 12"></polyline>
                </svg>
            </button>
        </form>
    </div>
</div>
