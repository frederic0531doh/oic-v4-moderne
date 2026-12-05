<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Seminar;
use App\Support\Localization;
use Carbon\CarbonInterface;
use Illuminate\Http\Response;

/**
 * Référencement : plan du site (/sitemap.xml) et consignes aux robots (/robots.txt).
 * Le plan liste chaque page publique dans toutes les langues (balises hreflang), ainsi que les rubriques
 * des informations légales et les articles publiés (table « articles »).
 */
class SeoController extends Controller
{
    /**
     * Pages publiques sans paramètre, avec leur priorité et leur fréquence de mise à jour.
     *
     * @var array<string, array{priority: string, changefreq: string}>
     */
    private const PAGES = [
        'home' => ['priority' => '1.0', 'changefreq' => 'weekly'],
        'about.missions' => ['priority' => '0.8', 'changefreq' => 'monthly'],
        'about.values' => ['priority' => '0.7', 'changefreq' => 'monthly'],
        'about.dg' => ['priority' => '0.7', 'changefreq' => 'monthly'],
        'about.history' => ['priority' => '0.7', 'changefreq' => 'monthly'],
        'about.governance' => ['priority' => '0.7', 'changefreq' => 'monthly'],
        'about.partners' => ['priority' => '0.6', 'changefreq' => 'monthly'],
        'services.portal' => ['priority' => '0.8', 'changefreq' => 'monthly'],
        'services.sysanev' => ['priority' => '0.8', 'changefreq' => 'monthly'],
        'services.seminars' => ['priority' => '0.7', 'changefreq' => 'monthly'],
        'services.ticketing' => ['priority' => '0.6', 'changefreq' => 'monthly'],
        'data.indicators' => ['priority' => '0.8', 'changefreq' => 'weekly'],
        'data.observatory' => ['priority' => '0.7', 'changefreq' => 'weekly'],
        'resources.docs' => ['priority' => '0.7', 'changefreq' => 'monthly'],
        'resources.faq' => ['priority' => '0.6', 'changefreq' => 'monthly'],
        'contact.index' => ['priority' => '0.7', 'changefreq' => 'yearly'],
        'contact.appointment' => ['priority' => '0.5', 'changefreq' => 'yearly'],
        'contact.map' => ['priority' => '0.6', 'changefreq' => 'monthly'],
        'news.index' => ['priority' => '0.9', 'changefreq' => 'daily'],
        'news.tribute' => ['priority' => '0.5', 'changefreq' => 'yearly'],
        'press' => ['priority' => '0.6', 'changefreq' => 'monthly'],
        'transparency' => ['priority' => '0.6', 'changefreq' => 'monthly'],
        'careers' => ['priority' => '0.6', 'changefreq' => 'weekly'],
    ];

    /** Plan du site au format XML (protocole sitemaps.org, avec les variantes de langue). */
    public function sitemap(): Response
    {
        $entries = [];

        foreach (self::PAGES as $name => $settings) {
            $entries[] = $this->entry($name, [], $settings['priority'], $settings['changefreq']);
        }

        foreach (array_keys(config('oic.legal_sections', [])) as $section) {
            $entries[] = $this->entry('legal', ['section' => $section], '0.3', 'yearly');
        }

        Article::query()->published()->ordered()->get(['slug', 'published_at', 'updated_at'])
            ->each(function (Article $article) use (&$entries): void {
                $entries[] = $this->entry('news.show', ['slug' => $article->slug], '0.7', 'monthly', $article->updated_at ?? $article->published_at);
            });

        // Fiches des formations à venir (les pages d'inscription ne sont pas référencées).
        Seminar::query()->published()->upcoming()->ordered()->get(['slug', 'updated_at'])
            ->each(function (Seminar $seminar) use (&$entries): void {
                $entries[] = $this->entry('seminars.show', ['slug' => $seminar->slug], '0.6', 'monthly', $seminar->updated_at);
            });

        return response()
            ->view('seo.sitemap', ['entries' => $entries])
            ->header('Content-Type', 'application/xml; charset=UTF-8');
    }

    /** Consignes aux robots : tout le site public, sauf l'administration, et l'adresse du plan du site. */
    public function robots(): Response
    {
        $lines = [
            'User-agent: *',
            'Disallow: /admin',
            '',
            'Sitemap: '.url('sitemap.xml'),
        ];

        return response(implode("\n", $lines)."\n")->header('Content-Type', 'text/plain; charset=UTF-8');
    }

    /**
     * Une entrée par langue est produite par la vue ; chacune reprend toutes les variantes (hreflang).
     *
     * @param  array<string, string>  $parameters
     * @return array{alternates: array<string, string>, priority: string, changefreq: string, lastmod: ?string}
     */
    private function entry(string $name, array $parameters, string $priority, string $changefreq, ?CarbonInterface $lastModified = null): array
    {
        $routes = app('router')->getRoutes();
        $alternates = [];

        // toRoute() et non route() : l'adresse de chaque langue, quelle que soit la langue courante.
        foreach (Localization::LOCALES as $locale) {
            $alternates[$locale] = app('url')->toRoute($routes->getByName(Localization::routeName($name, $locale)), $parameters, true);
        }

        return [
            'alternates' => $alternates,
            'priority' => $priority,
            'changefreq' => $changefreq,
            'lastmod' => $lastModified?->toAtomString(),
        ];
    }
}
