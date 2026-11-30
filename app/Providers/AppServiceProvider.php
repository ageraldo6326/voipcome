<?php

namespace App\Providers;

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
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        RateLimiter::for('voipcom-chat', function (Request $request) {
            return Limit::perMinute((int) config('services.n8n.chat.rate_limit_per_minute'))
                ->by($request->ip())
                ->response(fn () => response()->json([
                    'output' => 'Has enviado varios mensajes seguidos. Espera un minuto e inténtalo otra vez.',
                ], 429));
        });
    }
}
