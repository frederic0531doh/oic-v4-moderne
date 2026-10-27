<?php

namespace App\Http\Requests\Oic;

/** Candidature (Recrutement.dc.html). */
class CareerApplicationRequest extends OicFormRequest
{
    protected function fieldRules(): array
    {
        return [
            'nom' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:160'],
            'domaine' => ['nullable', 'string', 'max:120'],
            'contrat' => ['nullable', 'string', 'max:80'],
            'cv' => ['required', 'file', 'mimes:pdf', 'max:5120'],
            'lettre' => ['nullable', 'file', 'mimes:pdf', 'max:5120'],
        ];
    }

    protected function fieldAttributes(): array
    {
        return [
            'nom' => 'Nom et prénom',
            'email' => 'Adresse e-mail',
            'domaine' => 'Domaine souhaité',
            'contrat' => 'Type de contrat',
            'cv' => 'CV',
            'lettre' => 'Lettre de motivation',
        ];
    }
}
