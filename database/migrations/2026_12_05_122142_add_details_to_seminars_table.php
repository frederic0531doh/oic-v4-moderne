<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Fiche de chaque formation (page Services › Séminaires › formation) : résumé, présentation,
     * objectifs et programme (une ligne par élément), date de fin, durée et tarif.
     */
    public function up(): void
    {
        Schema::table('seminars', function (Blueprint $table) {
            $table->string('summary', 300)->nullable()->after('audience');
            $table->text('description')->nullable()->after('summary');
            $table->text('objectives')->nullable()->after('description');
            $table->text('program')->nullable()->after('objectives');
            $table->date('ends_on')->nullable()->after('starts_on');
            $table->string('duration', 100)->nullable()->after('ends_on');
            $table->string('fee', 100)->nullable()->after('duration');
        });
    }

    public function down(): void
    {
        Schema::table('seminars', function (Blueprint $table) {
            $table->dropColumn(['summary', 'description', 'objectives', 'program', 'ends_on', 'duration', 'fee']);
        });
    }
};
