<?php

declare(strict_types=1);

namespace Apps\Panel\Http\Middleware;

use Closure;
use Heritage\Http\Request;
use Heritage\Support\Facades\View;
use Symfony\Component\HttpFoundation\Response;

/**
 * Class HandleAppearance
 *
 * Shares the user's persisted theme appearance preference (`light`, `dark`, `system`)
 * with Blade views on every web request.
 */
class HandleAppearance
{
    /**
     * Handle an incoming request.
     *
     * @param  \Heritage\Http\Request  $request
     * @param  \Closure(\Heritage\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     * @return \Symfony\Component\HttpFoundation\Response
     */
    public function handle(Request $request, Closure $next): Response
    {
        View::share('appearance', $request->cookie('appearance') ?? 'system');

        return $next($request);
    }
}
