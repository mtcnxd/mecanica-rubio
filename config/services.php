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

    'mailgun' => [
        'domain'   => env('MAILGUN_DOMAIN'),
        'secret'   => env('MAILGUN_SECRET'),
        'endpoint' => env('MAILGUN_ENDPOINT', 'api.mailgun.net'),
        'scheme'   => 'https',
    ],

    'postmark' => [
        'token' => env('POSTMARK_TOKEN'),
    ],

    'ses' => [
        'key'    => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],
    
    // Configuration for Google Oauth
    'google' => [
        'client_id'     => env('GOOGLE_CLIENT_ID'),
        'client_secret' => env('GOOGLE_CLIENT_SECRET'),
        'redirect'      => env('GOOGLE_CLIENT_REDIRECT'),
    ],

    // Telegram admin notifications
    'telegram' => [
        'api_key' => env('TELEGRAM_API'),
        'chat_id' => env('TELEGRAM_CHAT_ID'),
    ],

    // Whatsapp customer messaging
    'whatsapp' => [
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
        'phone_number_id' => env('AWS_WHATSAPP_PHONE_NUMBER_ID'),
        'api_version' => env('AWS_WHATSAPP_API_VERSION', 'v20.0'),
    ],

    // Connect Bitso wallet
    'bitso' => [
        'key'    => env('BITSO_KEY'),
        'secret' => env('BITSO_SECRET'),
    ]

];
