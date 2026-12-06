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
        'video_storage_bucket' => env('SUPABASE_VIDEO_STORAGE_BUCKET', 'portfolio_videos'),
    ],

    'portfolio' => [
        'email' => env('PORTFOLIO_EMAIL') ?: 'carilloaltrina@gmail.com',
        'phone' => env('PORTFOLIO_PHONE') ?: '+63 994 387 4338',
        'portrait_url' => env('PORTFOLIO_PORTRAIT_URL') ?: 'https://wxhbpfwxwdpwvfqsnjyu.supabase.co/storage/v1/object/public/portfolio_images/self-photo/727322937_1276187704588147_2442576964880435501_n.jpg',
        'experience_photos' => [
            ['url' => env('PORTFOLIO_EXPERIENCE_PHOTO_1') ?: 'https://wxhbpfwxwdpwvfqsnjyu.supabase.co/storage/v1/object/public/portfolio_images/self-photo/656011966_1439429021181414_2811107261976318710_n.jpg', 'label' => 'Behind the scenes'],
            ['url' => env('PORTFOLIO_EXPERIENCE_PHOTO_2') ?: 'https://wxhbpfwxwdpwvfqsnjyu.supabase.co/storage/v1/object/public/portfolio_images/self-photo/649923293_1435333137810225_8666873213440359387_n.jpg', 'label' => 'Creative process'],
            ['url' => env('PORTFOLIO_EXPERIENCE_PHOTO_3') ?: 'https://wxhbpfwxwdpwvfqsnjyu.supabase.co/storage/v1/object/public/portfolio_images/self-photo/727267418_1276187764588141_2388282815662746630_n.jpg', 'label' => 'Favorite moments'],
        ],
    ],

];
