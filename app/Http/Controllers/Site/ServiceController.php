<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;

/** Rubrique « Services ». Contenus : config/oic-content.php (clés « portal », « sysanev », « ticketing », « seminars »). */
class ServiceController extends Controller
{
    private const ACTIVE = 'Services';

    /** Portail Chargeurs (PortailChargeurs.dc.html). */
    public function portal(): View
    {
        $content = config('oic-content.portal');

        $digital = collect($content['digital'])->map(fn (array $offer) => [
            ...$offer,
            'href' => config('oic.platforms.'.$offer['platform'], '#'),
        ])->all();

        $field = collect($content['field'])->map(fn (array $offer) => [
            ...$offer,
            'href' => route($offer['route']),
        ])->all();

        return view('pages.services.portal', [
            'active' => self::ACTIVE,
            'digital' => $digital,
            'field' => $field,
            'forms' => $content['forms'],
        ]);
    }

    /** SYSANEV (Sysanev.dc.html). */
    public function sysanev(): View
    {
        return view('pages.services.sysanev', [
            'active' => self::ACTIVE,
            'faq' => config('oic-content.sysanev.faq'),
            'platformUrl' => config('oic.platforms.sysanev', '#'),
        ]);
    }

    /** Séminaires & formations (Seminaires.dc.html). */
    public function seminars(): View
    {
        $content = config('oic-content.seminars');

        return view('pages.services.seminars', [
            'active' => self::ACTIVE,
            'sessions' => $content['sessions'],
            'profiles' => $content['profiles'],
            'materials' => $content['materials'],
        ]);
    }

    /** Ticketing & Support (Ticketing.dc.html). */
    public function ticketing(): View
    {
        $content = config('oic-content.ticketing');

        // Onglet ouvert au chargement : « Suivre un ticket » après une recherche (numéro saisi ou erreur).
        $tab = (old('numero') !== null || session('errors')?->has('numero')) ? 'track' : 'create';

        return view('pages.services.ticketing', [
            'active' => self::ACTIVE,
            'services' => $content['services'],
            'kinds' => $content['kinds'],
            'steps' => $content['steps'],
            'tab' => $tab,
            // Résultat du suivi : fourni par tickets.track quand le suivi réel sera branché (aucun résultat simulé).
            'tracked' => session('tracked_ticket'),
        ]);
    }
}
