<?php

namespace App\Http\Requests\Admin;

use App\Models\Article;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Création ou modification d'une actualité.
 */
class ArticleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'slug' => $this->filled('slug') ? strtolower(trim((string) $this->input('slug'))) : null,
            'is_featured' => $this->boolean('is_featured'),
            'is_published' => $this->boolean('is_published'),
            'remove_image' => $this->boolean('remove_image'),
            'related' => array_values(array_filter((array) $this->input('related', []))),
        ]);
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        $article = $this->route('article');

        return [
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:120', 'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/', Rule::unique('articles', 'slug')->ignore($article)],
            'category' => ['required', Rule::in(Article::CATEGORIES)],
            'date_label' => ['required', 'string', 'max:60'],
            'excerpt' => ['required', 'string', 'max:500'],
            'home_excerpt' => ['nullable', 'string', 'max:500'],
            'headline' => ['nullable', 'string', 'max:255'],
            'crumb' => ['nullable', 'string', 'max:120'],
            'lead' => ['nullable', 'string', 'max:2000'],
            'body' => ['nullable', 'string', 'max:50000'],
            'reading_time' => ['nullable', 'string', 'max:40'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'remove_image' => ['boolean'],
            'image_alt' => ['nullable', 'string', 'max:255'],
            'image_caption' => ['nullable', 'string', 'max:255'],
            'source_name' => ['nullable', 'string', 'max:255'],
            'source_url' => ['nullable', 'url:http,https', 'max:500'],
            'is_featured' => ['boolean'],
            'home_position' => ['nullable', 'integer', 'between:1,'.Article::HOME_SLOTS],
            'is_published' => ['boolean'],
            'related' => ['array', 'max:3'],
            'related.*' => ['string', 'distinct', Rule::exists('articles', 'slug'), Rule::notIn([$article?->slug])],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:9999'],
            'translations' => ['nullable', 'array'],
            'translations.en.title' => ['nullable', 'string', 'max:255'],
            'translations.en.date_label' => ['nullable', 'string', 'max:60'],
            'translations.en.excerpt' => ['nullable', 'string', 'max:500'],
            'translations.en.home_excerpt' => ['nullable', 'string', 'max:500'],
            'translations.en.headline' => ['nullable', 'string', 'max:255'],
            'translations.en.crumb' => ['nullable', 'string', 'max:120'],
            'translations.en.reading_time' => ['nullable', 'string', 'max:40'],
            'translations.en.lead' => ['nullable', 'string', 'max:2000'],
            'translations.en.body' => ['nullable', 'string', 'max:50000'],
            'translations.en.image_alt' => ['nullable', 'string', 'max:255'],
            'translations.en.image_caption' => ['nullable', 'string', 'max:255'],
        ];
    }
}
