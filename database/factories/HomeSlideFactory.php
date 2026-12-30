<?php

namespace Database\Factories;

use App\Models\HomeSlide;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<HomeSlide>
 */
class HomeSlideFactory extends Factory
{
    /**
     * Diapositive publiée, sans avis ni version anglaise.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'eyebrow' => fake()->words(2, true),
            'title' => fake()->unique()->sentence(5),
            'subtitle' => fake()->sentence(12),
            'cta' => 'En savoir plus',
            'url' => '/contact',
            'image' => 'images/oic/photos/port-abidjan.jpg',
            'notice' => null,
            'is_published' => true,
            'sort_order' => 0,
        ];
    }

    public function draft(): static
    {
        return $this->state(fn (array $attributes) => ['is_published' => false]);
    }
}
