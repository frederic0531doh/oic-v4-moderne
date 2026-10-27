<?php

namespace App\Enums;

/**
 * Types d'implantation du réseau OIC (Contact, Cartographie, administration).
 */
enum SiteType: string
{
    case Headquarters = 'siege';
    case Delegation = 'delegation';
    case Antenna = 'antenne';
    case Park = 'parc';

    /**
     * Libellé au singulier (administration ; traduit sur le site public).
     */
    public function label(): string
    {
        return __(match ($this) {
            self::Headquarters => 'Siège',
            self::Delegation => 'Délégation régionale',
            self::Antenna => 'Antenne',
            self::Park => 'Parc de stationnement',
        });
    }

    /**
     * Libellé du filtre de la Cartographie (config('oic-content.map.filters')) : valeur française,
     * aussi utilisée dans l'adresse (?type=) ; les vues la traduisent à l'affichage.
     */
    public function filterLabel(): string
    {
        return match ($this) {
            self::Headquarters => 'Siège',
            self::Delegation => 'Délégations',
            self::Antenna => 'Antennes',
            self::Park => 'Parcs',
        };
    }

    /**
     * Couleur du type sur la Cartographie (variable de resources/css/oic/tokens.css) :
     * marqueurs de la carte, pastilles des filtres et de la liste.
     */
    public function mapColor(): string
    {
        return match ($this) {
            self::Headquarters => '--bleu',
            self::Delegation => '--orange',
            self::Antenna => '--vert',
            self::Park => '--gris',
        };
    }

    /**
     * Nom affiché d'un site de ce type (« Antenne — Korhogo »…), dans la langue de la page.
     * Les parcs gardent leur nom complet.
     */
    public function displayName(string $name): string
    {
        return match ($this) {
            self::Headquarters => __('Siège — :name', ['name' => $name]),
            self::Delegation => __('Délégation régionale — :name', ['name' => $name]),
            self::Antenna => __('Antenne — :name', ['name' => $name]),
            self::Park => __($name),
        };
    }
}
