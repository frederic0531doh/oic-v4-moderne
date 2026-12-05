<?php

namespace Database\Seeders;

use App\Models\Seminar;
use App\Support\Localization;
use Illuminate\Database\Seeder;

class SeminarSeeder extends Seeder
{
    /**
     * Sessions initiales, reprises de la v3 (database/seeders/data/contenus-initiaux.php « seminars »,
     * issu de oic-v3/config/oic-content.php seminars.sessions), sans date, avec une photo du site,
     * avec leur version anglaise quand lang/en.json la fournit.
     * Ne fait rien si des sessions existent déjà (elles se gèrent ensuite dans l'administration).
     */
    public function run(): void
    {
        if (Seminar::query()->exists()) {
            return;
        }

        $content = require __DIR__.'/data/contenus-initiaux.php';

        foreach ($content['seminars'] ?? [] as $index => $session) {
            $seminar = new Seminar([
                'kind' => $session['kind'],
                'title' => $session['title'],
                'place' => $session['place'],
                'audience' => $session['audience'] ?: null,
                'image' => $session['image'] ?? null,
                'image_alt' => $session['image_alt'] ?? null,
                'is_published' => true,
                'sort_order' => $index,
                'translations' => Localization::knownTranslations(['title' => $session['title'], 'audience' => $session['audience'] ?: null]),
            ]);
            $seminar->slug = $session['id'];
            $seminar->save();
        }
    }
}
