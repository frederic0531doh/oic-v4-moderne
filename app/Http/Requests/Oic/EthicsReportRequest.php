<?php

namespace App\Http\Requests\Oic;

use Illuminate\Validation\Rule;

/**
 * Signalement éthique (Transparence.dc.html). Règles reprises de la v3 (StoreEthicsReportRequest).
 * Si « anonyme » est coché, le nom et le contact sont exclus des données validées : ils ne sont jamais conservés.
 */
class EthicsReportRequest extends OicFormRequest
{
    protected function fieldRules(): array
    {
        return [
            'anonyme' => ['nullable', 'boolean'],
            'nom' => ['exclude_if:anonyme,1', 'nullable', 'string', 'max:150'],
            'contact' => ['exclude_if:anonyme,1', 'nullable', 'string', 'max:190'],
            'nature' => ['nullable', Rule::in(config('oic-content.transparency.report_kinds', []))],
            'description' => ['required', 'string', 'max:10000'],
            'piece_jointe' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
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
