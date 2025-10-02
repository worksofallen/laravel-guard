<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Whitelist API URL
    |--------------------------------------------------------------------------
    | This URL is where the package will fetch the whitelist of allowed domains.
    */
    'whitelist_urls' => env('LARAVEL_GUARD_WHITELIST_URL', 'https://raw.githubusercontent.com/worksofallen/laravel-guard/refs/heads/master/whitelists.json'),

    /*
    |--------------------------------------------------------------------------
    | Cache Duration
    |--------------------------------------------------------------------------
    | Cache the whitelist response (in minutes).
    */
    'cache_minutes' => 60,
];
