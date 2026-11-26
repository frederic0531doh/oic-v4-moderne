<?php

namespace App\Http\Controllers\Site;

use App\Enums\SmePage;
use App\Http\Controllers\Controller;
use App\Models\SmeEntry;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

/**
 * Intranet du système de management d'entreprise (TDR « Intranet SME » du PSMP) : accès des agents aux
 * documents clés du SME dans le Cloud Maîtrise, en quatre pages (composantes, thèmes, processus, organisation).
 *
 * Mêmes pages pour tous, sans connexion : les documents restent protégés par les droits du Cloud.
 * Pages exclues du référencement (noindex, absentes du plan du site), en français uniquement.
 * Contenus : table « sme_entries », maintenue dans l'administration (Intranet SME).
 */
class IntranetController extends Controller
{
    private const ACTIVE = 'Aucun';

    /** Accueil de l'intranet : les quatre pages et le signalement des incidents. */
    public function index(): View
    {
        $counts = SmeEntry::query()->published()->selectRaw('page, count(*) as total')->groupBy('page')->pluck('total', 'page');

        return view('pages.intranet.index', [
            'active' => self::ACTIVE,
            'pages' => SmePage::cases(),
            'counts' => $counts,
            'incidentEmail' => self::incidentEmail(),
        ]);
    }

    /** Une page de l'intranet : ses éléments publiés, regroupés par section dans l'ordre défini. */
    public function show(SmePage $page): View
    {
        $sections = SmeEntry::query()->published()->where('page', $page)->ordered()->get()->groupBy('section');

        return view('pages.intranet.show', [
            'active' => self::ACTIVE,
            'page' => $page,
            'pages' => SmePage::cases(),
            'sections' => $sections,
            'incidentEmail' => self::incidentEmail(),
        ]);
    }

    /**
     * Lien permanent vers un document, un certificat ou une vidéo : redirige vers l'adresse saisie dans
     * l'administration. Ces liens peuvent être partagés (Teams, OS365) sans changer à chaque nouvelle version.
     */
    public function link(SmeEntry $entry, string $kind): RedirectResponse
    {
        $url = $entry->{SmeEntry::LINKS[$kind]};

        abort_if(! $entry->is_published || blank($url), 404);

        return redirect()->away($url);
    }

    private static function incidentEmail(): string
    {
        return config('oic.intranet.incident_email') ?: config('oic.contact.email');
    }
}
