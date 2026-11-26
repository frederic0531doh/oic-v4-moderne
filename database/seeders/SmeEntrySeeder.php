<?php

namespace Database\Seeders;

use App\Models\SmeEntry;
use Illuminate\Database\Seeder;

class SmeEntrySeeder extends Seeder
{
    /**
     * Contenu initial de l'intranet SME (database/seeders/data/intranet-sme.php, issu du TDR du PSMP).
     * Ne fait rien si des éléments existent déjà (ils se gèrent ensuite dans l'administration).
     */
    public function run(): void
    {
        if (SmeEntry::query()->exists()) {
            return;
        }

        $content = require __DIR__.'/data/intranet-sme.php';

        foreach ($content as $page => $sections) {
            $order = 0;

            foreach ($sections as $section => $entries) {
                foreach ($entries as $entry) {
                    SmeEntry::query()->create([
                        'page' => $page,
                        'section' => $section,
                        'label' => $entry['label'],
                        'tooltip' => $entry['tooltip'] ?? null,
                        'details' => $entry['details'] ?? null,
                        'tags' => $entry['tags'] ?? null,
                        'source' => $entry['source'] ?? null,
                        'is_published' => true,
                        'sort_order' => $order += 10,
                    ]);
                }
            }
        }
    }
}
