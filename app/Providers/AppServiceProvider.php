<?php

namespace App\Providers;

use App\Support\Catalog;
use App\Support\Site;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(Site::class);
        $this->app->singleton(Catalog::class);
    }

    public function boot(): void
    {
        // Generate https:// asset and route URLs when the site is served over TLS (AutoSSL, proxies).
        if (str_starts_with((string) config('app.url'), 'https://')) {
            URL::forceScheme('https');
        }

        // Five enquiries per ten minutes from one address.
        RateLimiter::for('enquiries', fn (Request $request) => Limit::perMinutes(10, 5)
            ->by($request->ip())
            ->response(fn () => response()->json([
                'message' => 'Too many messages from this connection. Please wait a few minutes and try again.',
            ], 429)));

        View::share('site', $this->app->make(Site::class));
        View::share('catalog', $this->app->make(Catalog::class));
    }
}
