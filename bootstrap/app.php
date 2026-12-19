<?php

declare(strict_types=1);

use Apps\Panel\Http\Middleware\HandleAppearance;
use Apps\Panel\Http\Middleware\HandleInertiaRequests;
use Heritage\Foundation\Application;
use Heritage\Foundation\Configuration\Exceptions;
use Heritage\Foundation\Configuration\Middleware;
use Heritage\Http\Middleware\AddLinkHeadersForPreloadedAssets;
use Heritage\Http\Request;
use Ugarit\Artifacts\Teams\Http\Middleware\SetTeamUrlDefaults;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->encryptCookies(except: ['appearance', 'sidebar_state']);

        $middleware->web(append: [
            HandleAppearance::class,
            HandleInertiaRequests::class,
            AddLinkHeadersForPreloadedAssets::class,
            SetTeamUrlDefaults::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );
    })->create();
