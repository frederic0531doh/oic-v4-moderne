<?php

namespace App\Enums;

/**
 * Espace documentaire où se trouve le document d'un élément de l'intranet SME
 * (code couleur de la diapositive : rouge pour le Cloud Maîtrise, violet pour le Cloud Enregistrement).
 */
enum SmeSource: string
{
    case Maitrise = 'maitrise';
    case Enregistrement = 'enregistrement';

    public function label(): string
    {
        return match ($this) {
            self::Maitrise => 'Cloud Maîtrise',
            self::Enregistrement => 'Cloud Enregistrement',
        };
    }
}
