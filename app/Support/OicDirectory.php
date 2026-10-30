<?php

namespace App\Support;

use App\Enums\SiteType;
use App\Models\Site;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Cache;

/**
 * Réseau d'implantations de l'OIC (table « sites », gérée dans l'administration) :
 * siège, délégations régionales, antennes et parcs de stationnement.
 *
 * Portage de la v3 (oic-v3/app/Support/OicDirectory.php). Les coordonnées du siège remplacent celles
 * de config('oic.contact') à chaque requête (middleware ApplyOicDirectory), si bien que l'en-tête,
 * le pied de page, l'accueil, la page Contact… affichent toujours les valeurs saisies dans l'administration.
 * Les chiffres du réseau (1 siège, 2 délégations, N antennes) sont calculés par counts().
 *
 * Le cache (Site::CACHE_KEY) est vidé par le modèle Site à chaque création, modification ou suppression.
 */
class OicDirectory
{
    /**
     * Implantations publiées, dans l'ordre de l'administration (mises en cache jusqu'à la prochaine modification).
     *
     * @return Collection<int, Site>
     */
    public static function sites(): Collection
    {
        // Le cache ne conserve que des tableaux (Laravel refuse de désérialiser des objets du cache).
        $rows = Cache::rememberForever(Site::CACHE_KEY, fn (): array => Site::query()->published()->ordered()->get()
            ->map(fn (Site $site): array => $site->getAttributes())
            ->all());

        return Site::hydrate($rows);
    }

    /**
     * @return Collection<int, Site>
     */
    public static function ofType(SiteType $type): Collection
    {
        return self::sites()->filter(fn (Site $site): bool => $site->type === $type)->values();
    }

    public static function headquarters(): ?Site
    {
        return self::ofType(SiteType::Headquarters)->first();
    }

    /**
     * Nombre d'implantations publiées par type (chiffres du réseau : accueil, Contact, Cartographie, Rendez-vous).
     *
     * @return array{headquarters: int, delegations: int, antennas: int, parks: int}
     */
    public static function counts(): array
    {
        return [
            'headquarters' => self::ofType(SiteType::Headquarters)->count(),
            'delegations' => self::ofType(SiteType::Delegation)->count(),
            'antennas' => self::ofType(SiteType::Antenna)->count(),
            'parks' => self::ofType(SiteType::Park)->count(),
        ];
    }

    /**
     * Noms des implantations d'un type, joints par « , » et « et » (« San Pedro et Bouaké »).
     */
    public static function names(SiteType $type): string
    {
        return self::ofType($type)->pluck('name')->join(', ', ' '.__('et').' ');
    }

    /**
     * Lieux proposés pour un rendez-vous (liste « Site OIC » et règle de validation) : siège, délégations
     * puis antennes publiées, par leur nom affiché (« Antenne — Korhogo »). Les parcs de stationnement
     * n'accueillent pas de rendez-vous ; les antennes encore sans nom (« [Antenne 22 à préciser] ») ne sont pas proposées.
     *
     * @return list<string>
     */
    public static function appointmentSites(): array
    {
        return collect([SiteType::Headquarters, SiteType::Delegation, SiteType::Antenna])
            ->flatMap(fn (SiteType $type) => self::ofType($type))
            ->reject(fn (Site $site): bool => str_starts_with($site->name, '['))
            ->map(fn (Site $site): string => $site->displayName())
            ->values()
            ->all();
    }

    /**
     * Textes de la configuration qui citent les chiffres du réseau (menu « Contact & Support »,
     * « L’OIC en bref », chiffres clés de l’histoire, FAQ).
     *
     * @var list<string>
     */
    private const FIGURE_KEYS = ['oic.menu', 'oic-content.missions.facts', 'oic-content.history.stats', 'oic-content.faq.themes'];

    /**
     * Repères remplacés par les chiffres du réseau dans les textes de FIGURE_KEYS (après leur traduction) :
     * :headquarters, :delegations, :antennas, :parks, :locations (siège + délégations + antennes)
     * et :delegation_names (« San Pedro et Bouaké »).
     *
     * @return array<string, string>
     */
    public static function figures(): array
    {
        $counts = self::counts();

        return [
            ':headquarters' => (string) $counts['headquarters'],
            ':delegations' => (string) $counts['delegations'],
            ':delegation_names' => self::names(SiteType::Delegation),
            ':antennas' => (string) $counts['antennas'],
            ':parks' => (string) $counts['parks'],
            ':locations' => (string) ($counts['headquarters'] + $counts['delegations'] + $counts['antennas']),
        ];
    }

    /**
     * Reporte les coordonnées du siège dans config('oic.contact') (aucun changement sans siège publié)
     * et les chiffres du réseau dans les textes de FIGURE_KEYS.
     * Clés de la version moderne : address, postal, city, phone, phone_href, email.
     */
    public static function applyToConfig(): void
    {
        $figures = self::figures();

        foreach (self::FIGURE_KEYS as $key) {
            $value = config($key);

            if (is_array($value)) {
                array_walk_recursive($value, function (mixed &$text) use ($figures): void {
                    if (is_string($text) && str_contains($text, ':')) {
                        $text = strtr($text, $figures);
                    }
                });

                config([$key => $value]);
            }
        }

        $headquarters = self::headquarters();

        if ($headquarters === null) {
            return;
        }

        $contact = config('oic.contact');
        $phone = $headquarters->phone ?: $contact['phone'];

        config([
            'oic.contact.city' => $headquarters->name ?: $contact['city'],
            'oic.contact.address' => $headquarters->address ?: $contact['address'],
            'oic.contact.postal' => $headquarters->postal_box ?: $contact['postal'],
            'oic.contact.phone' => $phone,
            'oic.contact.phone_href' => $headquarters->phone ? '+'.preg_replace('/\D/', '', $headquarters->phone) : $contact['phone_href'],
            'oic.contact.email' => $headquarters->email ?: $contact['email'],
        ]);
    }

    /**
     * Ligne d'information d'un site (adresse, téléphone, horaires), ou le texte de repli fourni.
     */
    public static function info(Site $site, string $fallback): string
    {
        $parts = array_filter([$site->address, $site->phone, $site->opening_hours]);

        return $parts !== [] ? implode(' · ', $parts) : ($site->description ? __($site->description) : $fallback);
    }
}
