<?php

declare(strict_types=1);

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Foundation\Support\Providers\RouteServiceProvider as ServiceProvider;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Symfony\Component\HttpFoundation\Response;

class RouteServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        $this->configureRateLimiting();
    }

    protected function configureRateLimiting(): void
    {
        RateLimiter::for(
            'global',
            static fn (Request $request) => Limit::perMinute(500) /* TODO: Перенести переменные в config */
                ->by(optional($request->user())->id ?? $request->ip())
                ->response(static fn (Request $request, array $headers) => response('Take it easy', Response::HTTP_TOO_MANY_REQUESTS, $headers))
        );

        RateLimiter::for(
            'api',
            static fn (Request $request) => Limit::perMinute(60) /* TODO: Перенести переменные в config */
                ->by(optional($request->user())->id ?? $request->ip())
        );
    }
}
