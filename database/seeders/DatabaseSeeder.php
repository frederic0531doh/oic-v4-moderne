<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Compte d’administration, implantations, actualités et sessions de séminaires initiales du site
     * (repris de la v3). L’ancien compte de démonstration du kit (« Test User », test@example.com)
     * n’est plus créé : la connexion du kit est désactivée.
     */
    public function run(): void
    {
        $this->call([
            AdminUserSeeder::class,
            SiteSeeder::class,
            ArticleSeeder::class,
            SeminarSeeder::class,
            HomeSlideSeeder::class,
        ]);
    }
}
