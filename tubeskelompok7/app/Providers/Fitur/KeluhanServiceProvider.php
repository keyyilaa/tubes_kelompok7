<?php

namespace App\Providers\Fitur;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;

/** FITUR 3: Keluhan Pelanggan */
class KeluhanServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        RateLimiter::for('complaints', fn (Request $r) => Limit::perMinute(10)->by('complaints|'.$r->ip()));
    }
}
