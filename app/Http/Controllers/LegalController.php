<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class LegalController extends Controller
{
    public function terms(): View
    {
        return view('legal.terms', [
            'lastUpdated' => 'December 20, 2026',
            'commissionRate' => (float) config('services.marketplace.commission_rate', 15.00),
        ]);
    }

    public function privacy(): View
    {
        return view('legal.privacy', [
            'lastUpdated' => 'December 20, 2026',
        ]);
    }
}
