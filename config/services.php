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

    'firebase' => [
        'api_key' => env('FIREBASE_API_KEY', 'AIzaSyAqj6PhyKAGOyNA5zeUUXtJ82Stwcq9XG4'),
        'auth_domain' => env('FIREBASE_AUTH_DOMAIN', 'proyojon-app-10-nov-2025.firebaseapp.com'),
        'project_id' => env('FIREBASE_PROJECT_ID', 'proyojon-app-10-nov-2025'),
        'storage_bucket' => env('FIREBASE_STORAGE_BUCKET', 'proyojon-app-10-nov-2025.firebasestorage.app'),
        'messaging_sender_id' => env('FIREBASE_MESSAGING_SENDER_ID', '393266507997'),
        'app_id' => env('FIREBASE_APP_ID', '1:393266507997:web:758bb6adbd39b0bbb82b34'),
    ],

];
