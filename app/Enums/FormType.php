<?php

namespace App\Enums;

/**
 * Formulaires publics du site, traités dans l'administration.
 */
enum FormType: string
{
    case Contact = 'contact';
    case Ticket = 'ticket';
    case Appointment = 'rendez-vous';
    case Seminar = 'seminaire';
    case Ethics = 'signalement';
    case JobApplication = 'candidature';

    public function label(): string
    {
        return match ($this) {
            self::Contact => 'Message de contact',
            self::Ticket => 'Ticket',
            self::Appointment => 'Rendez-vous',
            self::Seminar => 'Inscription séminaire',
            self::Ethics => 'Signalement éthique',
            self::JobApplication => 'Candidature',
        };
    }

    /**
     * Préfixe du numéro de référence (TCK-2026-00001…).
     */
    public function prefix(): string
    {
        return match ($this) {
            self::Contact => 'MSG',
            self::Ticket => 'TCK',
            self::Appointment => 'RDV',
            self::Seminar => 'SEM',
            self::Ethics => 'ETH',
            self::JobApplication => 'CAN',
        };
    }

    /**
     * Icône Bootstrap Icons du menu d'administration.
     */
    public function icon(): string
    {
        return match ($this) {
            self::Contact => 'bi-envelope',
            self::Ticket => 'bi-life-preserver',
            self::Appointment => 'bi-calendar-check',
            self::Seminar => 'bi-mortarboard',
            self::Ethics => 'bi-shield-exclamation',
            self::JobApplication => 'bi-person-badge',
        };
    }
}
