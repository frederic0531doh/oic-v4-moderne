<?php

namespace Database\Factories;

use App\Models\Article;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Article>
 */
class ArticleFactory extends Factory
{
    /**
     * Actualité publiée, sans image ni corps.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $title = fake()->unique()->sentence(6);

        return [
            'slug' => Str::slug($title),
            'category' => fake()->randomElement(Article::CATEGORIES),
            'date_label' => '12 octobre 2026',
            'title' => $title,
            'excerpt' => fake()->sentence(12),
            'body' => null,
            'image' => null,
            'image_alt' => null,
            'is_featured' => false,
            'home_position' => null,
            'is_published' => true,
            'published_at' => now(),
            'sort_order' => 0,
        ];
    }

    public function featured(): static
    {
        return $this->state(fn (array $attributes) => ['is_featured' => true]);
    }

    public function onHome(int $position): static
    {
        return $this->state(fn (array $attributes) => ['home_position' => $position]);
    }

    public function draft(): static
    {
        return $this->state(fn (array $attributes) => ['is_published' => false]);
    }
}
