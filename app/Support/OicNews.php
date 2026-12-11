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
     * Actualités publiées, au format des documents du chatbot (App\Support\OicDocumentSearch) :
     * une section « ## » par article (version française), précédée de la liste des actualités.
     * Le chatbot les lit ainsi à jour, sans fichier à maintenir quand une actualité change dans l'administration.
     */
    public static function chatbotDocument(): string
    {
        // Les articles encore à rédiger (titre « [À compléter] » de la maquette) ne sont pas repris.
        $articles = Article::query()->published()->orderByDesc('published_at')->orderByDesc('id')->get()
            ->reject(fn (Article $article): bool => str_starts_with(trim($article->title), '['))
            ->values();

        $updatedAt = $articles->max('updated_at');
        $document = "---\n"
            ."titre: Actualités publiées sur le site de l'Office Ivoirien des Chargeurs\n"
            ."court: Actualités du site\n"
            .'version: '.($updatedAt ? $updatedAt->format('d/m/Y') : now()->format('d/m/Y'))."\n"
            ."classification: Non classifié\n"
            ."remarque: Les articles repris d'un média (Agence Ivoirienne de Presse…) rapportent les propos des intervenants cités.\n"
            ."---\n\n";

        $document .= "## Actualités : liste des actualités et communiqués publiés, des plus récents aux plus anciens\n"
            .'Source : '.route('news.index')."\n"
            .$articles->map(fn (Article $article): string => sprintf(
                '- %s (%s) : « %s » – %s',
                $article->date_label,
                $article->category,
                $article->title,
                $article->excerpt,
            ))->implode("\n")."\n";

        foreach ($articles as $article) {
            // Un intertitre « ## » du corps couperait la section : il devient une ligne de texte.
            $body = preg_replace('/^#+\s*/m', '', (string) $article->body);

            $document .= "\n## ".$article->category.' – '.$article->date_label.' : '.($article->headline ?: $article->title)."\n"
                .'Source : '.route('news.show', ['slug' => $article->slug])
                .($article->source_name ? ' (article repris de : '.$article->source_name.')' : '')."\n"
                .trim(implode("\n\n", array_filter([$article->lead ?: $article->excerpt, $body])))."\n";
        }

        return $document;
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
