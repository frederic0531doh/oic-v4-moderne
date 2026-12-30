<?php

namespace App\Models;

use App\Models\Concerns\HasTranslations;
use Database\Factories\HomeSlideFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Diapositive du bandeau de l'accueil, gérée dans l'administration.
 *
 * « url » : lien du bouton (chemin interne français, ouvert dans la langue de la page, ou URL complète).
 * « notice » : avis officiel facultatif, par langue, ex. ['fr' => ['file' => '….pdf', 'image' => '….jpg']] ;
 * le bouton ouvre alors le PDF et l'affiche apparaît à droite du texte. Sans version anglaise : version française.
 * Chemins des fichiers relatifs à public/ (fichiers du site ou envois de l'administration storage/home-slides/…).
 *
 * @property array<string, array<string, string>>|null $notice
 */
#[Fillable(['eyebrow', 'title', 'subtitle', 'cta', 'url', 'image', 'notice', 'is_published', 'sort_order', 'translations'])]
class HomeSlide extends Model
{
    /** @use HasFactory<HomeSlideFactory> */
    use HasFactory;

    use HasTranslations;

    /**
     * @return list<string>
     */
    public static function translatableAttributes(): array
    {
        return ['eyebrow', 'title', 'subtitle', 'cta'];
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'notice' => 'array',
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
     * @param  Builder<self>  $query
     */
    public function scopeOrdered(Builder $query): void
    {
        $query->orderBy('sort_order')->orderBy('id');
    }

    /**
     * Fichier de l'avis (« file » : PDF, « image » : affiche) dans la langue courante, sinon en français.
     */
    public function noticePath(string $kind): ?string
    {
        return $this->notice[app()->getLocale()][$kind] ?? $this->notice['fr'][$kind] ?? null;
    }

    /**
     * Le bandeau de l'accueil ne doit jamais être vide.
     */
    public function isLastPublished(): bool
    {
        return (bool) $this->getOriginal('is_published')
            && ! self::query()->published()->whereKeyNot($this->getKey())->exists();
    }
}
