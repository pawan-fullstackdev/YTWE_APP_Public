<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Zoom API Credentials
    |--------------------------------------------------------------------------
    |
    | These credentials are used to authenticate with the Zoom API. You can
    | find these values in your Zoom App credentials in the Zoom Marketplace.
    |
    */
    'client_id' => env('ZOOM_CLIENT_ID'),
    'client_secret' => env('ZOOM_CLIENT_SECRET'),
    'account_id' => env('ZOOM_ACCOUNT_ID'),
    
    /*
    |--------------------------------------------------------------------------
    | Default Meeting Settings
    |--------------------------------------------------------------------------
    |
    | These settings will be used as defaults when creating new meetings.
    |
    */
    'default_settings' => [
        'host_video' => true,
        'participant_video' => true,
        'join_before_host' => false,
        'mute_upon_entry' => true,
        'waiting_room' => true,
        'auto_recording' => 'cloud', // none, local, cloud
        'alternative_hosts' => '',
    ],
    
    /*
    |--------------------------------------------------------------------------
    | API Configuration
    |--------------------------------------------------------------------------
    |
    | These settings control how the application interacts with the Zoom API.
    |
    */
    'api' => [
        'base_url' => env('ZOOM_API_URL', 'https://api.zoom.us/v2'),
        'timeout' => 30, // seconds
        'retry_attempts' => 3,
        'retry_delay' => 1, // seconds
    ],
    
    /*
    |--------------------------------------------------------------------------
    | Webhook Configuration
    |--------------------------------------------------------------------------
    |
    | These settings are used for Zoom webhook verification and handling.
    |
    */
    'webhook' => [
        'verification_token' => env('ZOOM_WEBHOOK_VERIFICATION_TOKEN'),
        'secret_token' => env('ZOOM_WEBHOOK_SECRET_TOKEN'),
    ],
    'token_lifetime' => 3600, // 1 hour in seconds
];
