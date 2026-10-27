<?php

namespace App\Enums;

/**
 * État de traitement d'une demande. L'ordre suit les étapes du suivi de ticket
 * (config('oic-content.ticketing.steps') : Reçu, En cours, Résolu, Clôturé).
 */
enum SubmissionStatus: string
{
    case Received = 'recu';
    case InProgress = 'en-cours';
    case Resolved = 'resolu';
    case Closed = 'cloture';

    public function label(): string
    {
        return match ($this) {
            self::Received => 'Reçu',
            self::InProgress => 'En cours',
            self::Resolved => 'Résolu',
            self::Closed => 'Clôturé',
        };
    }

    /**
     * Index de l'étape (0 à 3) pour la frise de suivi du ticket.
     */
    public function step(): int
    {
        return array_search($this, self::cases(), true);
    }

    /**
     * Couleur du badge Bootstrap dans l'administration.
     */
    public function badge(): string
    {
        return match ($this) {
            self::Received => 'text-bg-primary',
            self::InProgress => 'text-bg-warning',
            self::Resolved => 'text-bg-success',
            self::Closed => 'text-bg-secondary',
        };
    }

    /**
     * Ton du badge du site public (x-oic.badge).
     */
    public function tone(): string
    {
        return match ($this) {
            self::Received, self::InProgress => 'attente',
            self::Resolved, self::Closed => 'succes',
        };
    }
}
