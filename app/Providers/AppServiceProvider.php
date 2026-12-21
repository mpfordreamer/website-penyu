<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        RateLimiter::for('analytics', fn (Request $request) => Limit::perMinute(120)->by(hash_hmac('sha256', (string) $request->ip(), (string) config('app.key'))));
        RateLimiter::for('inquiries', fn (Request $request) => [
            Limit::perMinute(5)->by(hash('sha256', (string) $request->ip())),
            Limit::perHour(30)->by(hash('sha256', (string) $request->ip())),
        ]);
    }
}
