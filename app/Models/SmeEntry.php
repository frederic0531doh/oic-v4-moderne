<?php

namespace App\Models;

use App\Enums\SmePage;
use App\Enums\SmeSource;
use Database\Factories\SmeEntryFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Élément d'une page de l'intranet SME : un document, un thème ou une instance, rangé dans une section
 * de sa page (étape du SME, processus, niveau de l'organisation…).
 *
 * - tooltip : info-bulle (définition, description du document, missions de l'instance) ;
 * - details : texte affiché sous le libellé (objectifs et reconnaissance d'un thème, composition d'une instance) ;
 * - tags : repères courts (thèmes [Q] [SI]…, fréquence des réunions) ;
 * - liens : document ou répertoire du Cloud, certificat ou déclaration de conformité, vidéo « Oui Mais Moi ».
 *
 * Les pages publiques passent par des liens permanents de l'intranet (route intranet.link) qui redirigent
 * vers ces adresses : un changement de version du document ne change que l'adresse saisie ici.
 */
#[Fillable(['page', 'section', 'label', 'tooltip', 'details', 'tags', 'source', 'document_url', 'certificate_url', 'video_url', 'is_published', 'sort_order'])]
class SmeEntry extends Model
{
    /** @use HasFactory<SmeEntryFactory> */
    use HasFactory;

    /**
     * Liens d'un élément : clé de l'adresse permanente => colonne.
     *
     * @var array<string, string>
     */
    public const LINKS = [
        'document' => 'document_url',
        'certificat' => 'certificate_url',
        'video' => 'video_url',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'page' => SmePage::class,
            'source' => SmeSource::class,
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
     * Adresse permanente d'un lien de l'élément, ou null s'il n'est pas encore renseigné.
     */
    public function permalink(string $kind): ?string
    {
        $column = self::LINKS[$kind] ?? null;

        return $column !== null && filled($this->{$column}) ? route('intranet.link', ['entry' => $this, 'kind' => $kind]) : null;
    }
}
