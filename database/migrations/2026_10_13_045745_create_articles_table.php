<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Actualités (liste, page article et bloc de l'accueil).
     */
    public function up(): void
    {
        Schema::create('articles', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('category', 30);
            $table->string('date_label');
            $table->string('title');
            $table->string('headline')->nullable();
            $table->string('crumb')->nullable();
            $table->string('excerpt', 500);
            $table->string('home_excerpt', 500)->nullable();
            $table->text('lead')->nullable();
            $table->longText('body')->nullable();
            $table->string('reading_time')->nullable();
            $table->string('image')->nullable();
            $table->string('image_alt')->nullable();
            $table->string('image_caption')->nullable();
            $table->json('cta')->nullable();
            $table->json('related')->nullable();
            $table->boolean('is_featured')->default(false);
            $table->unsignedTinyInteger('home_position')->nullable();
            $table->boolean('is_published')->default(true);
            $table->timestamp('published_at')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();

            $table->index(['is_published', 'sort_order']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('articles');
    }
};
