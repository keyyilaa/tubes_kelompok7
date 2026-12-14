<?php

namespace App\Providers;

use App\Support\Fitur;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // Provider milik tiap fitur ada di app/Providers/Fitur/ dan didaftarkan otomatis.
        foreach (Fitur::classes(app_path('Providers/Fitur'), 'App\\Providers\\Fitur') as $provider) {
            $this->app->register($provider);
        }
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Batas percobaan login admin (fitur lain mengatur batasnya sendiri).
        RateLimiter::for('login', fn (Request $r) => Limit::perMinute(5)->by('login|'.$r->ip().'|'.strtolower((string) $r->input('email'))));
        // Batas login dan daftar lewat REST API.
        RateLimiter::for('api-login', fn (Request $r) => Limit::perMinute(10)->by('api-login|'.$r->ip().'|'.strtolower((string) $r->input('email'))));
    }
}
