<?php

namespace App\Http\Middleware;

use App\Support\Localization;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Langue de la requête (comme dans la v3) : anglais sous /en, français ailleurs.
 * Traduit aussi les contenus de config/oic.php et config/oic-content.php.
 *
 * Paramètre facultatif « fr » (alias locale.default, groupe /admin) : impose le français,
 * quelle que soit l'adresse ou la page visitée avant.
 */
class SetLocale
{
    /**
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next, ?string $force = null): Response
    {
        $locale = in_array($force, Localization::LOCALES, true) ? $force : Localization::fromRequest($request);

        Localization::apply($locale);

        return $next($request);
    }
}
