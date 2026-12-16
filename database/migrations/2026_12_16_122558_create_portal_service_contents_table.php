<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('portal_service_contents', function (Blueprint $table) {
            $table->id();
            $table->json('offers');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('portal_service_contents');
    }
};
