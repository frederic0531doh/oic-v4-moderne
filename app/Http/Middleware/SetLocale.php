<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Applique la langue choisie avec le sélecteur FR | EN (stockée en session),
 * le français par défaut (config('oic.default_locale')).
 */
class SetLocale
{
    public function handle(Request $request, Closure $next): Response
    {
        /** @var array<int, string> $locales */
        $locales = config('oic.locales', ['fr', 'en']);
        $default = (string) config('oic.default_locale', 'fr');
        $locale = $request->hasSession() ? $request->session()->get('locale', $default) : $default;

        app()->setLocale(in_array($locale, $locales, true) ? $locale : $default);

        return $next($request);
    }
}
