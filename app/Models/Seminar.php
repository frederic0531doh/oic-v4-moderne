<?php

namespace App\Models;

use App\Models\Concerns\HasTranslations;
use Carbon\CarbonInterface;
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
 * Fiche publique (route seminars.show) : résumé, présentation, objectifs et programme (une ligne par élément),
 * dates, durée et tarif ; l'inscription se fait sur une page à part (route seminars.registration).
 * Images : « image » (catalogue, en-tête de la fiche) et « gallery » (photos de la fiche), chemins relatifs à public/
 * (photos du site images/oic/… ou envois de l'administration storage/seminars/…). Sans image : photo générique.
 * Modules du catalogue de l'OIC : « module_number » (Module 01…) et « axis » (clé de AXES), qui regroupe le catalogue ;
 * le programme peut se découper en journées : une ligne « Jour 1 — 6 heures » ouvre une journée.
 */
#[Fillable(['kind', 'module_number', 'axis', 'title', 'place', 'audience', 'summary', 'description', 'objectives', 'program', 'starts_on', 'ends_on', 'duration', 'fee', 'image', 'image_alt', 'gallery', 'is_published', 'sort_order', 'translations'])]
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
     * Axes de formation du catalogue de l'OIC (numérotés « Axe 01 » à « Axe 05 »).
     *
     * @var array<int, string>
     */
    public const AXES = [
        1 => 'Management & qualité',
        2 => 'Douane & commerce international',
        3 => 'Transport & ports',
        4 => 'Assurance & risques',
        5 => 'Performance & innovation',
    ];

    /** Lieu d'une formation pas encore programmée (fiches des modules : « Lieu : À préciser »). */
    public const PLACE_TO_BE_CONFIRMED = 'À préciser';

    /** Photo affichée pour une formation sans image. */
    public const DEFAULT_IMAGE = 'images/oic/photos/seminaire-formation.jpg';

    /** Nombre maximal de photos dans la galerie d'une formation. */
    public const GALLERY_MAX = 12;

    /**
     * @return list<string>
     */
    public static function translatableAttributes(): array
    {
        return ['title', 'audience', 'summary', 'description', 'objectives', 'program', 'duration', 'fee', 'image_alt'];
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'starts_on' => 'date',
            'ends_on' => 'date',
            'gallery' => 'array',
            'is_published' => 'boolean',
            'sort_order' => 'integer',
            'module_number' => 'integer',
            'axis' => 'integer',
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
     * « Axe 01 · Management & qualité », dans la langue de la page ; null hors catalogue.
     */
    public function axisLabel(): ?string
    {
        if ($this->axis === null || ! isset(self::AXES[$this->axis])) {
            return null;
        }

        return __('Axe :number', ['number' => sprintf('%02d', $this->axis)]).' · '.__(self::AXES[$this->axis]);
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
     * @return array{id: string, month: string, day: string, kind: string, place: string, module: ?string, axis: ?int, axis_label: ?string, title: string, audience: string, summary: string, duration: string, image: string, image_alt: string, dated: bool, closed: bool, url: string, register_url: string}
     */
    public function toPresentation(): array
    {
        return [
            'id' => $this->slug,
            'month' => $this->starts_on?->locale(app()->getLocale())->translatedFormat('M') ?? __('[Mois]'),
            'day' => $this->starts_on?->format('d') ?? __('[JJ]'),
            'kind' => __($this->kind),
            'place' => __($this->place),
            'module' => $this->module_number !== null ? sprintf('%02d', $this->module_number) : null,
            'axis' => $this->axisLabel() !== null ? $this->axis : null,
            'axis_label' => $this->axisLabel(),
            'title' => $this->translated('title'),
            'audience' => (string) $this->translated('audience'),
            'summary' => (string) $this->translated('summary'),
            'duration' => (string) $this->translated('duration'),
            'image' => asset($this->image ?: self::DEFAULT_IMAGE),
            'image_alt' => (string) $this->translated('image_alt'),
            'dated' => $this->starts_on !== null,
            'closed' => $this->isPast(),
            'url' => route('seminars.show', ['slug' => $this->slug]),
            'register_url' => route('seminars.registration', ['slug' => $this->slug]),
        ];
    }

    /**
     * Fiche complète de la formation (pages seminars.show et seminars.registration), dans la langue de la page.
     * Les champs vides restent vides : la vue affiche alors l'emplacement entre crochets « à fournir par la DACCSL ».
     *
     * Programme : liste de journées (« day » : intitulé de la journée, null sans découpage en journées).
     *
     * @return array{id: string, month: string, day: string, kind: string, place: string, module: ?string, axis: ?int, axis_label: ?string, title: string, audience: string, summary: string, duration: string, image: string, image_alt: string, dated: bool, closed: bool, url: string, register_url: string, dates: ?string, fee: string, description: list<string>, objectives: list<string>, program: list<array{day: ?string, items: list<string>}>, gallery: list<string>}
     */
    public function toDetail(): array
    {
        return [
            ...$this->toPresentation(),
            'dates' => $this->datesLabel(),
            'fee' => (string) $this->translated('fee'),
            'description' => self::lines((string) $this->translated('description'), paragraphs: true),
            'objectives' => self::lines((string) $this->translated('objectives')),
            'program' => self::programDays(self::lines((string) $this->translated('program'))),
            'gallery' => array_map(fn (string $path): string => asset($path), $this->gallery ?? []),
        ];
    }

    /**
     * « 12 mars 2027 », ou « Du 12 mars 2027 au 14 mars 2027 » quand la formation dure plusieurs jours.
     */
    private function datesLabel(): ?string
    {
        if ($this->starts_on === null) {
            return null;
        }

        $format = fn (CarbonInterface $date): string => $date->locale(app()->getLocale())->translatedFormat('j F Y');

        if ($this->ends_on === null || $this->ends_on->lte($this->starts_on)) {
            return $format($this->starts_on);
        }

        return __('Du :start au :end', ['start' => $format($this->starts_on), 'end' => $format($this->ends_on)]);
    }

    /**
     * Regroupe les lignes du programme par journée : une ligne « Jour 1 — 6 heures » (ou « Day 1 ») ouvre une journée.
     *
     * @param  list<string>  $lines
     * @return list<array{day: ?string, items: list<string>}>
     */
    private static function programDays(array $lines): array
    {
        $days = [];

        foreach ($lines as $line) {
            if (preg_match('/^(jour|day)\s+\d+\b/iu', $line) === 1) {
                $days[] = ['day' => $line, 'items' => []];

                continue;
            }

            if ($days === []) {
                $days[] = ['day' => null, 'items' => []];
            }

            $days[array_key_last($days)]['items'][] = $line;
        }

        return $days;
    }

    /**
     * Texte saisi dans l'administration, découpé en éléments : une ligne par élément (objectifs, programme),
     * ou un paragraphe par bloc séparé d'une ligne vide (présentation).
     *
     * @return list<string>
     */
    private static function lines(string $text, bool $paragraphs = false): array
    {
        $parts = preg_split($paragraphs ? '/\R\s*\R/' : '/\R/', trim($text)) ?: [];

        return array_values(array_filter(array_map(
            fn (string $part): string => trim(preg_replace('/^\s*[-•*]\s+/', '', $part) ?? $part),
            $parts,
        ), fn (string $part): bool => $part !== ''));
    }
}
