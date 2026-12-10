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
    public const HOME = '/admin/article';

    /**
     * Define your route model bindings, pattern filters, and other route configuration.
     */
    public function boot(): void
    {
        RateLimiter::for('api', function (Request $request) {
            return Limit::perMinute(60)->by($request->user()?->id ?: $request->ip());
        });

        // Devis : limites par IP réelle du visiteur (voir TrustProxies), compatibles avec
        // un vrai visiteur, plus un plafond global sur les envois de mail pour protéger la
        // réputation de l'IP du serveur.
        $tropDeDemandes = fn (Request $request, array $headers) => response()->json(
            ['message' => 'Trop de demandes. Merci de réessayer dans quelques minutes.'],
            429,
            $headers
        );

        RateLimiter::for('devis-save', fn (Request $request) => [
            Limit::perMinute(5)->by('minute|'.$request->ip())->response($tropDeDemandes),
            Limit::perDay(20)->by('jour|'.$request->ip())->response($tropDeDemandes),
        ]);

        RateLimiter::for('devis-envoi', fn (Request $request) => [
            Limit::perHour(5)->by('heure|'.$request->ip())->response($tropDeDemandes),
            Limit::perDay(10)->by('jour|'.$request->ip())->response($tropDeDemandes),
            Limit::perHour(30)->by('global')->response($tropDeDemandes),
        ]);

        $this->routes(function () {
            Route::middleware('api')
                ->prefix('api')
                ->group(base_path('routes/api.php'));

            Route::middleware('web')
                ->group(base_path('routes/web.php'));
        });
    }
}
