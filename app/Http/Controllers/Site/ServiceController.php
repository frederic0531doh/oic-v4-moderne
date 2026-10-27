<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Seminar;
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

    /** SYSANEV (Sysanev.dc.html). La vidéo remplace les bénéfices (conservés dans la config), comme dans la v3. */
    public function sysanev(): View
    {
        $content = config('oic-content.sysanev');

        return view('pages.services.sysanev', [
            'active' => self::ACTIVE,
            'video' => $content['video'],
            'functions' => $content['functions'],
            'audiences' => $content['audiences'],
            'steps' => $content['steps'],
            'faq' => $content['faq'],
            'platformUrl' => config('oic.platforms.sysanev', '#'),
        ]);
    }

    /**
     * Séminaires & formations (Seminaires.dc.html). Sessions publiées et à venir de la base
     * (administration › Séminaires), comme dans la v3 ; profils et supports dans la config.
     */
    public function seminars(): View
    {
        $content = config('oic-content.seminars');

        return view('pages.services.seminars', [
            'active' => self::ACTIVE,
            'sessions' => Seminar::query()->published()->upcoming()->ordered()->get()
                ->map(fn (Seminar $seminar): array => $seminar->toPresentation())
                ->all(),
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
            // Résultat du suivi : ticket trouvé en base par tickets.track (FormController@trackTicket).
            'tracked' => session('tracked_ticket'),
        ]);
    }
}
