<?php

namespace App\Support;

use App\Models\Article;
use Illuminate\Http\Request;
use Illuminate\Routing\Route;
use Illuminate\Support\Carbon;
use Symfony\Component\HttpKernel\Exception\HttpException;

/**
 * Langues du site public (français par défaut, anglais sous le préfixe /en), portage de la v3
 * (oic-v3/app/Support/Localization.php).
 *
 * Les routes publiques sont enregistrées deux fois (routes/web.php) : à la racine en français,
 * puis sous /en avec le préfixe de nom « en. ». App\Routing\LocalizedUrlGenerator choisit la
 * version de la langue courante : route('contact.index') donne /contact en français et
 * /en/contact en anglais. L'administration n'existe qu'en français.
 *
 * Textes : chaînes françaises passées à __() et traduites dans lang/en.json (repris de la v3) ;
 * contenus de config/oic.php et config/oic-content.php traduits par self::translateConfig().
 * Un texte sans traduction reste en français (liste : docs/oic/traductions-manquantes.md).
 */
class Localization
{
    public const DEFAULT = 'fr';

    /**
     * Clé du conteneur où sont gardés les contenus français de la configuration.
     */
    private const ORIGINALS = 'oic.localization.originals';

    /**
     * Langues proposées, dans l'ordre du sélecteur de l'en-tête (identiques à config('oic.locales')).
     *
     * @var list<string>
     */
    public const LOCALES = ['fr', 'en'];

    /**
     * Clés de config/oic-content.php et config/oic.php qui ne sont pas des textes à traduire
     * (liens, fichiers, identifiants, valeurs comparées par le code).
     *
     * @var list<string>
     */
    private const TECHNICAL_KEYS = [
        'route', 'params', 'platform', 'href', 'url', 'src', 'image', 'logo', 'file', 'poster', 'captions',
        'photo', 'slug', 'id', 'category', 'format', 'code', 'iso', 'tone', 'sigle', 'number', 'year',
        'afnor_url', 'export_url', 'csr_report_url', 'ethics_code_url', 'press_kit_url', 'placeholder_image',
        'slots', 'default_slot', 'days_count', 'per_page', 'related',
        // Clés propres à la version moderne.
        'locales', 'default_locale', 'forms_recipient', 'span', 'icon', 'portrait', 'coordinates', 'antennas',
    ];

    /**
     * Listes dont les valeurs sont envoyées par les formulaires ou comparées par le code : elles
     * restent en français (l'administration et les demandes enregistrées aussi) et les vues
     * traduisent seulement leur libellé avec __().
     *
     * @var list<string>
     */
    private const CANONICAL_PATHS = [
        'oic-content.ticketing',
        'oic-content.seminars.profiles',
        'oic-content.contact.subjects',
        'oic-content.appointment.services',
        'oic-content.transparency.report_kinds',
        'oic-content.careers.domains',
        'oic-content.careers.contracts',
        'oic.contact',
        'oic.platforms',
    ];

    /**
     * Options d'une liste canonique pour un <select> : valeur française => libellé traduit.
     *
     * @param  list<string>  $values
     * @return array<string, string>
     */
    public static function options(array $values): array
    {
        return collect($values)->mapWithKeys(fn (string $value): array => [$value => __($value)])->all();
    }

    /**
     * Traductions connues (lang/<langue>.json) des champs d'un contenu français, pour préremplir
     * « translations » des contenus initiaux (seeders). Les corps d'article sont traduits bloc par bloc.
     *
     * @param  array<string, string|null>  $attributes
     * @return array<string, array<string, string>>|null
     */
    public static function knownTranslations(array $attributes): ?array
    {
        $translations = [];

        foreach (self::LOCALES as $locale) {
            if (self::isDefault($locale)) {
                continue;
            }

            foreach ($attributes as $attribute => $text) {
                if (blank($text)) {
                    continue;
                }

                if ($attribute === 'body') {
                    $blocks = Article::blocksFromText($text);
                    $translated = array_map(fn (array $block): ?string => trans()->hasForLocale($block['text'], $locale) ? __($block['text'], [], $locale) : null, $blocks);

                    if (! in_array(null, $translated, true)) {
                        $translations[$locale][$attribute] = Article::textFromBlocks(array_map(fn (array $block, string $text): array => [...$block, 'text' => $text], $blocks, $translated));
                    }
                } elseif (trans()->hasForLocale($text, $locale)) {
                    $translations[$locale][$attribute] = __($text, [], $locale);
                }
            }
        }

        return $translations ?: null;
    }

    public static function isDefault(?string $locale = null): bool
    {
        return ($locale ?? app()->getLocale()) === self::DEFAULT;
    }

    /**
     * Langue d'une requête : « en » sous /en, sinon le français (dont l'administration).
     */
    public static function fromRequest(Request $request): string
    {
        $segment = $request->segment(1);

        return in_array($segment, self::LOCALES, true) && $segment !== self::DEFAULT ? $segment : self::DEFAULT;
    }

    /**
     * Applique une langue à l'application (textes, dates, contenus de la configuration).
     */
    public static function apply(string $locale): void
    {
        app()->setLocale($locale);
        Carbon::setLocale($locale);
        self::translateConfig();
    }

    /**
     * Nom de la route d'une langue (« contact.index » → « en.contact.index »).
     */
    public static function routeName(string $name, string $locale): string
    {
        $base = self::baseRouteName($name);

        return $locale === self::DEFAULT ? $base : $locale.'.'.$base;
    }

    /**
     * Nom d'une route sans son préfixe de langue.
     */
    public static function baseRouteName(string $name): string
    {
        foreach (self::LOCALES as $locale) {
            if ($locale !== self::DEFAULT && str_starts_with($name, $locale.'.')) {
                return substr($name, strlen($locale) + 1);
            }
        }

        return $name;
    }

    /**
     * Adresse de la page courante dans chaque langue (sélecteur FR | EN, balises hreflang),
     * paramètres et requête conservés ; à défaut de route publique, l'accueil de la langue.
     *
     * @return array<string, string>
     */
    public static function alternates(?Request $request = null): array
    {
        $request ??= request();
        $route = $request->route();
        $urls = [];

        foreach (self::LOCALES as $locale) {
            $urls[$locale] = self::urlFor($locale, $route instanceof Route ? $route : null, $request);
        }

        return $urls;
    }

    /**
     * Adresse d'une page du site (par exemple la page précédente) dans la langue demandée,
     * pour l'ancienne route POST « langue » ; l'accueil de la langue si l'adresse n'est pas une page publique.
     */
    public static function switchUrl(?string $url, string $locale): string
    {
        $routes = app('router')->getRoutes();
        $home = app('url')->toRoute($routes->getByName(self::routeName('home', $locale)), [], true);

        if (blank($url) || parse_url($url, PHP_URL_HOST) !== request()->getHost()) {
            return $home;
        }

        $request = Request::create($url);

        try {
            $route = $routes->match($request);
        } catch (HttpException) {
            return $home;
        }

        $request->setRouteResolver(fn (): Route => $route);

        return self::urlFor($locale, $route, $request);
    }

    /**
     * Lien saisi dans l'administration : un chemin interne du site s'ouvre dans la langue courante
     * (« /contact » → /en/contact) ; fichiers et URL complètes restent inchangés.
     */
    public static function localizeUrl(string $url): string
    {
        if (! str_starts_with($url, '/')) {
            return $url;
        }

        [$path, $fragment] = [...explode('#', $url, 2), null];
        $request = Request::create(app('url')->to($path));

        try {
            $route = app('router')->getRoutes()->match($request);
        } catch (HttpException) {
            return url($url);
        }

        $locale = app()->getLocale();

        if (self::isDefault() || ! app('router')->has(self::routeName((string) $route->getName(), $locale))) {
            return url($url);
        }

        return self::urlFor($locale, $route, $request).($fragment === null ? '' : '#'.$fragment);
    }

    private static function urlFor(string $locale, ?Route $route, Request $request): string
    {
        $routes = app('router')->getRoutes();
        $name = $route?->getName();
        $target = $name === null ? null : $routes->getByName(self::routeName($name, $locale));

        // toRoute() et non route() : la langue visée, pas celle de la page (LocalizedUrlGenerator).
        if ($target === null || ! in_array('GET', $route->methods(), true)) {
            return app('url')->toRoute($routes->getByName(self::routeName('home', $locale)), [], true);
        }

        $url = app('url')->toRoute($target, $route->parameters(), true);
        $query = $request->getQueryString();

        return $query ? $url.'?'.$query : $url;
    }

    /**
     * Applique la langue courante aux contenus de config/oic.php et config/oic-content.php :
     * chaque texte passe par __() (traductions de lang/en.json), sauf les clés techniques
     * et les listes canoniques ci-dessus. Sans effet en français.
     */
    public static function translateConfig(): void
    {
        $roots = ['oic', 'oic-content'];

        // Les textes français d'origine sont conservés pour une requête suivante dans la même
        // application (tests) : une page française après une page anglaise retrouve le français.
        if (! app()->bound(self::ORIGINALS)) {
            if (self::isDefault()) {
                return;
            }

            app()->instance(self::ORIGINALS, array_combine($roots, array_map(fn (string $root): array => config($root, []), $roots)));
        }

        foreach (app(self::ORIGINALS) as $root => $original) {
            config([$root => self::isDefault() ? $original : self::translateTree($original, $root)]);
        }
    }

    /**
     * @param  array<array-key, mixed>  $tree
     * @return array<array-key, mixed>
     */
    private static function translateTree(array $tree, string $path): array
    {
        foreach ($tree as $key => $value) {
            $childPath = $path.'.'.$key;

            if (in_array($childPath, self::CANONICAL_PATHS, true) || (is_string($key) && in_array($key, self::TECHNICAL_KEYS, true))) {
                continue;
            }

            if (is_array($value)) {
                $tree[$key] = self::translateTree($value, $childPath);

                // Menu (config('oic.menu')) : un libellé court sans traduction (« Données ») cède la place
                // au libellé complet traduit (« Données & Statistiques » → « Data & Statistics », v3).
                if (isset($value['short'], $value['label']) && ! trans()->hasForLocale($value['short'], app()->getLocale())) {
                    $tree[$key]['short'] = $tree[$key]['label'];
                }
            } elseif (is_string($value) && $value !== '') {
                // Un texte d'un seul mot comme « OIC » désigne aussi un fichier de lang/ (lang/fr/oic.php) :
                // __() renvoie alors un tableau, et le texte reste tel quel.
                $translated = __($value);
                $tree[$key] = is_string($translated) ? $translated : $value;
            }
        }

        return $tree;
    }
}
