@extends('admin.layouts.app')

@section('title', 'Settings — Admin Panel')

@section('content')
<div class="container-fluid py-4">
    <h1 class="h4 fw-bold mb-1">System Settings</h1>
    <p class="text-muted small mb-4">Read-only safe configuration overview. Secret keys and credentials are never displayed.</p>

    <div class="row g-3">
        <div class="col-md-6">
            <div class="card border-0 shadow-sm p-4 h-100">
                <h2 class="h6 fw-bold mb-3">General &amp; Marketplace</h2>
                <div class="small d-flex flex-column gap-2">
                    <div><strong>App Name:</strong> {{ $settings['general']['app_name'] }}</div>
                    <div><strong>Environment:</strong> {{ $settings['general']['app_env'] }}</div>
                    <div><strong>Debug Mode:</strong> {{ $settings['general']['app_debug'] }}</div>
                    <div><strong>Commission Rate:</strong> {{ number_format($settings['marketplace']['commission_rate'], 2) }}%</div>
                    <div><strong>Currencies:</strong> {{ $settings['marketplace']['currencies'] }}</div>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card border-0 shadow-sm p-4 h-100">
                <h2 class="h6 fw-bold mb-3">Payments &amp; Payouts</h2>
                <div class="small d-flex flex-column gap-2">
                    <div><strong>Razorpay Configured:</strong> <span class="badge bg-{{ $settings['payments']['razorpay_configured'] ? 'success' : 'secondary' }}-subtle text-{{ $settings['payments']['razorpay_configured'] ? 'success' : 'secondary' }}">{{ $settings['payments']['razorpay_configured'] ? 'Yes' : 'No' }}</span></div>
                    <div><strong>Payouts Enabled:</strong> {{ $settings['payments']['razorpay_payout_enabled'] ? 'Yes' : 'No' }}</div>
                    <div><strong>Payout Mode:</strong> {{ strtoupper($settings['payments']['razorpay_payout_mode']) }}</div>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card border-0 shadow-sm p-4 h-100">
                <h2 class="h6 fw-bold mb-3">Storage &amp; Email</h2>
                <div class="small d-flex flex-column gap-2">
                    <div><strong>Default Disk:</strong> {{ $settings['storage']['default_disk'] }}</div>
                    <div><strong>Backblaze B2 Configured:</strong> {{ $settings['storage']['b2_configured'] ? 'Yes' : 'No' }}</div>
                    <div><strong>Mailer:</strong> {{ $settings['mail']['mailer'] }}</div>
                    <div><strong>From:</strong> {{ $settings['mail']['from_name'] }} &lt;{{ $settings['mail']['from_address'] }}&gt;</div>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card border-0 shadow-sm p-4 h-100">
                <h2 class="h6 fw-bold mb-3">Devora AI (Gemini)</h2>
                <div class="small d-flex flex-column gap-2">
                    <div><strong>API Key Configured:</strong> {{ $settings['ai']['gemini_configured'] ? 'Yes' : 'No' }}</div>
                    <div><strong>Model:</strong> {{ $settings['ai']['gemini_model'] }}</div>
                    <div><strong>Daily User Limit:</strong> {{ $settings['ai']['daily_limit'] }}</div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
