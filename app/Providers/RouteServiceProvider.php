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
     * Kelias, į kurį nukreipiamas vartotojas po prisijungimo.
     */
    public const HOME = '/dashboard';

    /**
     * Maršrutų modelių susiejimai, šablonų filtrai ir kita konfigūracija.
     */
    public function boot(): void
    {
        $this->configureRateLimiting();

        // Globalūs parametrų šablonai (pvz. {id} tik skaičiai)
        Route::pattern('id', '[0-9]+');

        $this->routes(function () {
            // API maršrutai: /api/...
            Route::middleware('api')
                ->prefix('api')
                ->group(base_path('routes/api.php'));

            // Web maršrutai
            Route::middleware('web')
                ->group(base_path('routes/web.php'));
        });
    }

    /**
     * Užklausų ribojimas (rate limiting).
     */
    protected function configureRateLimiting(): void
    {
        RateLimiter::for('api', function (Request $request) {
            return Limit::perMinute(60)->by($request->user()?->id ?: $request->ip());
        });

        RateLimiter::for('login', function (Request $request) {
            return Limit::perMinute(5)->by($request->input('email') . '|' . $request->ip());
        });
    }
}
