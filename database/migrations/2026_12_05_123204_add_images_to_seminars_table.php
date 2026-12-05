<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Images des formations : image principale (catalogue, en-tête de la fiche) et galerie de photos (fiche).
     * Chemins relatifs à public/ (photos du site « images/oic/… » ou envois de l'administration « storage/seminars/… »).
     * Les sessions initiales reçoivent la photo du site qui correspond à leur thème.
     */
    public function up(): void
    {
        Schema::table('seminars', function (Blueprint $table) {
            $table->string('image')->nullable()->after('fee');
            $table->string('image_alt')->nullable()->after('image');
            $table->json('gallery')->nullable()->after('image_alt');
        });

        foreach (self::INITIAL_IMAGES as $slug => [$image, $alt]) {
            DB::table('seminars')->where('slug', $slug)->whereNull('image')->update(['image' => $image, 'image_alt' => $alt]);
        }
    }

    public function down(): void
    {
        Schema::table('seminars', function (Blueprint $table) {
            $table->dropColumn(['image', 'image_alt', 'gallery']);
        });
    }

    /**
     * @var array<string, array{0: string, 1: string}>
     */
    private const INITIAL_IMAGES = [
        'commerce-international' => ['images/oic/photos/port-abidjan.jpg', 'Port autonome d’Abidjan'],
        'bsc-dut' => ['images/oic/photos/dut-camion-conteneur.jpg', 'Camion transportant un conteneur'],
        'sysanev' => ['images/oic/photos/sysanev-donnees.jpg', 'Données de la plateforme SYSANEV'],
        'logistique-durable' => ['images/oic/photos/logistique-durable.jpg', 'Logistique durable'],
    ];
};
