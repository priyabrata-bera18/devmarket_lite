/**
 * DevMarket Lite - Region & Multi-Currency Engine
 * Handles first-visit onboarding modal, navbar & mobile currency selector,
 * display price conversions with locale-aware formatting, and persistence.
 */

(function () {
    'use strict';

    const STORAGE_KEY_COUNTRY = 'devmarket_preferred_country';
    const STORAGE_KEY_CURRENCY = 'devmarket_preferred_currency';
    const STORAGE_KEY_ONBOARDED = 'devmarket_currency_onboarded';

    // Extensible Static Fallback Metadata
    const DEFAULT_METADATA = {
        countries: {
            IN: { code: 'IN', name: 'India', flag: '🇮🇳', default_currency: 'INR' },
            US: { code: 'US', name: 'United States', flag: '🇺🇸', default_currency: 'USD' },
            GB: { code: 'GB', name: 'United Kingdom', flag: '🇬🇧', default_currency: 'GBP' },
            CA: { code: 'CA', name: 'Canada', flag: '🇨🇦', default_currency: 'CAD' },
            AU: { code: 'AU', name: 'Australia', flag: '🇦🇺', default_currency: 'AUD' },
            DE: { code: 'DE', name: 'Germany', flag: '🇩🇪', default_currency: 'EUR' },
            FR: { code: 'FR', name: 'France', flag: '🇫🇷', default_currency: 'EUR' },
            JP: { code: 'JP', name: 'Japan', flag: '🇯🇵', default_currency: 'JPY' },
            SG: { code: 'SG', name: 'Singapore', flag: '🇸🇬', default_currency: 'SGD' },
            AE: { code: 'AE', name: 'United Arab Emirates', flag: '🇦🇪', default_currency: 'AED' }
        },
        currencies: {
            INR: { code: 'INR', name: 'Indian Rupee', symbol: '₹', decimals: 0, format: 'in' },
            USD: { code: 'USD', name: 'US Dollar', symbol: '$', decimals: 2, format: 'standard' },
            GBP: { code: 'GBP', name: 'British Pound', symbol: '£', decimals: 2, format: 'standard' },
            EUR: { code: 'EUR', name: 'Euro', symbol: '€', decimals: 2, format: 'standard' },
            AUD: { code: 'AUD', name: 'Australian Dollar', symbol: 'A$', decimals: 2, format: 'standard' },
            CAD: { code: 'CAD', name: 'Canadian Dollar', symbol: 'CA$', decimals: 2, format: 'standard' },
            AED: { code: 'AED', name: 'UAE Dirham', symbol: 'د.إ', decimals: 2, format: 'standard' },
            SGD: { code: 'SGD', name: 'Singapore Dollar', symbol: 'S$', decimals: 2, format: 'standard' },
            JPY: { code: 'JPY', name: 'Japanese Yen', symbol: '¥', decimals: 0, format: 'standard' }
        },
        rates: {
            INR: 1.0,
            USD: 0.012,
            GBP: 0.0095,
            EUR: 0.011,
            AUD: 0.018,
            CAD: 0.016,
            AED: 0.044,
            SGD: 0.016,
            JPY: 1.82
        },
        default_country: 'IN',
        default_currency: 'INR'
    };

    let meta = DEFAULT_METADATA;

    // Helper: Indian numbering format (e.g. 1,24,999)
    function formatIndianNumber(num) {
        const rounded = Math.round(num);
        const isNegative = rounded < 0;
        let str = Math.abs(rounded).toString();

        if (str.length <= 3) {
            return (isNegative ? '-' : '') + str;
        }

        const last3 = str.slice(-3);
        let rem = str.slice(0, -3);

        const chunks = [];
        while (rem.length > 2) {
            chunks.push(rem.slice(-2));
            rem = rem.slice(0, -2);
        }
        if (rem.length > 0) {
            chunks.push(rem);
        }

        return (isNegative ? '-' : '') + chunks.reverse().join(',') + ',' + last3;
    }

    // Currency Formatter
    function formatDisplayPrice(amount, currencyCode) {
        const curr = meta.currencies[currencyCode] || meta.currencies['INR'];
        const symbol = curr.symbol;
        const decimals = curr.decimals !== undefined ? curr.decimals : 2;

        if (curr.code === 'INR') {
            return symbol + formatIndianNumber(amount);
        }

        const formatted = Number(amount).toLocaleString('en-US', {
            minimumFractionDigits: decimals,
            maximumFractionDigits: decimals
        });

        if (curr.code === 'AED') {
            return formatted + ' ' + symbol;
        }

        return symbol + formatted;
    }

    // Convert price from one currency to another using the exchange rates
    function convertPrice(amount, fromCode, toCode) {
        fromCode = (fromCode || 'INR').toUpperCase();
        toCode = (toCode || 'INR').toUpperCase();

        if (fromCode === toCode) return Number(amount);

        const fromRate = meta.rates[fromCode] || 1.0;
        const toRate = meta.rates[toCode] || 1.0;

        // amount in INR = amount / fromRate
        const amountInINR = fromRate > 0 ? (amount / fromRate) : amount;
        return amountInINR * toRate;
    }

    const DevMarketCurrency = {
        meta: meta,

        init: function () {
            // Fetch latest metadata from server asynchronously if available
            const metaUrl = (window.DevMarketCurrencyRoutes && window.DevMarketCurrencyRoutes.meta) || '/currency/meta';
            fetch(metaUrl, { headers: { 'Accept': 'application/json' } })
                .then(res => res.ok ? res.json() : null)
                .then(data => {
                    if (data && data.currencies && data.rates) {
                        meta = data;
                        this.meta = data;
                    }
                    this.bootstrap();
                })
                .catch(() => {
                    this.bootstrap();
                });
        },

        bootstrap: function () {
            const hasSavedCountry = localStorage.getItem(STORAGE_KEY_COUNTRY);
            const hasSavedCurrency = localStorage.getItem(STORAGE_KEY_CURRENCY);
            const hasOnboarded = localStorage.getItem(STORAGE_KEY_ONBOARDED);

            const activeCountry = hasSavedCountry || meta.default_country || 'IN';
            const activeCurrency = hasSavedCurrency || meta.default_currency || 'INR';

            // Sync selectors in navbar & mobile
            this.syncSelectors(activeCountry, activeCurrency);

            // Apply prices to DOM
            this.updateAllPrices(activeCurrency);

            // Bind UI events
            this.bindEvents();

            // Check if first visit modal should be shown
            if (!hasOnboarded && !hasSavedCurrency) {
                // Delay slightly for smooth page load intro
                setTimeout(() => {
                    this.showModal();
                }, 400);
            }
        },

        // Triggered when user selects a country in any dropdown (auto-suggest default currency)
        onCountryChange: function (countryCode, targetCurrencySelectId) {
            const country = meta.countries[countryCode];
            if (country && country.default_currency) {
                const curSelect = document.getElementById(targetCurrencySelectId);
                if (curSelect) {
                    curSelect.value = country.default_currency;
                }
            }
        },

        // Sync visual flags, codes, and select dropdown elements
        syncSelectors: function (countryCode, currencyCode) {
            const country = meta.countries[countryCode] || meta.countries['IN'];
            const currency = meta.currencies[currencyCode] || meta.currencies['INR'];

            // Navbar Desktop Trigger Indicators
            const navFlag = document.getElementById('dmNavCurrentFlag');
            const navSymbol = document.getElementById('dmNavCurrentSymbol');
            const navCode = document.getElementById('dmNavCurrentCode');
            if (navFlag) navFlag.textContent = country.flag;
            if (navSymbol) navSymbol.textContent = currency.symbol;
            if (navCode) navCode.textContent = currency.code;

            // Navbar Desktop Form Selects
            const navCountrySelect = document.getElementById('dmNavCountrySelect');
            const navCurrencySelect = document.getElementById('dmNavCurrencySelect');
            if (navCountrySelect) navCountrySelect.value = country.code;
            if (navCurrencySelect) navCurrencySelect.value = currency.code;

            // Mobile Menu Indicators
            const mobFlag = document.getElementById('dmMobCurrentFlag');
            const mobCountry = document.getElementById('dmMobCurrentCountryName');
            const mobSymbol = document.getElementById('dmMobCurrentSymbol');
            const mobCode = document.getElementById('dmMobCurrentCode');
            if (mobFlag) mobFlag.textContent = country.flag;
            if (mobCountry) mobCountry.textContent = country.name;
            if (mobSymbol) mobSymbol.textContent = currency.symbol;
            if (mobCode) mobCode.textContent = currency.code;

            // Mobile Selects
            const mobCountrySelect = document.getElementById('dmMobCountrySelect');
            const mobCurrencySelect = document.getElementById('dmMobCurrencySelect');
            if (mobCountrySelect) mobCountrySelect.value = country.code;
            if (mobCurrencySelect) mobCurrencySelect.value = currency.code;

            // Modal Selects
            const modalCountrySelect = document.getElementById('dmModalCountrySelect');
            const modalCurrencySelect = document.getElementById('dmModalCurrencySelect');
            if (modalCountrySelect) modalCountrySelect.value = country.code;
            if (modalCurrencySelect) modalCurrencySelect.value = currency.code;

            // Profile Dropdown Currency Indicator
            const profileFlag = document.getElementById('dmProfileCurFlag');
            const profileCode = document.getElementById('dmProfileCurCode');
            if (profileFlag) profileFlag.textContent = country.flag;
            if (profileCode) profileCode.textContent = currency.code + ' ' + currency.symbol;

            // 2-Dot More Dropdown Currency Badge
            const moreMenuBadge = document.getElementById('dmMoreMenuCurBadge');
            if (moreMenuBadge) moreMenuBadge.textContent = country.flag + ' ' + currency.code;
        },

        // Update all price tags across the page
        updateAllPrices: function (targetCurrencyCode) {
            const priceContainers = document.querySelectorAll('[data-price-container="true"]');

            priceContainers.forEach(container => {
                const basePrice = parseFloat(container.getAttribute('data-base-price') || 0);
                const baseOldPrice = parseFloat(container.getAttribute('data-base-old-price') || 0);
                const baseCurrency = container.getAttribute('data-base-currency') || 'INR';

                const convertedPrice = convertPrice(basePrice, baseCurrency, targetCurrencyCode);
                const mainSpan = container.querySelector('[data-project-price="main"]');
                if (mainSpan) {
                    mainSpan.textContent = formatDisplayPrice(convertedPrice, targetCurrencyCode);
                }

                if (baseOldPrice > 0) {
                    const convertedOldPrice = convertPrice(baseOldPrice, baseCurrency, targetCurrencyCode);
                    const oldSpan = container.querySelector('[data-project-price="old"]');
                    if (oldSpan) {
                        oldSpan.textContent = formatDisplayPrice(convertedOldPrice, targetCurrencyCode);
                    }

                    // Keep discount percentage mathematically identical
                    const discountBadge = container.querySelector('[data-project-price="discount"]');
                    if (discountBadge && baseOldPrice > basePrice) {
                        const pct = Math.round(((baseOldPrice - basePrice) / baseOldPrice) * 100);
                        discountBadge.textContent = pct + '% OFF';
                    }
                }
            });

            // Also update any standalone mockup prices
            const standalonePrices = document.querySelectorAll('.dm-mockup-item-price[data-base-price]');
            standalonePrices.forEach(el => {
                const basePrice = parseFloat(el.getAttribute('data-base-price') || 0);
                const baseCurrency = el.getAttribute('data-base-currency') || 'INR';
                const converted = convertPrice(basePrice, baseCurrency, targetCurrencyCode);
                el.textContent = formatDisplayPrice(converted, targetCurrencyCode);
            });
        },

        // Persist preference to LocalStorage and Server Session / DB
        savePreference: function (countryCode, currencyCode, isExplicit = true) {
            countryCode = (countryCode || 'IN').toUpperCase();
            currencyCode = (currencyCode || 'INR').toUpperCase();

            localStorage.setItem(STORAGE_KEY_COUNTRY, countryCode);
            localStorage.setItem(STORAGE_KEY_CURRENCY, currencyCode);
            if (isExplicit) {
                localStorage.setItem(STORAGE_KEY_ONBOARDED, '1');
            }

            // Sync visual controls
            this.syncSelectors(countryCode, currencyCode);

            // Convert and update prices in DOM
            this.updateAllPrices(currencyCode);

            // Post to Laravel backend to update session & user profile if authenticated
            const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
            const prefUrl = (window.DevMarketCurrencyRoutes && window.DevMarketCurrencyRoutes.preference) || '/currency/preference';
            fetch(prefUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    ...(token ? { 'X-CSRF-TOKEN': token } : {})
                },
                body: JSON.stringify({
                    country_code: countryCode,
                    currency_code: currencyCode
                })
            }).catch(() => {
                // Graceful fallback to client persistence
            });
        },

        // First-Visit Modal: Continue Action
        continueOnboarding: function () {
            const countrySelect = document.getElementById('dmModalCountrySelect');
            const currencySelect = document.getElementById('dmModalCurrencySelect');

            const chosenCountry = countrySelect ? countrySelect.value : 'IN';
            const chosenCurrency = currencySelect ? currencySelect.value : 'INR';

            this.savePreference(chosenCountry, chosenCurrency, true);
            this.hideModal();
        },

        // First-Visit Modal: Skip for now Action
        skipOnboarding: function () {
            // Keep default INR as specified in requirements
            localStorage.setItem(STORAGE_KEY_ONBOARDED, '1');
            this.hideModal();
        },

        // Desktop Navbar Popover: Save Preference
        saveNavbarPreference: function () {
            const countrySelect = document.getElementById('dmNavCountrySelect');
            const currencySelect = document.getElementById('dmNavCurrencySelect');

            const chosenCountry = countrySelect ? countrySelect.value : 'IN';
            const chosenCurrency = currencySelect ? currencySelect.value : 'INR';

            this.savePreference(chosenCountry, chosenCurrency, true);

            // Close bootstrap dropdown
            const trigger = document.getElementById('dmNavCurrencyTrigger');
            if (trigger && window.bootstrap && window.bootstrap.Dropdown) {
                const instance = window.bootstrap.Dropdown.getInstance(trigger);
                if (instance) instance.hide();
            }
        },

        // Mobile Menu Select Change: Immediate save
        onMobileSelectChange: function () {
            const countrySelect = document.getElementById('dmMobCountrySelect');
            const currencySelect = document.getElementById('dmMobCurrencySelect');

            const chosenCountry = countrySelect ? countrySelect.value : 'IN';
            const chosenCurrency = currencySelect ? currencySelect.value : 'INR';

            this.savePreference(chosenCountry, chosenCurrency, true);
        },

        showModal: function () {
            const backdrop = document.getElementById('dmCurrencyModalBackdrop');
            if (!backdrop) return;

            // Close any open Bootstrap dropdowns (like 3-dot dropdown or user profile dropdown)
            try {
                document.querySelectorAll('.dropdown-menu.show').forEach(m => m.classList.remove('show'));
                const moreDrop = document.getElementById('dmNavbarMoreDropdown');
                if (moreDrop && window.bootstrap && window.bootstrap.Dropdown) {
                    const inst = window.bootstrap.Dropdown.getInstance(moreDrop);
                    if (inst) inst.hide();
                }
            } catch(e) {}

            backdrop.style.setProperty('display', 'flex', 'important');
            backdrop.setAttribute('aria-hidden', 'false');
            document.body.classList.add('dm-modal-open');

            // Force reflow for reliable transition
            void backdrop.offsetWidth;

            backdrop.classList.add('is-active');
        },

        hideModal: function () {
            const backdrop = document.getElementById('dmCurrencyModalBackdrop');
            if (!backdrop) return;

            backdrop.classList.remove('is-active');
            backdrop.setAttribute('aria-hidden', 'true');
            document.body.classList.remove('dm-modal-open');

            setTimeout(() => {
                backdrop.style.display = 'none';
            }, 300);
        },

        bindEvents: function () {
            const skipBtn = document.getElementById('dmModalSkipBtn');
            const skipCross = document.getElementById('dmModalSkipCross');
            const backdrop = document.getElementById('dmCurrencyModalBackdrop');

            if (skipBtn) skipBtn.addEventListener('click', () => this.hideModal());
            if (skipCross) skipCross.addEventListener('click', () => this.hideModal());

            // Click outside dialog to dismiss modal safely
            if (backdrop) {
                backdrop.addEventListener('click', (e) => {
                    if (e.target === backdrop) {
                        this.hideModal();
                    }
                });
            }

            // Escape key dismisses modal
            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape' && backdrop && backdrop.classList.contains('is-active')) {
                    this.hideModal();
                }
            });

            // Dedicated event listener for 3-dot currency button
            const moreCurBtn = document.getElementById('dmNavbarMoreCurrencyBtn');
            if (moreCurBtn) {
                moreCurBtn.addEventListener('click', (e) => {
                    e.preventDefault();
                    e.stopPropagation();
                    this.showModal();
                });
            }
        }
    };

    // Export globally
    window.DevMarketCurrency = DevMarketCurrency;

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', () => DevMarketCurrency.init());
    } else {
        DevMarketCurrency.init();
    }
})();
