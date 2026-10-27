<?php

namespace App\Http\Requests\Oic;

use Illuminate\Validation\Rule;

/**
 * Candidature (Recrutement.dc.html). Règles reprises de la v3 (StoreJobApplicationRequest) :
 * CV obligatoire, lettre facultative, en PDF de 5 Mo maximum ; domaine et contrat parmi les listes de la page.
 */
class CareerApplicationRequest extends OicFormRequest
{
    protected function fieldRules(): array
    {
        $content = config('oic-content.careers');

        return [
            'nom' => ['required', 'string', 'max:150'],
            'email' => ['required', 'email', 'max:190'],
            'domaine' => ['nullable', Rule::in($content['domains'] ?? [])],
            'contrat' => ['nullable', Rule::in($content['contracts'] ?? [])],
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
