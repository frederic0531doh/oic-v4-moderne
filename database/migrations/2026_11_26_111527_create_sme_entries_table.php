<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Éléments de l'intranet du système de management d'entreprise (documents, thèmes, instances),
     * avec leur info-bulle et leurs liens vers le Cloud Maîtrise, maintenus par le département PSMP.
     */
    public function up(): void
    {
        Schema::create('sme_entries', function (Blueprint $table) {
            $table->id();
            $table->string('page', 30);
            $table->string('section', 150);
            $table->string('label', 200);
            $table->text('tooltip')->nullable();
            $table->text('details')->nullable();
            $table->string('tags', 150)->nullable();
            $table->string('source', 30)->nullable();
            $table->string('document_url', 2048)->nullable();
            $table->string('certificate_url', 2048)->nullable();
            $table->string('video_url', 2048)->nullable();
            $table->boolean('is_published')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();

            $table->index(['page', 'is_published', 'sort_order']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sme_entries');
    }
};
