<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Sessions de séminaires et formations (page Services › Séminaires, formulaire d'inscription).
     */
    public function up(): void
    {
        Schema::create('seminars', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('kind', 30);
            $table->string('title');
            $table->string('place', 150);
            $table->string('audience')->nullable();
            $table->date('starts_on')->nullable();
            $table->boolean('is_published')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();

            $table->index(['is_published', 'starts_on']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('seminars');
    }
};
