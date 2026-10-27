<?php

namespace App\Http\Requests\Oic;

use Illuminate\Validation\Rule;

/** Inscription à un séminaire (Seminaires.dc.html). */
class SeminarRegistrationRequest extends OicFormRequest
{
    protected function fieldRules(): array
    {
        return [
            // Sessions de config/oic-content.php (« seminars.sessions »), en attendant un modèle Eloquent.
            'session_id' => ['required', 'string', 'max:80', Rule::in(array_column(config('oic-content.seminars.sessions', []), 'id'))],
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

    /**
     * @return array<string, string|array<string, string>>
     */
    public function messages(): array
    {
        return [
            ...parent::messages(),
            'session_id.in' => 'Choisissez l’une des sessions proposées.',
        ];
    }
}
