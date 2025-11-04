<?php

declare(strict_types=1);

use App\Commands\Database\MigrateInitCommand;
use App\Http\Middleware\VerifyHackingAttemptsRequests;
use App\Http\Middleware\VerifyHackingIpsRequests;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        health: '/up',
    )
    ->withCommands([
        MigrateInitCommand::class,
    ])
    ->withMiddleware(function (Middleware $middleware): void {
        $checkHackingMiddlewares = [VerifyHackingAttemptsRequests::class, VerifyHackingIpsRequests::class];

        $middleware
            ->api(append: $checkHackingMiddlewares)
            ->web(append: $checkHackingMiddlewares);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
