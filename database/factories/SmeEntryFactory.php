<?php

namespace Database\Factories;

use App\Enums\SmePage;
use App\Enums\SmeSource;
use App\Models\SmeEntry;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<SmeEntry>
 */
class SmeEntryFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'page' => SmePage::Processes,
            'section' => fake()->words(2, true),
            'label' => fake()->unique()->sentence(3),
            'tooltip' => fake()->sentence(),
            'details' => null,
            'tags' => null,
            'source' => SmeSource::Maitrise,
            'document_url' => fake()->url(),
            'certificate_url' => null,
            'video_url' => null,
            'is_published' => true,
            'sort_order' => 0,
        ];
    }

    public function hidden(): static
    {
        return $this->state(fn (array $attributes) => ['is_published' => false]);
    }

    public function withoutLink(): static
    {
        return $this->state(fn (array $attributes) => ['document_url' => null]);
    }
}
