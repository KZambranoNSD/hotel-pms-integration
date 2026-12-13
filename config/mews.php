<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Mews API Configuration
    |--------------------------------------------------------------------------
    |
    | Configuration for the Mews Connector API integration.
    | Documentation: https://docs.mews.com/connector-api
    |
    */

    'base_url' => env('MEWS_API_URL', 'https://api.mews-demo.com/api/connector/v1'),

    'client_token' => env('MEWS_CLIENT_TOKEN'),

    'access_token' => env('MEWS_ACCESS_TOKEN'),

    'timeout' => (int) env('MEWS_TIMEOUT', 10),

    'retries' => (int) env('MEWS_RETRIES', 2),

    /*
    |--------------------------------------------------------------------------
    | Demo mode
    |--------------------------------------------------------------------------
    |
    | When enabled, every request to the Mews API is answered by the local
    | stubs in App\Services\Stubs\MewsStubs. Disable it and set real tokens to
    | talk to an actual Mews environment.
    |
    */

    'demo_mode' => (bool) env('MEWS_DEMO_MODE', false),
];
