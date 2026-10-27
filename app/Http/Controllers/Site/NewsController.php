<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Support\OicNews;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

/**
 * Actualités (Actualites.dc.html), article (Article.dc.html) et hommage à M. Issoufou SIDIBÉ (ArticleHommage.dc.html).
 * Articles : table « articles » (administration), lus par App\Support\OicNews, comme dans la v3.
 * Réglages et textes : config/oic-content.php (« news », « tribute »).
 */
class NewsController extends Controller
{
    private const ACTIVE = 'Aucun';

    /**
     * Liste : article « À la une », puis les autres, filtrés par ?categorie= et ?q= (repli sans JavaScript ;
     * Alpine filtre ensuite sans rechargement) et paginés par ?page=.
     */
    public function index(Request $request): View
    {
        $content = config('oic-content.news');
        $categories = $content['categories'];
        $slugs = array_column($categories, 'slug');
        $category = in_array($request->query('categorie'), $slugs, true) ? $request->query('categorie') : $slugs[0];
        $categoryName = collect($categories)->firstWhere('slug', $category)['category'];
        $query = trim((string) $request->query('q', ''));
        $needle = self::normalize($query);

        $articles = collect(OicNews::all());
        $featured = $articles->firstWhere('featured', true);

        $cards = $articles->reject(fn (array $article): bool => $article['featured'])
            ->map(function (array $article) use ($categoryName, $needle): array {
                $search = self::normalize($article['title'].' '.$article['excerpt'].' '.$article['category']);

                return [
                    ...$article,
                    'search' => $search,
                    'visible' => ($categoryName === null || $article['category'] === $categoryName)
                        && ($needle === '' || str_contains($search, $needle)),
                ];
            })
            ->values();

        $perPage = (int) $content['per_page'];
        $lastPage = max(1, (int) ceil($cards->where('visible', true)->count() / $perPage));
        $page = min(max(1, (int) $request->query('page', 1)), $lastPage);

        return view('pages.news.index', [
            'active' => self::ACTIVE,
            'featured' => $featured,
            'categories' => $categories,
            'category' => $category,
            'query' => $query,
            'cards' => $cards->all(),
            // Index des cartes de la page affichée (rendu initial et repli sans JavaScript).
            'pageCards' => $cards->where('visible', true)->forPage($page, $perPage)->keys()->all(),
            'page' => $page,
            'lastPage' => $lastPage,
            'placeholderImage' => asset($content['placeholder_image']),
            'noResults' => $content['no_results'],
        ]);
    }

    /**
     * Article lu en base par son slug ; 404 s'il est absent ou non publié.
     * Articles liés : ceux choisis dans l'administration, à défaut les trois premiers autres articles (comme la v3).
     */
    public function show(string $slug): View
    {
        $article = OicNews::find($slug);

        abort_if($article === null, 404);

        $relatedSlugs = $article['article']['related']
            ?? collect(OicNews::all())->pluck('slug')->reject(fn (string $other): bool => $other === $slug)->take(3)->values()->all();

        return view('pages.news.show', [
            'active' => self::ACTIVE,
            'article' => $article,
            'content' => $article['article'],
            'related' => OicNews::many($relatedSlugs),
            'bodyPlaceholder' => config('oic-content.news.body_placeholder'),
            'placeholderImage' => asset(config('oic-content.news.placeholder_image')),
            'shareUrl' => route('news.show', ['slug' => $slug]),
        ]);
    }

    /** Hommage à M. Issoufou SIDIBÉ (ArticleHommage.dc.html) : la v3 n'en a pas, textes de la maquette. */
    public function tribute(): View
    {
        $content = config('oic-content.tribute');

        return view('pages.news.tribute', [
            'active' => self::ACTIVE,
            'tribute' => $content,
            'photos' => array_map(fn (array $photo): array => [
                'src' => asset($photo['src']),
                'format' => $photo['format'] ?? null,
            ], $content['photos']),
            'shareUrl' => route('news.tribute'),
        ]);
    }

    /** Texte de recherche : minuscules, sans accents (même traitement côté Alpine, oicSearch). */
    private static function normalize(string $text): string
    {
        return Str::of($text)->ascii()->lower()->squish()->toString();
    }
}
