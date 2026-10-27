<?php

namespace Database\Factories;

use App\Models\Seminar;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Seminar>
 */
class SeminarFactory extends Factory
{
    /**
     * Séminaire publié, dans un mois.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $title = fake()->unique()->sentence(4);

        return [
            'slug' => Str::slug($title),
            'kind' => 'Séminaire',
            'title' => $title,
            'place' => 'Abidjan',
            'audience' => 'Importateurs, exportateurs',
            'starts_on' => today()->addMonth(),
            'is_published' => true,
            'sort_order' => 0,
        ];
    }

    public function undated(): static
    {
        return $this->state(fn (array $attributes) => ['starts_on' => null]);
    }

    public function past(): static
    {
        return $this->state(fn (array $attributes) => ['starts_on' => today()->subDay()]);
    }

    public function unpublished(): static
    {
        return $this->state(fn (array $attributes) => ['is_published' => false]);
    }
}
