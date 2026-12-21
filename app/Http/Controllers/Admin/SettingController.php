<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

class SettingController extends Controller
{
    public function index(): View
    {
        // Read-only safe configuration overview (NEVER expose secret keys or credentials)
        $settings = [
            'general' => [
                'app_name' => config('app.name', 'DevMarket Lite'),
                'app_env' => config('app.env', 'local'),
                'app_url' => config('app.url'),
                'app_debug' => config('app.debug') ? 'Enabled' : 'Disabled',
            ],
            'marketplace' => [
                'commission_rate' => (float) config('services.marketplace.commission_rate', 15.00),
                'currencies' => 'INR, USD, EUR, GBP',
            ],
            'payments' => [
                'razorpay_configured' => !empty(config('services.razorpay.key')) && !empty(config('services.razorpay.secret')),
                'razorpay_payout_enabled' => (bool) config('services.razorpay_payout.enabled', false),
                'razorpay_payout_mode' => (string) config('services.razorpay_payout.mode', 'sandbox'),
            ],
            'storage' => [
                'default_disk' => config('filesystems.default', 'local'),
                'b2_configured' => !empty(config('filesystems.disks.b2.bucket')),
            ],
            'mail' => [
                'mailer' => config('mail.default', 'log'),
                'from_name' => config('mail.from.name'),
                'from_address' => config('mail.from.address'),
            ],
            'ai' => [
                'gemini_configured' => !empty(config('services.gemini.api_key')),
                'gemini_model' => config('services.gemini.model', 'gemini-2.5-flash'),
                'daily_limit' => (int) config('services.gemini.daily_limit', 50),
            ],
        ];

        return view('admin.settings.index', compact('settings'));
    }
}
