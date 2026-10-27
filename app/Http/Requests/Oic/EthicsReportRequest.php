<?php

namespace App\Http\Requests\Oic;

/**
 * Signalement éthique (Transparence.dc.html).
 * Si « anonyme » est coché, le nom et le contact sont exclus des données validées.
 */
class EthicsReportRequest extends OicFormRequest
{
    protected function fieldRules(): array
    {
        return [
            'anonyme' => ['nullable', 'boolean'],
            'nom' => ['exclude_if:anonyme,1', 'nullable', 'string', 'max:120'],
            'contact' => ['exclude_if:anonyme,1', 'nullable', 'string', 'max:160'],
            'nature' => ['nullable', 'string', 'max:120'],
            'description' => ['required', 'string', 'max:5000'],
            'piece_jointe' => ['nullable', 'file', 'mimes:pdf,jpg,png', 'max:5120'],
        ];
    }

    protected function fieldAttributes(): array
    {
        return [
            'anonyme' => 'Signalement anonyme',
            'nom' => 'Nom et prénom',
            'contact' => 'E-mail ou téléphone',
            'nature' => 'Nature du signalement',
            'description' => 'Description des faits',
            'piece_jointe' => 'Pièce jointe',
        ];
    }
}
