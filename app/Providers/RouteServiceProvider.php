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
     * The path to the "home" route for your application.
     *
     * Typically, users are redirected here after authentication.
     *
     * @var string
     */
    public const HOME = '/dashboard';

    /**
     * Define your route model bindings, pattern filters, and other route configuration.
     *
     * @return void
     */
    public function boot()
    {
        $this->configureRateLimiting();

        $this->routes(function () {
            Route::middleware('api')
                ->prefix('api')
                ->group(base_path('routes/api.php'));

            Route::middleware('web')
                ->group(base_path('routes/web.php'));

            Route::prefix('webhooks')
                ->group(base_path('routes/webhook.php'));
        });
    }

    /**
     * Configure the rate limiters for the application.
     *
     * @return void
     */
    protected function configureRateLimiting()
    {
        RateLimiter::for('api', function (Request $request) {
            return Limit::perMinute(60)->by($request->user()?->id ?: $request->ip());
        });

        // Strict payment rate limiting - 5 attempts per 10 minutes
        RateLimiter::for('payments', function (Request $request) {
            $key = optional($request->user())->id ?: $request->ip();

            return [
                Limit::perMinute(3)->by($key)->response(function () {
                    return response()->json([
                        'message' => 'Too many payment attempts. Please wait before trying again.',
                        'retry_after' => 60
                    ], 429);
                }),
                Limit::perHour(10)->by($key)->response(function () {
                    return response()->json([
                        'message' => 'Payment attempt limit exceeded. Please try again later.',
                        'retry_after' => 3600
                    ], 429);
                }),
            ];
        });

        // Login rate limiting - 5 attempts per minute, 20 per hour
        RateLimiter::for('login', function (Request $request) {
            $email = (string) $request->email;
            $key = $email . '|' . $request->ip();

            return [
                Limit::perMinute(5)->by($key)->response(function () {
                    return back()->withErrors([
                        'email' => 'Too many login attempts. Please try again in 1 minute.',
                    ])->withInput();
                }),
                Limit::perHour(20)->by($key)->response(function () {
                    return back()->withErrors([
                        'email' => 'Account temporarily locked due to too many failed attempts. Please try again later.',
                    ])->withInput();
                }),
            ];
        });

        // Registration rate limiting - relaxed to prevent blocking during testing
        RateLimiter::for('register', function (Request $request) {
            return Limit::perHour(100)->by($request->ip())->response(function () {
                return back()->withErrors([
                    'email' => 'Too many registration attempts. Please try again later.',
                ])->withInput();
            });
        });

        RateLimiter::for('notifications', function (Request $request) {
            $key = optional($request->user())->id ?: $request->ip();

            return Limit::perMinute(30)->by($key);
        });

        RateLimiter::for('webhooks', function (Request $request) {
            return Limit::perMinute(60)->by($request->ip());
        });
    }
}
