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
     * avec leur version anglaise quand lang/en.json la fournit.
     * Ne fait rien si des actualités existent déjà (elles se gèrent ensuite dans l'administration).
     */
    public function run(): void
    {
        if (Article::query()->exists()) {
            return;
        }

        $content = require __DIR__.'/data/contenus-initiaux.php';
        $homeSlugs = $content['home_news'] ?? [];

        foreach ($content['articles'] ?? [] as $index => $article) {
            $details = $article['article'] ?? [];
            $homePosition = array_search($article['slug'], $homeSlugs, true);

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

            Article::create([
                'slug' => $article['slug'],
                'category' => $article['category'],
                'date_label' => $article['date'],
                'title' => $article['title'],
                'headline' => $details['title'] ?? null,
                'crumb' => $details['crumb'] ?? null,
                'excerpt' => $article['excerpt'],
                'home_excerpt' => $article['home_excerpt'] ?? null,
                'lead' => $details['lead'] ?? null,
                'body' => isset($details['body']) ? Article::textFromBlocks($details['body']) : null,
                'reading_time' => $details['reading_time'] ?? null,
                'image' => $article['image'],
                'image_alt' => $details['image_alt'] ?? $article['image_alt'] ?: null,
                'image_caption' => $details['image_caption'] ?? null,
                'cta' => $details['cta'] ?? null,
                'related' => $details['related'] ?? null,
                'is_featured' => $article['featured'] ?? false,
                'home_position' => $homePosition === false ? null : $homePosition + 1,
                'is_published' => true,
                'published_at' => now(),
                'sort_order' => $index,
                'translations' => Localization::knownTranslations($french),
            ]);
        }
    }
}
