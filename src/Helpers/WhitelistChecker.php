<?php

namespace Worksofallen\LaravelGuard\Helpers;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

class WhitelistChecker
{
    public function isAllowedDomain(): bool
    {
        $currentDomain = request()->getHost();

        // Always allow localhost or 127.0.0.1
        if (in_array($currentDomain, ['localhost', '127.0.0.1'])) {
            return true;
        }

        // ✅ Null-safe cache retrieval
        $whitelist = Cache::get('laravel-whitelist');

        if (empty($whitelist) || !is_array($whitelist)) {
            // Cache is empty or invalid — fetch from remote and store again
            try {
                $response = Http::timeout(5)->get(config('laravel-guard.whitelist_urls'));
                if ($response->successful()) {
                    $data = $response->json();
                    $whitelist = is_array($data) ? $data : [];
                    Cache::put(
                        'laravel-whitelist',
                        $whitelist,
                        now()->addSeconds(config('laravel-guard.cache_minutes', 5) * 60)
                    );
                } else {
                    $whitelist = [];
                }
            } catch (\Exception $e) {
                $whitelist = [];
            }
        }

        return in_array($currentDomain, $whitelist, true);
    }
}
