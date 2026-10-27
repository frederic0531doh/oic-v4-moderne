<?php

namespace App\Models;

use App\Models\Concerns\HasTranslations;
use Database\Factories\SeminarFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

/**
 * Session de séminaire ou de formation, gérée dans l'administration.
 *
 * Le « slug » sert d'identifiant de session dans le formulaire d'inscription (session_id)
 * et dans les demandes enregistrées : il est fixé à la création et ne change plus.
 * Sans date, la page affiche les emplacements « [Mois] » et « [JJ] ».
 * Version anglaise facultative dans « translations » (HasTranslations), avec repli sur le français.
 */
#[Fillable(['kind', 'title', 'place', 'audience', 'starts_on', 'is_published', 'sort_order', 'translations'])]
class Seminar extends Model
{
    /** @use HasFactory<SeminarFactory> */
    use HasFactory;

    use HasTranslations;

    /**
     * Types de session proposés.
     *
     * @var list<string>
     */
    public const KINDS = ['Séminaire', 'Atelier', 'Colloque', 'Formation'];

    /**
     * @return list<string>
     */
    public static function translatableAttributes(): array
    {
        return ['title', 'audience'];
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'starts_on' => 'date',
            'is_published' => 'boolean',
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
     * Sessions à venir ou sans date (les sessions passées ne sont plus proposées à l'inscription).
     *
     * @param  Builder<self>  $query
     */
    public function scopeUpcoming(Builder $query): void
    {
        $query->where(fn (Builder $inner) => $inner->whereNull('starts_on')->orWhereDate('starts_on', '>=', today()));
    }

    /**
     * @param  Builder<self>  $query
     */
    public function scopeOrdered(Builder $query): void
    {
        $query->orderBy('sort_order')->orderBy('starts_on')->orderBy('id');
    }

    public function isPast(): bool
    {
        return $this->starts_on !== null && $this->starts_on->lt(today());
    }

    /**
     * Slug unique dérivé d'un titre.
     */
    public static function uniqueSlug(string $title): string
    {
        $base = Str::slug($title) ?: 'session';
        $slug = $base;
        $suffix = 2;

        while (self::query()->where('slug', $slug)->exists()) {
            $slug = $base.'-'.$suffix++;
        }

        return $slug;
    }

    /**
     * Représentation attendue par la page publique (même forme que l'ancienne config « seminars.sessions »),
     * dans la langue de la page (le type « kind » est traduit par lang/en.json).
     *
     * @return array{id: string, month: string, day: string, kind: string, place: string, title: string, audience: string, dated: bool}
     */
    public function toPresentation(): array
    {
        return [
            'id' => $this->slug,
            'month' => $this->starts_on?->locale(app()->getLocale())->translatedFormat('M') ?? __('[Mois]'),
            'day' => $this->starts_on?->format('d') ?? __('[JJ]'),
            'kind' => __($this->kind),
            'place' => $this->place,
            'title' => $this->translated('title'),
            'audience' => (string) $this->translated('audience'),
            'dated' => $this->starts_on !== null,
        ];
    }
}
