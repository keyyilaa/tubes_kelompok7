<?php

namespace App\Providers\Fitur;

use App\Services\Payment\MidtransGateway;
use App\Services\Payment\PaymentGateway;
use App\Services\Payment\SimulatorGateway;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;

/** FITUR 1: Penjualan Tiket */
class TiketServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // Pakai Midtrans bila MIDTRANS_SERVER_KEY diisi di .env, selain itu mode simulasi.
        $this->app->singleton(PaymentGateway::class, function () {
            $key = config('services.midtrans.server_key');

            return $key
                ? new MidtransGateway($key, (bool) config('services.midtrans.production'))
                : new SimulatorGateway;
        });
    }

    public function boot(): void
    {
        RateLimiter::for('orders', fn (Request $r) => Limit::perMinute(20)->by('orders|'.$r->ip()));
        RateLimiter::for('payment-status', fn (Request $r) => Limit::perMinute(60)->by('status|'.$r->ip()));
    }
}
