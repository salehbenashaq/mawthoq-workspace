<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Foundation\Support\Providers\RouteServiceProvider as ServiceProvider;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Route;

class RouteServiceProvider extends ServiceProvider
{
    /**
     * The path to your application's "home" route.
     *
     * Typically, users are redirected here after authentication.
     *
     * @var string
     */
    public const HOME = '/dashboard';

    /**
     * Define your route model bindings, pattern filters, and other route configuration.
     */
    public function boot(): void
    {
        RateLimiter::for('api', function (Request $request) {
            return Limit::perMinute(60)->by($request->user()?->id ?: $request->ip());
        });

        // Chapter 6.4: public IMEI lookups are throttled per IP to stop
        // automated guessing of identifiers.
        RateLimiter::for('imei-check', function (Request $request) {
            return Limit::perMinute((int) config('mawthoq.imei_check.attempts_per_minute'))
                ->by($request->ip());
        });

        // Chapter 16.1: throttle credential and registration attempts.
        RateLimiter::for('auth', function (Request $request) {
            return Limit::perMinute((int) config('mawthoq.auth.login_attempts_per_minute'))
                ->by(($request->input('email') ?? '').'|'.$request->ip());
        });

        RateLimiter::for('register', function (Request $request) {
            return Limit::perMinute((int) config('mawthoq.auth.register_attempts_per_minute'))
                ->by($request->ip());
        });

        $this->routes(function () {
            Route::middleware('api')
                ->prefix('api')
                ->group(base_path('routes/api.php'));

            Route::middleware('web')
                ->group(base_path('routes/web.php'));
        });
    }
}
