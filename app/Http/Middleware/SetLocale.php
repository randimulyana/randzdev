<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    /**
     * Supported application locales.
     *
     * @var list<string>
     */
    public const SUPPORTED_LOCALES = ['en', 'id'];

    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $configured = config('app.locale', 'en');
        $defaultLocale = in_array($configured, self::SUPPORTED_LOCALES, true) ? $configured : 'en';

        $sessionLocale = $request->hasSession() ? $request->session()->get('locale') : null;

        $locale = in_array($sessionLocale, self::SUPPORTED_LOCALES, true)
            ? $sessionLocale
            : $defaultLocale;

        app()->setLocale($locale);

        return $next($request);
    }
}
