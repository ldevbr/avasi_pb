<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    |
    | This file is for storing the credentials for third party services such
    | as Resend, Postmark, AWS, and more. This file provides the de facto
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

    /*
     * Web Push (VAPID). Generate the pair with `vendor/bin/sail artisan
     * webpush:vapid --write`; the private key lives only in .env.
     */
    'webpush' => [
        'public_key' => env('VAPID_PUBLIC_KEY'),
        'private_key' => env('VAPID_PRIVATE_KEY'),
        'subject' => env('VAPID_SUBJECT', 'mailto:'.env('MAIL_FROM_ADDRESS', 'noreply@example.com')),
        'ttl' => (int) env('WEBPUSH_TTL', 86400),
    ],

    'slack' => [
        'notifications' => [
            'bot_user_oauth_token' => env('SLACK_BOT_USER_OAUTH_TOKEN'),
            'channel' => env('SLACK_BOT_USER_DEFAULT_CHANNEL'),
        ],
    ],

    /*
     * Ploi API, used by App\Services\PloiClient when
     * `platform.domain_provisioner` is "ploi". `PLOI` is accepted as a
     * fallback name for the token.
     */
    /*
     * External automation service (Python): ad library scraping, lead
     * enrichment... Requests and answers are signed with the shared secret
     * (App\Support\AutomationSignature). The callback defaults to the
     * `automations.callback` route on the panel host.
     */
    'automations' => [
        'url' => env('AUTOMATIONS_URL'),
        'secret' => env('AUTOMATIONS_SECRET'),
        'callback_url' => env('AUTOMATIONS_CALLBACK_URL'),
        'timeout' => (int) env('AUTOMATIONS_TIMEOUT', 10),
        'expire_after_minutes' => (int) env('AUTOMATIONS_EXPIRE_AFTER_MINUTES', 120),
    ],

    'ploi' => [
        'token' => env('PLOI_API_TOKEN') ?: env('PLOI'),
        'server_id' => env('PLOI_SERVER_ID'),
        'site_id' => env('PLOI_SITE_ID'),
        'base_url' => env('PLOI_BASE_URL', 'https://ploi.io/api'),
    ],

];
