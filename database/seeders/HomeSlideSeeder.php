<?php

namespace Database\Seeders;

use App\Models\HomeSlide;
use App\Support\Localization;
use Illuminate\Database\Seeder;
use Illuminate\Support\Arr;

class HomeSlideSeeder extends Seeder
{
    /**
     * Diapositives initiales de l'accueil (database/seeders/data/diapositives-accueil.php), avec leur
     * version anglaise reprise de lang/en.json. Ne fait rien si des diapositives existent déjà
     * (elles se gèrent ensuite dans l'administration).
     */
    public function run(): void
    {
        if (HomeSlide::query()->exists()) {
            return;
        }

        foreach (require __DIR__.'/data/diapositives-accueil.php' as $index => $slide) {
            HomeSlide::create([
                ...$slide,
                'sort_order' => ($index + 1) * 10,
                'translations' => Localization::knownTranslations(Arr::only($slide, HomeSlide::translatableAttributes())),
            ]);
        }
    }
}
