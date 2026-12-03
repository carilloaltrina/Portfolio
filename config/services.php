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

    'slack' => [
        'notifications' => [
            'bot_user_oauth_token' => env('SLACK_BOT_USER_OAUTH_TOKEN'),
            'channel' => env('SLACK_BOT_USER_DEFAULT_CHANNEL'),
        ],
    ],

    'supabase' => [
        'url' => env('SUPABASE_URL'),
        'storage_bucket' => env('SUPABASE_STORAGE_BUCKET', 'portfolio_images'),
    ],

    'portfolio' => [
        'email' => env('PORTFOLIO_EMAIL') ?: 'carilloaltrina@gmail.com',
        'phone' => env('PORTFOLIO_PHONE') ?: '+63 994 387 4338',
        'portrait_url' => env('PORTFOLIO_PORTRAIT_URL'),
        'experience_photos' => [
            ['url' => env('PORTFOLIO_EXPERIENCE_PHOTO_1'), 'label' => 'Behind the scenes'],
            ['url' => env('PORTFOLIO_EXPERIENCE_PHOTO_2'), 'label' => 'Creative process'],
            ['url' => env('PORTFOLIO_EXPERIENCE_PHOTO_3'), 'label' => 'Favorite moments'],
        ],
    ],

];
