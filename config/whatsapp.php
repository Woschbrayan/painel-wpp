<?php

return [

    /*
    |--------------------------------------------------------------------------
    | WhatsApp gateway driver
    |--------------------------------------------------------------------------
    |
    | "http" talks to a real Baileys-based REST API. "demo" uses synthetic,
    | in-app data and never sends anything over the network.
    |
    */

    'driver' => env('WPP_DRIVER', 'http'),

    'http' => [
        'url' => env('WPP_API_URL'),
        'key' => env('WPP_API_KEY'),
        'timeout' => (int) env('WPP_API_TIMEOUT', 15),
        'connect_timeout' => (int) env('WPP_API_CONNECT_TIMEOUT', 5),
    ],

    // Maximum attachment size accepted by the message form, in kilobytes.
    'max_upload_kb' => (int) env('WPP_MAX_UPLOAD_KB', 16384),

];
