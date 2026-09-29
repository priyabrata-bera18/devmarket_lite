<?php

namespace App\Services;

class CurrencyService
{
    /**
     * Supported Countries Configuration
     * Extensible data structure: name, code (ISO 3166-1 alpha-2), flag, default currency code.
     */
    protected static array $countries = [
        'IN' => [
            'code' => 'IN',
            'name' => 'India',
            'flag' => '🇮🇳',
            'default_currency' => 'INR'
        ],
        'US' => [
            'code' => 'US',
            'name' => 'United States',
            'flag' => '🇺🇸',
            'default_currency' => 'USD'
        ],
        'GB' => [
            'code' => 'GB',
            'name' => 'United Kingdom',
            'flag' => '🇬🇧',
            'default_currency' => 'GBP'
        ],
        'CA' => [
            'code' => 'CA',
            'name' => 'Canada',
            'flag' => '🇨🇦',
            'default_currency' => 'CAD'
        ],
        'AU' => [
            'code' => 'AU',
            'name' => 'Australia',
            'flag' => '🇦🇺',
            'default_currency' => 'AUD'
        ],
        'DE' => [
            'code' => 'DE',
            'name' => 'Germany',
            'flag' => '🇩🇪',
            'default_currency' => 'EUR'
        ],
        'FR' => [
            'code' => 'FR',
            'name' => 'France',
            'flag' => '🇫🇷',
            'default_currency' => 'EUR'
        ],
        'JP' => [
            'code' => 'JP',
            'name' => 'Japan',
            'flag' => '🇯🇵',
            'default_currency' => 'JPY'
        ],
        'SG' => [
            'code' => 'SG',
            'name' => 'Singapore',
            'flag' => '🇸🇬',
            'default_currency' => 'SGD'
        ],
        'AE' => [
            'code' => 'AE',
            'name' => 'United Arab Emirates',
            'flag' => '🇦🇪',
            'default_currency' => 'AED'
        ],
    ];

    /**
     * Supported Currencies Configuration
     * Standard ISO-4217 Currency Codes, symbols, names, and decimal places.
     */
    protected static array $currencies = [
        'INR' => [
            'code' => 'INR',
            'name' => 'Indian Rupee',
            'symbol' => '₹',
            'decimals' => 0,
            'format' => 'in', // Uses Indian grouping (e.g., ₹1,24,999)
        ],
        'USD' => [
            'code' => 'USD',
            'name' => 'US Dollar',
            'symbol' => '$',
            'decimals' => 2,
            'format' => 'standard',
        ],
        'GBP' => [
            'code' => 'GBP',
            'name' => 'British Pound',
            'symbol' => '£',
            'decimals' => 2,
            'format' => 'standard',
        ],
        'EUR' => [
            'code' => 'EUR',
            'name' => 'Euro',
            'symbol' => '€',
            'decimals' => 2,
            'format' => 'standard',
        ],
        'AUD' => [
            'code' => 'AUD',
            'name' => 'Australian Dollar',
            'symbol' => 'A$',
            'decimals' => 2,
            'format' => 'standard',
        ],
        'CAD' => [
            'code' => 'CAD',
            'name' => 'Canadian Dollar',
            'symbol' => 'CA$',
            'decimals' => 2,
            'format' => 'standard',
        ],
        'AED' => [
            'code' => 'AED',
            'name' => 'UAE Dirham',
            'symbol' => 'د.إ',
            'decimals' => 2,
            'format' => 'standard',
        ],
        'SGD' => [
            'code' => 'SGD',
            'name' => 'Singapore Dollar',
            'symbol' => 'S$',
            'decimals' => 2,
            'format' => 'standard',
        ],
        'JPY' => [
            'code' => 'JPY',
            'name' => 'Japanese Yen',
            'symbol' => '¥',
            'decimals' => 0,
            'format' => 'standard',
        ],
    ];

    /**
     * Configurable Exchange Rates Relative to INR (1 INR in target currency)
     * Prepared for seamless swap with external real-time Exchange Rate API service.
     */
    protected static array $ratesFromINR = [
        'INR' => 1.0,
        'USD' => 0.012,       // 1 INR ~ 0.012 USD (e.g. ₹2,499 ~ $29.99)
        'GBP' => 0.0095,      // 1 INR ~ 0.0095 GBP (e.g. ₹2,499 ~ £23.74)
        'EUR' => 0.011,       // 1 INR ~ 0.011 EUR (e.g. ₹2,499 ~ €27.49)
        'AUD' => 0.018,       // 1 INR ~ 0.018 AUD (e.g. ₹2,499 ~ A$44.98)
        'CAD' => 0.016,       // 1 INR ~ 0.016 CAD (e.g. ₹2,499 ~ CA$39.98)
        'AED' => 0.044,       // 1 INR ~ 0.044 AED (e.g. ₹2,499 ~ 109.96 د.إ)
        'SGD' => 0.016,       // 1 INR ~ 0.016 SGD (e.g. ₹2,499 ~ S$39.98)
        'JPY' => 1.82,        // 1 INR ~ 1.82 JPY (e.g. ₹2,499 ~ ¥4,548)
    ];

    /**
     * Get all supported countries.
     */
    public static function getCountries(): array
    {
        return static::$countries;
    }

    /**
     * Get all supported currencies.
     */
    public static function getCurrencies(): array
    {
        return static::$currencies;
    }

    /**
     * Get all exchange rates (relative to INR).
     */
    public static function getRatesFromINR(): array
    {
        return static::$ratesFromINR;
    }

    /**
     * Get single country details by code.
     */
    public static function getCountry(string $code): ?array
    {
        $code = strtoupper($code);
        return static::$countries[$code] ?? static::$countries['IN'];
    }

    /**
     * Get single currency details by code.
     */
    public static function getCurrency(string $code): ?array
    {
        $code = strtoupper($code);
        return static::$currencies[$code] ?? static::$currencies['INR'];
    }

    /**
     * Convert an amount between currencies.
     * Future-proof: Can easily query a cached ExchangeRate provider or API.
     */
    public static function convertPrice(float|int $amount, string $fromCurrency = 'INR', string $toCurrency = 'INR'): float
    {
        $from = strtoupper($fromCurrency);
        $to = strtoupper($toCurrency);

        if ($from === $to) {
            return (float) $amount;
        }

        // Convert from source currency to base INR
        $fromRate = static::$ratesFromINR[$from] ?? 1.0;
        $amountInINR = ($fromRate > 0) ? ($amount / $fromRate) : (float) $amount;

        // Convert from base INR to target currency
        $toRate = static::$ratesFromINR[$to] ?? 1.0;
        return round($amountInINR * $toRate, 2);
    }

    /**
     * Format price with currency symbol and locale-aware number grouping.
     */
    public static function formatPrice(float|int $amount, string $currencyCode = 'INR'): string
    {
        $currency = static::getCurrency($currencyCode) ?? static::$currencies['INR'];
        $symbol = $currency['symbol'];
        $decimals = $currency['decimals'] ?? 2;

        if ($currency['code'] === 'INR') {
            return $symbol . static::formatIndianNumber((int) round($amount));
        }

        $formattedNumber = number_format($amount, $decimals, '.', ',');
        
        // For AED, symbol can be placed after or before cleanly
        if ($currency['code'] === 'AED') {
            return $formattedNumber . ' ' . $symbol;
        }

        return $symbol . $formattedNumber;
    }

    /**
     * Indian Lakhs / Crores number formatting (e.g. 1,24,999 or 2,499).
     */
    public static function formatIndianNumber(int|float $num): string
    {
        $num = (int) round($num);
        $negative = $num < 0;
        $numStr = (string) abs($num);

        if (strlen($numStr) <= 3) {
            return ($negative ? '-' : '') . $numStr;
        }

        $last3 = substr($numStr, -3);
        $remaining = substr($numStr, 0, -3);

        // Group every 2 digits in the remaining part from right to left
        $chunks = [];
        while (strlen($remaining) > 2) {
            $chunks[] = substr($remaining, -2);
            $remaining = substr($remaining, 0, -2);
        }
        if (strlen($remaining) > 0) {
            $chunks[] = $remaining;
        }

        $chunks = array_reverse($chunks);
        $result = implode(',', $chunks) . ',' . $last3;

        return ($negative ? '-' : '') . $result;
    }
}
