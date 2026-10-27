<?php

namespace App\Support;

use App\Models\Article;

/**
 * Accès aux actualités publiées (table « articles », gérée dans l'administration), source unique
 * de la liste des actualités, des pages article et, à terme, du bloc de l'accueil.
 *
 * Portage de la v3 (oic-v3/app/Support/OicNews.php) : mêmes méthodes, même forme de données
 * (Article::toPresentation(), complétée du lien et de l'URL de l'image).
 */
class OicNews
{
    /**
     * Tous les articles publiés, dans l'ordre défini dans l'administration, avec lien et image résolus.
     *
     * @return list<array<string, mixed>>
     */
    public static function all(): array
    {
        return Article::query()->published()->ordered()->get()
            ->map(fn (Article $article): array => self::present($article->toPresentation()))
            ->all();
    }

    /**
     * Articles affichés sur l'accueil (positions 1 à 3 choisies dans l'administration).
     *
     * @return list<array<string, mixed>>
     */
    public static function home(): array
    {
        return Article::query()->published()->whereNotNull('home_position')
            ->orderBy('home_position')
            ->limit(Article::HOME_SLOTS)
            ->get()
            ->map(fn (Article $article): array => self::present($article->toPresentation()))
            ->all();
    }

    /**
     * Article publié correspondant au slug, ou null s'il n'existe pas (ou n'est pas publié).
     *
     * @return array<string, mixed>|null
     */
    public static function find(string $slug): ?array
    {
        return collect(self::all())->firstWhere('slug', $slug);
    }

    /**
     * Articles correspondant aux slugs, dans l'ordre demandé (les slugs inconnus ou non publiés sont ignorés).
     *
     * @param  list<string>  $slugs
     * @return list<array<string, mixed>>
     */
    public static function many(array $slugs): array
    {
        $articles = collect(self::all())->keyBy('slug');

        return collect($slugs)->filter(fn (string $slug): bool => $articles->has($slug))
            ->map(fn (string $slug): array => $articles[$slug])
            ->values()
            ->all();
    }

    /**
     * Ajoute l'URL de l'article et l'URL de l'image (null sans photo).
     *
     * @param  array<string, mixed>  $article
     * @return array<string, mixed>
     */
    private static function present(array $article): array
    {
        return [
            ...$article,
            'href' => route('news.show', ['slug' => $article['slug']]),
            'image' => $article['image'] ? asset($article['image']) : null,
            'featured' => $article['featured'] ?? false,
        ];
    }
}
