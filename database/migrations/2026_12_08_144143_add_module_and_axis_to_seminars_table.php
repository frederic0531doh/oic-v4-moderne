<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Catalogue des modules de formation de l'OIC : numéro du module (« Module 01 ») et axe de formation
     * (clé de Seminar::AXES), qui regroupe les modules sur la page Services › Séminaires & formations.
     */
    public function up(): void
    {
        Schema::table('seminars', function (Blueprint $table) {
            $table->unsignedSmallInteger('module_number')->nullable()->after('kind');
            $table->unsignedTinyInteger('axis')->nullable()->after('module_number');
        });
    }

    public function down(): void
    {
        Schema::table('seminars', function (Blueprint $table) {
            $table->dropColumn(['module_number', 'axis']);
        });
    }
};
