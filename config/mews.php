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
];
