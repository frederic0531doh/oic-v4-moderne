<?php

namespace App\Http\Requests\Oic;

use App\Models\Seminar;
use App\Support\Localization;
use Illuminate\Validation\Rule;

/** Inscription à un séminaire (Seminaires.dc.html). */
class SeminarRegistrationRequest extends OicFormRequest
{
    protected function fieldRules(): array
    {
        return [
            // Sessions publiées et à venir de la base (slugs de l'administration › Séminaires), comme dans la v3.
            'session_id' => ['required', 'string', 'max:80', Rule::in(Seminar::query()->published()->upcoming()->pluck('slug')->all())],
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
        // Messages propres au français ; en anglais, ceux de Laravel et de lang/en/validation.php.
        if (! Localization::isDefault()) {
            return parent::messages();
        }

        return [
            ...parent::messages(),
            'session_id.in' => 'Choisissez l’une des sessions proposées.',
        ];
    }
}
