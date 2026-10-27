<?php

namespace App\Http\Controllers\Site;

use App\Enums\SiteType;
use App\Http\Controllers\Controller;
use App\Models\Site;
use App\Support\OicDirectory;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Carbon;

/**
 * Rubrique « Contact & Support ». Contenus : config/oic-content.php (clés « contact », « appointment », « map »)
 * et implantations publiées de l'administration (App\Support\OicDirectory), comme dans la v3.
 * Les coordonnées du siège sont reportées dans config('oic.contact') par le middleware ApplyOicDirectory.
 */
class ContactController extends Controller
{
    private const ACTIVE = 'Contact & Support';

    /** Abréviations de la maquette (RendezVous.dc.html, tableaux « dows » et « months »). */
    private const DOWS = ['Dim.', 'Lun.', 'Mar.', 'Mer.', 'Jeu.', 'Ven.', 'Sam.'];

    private const MONTHS = ['janv.', 'févr.', 'mars', 'avr.', 'mai', 'juin', 'juil.', 'août', 'sept.', 'oct.', 'nov.', 'déc.'];

    /** Clé du filtre de la Cartographie (config('oic-content.map.filters')) pour chaque type d'implantation. */
    private const MAP_FILTERS = [
        'siege' => 'siege',
        'delegation' => 'delegations',
        'antenne' => 'antennes',
        'parc' => 'parcs',
    ];

    /** Nous contacter (Contact.dc.html). */
    public function index(): View
    {
        $content = config('oic-content.contact');

        return view('pages.contact.index', [
            'active' => self::ACTIVE,
            'network' => OicDirectory::counts(),
            'delegations' => OicDirectory::ofType(SiteType::Delegation)
                ->map(fn (Site $site): array => ['city' => $site->name, 'info' => OicDirectory::info($site, $content['delegation_placeholder'])])
                ->all(),
            'whatsapp' => $content['whatsapp'],
            'subjects' => $content['subjects'],
        ]);
    }

    /** Rendez-vous en ligne (RendezVous.dc.html). */
    public function appointment(): View
    {
        $content = config('oic-content.appointment');

        // Jours ouvrés proposés à partir du lendemain, comme la v3 (la maquette part d'une date fixe de démonstration).
        // Les disponibilités réelles seront fournies par l'agenda de l'OIC.
        $days = [];
        $date = Carbon::tomorrow();
        while (count($days) < $content['days']) {
            if (! $date->isWeekend()) {
                $days[] = [
                    'value' => $date->toDateString(),
                    'dow' => self::DOWS[$date->dayOfWeek],
                    'label' => $date->day.' '.self::MONTHS[$date->month - 1],
                    'year' => $date->year,
                ];
            }
            $date = $date->copy()->addDay();
        }

        return view('pages.contact.appointment', [
            'active' => self::ACTIVE,
            'network' => OicDirectory::counts(),
            'services' => $content['services'],
            'sites' => OicDirectory::appointmentSites(),
            'slots' => $content['slots'],
            'days' => $days,
            'default' => $content['default'],
            'openingHours' => $content['opening_hours'],
        ]);
    }

    /** Cartographie OIC (Cartographie.dc.html). */
    public function map(): View
    {
        $content = config('oic-content.map');
        $network = OicDirectory::counts();
        $sites = $this->mapSites($content);

        // Chiffres clés calculés à partir des implantations publiées.
        $values = ['siege' => $network['headquarters'], 'delegations' => $network['delegations'], 'antennes' => $network['antennas'], 'parcs' => $network['parks']];
        $stats = collect($content['stats'])->map(fn (array $stat, string $key): array => [
            'value' => (string) $values[$key],
            'unit' => $stat['unit'],
            'label' => $stat['label'] ?? OicDirectory::names(SiteType::Delegation),
        ])->values()->all();

        // Nombre de sites par filtre, pour le compteur « N sites ».
        $counts = collect($content['filters'])
            ->map(fn (string $label, string $key) => $key === 'tous'
                ? count($sites)
                : count(array_filter($sites, fn (array $site) => $site['type'] === $key)))
            ->all();

        // Note sous la liste : antennes nommées et antennes encore entre crochets.
        $antennas = OicDirectory::ofType(SiteType::Antenna);
        $unnamed = $antennas->filter(fn (Site $site): bool => str_starts_with($site->name, '['))->count();
        $note = $unnamed > 0
            ? strtr($content['note'], [':named' => $antennas->count() - $unnamed, ':unnamed' => $unnamed])
            : $content['note_all_named'];

        return view('pages.contact.map', [
            'active' => self::ACTIVE,
            'network' => $network,
            'stats' => $stats,
            'filters' => $content['filters'],
            'sites' => $sites,
            'counts' => $counts,
            'note' => $note,
            'approximate' => collect($sites)->contains('approximate', true),
        ]);
    }

    /**
     * Sites de la cartographie (implantations publiées), dans l'ordre de la v3 : siège, délégations, parcs, puis antennes.
     * « position » : [latitude, longitude] de la base, à défaut celle de config('oic-content.map.coordinates'), ou null.
     *
     * @param  array<string, mixed>  $content
     * @return list<array{type: string, label: string, color: string, name: string, info: string, position: array{0: float, 1: float}|null, approximate: bool}>
     */
    private function mapSites(array $content): array
    {
        $contact = config('oic.contact');
        $fallbacks = [
            SiteType::Headquarters->value => $contact['address'].' · '.$contact['phone'],
            SiteType::Delegation->value => $content['delegation_placeholder'],
            SiteType::Park->value => '',
            SiteType::Antenna->value => $content['antenna_placeholder'],
        ];

        return collect([SiteType::Headquarters, SiteType::Delegation, SiteType::Park, SiteType::Antenna])
            ->flatMap(fn (SiteType $type) => OicDirectory::ofType($type))
            ->map(function (Site $site) use ($content, $fallbacks): array {
                $key = $site->type === SiteType::Headquarters ? 'Siège' : $site->name;
                $fallback = $content['coordinates'][$key] ?? null;

                $type = self::MAP_FILTERS[$site->type->value];

                return [
                    'type' => $type,
                    // Libellé du filtre (traduit avec la configuration) et couleur du marqueur (variable CSS), comme la v3.
                    'label' => $content['filters'][$type] ?? $type,
                    'color' => $site->type->mapColor(),
                    'name' => $site->displayName(),
                    'info' => OicDirectory::info($site, $fallbacks[$site->type->value]),
                    'position' => $site->position() ?? ($fallback ? [(float) $fallback[0], (float) $fallback[1]] : null),
                    // Position de repli (approximative) de config('oic-content.map.coordinates').
                    'approximate' => $site->position() === null && $fallback !== null,
                ];
            })
            ->values()
            ->all();
    }
}
