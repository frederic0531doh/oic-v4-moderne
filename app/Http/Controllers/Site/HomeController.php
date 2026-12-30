<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\HomeSlide;
use App\Support\Localization;
use App\Support\OicDirectory;
use App\Support\OicNews;
use Illuminate\Contracts\View\View;

/**
 * Accueil moderne (AccueilModerne.dc.html). Contenus : config/oic-content.php (« home »), diapositives du
 * bandeau gérées dans l'administration (HomeSlide), actualités placées
 * sur l'accueil dans l'administration (OicNews::home()) et chiffres du réseau calculés à partir des
 * implantations publiées (OicDirectory::counts()).
 */
class HomeController extends Controller
{
    public function __invoke(): View
    {
        $content = config('oic-content.home');
        $network = OicDirectory::counts();
        $figures = [':delegations' => $network['delegations'], ':antennas' => $network['antennas']];

        $link = fn (array $item): string => route($item['route'], $item['params'] ?? []);

        $slides = HomeSlide::query()->published()->ordered()->get()->map(function (HomeSlide $slide) use ($figures): array {
            $pdf = $slide->noticePath('file');
            $poster = $slide->noticePath('image');

            return [
                'eyebrow' => $slide->translated('eyebrow'),
                'title' => $slide->translated('title'),
                'subtitle' => strtr($slide->translated('subtitle'), $figures),
                'cta' => $slide->translated('cta'),
                'image' => asset($slide->image),
                'href' => $pdf ? asset($pdf) : Localization::localizeUrl($slide->url ?? '#'),
                'new_tab' => $pdf !== null || preg_match('#^https?://#i', (string) $slide->url) === 1,
                'poster' => $poster ? asset($poster) : null,
            ];
        })->all();

        $services = collect($content['services'])->map(fn (array $service) => [
            ...$service,
            'href' => $link($service),
        ])->all();

        // « À la une » : l'hommage en premier, puis les articles placés sur l'accueil dans l'administration,
        // dans la limite des 3 cartes de la maquette (Article::HOME_SLOTS).
        $tribute = $content['tribute_news'];
        $placeholder = asset(config('oic-content.news.placeholder_image'));
        $news = collect(OicNews::home())
            ->map(fn (array $article): array => [
                'href' => $article['href'],
                'image' => $article['image'] ?? $placeholder,
                'alt' => $article['image'] ? $article['image_alt'] : '',
                'cat' => $article['category'],
                'date' => $article['date'],
                'title' => $article['title'],
                'text' => $article['home_excerpt'] ?: $article['excerpt'],
            ])
            ->prepend([...$tribute, 'image' => asset($tribute['image']), 'href' => $link($tribute)])
            ->take(Article::HOME_SLOTS)
            ->values()
            ->all();

        // Menu flottant : même source que l'en-tête commun (config/oic.php, « menu »).
        $menu = collect(config('oic.menu', []))->map(function (array $item) {
            $children = collect($item['children'] ?? [])->map(fn (array $child) => [
                'label' => $child['label'],
                'description' => $child['description'] ?? null,
                'href' => route($child['route']),
            ])->all();

            return [
                'label' => $item['short'] ?? $item['label'],
                'href' => $children ? $children[0]['href'] : route($item['route']),
                'children' => $children,
                'on' => $item['label'] === __('Accueil'),
            ];
        })->all();

        return view('pages.home', [
            'active' => 'Accueil',
            'menu' => $menu,
            'slides' => $slides,
            'tracks' => $content['tracks'],
            'ticker' => array_map(fn (string $item): string => strtr($item, $figures), $content['ticker']),
            'services' => $services,
            // Un point par antenne publiée, dans la limite des 23 positions indicatives de la maquette.
            'antennas' => array_slice($content['antennas'], 0, $network['antennas']),
            'network' => $network,
            'news' => $news,
        ]);
    }
}
