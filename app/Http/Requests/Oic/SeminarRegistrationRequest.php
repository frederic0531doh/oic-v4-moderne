<?php

namespace App\Http\Requests\Oic;

/** Inscription à un séminaire (Seminaires.dc.html). */
class SeminarRegistrationRequest extends OicFormRequest
{
    protected function fieldRules(): array
    {
        return [
            'session_id' => ['required', 'string', 'max:80'],
            'nom' => ['required', 'string', 'max:120'],
            'entreprise' => ['required', 'string', 'max:160'],
            'profil' => ['nullable', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:160'],
            'telephone' => ['nullable', 'string', 'max:40'],
        ];
    }

    protected function fieldAttributes(): array
    {
        return [
            'session_id' => 'Session',
            'nom' => 'Nom et prénom',
            'entreprise' => 'Entreprise',
            'profil' => 'Profil',
            'email' => 'Adresse e-mail',
            'telephone' => 'Téléphone',
        ];
    }
}
