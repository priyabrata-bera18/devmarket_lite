<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    |
    | This file is for storing the credentials for third party services such
    | as Mailgun, Postmark, AWS and more. This file provides the de facto
    | location for this type of information, allowing packages to have
    | a conventional file to locate the various service credentials.
    |
    */

    'postmark' => [
        'key' => env('POSTMARK_API_KEY'),
    ],

    'resend' => [
        'key' => env('RESEND_API_KEY'),
    ],

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    'slack' => [
        'notifications' => [
            'bot_user_oauth_token' => env('SLACK_BOT_USER_OAUTH_TOKEN'),
            'channel' => env('SLACK_BOT_USER_DEFAULT_CHANNEL'),
        ],
    ],
    'google' => [
        'client_id' => env('GOOGLE_CLIENT_ID'),
        'client_secret' => env('GOOGLE_CLIENT_SECRET'),
        'redirect' => env('GOOGLE_REDIRECT_URL'),
    ],
    'razorpay' => [
        'key' => env('RAZORPAY_KEY_ID'),
        'secret' => env('RAZORPAY_KEY_SECRET'),
        'webhook_secret' => env('RAZORPAY_WEBHOOK_SECRET'),
    ],

    'razorpay_payout' => [
        'enabled' => env('RAZORPAY_PAYOUT_ENABLED', false),
        'mode' => env('RAZORPAY_PAYOUT_MODE', 'sandbox'), // sandbox | live
        'key_id' => env('RAZORPAYX_KEY_ID'),
        'key_secret' => env('RAZORPAYX_KEY_SECRET'),
        'account_number' => env('RAZORPAYX_ACCOUNT_NUMBER'),
        'webhook_secret' => env('RAZORPAYX_WEBHOOK_SECRET', 'sandbox_payout_webhook_secret'),
    ],

    'marketplace' => [
        'commission_rate' => (float) env('MARKETPLACE_COMMISSION_RATE', 15.00),
    ],

    'gemini' => [
        'api_key' => env('GEMINI_API_KEY'),
        'model' => env('GEMINI_MODEL', 'gemini-2.5-flash'),
        'fallback_model' => env('GEMINI_FALLBACK_MODEL'),
        'timeout' => (int) env('GEMINI_TIMEOUT', 20),
        'max_context_messages' => (int) env('GEMINI_MAX_CONTEXT_MESSAGES', 12),
        'daily_limit' => (int) env('GEMINI_DAILY_USER_LIMIT', 50),
    ],

];
