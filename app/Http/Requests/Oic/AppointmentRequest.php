<?php

namespace App\Http\Requests\Oic;

/** Rendez-vous en ligne (RendezVous.dc.html). */
class AppointmentRequest extends OicFormRequest
{
    protected function fieldRules(): array
    {
        return [
            'objet' => ['required', 'string', 'max:160'],
            'site' => ['required', 'string', 'max:160'],
            'date' => ['required', 'date', 'after_or_equal:today'],
            'creneau' => ['required', 'string', 'max:40'],
            'nom' => ['required', 'string', 'max:120'],
            'entreprise' => ['nullable', 'string', 'max:160'],
            'email' => ['required', 'email', 'max:160'],
            'telephone' => ['nullable', 'string', 'max:40'],
        ];
    }

    protected function fieldAttributes(): array
    {
        return [
            'objet' => 'Objet du rendez-vous',
            'site' => 'Site OIC',
            'date' => 'Date',
            'creneau' => 'Créneau',
            'nom' => 'Nom et prénom',
            'entreprise' => 'Entreprise',
            'email' => 'Adresse e-mail',
            'telephone' => 'Téléphone',
        ];
    }
}
