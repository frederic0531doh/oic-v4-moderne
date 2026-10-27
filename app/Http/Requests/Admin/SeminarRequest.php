<?php

namespace App\Http\Requests\Admin;

use App\Models\Seminar;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Création ou modification d'une session de séminaire ou de formation.
 */
class SeminarRequest extends FormRequest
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
            'kind' => ['required', Rule::in(Seminar::KINDS)],
            'title' => ['required', 'string', 'max:200'],
            'place' => ['required', 'string', 'max:150'],
            'audience' => ['nullable', 'string', 'max:255'],
            'starts_on' => ['nullable', 'date'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:9999'],
            'is_published' => ['boolean'],
            'translations' => ['nullable', 'array'],
            'translations.en.title' => ['nullable', 'string', 'max:200'],
            'translations.en.audience' => ['nullable', 'string', 'max:255'],
        ];
    }
}
