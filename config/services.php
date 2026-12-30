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
        'token' => env('POSTMARK_TOKEN'),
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

    // Payment gateway. Leave the store ID empty to accept manual bKash/Nagad TrxID only.
    'sslcommerz' => [
        'store_id' => env('SSLCZ_STORE_ID'),
        'store_password' => env('SSLCZ_STORE_PASSWORD'),
        'sandbox' => env('SSLCZ_SANDBOX', true),
    ],

    // Online half of the leaf scanner. Key: https://aistudio.google.com/apikey (has a free tier)
    'gemini' => [
        'key' => env('GEMINI_API_KEY'),
        // Tried in order: the next answers when one is busy or over its limit
        'models' => explode(',', env('GEMINI_MODELS', 'gemini-helium,gemini-3-flash-preview,gemini-3.6-flash,gemini-3.1-flash-lite,gemini-3.5-flash-lite')),
        'thinking' => env('GEMINI_THINKING', 'low'),
        'timeout' => env('GEMINI_TIMEOUT', 12),
    ],

    'ai_service' => [
        'url' => env('AI_SERVICE_URL', 'http://127.0.0.1:8001'),
        'timeout' => env('AI_SERVICE_TIMEOUT', 20),
    ],

    // bKash/Nagad number buyers pay to. Empty = a demo site: the payment pages say not to send real money.
    'merchant_number' => env('MERCHANT_NUMBER'),

];
