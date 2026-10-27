<?php

namespace App\Http\Middleware;

use App\Support\OicDirectory;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Applique les coordonnées du siège saisies dans l'administration à config('oic.contact')
 * (portage de la v3).
 */
class ApplyOicDirectory
{
    /**
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        OicDirectory::applyToConfig();

        return $next($request);
    }
}
