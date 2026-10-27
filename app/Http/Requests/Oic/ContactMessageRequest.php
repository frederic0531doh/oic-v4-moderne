<?php

namespace App\Http\Requests\Oic;

/** Formulaire « Nous contacter » (Contact.dc.html, accueil). */
class ContactMessageRequest extends OicFormRequest
{
    protected function fieldRules(): array
    {
        return [
            'nom' => ['required', 'string', 'max:120'],
            'raison_sociale' => ['nullable', 'string', 'max:160'],
            'email' => ['required', 'email', 'max:160'],
            'telephone' => ['nullable', 'string', 'max:40'],
            'objet' => ['nullable', 'string', 'max:160'],
            'message' => ['required', 'string', 'max:5000'],
            'consentement' => ['accepted'],
        ];
    }

    protected function fieldAttributes(): array
    {
        return [
            'nom' => 'Nom et prénom',
            'raison_sociale' => 'Raison sociale',
            'email' => 'Adresse e-mail',
            'telephone' => 'Téléphone',
            'objet' => 'Objet',
            'message' => 'Message',
            'consentement' => 'Consentement',
        ];
    }
}
