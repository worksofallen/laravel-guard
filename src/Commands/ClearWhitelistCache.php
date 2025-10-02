<?php

namespace Worksofallen\LaravelGuard\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Cache;

class ClearWhitelistCache extends Command
{
    protected $signature = 'laravel-whitelist-cache:clear';
    protected $description = 'Clear cached whitelist domains for Laravel Guard';

    public function handle()
    {
        Cache::forget('laravel-whitelist');
        $this->info('Laravel Guard Whitelist cache cleared.');
    }
}
