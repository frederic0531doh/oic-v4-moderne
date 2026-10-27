<?php

namespace App\Http\Requests\Oic;

use App\Support\Localization;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

/**
 * Base des formulaires publics du site oic.ci : messages en français et champ anti-robot.
 * En anglais (/en), les messages et noms de champs viennent de lang/en/validation.php (repris de la v3)
 * et des messages anglais de Laravel : les textes français ci-dessous ne s'appliquent qu'au français.
 *
 * Le champ piège « site_web » est masqué dans les formulaires (voir <x-oic.honeypot />) :
 * il doit rester vide.
 */
abstract class OicFormRequest extends FormRequest
{
    public const HONEYPOT = 'site_web';

    public function authorize(): bool
    {
        return true;
    }

    /**
     * Règles propres au formulaire.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    abstract protected function fieldRules(): array;

    /**
     * Libellés des champs, repris des étiquettes de la maquette.
     *
     * @return array<string, string>
     */
    abstract protected function fieldAttributes(): array;

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return array_merge($this->fieldRules(), [
            self::HONEYPOT => ['prohibited'],
        ]);
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return Localization::isDefault() ? $this->fieldAttributes() : [];
    }

    /**
     * @return array<string, string|array<string, string>>
     */
    public function messages(): array
    {
        if (! Localization::isDefault()) {
            return [];
        }

        return [
            'required' => 'Le champ « :attribute » est obligatoire.',
            'accepted' => 'Vous devez accepter le traitement de vos données pour envoyer ce formulaire.',
            'email' => 'Saisissez une adresse e-mail valide, par exemple nom@entreprise.ci.',
            'string' => 'Le champ « :attribute » doit être un texte.',
            'max' => [
                'string' => 'Le champ « :attribute » ne doit pas dépasser :max caractères.',
                'file' => 'Le fichier « :attribute » ne doit pas dépasser 5 Mo.',
                'numeric' => 'Le champ « :attribute » ne doit pas dépasser :max.',
                'array' => 'Le champ « :attribute » ne doit pas contenir plus de :max éléments.',
            ],
            'file' => 'Le champ « :attribute » doit être un fichier.',
            'mimes' => 'Le fichier « :attribute » doit être au format : :values.',
            'date' => 'Saisissez une date valide pour « :attribute ».',
            'after_or_equal' => 'Choisissez une date à partir d’aujourd’hui.',
            'boolean' => 'La valeur du champ « :attribute » n’est pas valide.',
            'in' => 'Choisissez une valeur de la liste pour « :attribute ».',
            self::HONEYPOT.'.prohibited' => 'Votre envoi n’a pas pu être traité.',
        ];
    }
}
