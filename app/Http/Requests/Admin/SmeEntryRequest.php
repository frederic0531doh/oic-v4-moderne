<?php

namespace App\Http\Requests\Admin;

use App\Enums\SmePage;
use App\Enums\SmeSource;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Création ou modification d'un élément de l'intranet SME (texte, info-bulle, liens vers le Cloud).
 */
class SmeEntryRequest extends FormRequest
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
            'page' => ['required', Rule::enum(SmePage::class)],
            'section' => ['required', 'string', 'max:150'],
            'label' => ['required', 'string', 'max:200'],
            'tooltip' => ['nullable', 'string', 'max:1000'],
            'details' => ['nullable', 'string', 'max:2000'],
            'tags' => ['nullable', 'string', 'max:150'],
            'source' => ['nullable', Rule::enum(SmeSource::class)],
            'document_url' => ['nullable', 'url:http,https', 'max:2048'],
            'certificate_url' => ['nullable', 'url:http,https', 'max:2048'],
            'video_url' => ['nullable', 'url:http,https', 'max:2048'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:99999'],
            'is_published' => ['boolean'],
        ];
    }
}
