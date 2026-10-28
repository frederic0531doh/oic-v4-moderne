<?php

use App\Models\Article;
use App\Models\Seminar;
use App\Support\Localization;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Complète la version anglaise des actualités et des séminaires déjà en base avec lang/en.json :
     * les contenus initiaux ont été enregistrés avant l'ajout de leurs traductions v3. Seuls les champs
     * sans traduction sont remplis ; une traduction saisie dans l'administration est conservée.
     */
    public function up(): void
    {
        $tables = ['articles' => Article::translatableAttributes(), 'seminars' => Seminar::translatableAttributes()];

        foreach ($tables as $table => $attributes) {
            DB::table($table)->orderBy('id')->each(function (object $row) use ($table, $attributes): void {
                $known = Localization::knownTranslations(array_map(fn (string $attribute): ?string => $row->{$attribute}, array_combine($attributes, $attributes)));

                if ($known === null) {
                    return;
                }

                $current = json_decode((string) $row->translations, true) ?: [];
                $merged = $current;

                foreach ($known as $locale => $values) {
                    $merged[$locale] = array_merge($values, array_filter($current[$locale] ?? [], 'filled'));
                }

                if ($merged !== $current) {
                    DB::table($table)->where('id', $row->id)->update(['translations' => json_encode($merged, JSON_UNESCAPED_UNICODE)]);
                }
            });
        }
    }

    public function down(): void
    {
        // Données seulement : les traductions ajoutées restent modifiables dans l'administration.
    }
};
