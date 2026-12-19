<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\I18n\Http\Middleware;

use Closure;
use Heritage\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Ugarit\Artifacts\I18n\Helpers\LocaleHelper;

/**
 * Class ShareInertiaLocale
 *
 * Middleware dedicated to sharing internationalization state and active locale
 * definitions with frontend Inertia page components when Inertia is installed.
 */
class ShareInertiaLocale
{
    /**
     * Handle an incoming request and share locale data to Inertia if available.
     *
     * @param  \Heritage\Http\Request  $request  Incoming HTTP request instance.
     * @param  \Closure(\Heritage\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next  Next middleware handler.
     * @return \Symfony\Component\HttpFoundation\Response
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Only share props when the Inertia package is present in the application
        if (class_exists(\Inertia\Inertia::class)) {
            \Inertia\Inertia::share(LocaleHelper::inertiaProps($request));
        }

        return $next($request);
    }
}
