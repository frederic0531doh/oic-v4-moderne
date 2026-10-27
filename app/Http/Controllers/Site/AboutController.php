<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;

/** Rubrique « À propos ». Contenus : config/oic-content.php (clés « missions », « values », « history », « governance », « partners »). */
class AboutController extends Controller
{
    private const ACTIVE = 'À propos';

    /** Missions & Vision (Missions.dc.html). */
    public function missions(): View
    {
        $content = config('oic-content.missions');

        return view('pages.about.missions', [
            'active' => self::ACTIVE,
            'facts' => $content['facts'],
            'missions' => $content['missions'],
            'axes' => $content['axes'],
        ]);
    }

    /** Valeurs & Engagements (Valeurs.dc.html). */
    public function values(): View
    {
        $content = config('oic-content.values');

        return view('pages.about.values', [
            'active' => self::ACTIVE,
            'values' => $content['values'],
            'policies' => $content['policies'],
            'norms' => $content['norms'],
        ]);
    }

    /** Mot du Directeur Général (MotDG.dc.html) : texte fixe, dans la vue. */
    public function dg(): View
    {
        return view('pages.about.dg', ['active' => self::ACTIVE]);
    }

    /** Histoire & Chiffres clés (Histoire.dc.html) : film institutionnel (v3), frise, chiffres clés, distinctions. */
    public function history(): View
    {
        $content = config('oic-content.history');

        return view('pages.about.history', [
            'active' => self::ACTIVE,
            'film' => $content['film'],
            'timeline' => $content['timeline'],
            'stats' => $content['stats'],
            'awards' => $content['awards'],
        ]);
    }

    /** Gouvernance & Équipe dirigeante (Gouvernance.dc.html). */
    public function governance(): View
    {
        $content = config('oic-content.governance');

        return view('pages.about.governance', [
            'active' => self::ACTIVE,
            'departments' => $content['departments'],
            'directions' => $content['directions'],
            'instances' => $content['instances'],
        ]);
    }

    /** Partenaires & Institutions (Partenaires.dc.html). */
    public function partners(): View
    {
        $partners = collect(config('oic-content.partners.strategic'))->map(fn (array $partner) => [
            ...$partner,
            'logo' => $partner['logo'] ? asset($partner['logo']) : null,
        ])->all();

        return view('pages.about.partners', [
            'active' => self::ACTIVE,
            'partners' => $partners,
        ]);
    }
}
