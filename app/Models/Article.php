<?php

namespace App\Models;

use App\Models\Concerns\HasTranslations;
use Database\Factories\ArticleFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

/**
 * Actualité du site (liste, page article, bloc de l'accueil), gérée dans l'administration.
 *
 * Le corps (« body ») est un texte simple : paragraphes séparés par une ligne vide,
 * « ## » en début de bloc pour un intertitre, « > » pour une citation. Aucun HTML n'est interprété.
 * Version anglaise facultative dans « translations » (HasTranslations), avec repli sur le français.
 * Article repris d'un média : « source_name » et « source_url » (lien affiché et URL canonique de la page).
 */
#[Fillable(['slug', 'category', 'date_label', 'title', 'headline', 'crumb', 'excerpt', 'home_excerpt', 'lead', 'body', 'reading_time', 'image', 'image_alt', 'image_caption', 'source_name', 'source_url', 'cta', 'related', 'is_featured', 'home_position', 'is_published', 'published_at', 'sort_order', 'translations'])]
class Article extends Model
{
    /** @use HasFactory<ArticleFactory> */
    use HasFactory;

    use HasTranslations;

    /**
     * Catégories proposées (doivent correspondre à config('oic-content.news.categories')).
     *
     * @var list<string>
     */
    public const CATEGORIES = ['Actualité', 'Communiqué', 'Événement'];

    /**
     * Nombre d'actualités affichées sur l'accueil.
     */
    public const HOME_SLOTS = 3;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'cta' => 'array',
            'related' => 'array',
            'is_featured' => 'boolean',
            'is_published' => 'boolean',
            'home_position' => 'integer',
            'published_at' => 'datetime',
            'sort_order' => 'integer',
        ];
    }

    /**
     * @param  Builder<self>  $query
     */
    public function scopePublished(Builder $query): void
    {
        $query->where('is_published', true);
    }

    /**
     * @param  Builder<self>  $query
     */
    public function scopeOrdered(Builder $query): void
    {
        $query->orderBy('sort_order')->orderByDesc('published_at')->orderByDesc('id');
    }

    /**
     * @return list<string>
     */
    public static function translatableAttributes(): array
    {
        return ['title', 'date_label', 'excerpt', 'home_excerpt', 'headline', 'crumb', 'reading_time', 'lead', 'body', 'image_alt', 'image_caption'];
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    /**
     * Slug unique dérivé d'un titre.
     */
    public static function uniqueSlug(string $title, ?int $ignoreId = null): string
    {
        $base = Str::slug($title) ?: 'actualite';
        $slug = $base;
        $suffix = 2;

        while (self::query()->where('slug', $slug)->when($ignoreId, fn (Builder $query) => $query->whereKeyNot($ignoreId))->exists()) {
            $slug = $base.'-'.$suffix++;
        }

        return $slug;
    }

    /**
     * Blocs du corps de l'article pour la vue (type p, h2 ou quote).
     *
     * @return list<array{type: string, text: string}>
     */
    public function bodyBlocks(): array
    {
        return self::blocksFromText((string) $this->translated('body'));
    }

    /**
     * @return list<array{type: string, text: string}>
     */
    public static function blocksFromText(string $text): array
    {
        $chunks = preg_split('/\R\s*\R/u', trim(str_replace("\r\n", "\n", $text))) ?: [];

        return collect($chunks)
            ->map(fn (string $chunk): string => trim($chunk))
            ->filter()
            ->map(function (string $chunk): array {
                if (str_starts_with($chunk, '## ')) {
                    return ['type' => 'h2', 'text' => trim(substr($chunk, 3))];
                }

                if (str_starts_with($chunk, '> ')) {
                    return ['type' => 'quote', 'text' => trim(preg_replace('/^>\s?/mu', '', $chunk))];
                }

                return ['type' => 'p', 'text' => preg_replace('/\s*\n\s*/u', ' ', $chunk)];
            })
            ->values()
            ->all();
    }

    /**
     * @param  list<array{type: string, text: string}>  $blocks
     */
    public static function textFromBlocks(array $blocks): string
    {
        return collect($blocks)->map(fn (array $block): string => match ($block['type']) {
            'h2' => '## '.$block['text'],
            'quote' => '> '.$block['text'],
            default => $block['text'],
        })->implode("\n\n");
    }

    /**
     * Représentation attendue par les vues publiques (même forme que l'ancienne config/oic-content.php « news.articles »),
     * dans la langue de la page. « category » reste la valeur française (filtres) ; les vues la traduisent.
     *
     * @return array<string, mixed>
     */
    public function toPresentation(): array
    {
        return [
            'slug' => $this->slug,
            'featured' => $this->is_featured,
            'category' => $this->category,
            'date' => $this->translated('date_label'),
            'title' => $this->translated('title'),
            'excerpt' => $this->translated('excerpt'),
            'home_excerpt' => $this->translated('home_excerpt'),
            'image' => $this->image,
            'image_alt' => (string) $this->translated('image_alt'),
            'source' => $this->source_url ? ['name' => $this->source_name ?: parse_url($this->source_url, PHP_URL_HOST), 'url' => $this->source_url] : null,
            'article' => [
                'crumb' => $this->translated('crumb'),
                'title' => $this->translated('headline'),
                'reading_time' => $this->translated('reading_time'),
                'lead' => $this->translated('lead'),
                'image_alt' => $this->translated('image_alt'),
                'image_caption' => $this->translated('image_caption'),
                'body' => $this->bodyBlocks(),
                'cta' => $this->cta ? [...$this->cta, 'text' => __($this->cta['text'] ?? ''), 'label' => __($this->cta['label'] ?? '')] : null,
                'related' => $this->related ?: null,
            ],
        ];
    }
}
