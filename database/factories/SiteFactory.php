<?php

namespace Database\Factories;

use App\Enums\SiteType;
use App\Models\Site;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Site>
 */
class SiteFactory extends Factory
{
    /**
     * Antenne publiée, sans position.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'type' => SiteType::Antenna,
            'name' => fake()->unique()->city(),
            'address' => null,
            'postal_box' => null,
            'phone' => null,
            'email' => null,
            'opening_hours' => null,
            'description' => null,
            'latitude' => null,
            'longitude' => null,
            'sort_order' => 0,
            'is_published' => true,
        ];
    }

    public function headquarters(): static
    {
        return $this->state(fn (array $attributes) => [
            'type' => SiteType::Headquarters,
            'name' => 'Abidjan',
            'address' => 'Treichville, rue Le Havre, Zone portuaire',
            'postal_box' => '01 BP 3709 Abidjan 01',
            'phone' => '+225 27 21 25 99 33',
            'email' => 'info@oic.ci',
        ]);
    }

    public function delegation(): static
    {
        return $this->state(fn (array $attributes) => ['type' => SiteType::Delegation]);
    }

    public function park(): static
    {
        return $this->state(fn (array $attributes) => [
            'type' => SiteType::Park,
            'name' => 'Parc de stationnement — '.fake()->unique()->city(),
            'description' => 'Formalités avant départ, repos des équipages',
        ]);
    }

    public function located(float $latitude = 5.3, float $longitude = -4.0): static
    {
        return $this->state(fn (array $attributes) => ['latitude' => $latitude, 'longitude' => $longitude]);
    }

    public function unpublished(): static
    {
        return $this->state(fn (array $attributes) => ['is_published' => false]);
    }
}
