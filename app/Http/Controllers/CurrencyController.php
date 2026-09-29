<?php

namespace App\Http\Controllers;

use App\Models\Registration;
use App\Services\CurrencyService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CurrencyController extends Controller
{
    /**
     * Get list of supported countries and currencies with current rates.
     */
    public function meta(): JsonResponse
    {
        return response()->json([
            'countries' => CurrencyService::getCountries(),
            'currencies' => CurrencyService::getCurrencies(),
            'rates' => CurrencyService::getRatesFromINR(),
            'default_country' => 'IN',
            'default_currency' => 'INR',
        ]);
    }

    /**
     * Save user country & currency preference in session and DB (if logged in).
     */
    public function updatePreference(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'country_code' => 'required|string|max:10',
            'currency_code' => 'required|string|max:10',
        ]);

        $countryCode = strtoupper($validated['country_code']);
        $currencyCode = strtoupper($validated['currency_code']);

        $supportedCountries = CurrencyService::getCountries();
        $supportedCurrencies = CurrencyService::getCurrencies();

        if (!isset($supportedCountries[$countryCode])) {
            $countryCode = 'IN';
        }

        if (!isset($supportedCurrencies[$currencyCode])) {
            $currencyCode = 'INR';
        }

        // Store in Session for current browsing
        session([
            'preferred_country' => $countryCode,
            'preferred_currency' => $currencyCode,
        ]);

        // If authenticated with guard('test') or default auth, persist to database
        $user = Auth::guard('test')->user() ?? Auth::user();
        if ($user && $user instanceof Registration) {
            $user->country_code = $countryCode;
            $user->currency_code = $currencyCode;
            $user->save();
        }

        return response()->json([
            'success' => true,
            'message' => 'Region and currency preference updated.',
            'country' => $supportedCountries[$countryCode],
            'currency' => $supportedCurrencies[$currencyCode],
        ]);
    }
}
