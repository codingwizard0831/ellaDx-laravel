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

    'resend' => [
        'key' => env('RESEND_KEY'),
    ],

    'slack' => [
        'notifications' => [
            'bot_user_oauth_token' => env('SLACK_BOT_USER_OAUTH_TOKEN'),
            'channel' => env('SLACK_BOT_USER_DEFAULT_CHANNEL'),
        ],
    ],
    'healthie' => [
        'api_base_url' => env('HEALTHIE_API_BASE_URL'),
        'api_endpoint' => env('HEALTHIE_API_ENDPOINT'),
        'api_key' => env('HEALTHIE_API_KEY'),
        'page_size' => env('HEALTHIE_PAGE_SIZE', 100),
        'customer_support_user_id' => env('HEALTHIE_CUSTOMER_SUPPORT_USER_ID'),
        'payment_user_id' => env('HEALTHIE_PAYMENT_TEAM_USER_ID'),
        'system_admin_user_id' => env('HEALTHIE_SYSTEM_ADMIN_USER_ID'),
        'url' => env('HEALTHIE_URL'),
    ],
    'stripe' => [
        'api' => [
            'key' => env('STRIPE_API_KEY'),
        ],
        'webhook' => [
            'secret' => env('STRIPE_WEBHOOK_SECRET'),
        ],
    ],
    'junction' => [
        'api' => [
            'base_url' => env('JUNCTION_API_URL'),
            'key' => env('JUNCTION_API_KEY'),
        ],
        'webhook' => [
            'signing_secret' => env('JUNCTION_SIGNING_SECRET'),
        ],
    ],
];
