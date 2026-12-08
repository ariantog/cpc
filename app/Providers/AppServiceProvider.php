<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        RateLimiter::for('rfid-reads', function (Request $request) {
            $keyId = $request->header(config('race.webhook.key_id_header'));

            return Limit::perMinute(120)->by(is_string($keyId) && $keyId !== '' ? $keyId : $request->ip());
        });
    }
}