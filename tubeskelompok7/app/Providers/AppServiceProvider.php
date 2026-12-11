<?php

namespace App\Providers;

use App\Services\Payment\MidtransGateway;
use App\Services\Payment\PaymentGateway;
use App\Services\Payment\SimulatorGateway;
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
        $this->app->singleton(PaymentGateway::class, function () {
            $key = config('services.midtrans.server_key');

            return $key
                ? new MidtransGateway($key, (bool) config('services.midtrans.production'))
                : new SimulatorGateway;
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Batas permintaan per fitur (tiap fitur punya penghitung sendiri).
        RateLimiter::for('login', fn (Request $r) => Limit::perMinute(5)->by('login|'.$r->ip().'|'.strtolower((string) $r->input('email'))));
        RateLimiter::for('orders', fn (Request $r) => Limit::perMinute(20)->by('orders|'.$r->ip()));
        RateLimiter::for('payment-status', fn (Request $r) => Limit::perMinute(60)->by('status|'.$r->ip()));
        RateLimiter::for('complaints', fn (Request $r) => Limit::perMinute(10)->by('complaints|'.$r->ip()));
    }
}
