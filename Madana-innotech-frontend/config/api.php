<?php

return [
    /*
    |--------------------------------------------------------------------------
    | API Configuration
    |--------------------------------------------------------------------------
    |
    | Configuration untuk komunikasi dengan backend API
    |
    */

    /**
     * Base URL untuk backend API
     * Pastikan diset di .env dengan kunci BACKEND_API_URL
     */
    'base_url' => env('BACKEND_API_URL', 'http://localhost:8000'),

    /**
     * Timeout untuk request HTTP ke API (dalam detik)
     */
    'timeout' => env('API_REQUEST_TIMEOUT', 30),

    /**
     * Retry configuration
     */
    'retry' => [
        'times' => 2,
        'delay' => 1000, // milliseconds
    ],

    /**
     * API Endpoints
     */
    'endpoints' => [
        'login' => '/api/auth/login',
        'logout' => '/api/auth/logout',
        'refresh_token' => '/api/auth/refresh-token',
        'get_user' => '/api/auth/user',
        'change_password' => '/api/auth/change-password',
    ],

    /**
     * Session Configuration
     */
    'session' => [
        'token_key' => 'auth_token',
        'user_key' => 'auth_user',
        'expires_key' => 'auth_expires_at',
    ],
];
