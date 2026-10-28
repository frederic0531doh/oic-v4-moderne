<?php

namespace App\Models;

use App\Enums\SiteType;
use Database\Factories\SiteFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

/**
 * Implantation du réseau OIC (siège, délégation régionale, antenne, parc de stationnement),
 * modifiable dans l'administration et lue par App\Support\OicDirectory.
 */
#[Fillable(['type', 'name', 'address', 'postal_box', 'phone', 'email', 'opening_hours', 'description', 'latitude', 'longitude', 'sort_order', 'is_published'])]
class Site extends Model
{
    /** @use HasFactory<SiteFactory> */
    use HasFactory;

    /**
     * Clé du cache des implantations publiées (vidée à chaque modification).
     */
    public const CACHE_KEY = 'oic.sites';

    protected static function booted(): void
    {
        static::saved(fn () => Cache::forget(self::CACHE_KEY));
        static::deleted(fn () => Cache::forget(self::CACHE_KEY));
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'type' => SiteType::class,
            'latitude' => 'float',
            'longitude' => 'float',
            'sort_order' => 'integer',
            'is_published' => 'boolean',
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
     * Nom affiché (« Antenne — Korhogo », « Délégation régionale — Bouaké »…).
     */
    public function displayName(): string
    {
        // Un nom encore entre crochets (« [Antenne 22 à préciser] ») est un emplacement : il se traduit en /en.
        return $this->type->displayName(str_starts_with($this->name, '[') ? __($this->name) : $this->name);
    }

    /**
     * Position [latitude, longitude] du marqueur de la Cartographie, ou null.
     *
     * @return array{0: float, 1: float}|null
     */
    public function position(): ?array
    {
        return $this->latitude !== null && $this->longitude !== null ? [$this->latitude, $this->longitude] : null;
    }
}
