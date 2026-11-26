<?php

namespace App\Enums;

/**
 * Les quatre pages de l'intranet du système de management d'entreprise (SME), qui présentent
 * le SME sous quatre angles (TDR « Intranet SME », PSMP) : chaque élément (SmeEntry) appartient à une page.
 */
enum SmePage: string
{
    case Components = 'composantes';
    case Themes = 'themes';
    case Processes = 'processus';
    case Organisation = 'organisation';

    /** Libellé court (onglets de l'intranet, administration). */
    public function label(): string
    {
        return match ($this) {
            self::Components => 'Composantes du SME',
            self::Themes => 'Documents par thèmes',
            self::Processes => 'Documents par processus',
            self::Organisation => 'Organisation',
        };
    }

    /** Titre de la page publique. */
    public function title(): string
    {
        return match ($this) {
            self::Components => 'Le système de management d’entreprise de l’OIC',
            self::Themes => 'Les documents clés de l’OIC par thèmes',
            self::Processes => 'Les documents clés de l’OIC par processus',
            self::Organisation => 'L’organisation liée au système de management',
        };
    }

    /** Introduction de la page publique et de sa carte sur l'accueil de l'intranet. */
    public function lead(): string
    {
        return match ($this) {
            self::Components => 'De l’écoute des parties prenantes à la revue de management : chaque étape du SME et ses documents de référence.',
            self::Themes => 'Les thèmes intégrés au management de l’OIC, leurs objectifs, leur finalité et les reconnaissances obtenues.',
            self::Processes => 'Les documents fondamentaux classés par processus, de la stratégie au pilotage de la performance.',
            self::Organisation => 'Les instances de l’OIC, leur composition, leurs missions et le compte rendu de leurs revues.',
        };
    }

    /** Icône Bootstrap Icons (administration) et pictogramme de la carte publique. */
    public function icon(): string
    {
        return match ($this) {
            self::Components => 'bi-diagram-3',
            self::Themes => 'bi-bookmark-star',
            self::Processes => 'bi-arrow-repeat',
            self::Organisation => 'bi-people',
        };
    }

    /**
     * Les sections de la page s'enchaînent (flèches entre les blocs), comme dans la diapositive d'origine.
     */
    public function isFlow(): bool
    {
        return in_array($this, [self::Components, self::Organisation], true);
    }
}
