<?php

namespace App\Http\Requests\Admin;

use App\Models\Seminar;
use Closure;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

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
        $this->merge([
            'is_published' => $this->boolean('is_published'),
            'remove_image' => $this->boolean('remove_image'),
        ]);
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'kind' => ['required', Rule::in(Seminar::KINDS)],
            'module_number' => ['nullable', 'integer', 'min:1', 'max:999'],
            'axis' => ['nullable', Rule::in(array_keys(Seminar::AXES))],
            'title' => ['required', 'string', 'max:200'],
            'place' => ['required', 'string', 'max:150'],
            'audience' => ['nullable', 'string', 'max:255'],
            'summary' => ['nullable', 'string', 'max:300'],
            'description' => ['nullable', 'string', 'max:10000'],
            'objectives' => ['nullable', 'string', 'max:5000'],
            'program' => ['nullable', 'string', 'max:5000'],
            'starts_on' => ['nullable', 'date'],
            'ends_on' => ['nullable', 'date', 'after_or_equal:starts_on'],
            'duration' => ['nullable', 'string', 'max:100'],
            'fee' => ['nullable', 'string', 'max:100'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'remove_image' => ['boolean'],
            'image_alt' => ['nullable', 'string', 'max:255'],
            'gallery' => ['nullable', 'array', 'max:'.Seminar::GALLERY_MAX],
            'gallery.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'remove_gallery' => ['nullable', 'array'],
            'remove_gallery.*' => ['string'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:9999'],
            'is_published' => ['boolean'],
            'translations' => ['nullable', 'array'],
            'translations.en.title' => ['nullable', 'string', 'max:200'],
            'translations.en.audience' => ['nullable', 'string', 'max:255'],
            'translations.en.summary' => ['nullable', 'string', 'max:300'],
            'translations.en.description' => ['nullable', 'string', 'max:10000'],
            'translations.en.objectives' => ['nullable', 'string', 'max:5000'],
            'translations.en.program' => ['nullable', 'string', 'max:5000'],
            'translations.en.duration' => ['nullable', 'string', 'max:100'],
            'translations.en.fee' => ['nullable', 'string', 'max:100'],
            'translations.en.image_alt' => ['nullable', 'string', 'max:255'],
        ];
    }

    /**
     * La galerie (photos gardées + nouvelles photos) ne dépasse pas Seminar::GALLERY_MAX.
     *
     * @return array<int, Closure(Validator): void>
     */
    public function after(): array
    {
        return [
            function (Validator $validator): void {
                $seminar = $this->route('seminar');
                $kept = array_diff($seminar instanceof Seminar ? ($seminar->gallery ?? []) : [], (array) $this->input('remove_gallery', []));
                $total = count($kept) + count((array) $this->file('gallery', []));

                if ($total > Seminar::GALLERY_MAX) {
                    $validator->errors()->add('gallery', 'La galerie compte au plus '.Seminar::GALLERY_MAX.' photos : retirez-en avant d’en ajouter ('.$total.' demandées).');
                }
            },
        ];
    }
}
