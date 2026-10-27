<?php

namespace Database\Seeders;

use App\Enums\SiteType;
use App\Models\Site;
use Illuminate\Database\Seeder;

class SiteSeeder extends Seeder
{
    /**
     * Implantations initiales, reprises de la v3 (database/seeders/data/contenus-initiaux.php :
     * siège, délégations, parcs, puis antennes).
     * Ne fait rien si des implantations existent déjà (elles se gèrent ensuite dans l'administration).
     */
    public function run(): void
    {
        if (Site::query()->exists()) {
            return;
        }

        $network = require __DIR__.'/data/contenus-initiaux.php';
        $headquarters = $network['headquarters'];
        $coordinates = $network['coordinates'] ?? [];
        $order = 0;

        $create = function (SiteType $type, string $name, array $attributes = [], ?string $coordinatesKey = null) use ($coordinates, &$order): void {
            $position = $coordinates[$coordinatesKey ?? $name] ?? null;

            Site::create([
                'type' => $type,
                'name' => $name,
                'latitude' => $position[0] ?? null,
                'longitude' => $position[1] ?? null,
                'sort_order' => $order++,
                ...$attributes,
            ]);
        };

        $create(SiteType::Headquarters, $headquarters['city'], [
            'address' => $headquarters['address'],
            'postal_box' => $headquarters['postal_box'] ?? null,
            'phone' => $headquarters['phone'],
            'email' => $headquarters['email'],
        ], 'Siège');

        foreach ($network['delegations'] as $city) {
            $create(SiteType::Delegation, $city);
        }

        foreach ($network['parks'] as $park) {
            $create(SiteType::Park, $park['name'], ['description' => $park['info']]);
        }

        foreach ($network['antennas'] as $antenna) {
            $create(SiteType::Antenna, $antenna);
        }
    }
}
