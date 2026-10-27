<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

/** Rubrique « Données & Statistiques ». Contenus : config/oic-content.php (clés « indicators », « observatory »). */
class DataController extends Controller
{
    private const ACTIVE = 'Données & Statistiques';

    /** Indicateurs clés (Indicateurs.dc.html). */
    public function indicators(Request $request): View
    {
        $content = config('oic-content.indicators');
        $ids = array_column($content['modes'], 'id');

        // Onglet ouvert au chargement : ?mode= (repli sans JavaScript), sinon le premier mode.
        $mode = in_array($request->query('mode'), $ids, true) ? $request->query('mode') : $ids[0];

        return view('pages.data.indicators', [
            'active' => self::ACTIVE,
            'modes' => $content['modes'],
            'mode' => $mode,
            'periods' => $content['periods'],
            'placeholder' => $content['placeholder_value'],
            'exportUrl' => $content['export_url'],
        ]);
    }

    /** Observatoire logistique (Observatoire.dc.html). */
    public function observatory(): View
    {
        $content = config('oic-content.observatory');

        return view('pages.data.observatory', [
            'active' => self::ACTIVE,
            'features' => $content['features'],
            'sources' => $content['sources'],
            'portalUrl' => config('oic.platforms.observatoire', '#'),
        ]);
    }
}
