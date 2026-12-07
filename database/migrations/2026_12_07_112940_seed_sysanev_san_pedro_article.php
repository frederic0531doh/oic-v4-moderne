<?php

use App\Models\Article;
use Database\Seeders\ArticleSeeder;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    /**
     * Ajoute aux bases déjà remplies les actualités publiées après le lancement du site
     * (database/seeders/data/actualites-ajoutees.php), dont l'article de l'AIP sur SYSANEV à San Pedro.
     * Une base vide est laissée à ArticleSeeder, qui pose d'abord les contenus initiaux.
     */
    public function up(): void
    {
        if (Article::query()->exists()) {
            (new ArticleSeeder)->seedAddedArticles();
        }
    }

    public function down(): void
    {
        // Données seulement : l'actualité se gère ensuite dans l'administration.
    }
};
