<?php

namespace App\Http\Requests\Oic;

/** Création d'un ticket (Ticketing.dc.html). */
class TicketRequest extends OicFormRequest
{
    protected function fieldRules(): array
    {
        return [
            'service' => ['required', 'string', 'max:120'],
            'type' => ['nullable', 'string', 'max:120'],
            'nom' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:160'],
            'reference' => ['nullable', 'string', 'max:80'],
            'telephone' => ['nullable', 'string', 'max:40'],
            'description' => ['required', 'string', 'max:5000'],
            'consentement' => ['accepted'],
        ];
    }

    protected function fieldAttributes(): array
    {
        return [
            'service' => 'Service concerné',
            'type' => 'Type de demande',
            'nom' => 'Nom et prénom',
            'email' => 'Adresse e-mail',
            'reference' => 'Référence du dossier',
            'telephone' => 'Téléphone',
            'description' => 'Description',
            'consentement' => 'Consentement',
        ];
    }
}
