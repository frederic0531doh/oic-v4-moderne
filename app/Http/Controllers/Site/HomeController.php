<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;

/** Accueil moderne (AccueilModerne.dc.html). Contenus : config/oic-content.php (« home »). */
class HomeController extends Controller
{
    public function __invoke(): View
    {
        $content = config('oic-content.home');

        $link = fn (array $item): string => route($item['route'], $item['params'] ?? []);

        $slides = collect($content['slides'])->map(fn (array $slide) => [
            ...$slide,
            'image' => asset($slide['image']),
            'href' => $link($slide),
        ])->all();

        $services = collect($content['services'])->map(fn (array $service) => [
            ...$service,
            'href' => $link($service),
        ])->all();

        $news = collect($content['news'])->map(fn (array $item) => [
            ...$item,
            'image' => asset($item['image']),
            'href' => $link($item),
        ])->all();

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
                'on' => $item['label'] === 'Accueil',
            ];
        })->all();

        return view('pages.home', [
            'active' => 'Accueil',
            'menu' => $menu,
            'slides' => $slides,
            'tracks' => $content['tracks'],
            'ticker' => $content['ticker'],
            'services' => $services,
            'antennas' => $content['antennas'],
            'news' => $news,
        ]);
    }
}
