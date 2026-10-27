<?php

namespace App\Http\Requests\Admin;

use App\Enums\SiteType;
use App\Models\Site;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

/**
 * Création ou modification d'une implantation. Un seul siège est autorisé.
 */
class SiteRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    protected function prepareForValidation(): void
    {
        $this->merge(['is_published' => $this->boolean('is_published')]);
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'type' => ['required', Rule::enum(SiteType::class)],
            'name' => ['required', 'string', 'max:150'],
            'address' => ['nullable', 'string', 'max:255'],
            'postal_box' => ['nullable', 'string', 'max:100'],
            'phone' => ['nullable', 'string', 'max:60'],
            'email' => ['nullable', 'email', 'max:190'],
            'opening_hours' => ['nullable', 'string', 'max:150'],
            'description' => ['nullable', 'string', 'max:255'],
            'latitude' => ['nullable', 'required_with:longitude', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'required_with:latitude', 'numeric', 'between:-180,180'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:9999'],
            'is_published' => ['boolean'],
        ];
    }

    /**
     * @return array<int, callable(Validator): void>
     */
    public function after(): array
    {
        return [
            function (Validator $validator): void {
                if ($this->input('type') !== SiteType::Headquarters->value) {
                    return;
                }

                $otherHeadquarters = Site::query()
                    ->where('type', SiteType::Headquarters)
                    ->when($this->route('site'), fn ($query, Site $site) => $query->whereKeyNot($site->getKey()))
                    ->exists();

                if ($otherHeadquarters) {
                    $validator->errors()->add('type', 'Le siège existe déjà : modifiez-le plutôt que d’en créer un second.');
                }
            },
        ];
    }
}
