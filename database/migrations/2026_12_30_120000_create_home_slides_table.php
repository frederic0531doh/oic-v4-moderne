<?php

use Database\Seeders\HomeSlideSeeder;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Crée la table et y reprend les diapositives du site, pour que l'accueil ne soit jamais sans bandeau.
     */
    public function up(): void
    {
        Schema::create('home_slides', function (Blueprint $table) {
            $table->id();
            $table->string('eyebrow', 80);
            $table->string('title', 160);
            $table->string('subtitle', 400);
            $table->string('cta', 60);
            $table->string('url', 2048)->nullable();
            $table->string('image');
            $table->json('notice')->nullable();
            $table->json('translations')->nullable();
            $table->boolean('is_published')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        (new HomeSlideSeeder)->run();
    }

    public function down(): void
    {
        Schema::dropIfExists('home_slides');
    }
};
