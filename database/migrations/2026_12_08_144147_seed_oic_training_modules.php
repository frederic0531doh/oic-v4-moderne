<?php

use App\Models\Seminar;
use Database\Seeders\SeminarSeeder;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    /**
     * Remplace, dans les bases déjà remplies, les sessions d'exemple de la v3 par les 22 modules de formation de l'OIC
     * (database/seeders/data/modules-formation.php). Les sessions d'exemple sont masquées, pas supprimées,
     * pour garder le lien avec les inscriptions déjà reçues. Une base vide est laissée à SeminarSeeder.
     */
    public function up(): void
    {
        if (Seminar::query()->exists()) {
            (new SeminarSeeder)->seedTrainingModules(hideV3Examples: true);
        }
    }

    public function down(): void
    {
        // Données seulement : les modules se gèrent ensuite dans l'administration.
    }
};
