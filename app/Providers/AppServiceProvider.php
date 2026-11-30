<?php

namespace App\Providers;

use App\Support\VoipcomChat;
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
            if (! VoipcomChat::isEnabled()) {
                return response()->json([
                    'output' => 'El asistente está temporalmente fuera de servicio.',
                ], 503);
            }

            $ip = $request->ip() ?: 'unknown';
            $session = hash('sha256', (string) $request->input('sessionId', 'missing'));
            $tooManyRequests = fn () => response()->json([
                'output' => 'Has enviado varios mensajes seguidos. Espera un minuto e inténtalo otra vez.',
            ], 429);

            return [
                Limit::perMinute(max(1, (int) config('services.n8n.chat.rate_limit_per_minute')))
                    ->by("ip-minute:{$ip}")
                    ->response($tooManyRequests),
                Limit::perHour(max(1, (int) config('services.n8n.chat.rate_limit_per_hour')))
                    ->by("ip-hour:{$ip}")
                    ->response($tooManyRequests),
                Limit::perHour(max(1, (int) config('services.n8n.chat.session_limit_per_hour')))
                    ->by("session-hour:{$session}")
                    ->response($tooManyRequests),
            ];
        });
    }
}
