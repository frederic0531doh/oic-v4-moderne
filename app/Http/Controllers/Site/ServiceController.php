<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\PortalServiceContent;
use App\Models\Seminar;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

/** Rubrique « Services ». Contenus : config/oic-content.php (clés « portal », « sysanev », « ticketing », « seminars »). */
class ServiceController extends Controller
{
    private const ACTIVE = 'Services';

    /** Portail Chargeurs (PortailChargeurs.dc.html). */
    public function portal(): View
    {
        $content = PortalServiceContent::content();
        $siteHost = parse_url(url('/'), PHP_URL_HOST);

        $digital = collect($content['digital'])->map(function (array $offer) use ($siteHost): array {
            $href = $offer['url'] ?? config('oic.platforms.'.$offer['platform'], '#');

            return [
                ...$offer,
                'href' => $href,
                'isExternal' => $href !== '#' && parse_url($href, PHP_URL_HOST) !== $siteHost,
            ];
        })->all();

        $field = collect($content['field'])->map(function (array $offer) use ($siteHost): array {
            $href = $offer['url'] ?? route($offer['route']);
            $hrefHost = parse_url($href, PHP_URL_HOST);

            return [
                ...$offer,
                'href' => $href,
                'isExternal' => $href !== '#' && $hrefHost !== null && $hrefHost !== $siteHost,
            ];
        })->all();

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
     * Séminaires & formations (Seminaires.dc.html) : catalogue des formations publiées et à venir de la base
     * (administration › Séminaires), regroupées par axe de formation (Seminar::AXES, puis les sessions hors catalogue) ;
     * chacune mène à sa fiche et à sa page d'inscription. Contacts et supports dans la config.
     */
    public function seminars(): View
    {
        $sessions = Seminar::query()->published()->upcoming()->ordered()->get()
            ->map(fn (Seminar $seminar): array => $seminar->toPresentation());

        $groups = $sessions->groupBy(fn (array $session): int => $session['axis'] ?? PHP_INT_MAX)
            ->sortKeys()
            ->map(fn ($items, int $axis): array => [
                'id' => $axis === PHP_INT_MAX ? 'autres-sessions' : 'axe-'.$axis,
                'number' => $axis === PHP_INT_MAX ? null : sprintf('%02d', $axis),
                'name' => $axis === PHP_INT_MAX ? __('Autres sessions') : __(Seminar::AXES[$axis]),
                'sessions' => $items->values()->all(),
            ])
            ->values()
            ->all();

        return view('pages.services.seminars', [
            'active' => self::ACTIVE,
            'sessions' => $sessions->all(),
            'groups' => $groups,
            'video' => config('oic-content.seminars.video'),
            'contact' => config('oic-content.seminars.contact'),
            'materials' => config('oic-content.seminars.materials'),
        ]);
    }

    /**
     * Fiche d'une formation publiée : présentation, objectifs, programme et informations pratiques.
     * Une formation passée reste consultable, avec la mention « inscriptions closes ».
     */
    public function seminar(string $slug): View
    {
        return view('pages.services.seminar', [
            'active' => self::ACTIVE,
            'seminar' => $this->publishedSeminar($slug)->toDetail(),
        ]);
    }

    /**
     * Inscription à une formation à venir (envoi vers seminars.register). Formation passée : retour à sa fiche.
     */
    public function seminarRegistration(string $slug): View|RedirectResponse
    {
        $seminar = $this->publishedSeminar($slug);

        if ($seminar->isPast()) {
            return to_route('seminars.show', ['slug' => $slug]);
        }

        return view('pages.services.seminar-registration', [
            'active' => self::ACTIVE,
            'seminar' => $seminar->toDetail(),
            'profiles' => config('oic-content.seminars.profiles'),
        ]);
    }

    private function publishedSeminar(string $slug): Seminar
    {
        return Seminar::query()->published()->where('slug', $slug)->firstOrFail();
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
