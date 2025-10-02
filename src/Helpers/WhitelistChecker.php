<?php

namespace Worksofallen\LaravelGuard\Helpers;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

class WhitelistChecker
{
    public function isAllowedDomain(): bool
    {
        $currentDomain = request()->getHost();

        if (in_array($currentDomain, ['localhost', '127.0.0.1'])) {
            return true;
        }
        
        $whitelist = Cache::remember(
            'laravel-whitelist',
            config('laravel-guard.cache_minutes') * 60,
            function () {
                try {
                    $response = Http::timeout(5)->get(config('laravel-guard.whitelist_urls'));
                    if ($response->successful()) {
                        return $response->json();
                    }
                } catch (\Exception $e) {
                    return [];
                }
                return [];
            }
        );

        return in_array($currentDomain, $whitelist);
    }
}
