<?php

namespace Database\Seeders;

use App\Models\Article;
use App\Support\Localization;
use Illuminate\Database\Seeder;

class ArticleSeeder extends Seeder
{
    /**
     * Actualités initiales, reprises de la v3 (database/seeders/data/contenus-initiaux.php :
     * « articles » et « home_news », issus de oic-v3/config/oic-content.php news.articles et home.news),
     * avec leur version anglaise quand lang/en.json la fournit. Elles ne sont posées que sur une base
     * sans actualité (elles se gèrent ensuite dans l'administration).
     * Puis les actualités ajoutées après le lancement (seedAddedArticles), chacune si son slug est absent.
     */
    public function run(): void
    {
        if (! Article::query()->exists()) {
            $this->seedInitialArticles();
        }

        $this->seedAddedArticles();
    }

    /**
     * Actualités de database/seeders/data/actualites-ajoutees.php absentes de la base (par slug) :
     * appelé par run() et par la migration qui les ajoute aux bases déjà remplies.
     */
    public function seedAddedArticles(): void
    {
        $articles = require __DIR__.'/data/actualites-ajoutees.php';

        foreach ($articles as $article) {
            if (Article::query()->where('slug', $article['slug'])->exists()) {
                continue;
            }

            Article::create($this->attributes($article, [
                'published_at' => $article['published_at'] ?? now(),
                'sort_order' => $article['sort_order'] ?? 0,
            ]));
        }
    }

    private function seedInitialArticles(): void
    {
        $content = require __DIR__.'/data/contenus-initiaux.php';
        $homeSlugs = $content['home_news'] ?? [];

        foreach ($content['articles'] ?? [] as $index => $article) {
            $homePosition = array_search($article['slug'], $homeSlugs, true);

            Article::create($this->attributes($article, [
                'home_position' => $homePosition === false ? null : $homePosition + 1,
                'published_at' => now(),
                'sort_order' => $index,
            ]));
        }
    }

    /**
     * Attributs d'une actualité décrite comme dans contenus-initiaux.php « articles » : version anglaise
     * fournie (« translations ») complétée par lang/en.json.
     *
     * @param  array<string, mixed>  $article
     * @param  array<string, mixed>  $overrides
     * @return array<string, mixed>
     */
    private function attributes(array $article, array $overrides): array
    {
        $details = $article['article'] ?? [];

        $french = [
            'title' => $article['title'],
            'date_label' => $article['date'],
            'excerpt' => $article['excerpt'],
            'home_excerpt' => $article['home_excerpt'] ?? null,
            'headline' => $details['title'] ?? null,
            'crumb' => $details['crumb'] ?? null,
            'reading_time' => $details['reading_time'] ?? null,
            'lead' => $details['lead'] ?? null,
            'body' => isset($details['body']) ? Article::textFromBlocks($details['body']) : null,
            'image_alt' => $details['image_alt'] ?? $article['image_alt'] ?: null,
            'image_caption' => $details['image_caption'] ?? null,
        ];

        $translations = Localization::knownTranslations($french) ?? [];

        foreach ($article['translations'] ?? [] as $locale => $values) {
            $translations[$locale] = [...$translations[$locale] ?? [], ...$values];
        }

        return [
            ...$french,
            'slug' => $article['slug'],
            'category' => $article['category'],
            'image' => $article['image'],
            'source_name' => $article['source']['name'] ?? null,
            'source_url' => $article['source']['url'] ?? null,
            'cta' => $details['cta'] ?? null,
            'related' => $details['related'] ?? null,
            'is_featured' => $article['featured'] ?? false,
            'home_position' => null,
            'is_published' => true,
            'translations' => Article::cleanTranslations($translations),
            ...$overrides,
        ];
    }
}
