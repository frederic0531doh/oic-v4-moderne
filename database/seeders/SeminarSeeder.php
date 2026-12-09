<?php

namespace Database\Seeders;

use App\Models\Seminar;
use Illuminate\Database\Seeder;

class SeminarSeeder extends Seeder
{
    /**
     * Sessions d'exemple de la v3 (oic-v3/config/oic-content.php seminars.sessions), remplacées par les modules.
     *
     * @var list<string>
     */
    public const V3_EXAMPLES = ['commerce-international', 'bsc-dut', 'sysanev', 'logistique-durable'];

    /**
     * Photo de chaque axe de formation (clés de Seminar::AXES), chemins relatifs à public/.
     *
     * @var array<int, array{0: string, 1: string}>
     */
    private const AXIS_IMAGES = [
        1 => ['images/oic/photos/seminaire-formation.jpg', 'Séminaire de formation de l’OIC'],
        2 => ['images/oic/photos/port-abidjan.jpg', 'Port autonome d’Abidjan'],
        3 => ['images/oic/photos/port-grue.jpg', 'Grue de manutention au port'],
        4 => ['images/oic/photos/dut-camion-conteneur.jpg', 'Camion transportant un conteneur'],
        5 => ['images/oic/photos/logistique-durable.jpg', 'Logistique durable'],
    ];

    /**
     * Modules de formation de l'OIC (database/seeders/data/modules-formation.php), sans date ni lieu,
     * avec la photo de leur axe et la version anglaise du titre et de la problématique.
     * Ne fait rien si des sessions existent déjà (elles se gèrent ensuite dans l'administration).
     */
    public function run(): void
    {
        if (Seminar::query()->exists()) {
            return;
        }

        $this->seedTrainingModules();
    }

    /**
     * Ajoute les modules absents (identifiés par leur slug) ; masque au besoin les sessions d'exemple de la v3.
     */
    public function seedTrainingModules(bool $hideV3Examples = false): void
    {
        if ($hideV3Examples) {
            Seminar::query()->whereIn('slug', self::V3_EXAMPLES)->update(['is_published' => false]);
        }

        $modules = require __DIR__.'/data/modules-formation.php';

        foreach ($modules as $module) {
            if (Seminar::query()->where('slug', $module['slug'])->exists()) {
                continue;
            }

            [$image, $imageAlt] = self::AXIS_IMAGES[$module['axis']];

            $seminar = new Seminar([
                'kind' => 'Formation',
                'module_number' => $module['module'],
                'axis' => $module['axis'],
                'title' => $module['title'],
                'place' => Seminar::PLACE_TO_BE_CONFIRMED,
                'summary' => $module['summary'],
                'description' => $module['description'] ?? null,
                'objectives' => $module['objectives'],
                'program' => $module['program'] ?? null,
                'duration' => $module['duration'] ?? null,
                'image' => $image,
                'image_alt' => $imageAlt,
                'is_published' => true,
                'sort_order' => $module['module'],
                'translations' => ['en' => $module['en']],
            ]);
            $seminar->slug = $module['slug'];
            $seminar->save();
        }
    }
}
