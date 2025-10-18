<?php

namespace Worksofallen\LaravelGuard;

use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Support\ServiceProvider;
use Worksofallen\LaravelGuard\Commands\ClearWhitelistCache;
use Worksofallen\LaravelGuard\Helpers\WhitelistChecker;

class LaravelGuardServiceProvider extends ServiceProvider
{
    public function register()
    {
        $this->mergeConfigFrom(__DIR__ . '/../config/laravel-guard.php', 'laravel-guard');
    }

    public function boot()
    {
        // Publish config for user
        $this->publishes([
            __DIR__ . '/../config/laravel-guard.php' => config_path('laravel-guard.php'),
        ], 'config');

        // Publish migrations
        $this->publishes([
            __DIR__ . '/../database/migrations/' => database_path('migrations'),
        ], 'laravel-guard-migrations');

        // Register Artisan commands
        if ($this->app->runningInConsole()) {
            $this->commands([
                ClearWhitelistCache::class,
            ]);
        }

        // Only check domains on HTTP requests
        if (!$this->app->runningInConsole()) {
            $checker = new WhitelistChecker();
            if (! $checker->isAllowedDomain()) {
                $encoded = 'SW52YWxpZCBsaWNlbnNlIGtleSBmb3IgZG9tYWlu';
                $message = base64_decode($encoded);

                throw new HttpResponseException(
                    response()->json([
                        'message' => $message,
                    ], 403)
                );
            }
        }
    }
}
