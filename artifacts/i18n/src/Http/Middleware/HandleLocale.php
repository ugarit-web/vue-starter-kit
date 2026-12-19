<?php

namespace Ugarit\Artifacts\I18n\Http\Middleware;

use Closure;
use Heritage\Http\Request;
use Heritage\Support\Facades\Cookie;
use Heritage\Support\Facades\View;
use Symfony\Component\HttpFoundation\Response;

class HandleLocale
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
        $locale = $this->resolveLocale($request);

        app()->setLocale($locale);
        View::share('locale', $locale);

        $response = $next($request);

        return $response;
    }

    /**
     * Resolve a safe application locale from session, cookie, header, or config default.
     *
     * @param  \Heritage\Http\Request  $request
     * @return string
     */
    protected function resolveLocale(Request $request): string
    {
        // 1. Session locale
        if ($request->hasSession() && $sessionLocale = $request->session()->get('locale')) {
            if (is_string($sessionLocale) && $this->isValidLocaleCode($sessionLocale)) {
                return $this->normalizeLocaleCode($sessionLocale);
            }
        }

        // 2. Cookie locale
        $cookie = $request->cookie('locale');
        if (is_string($cookie) && $this->isValidLocaleCode($cookie)) {
            return $this->normalizeLocaleCode($cookie);
        }

        // 3. Request Header X-Locale
        $headerLocale = $request->header('X-Locale');
        if (is_string($headerLocale) && $this->isValidLocaleCode($headerLocale)) {
            return $this->normalizeLocaleCode($headerLocale);
        }

        // 4. Default application locale
        $defaultLocale = config('locale.default_locale') ?? config('locale.locale') ?? config('app.locale', 'ar');

        return is_string($defaultLocale) && $this->isValidLocaleCode($defaultLocale)
            ? $this->normalizeLocaleCode($defaultLocale)
            : 'ar';
    }

    /**
     * Normalize locale code to short ISO code (e.g. ar_SA -> ar, en_US -> en).
     *
     * @param  string  $code
     * @return string
     */
    protected function normalizeLocaleCode(string $code): string
    {
        $code = strtolower(trim($code));

        if (str_contains($code, '_')) {
            $parts = explode('_', $code);
            return $parts[0];
        }

        if (str_contains($code, '-')) {
            $parts = explode('-', $code);
            return $parts[0];
        }

        return $code;
    }

    /**
     * Accept safe locale codes (e.g. ar, en, ar-sa, ar_SA) and reject encrypted payloads.
     *
     * @param  string  $code
     * @return bool
     */
    protected function isValidLocaleCode(string $code): bool
    {
        $code = trim($code);

        if ($code === '' || strlen($code) > 12) {
            return false;
        }

        // Encrypted cookies are base64 JSON and often contain "=" padding or "eyJ".
        if (str_contains($code, '=') || str_starts_with($code, 'eyJ')) {
            return false;
        }

        return (bool) preg_match('/^[a-z]{2}([_-][a-z]{2})?$/i', $code);
    }
}

