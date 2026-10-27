<?php

use App\Models\Article;
use App\Models\Seminar;
use App\Support\Localization;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Traductions des actualités et des séminaires (version anglaise du site, /en).
     * Les contenus déjà en base reçoivent la traduction de lang/en.json quand elle existe
     * (contenus initiaux du site) ; les autres se traduisent dans l'administration.
     */
    public function up(): void
    {
        $tables = ['articles' => Article::translatableAttributes(), 'seminars' => Seminar::translatableAttributes()];

        foreach ($tables as $table => $attributes) {
            Schema::table($table, function (Blueprint $table) {
                $table->json('translations')->nullable();
            });

            DB::table($table)->orderBy('id')->each(function (object $row) use ($table, $attributes): void {
                $translations = Localization::knownTranslations(array_map(fn (string $attribute): ?string => $row->{$attribute}, array_combine($attributes, $attributes)));

                if ($translations !== null) {
                    DB::table($table)->where('id', $row->id)->update(['translations' => json_encode($translations, JSON_UNESCAPED_UNICODE)]);
                }
            });
        }
    }

    public function down(): void
    {
        foreach (['articles', 'seminars'] as $table) {
            Schema::table($table, function (Blueprint $table) {
                $table->dropColumn('translations');
            });
        }
    }
};
