<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Http\Request;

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

        RateLimiter::for('limh1', function (Request $request) {
            return Limit::perHour(1)->by($request->ip());
        });
        RateLimiter::for('limh5', function (Request $request) {
            return Limit::perHour(5)->by($request->ip());
        });
        RateLimiter::for('limh10', function (Request $request) {
            return Limit::perHour(10)->by($request->ip());
        });
        RateLimiter::for('limm1', function (Request $request) {
            return Limit::perMinute(1)->by($request->ip());
        });
        RateLimiter::for('limm5', function (Request $request) {
            return Limit::perMinute(5)->by($request->ip());
        });
        RateLimiter::for('limm10', function (Request $request) {
            return Limit::perMinute(5)->by($request->ip());
        });
    }
}
