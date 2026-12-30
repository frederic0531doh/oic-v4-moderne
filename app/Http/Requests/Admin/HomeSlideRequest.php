<?php

namespace App\Http\Requests\Admin;

use App\Models\HomeSlide;
use App\Rules\SiteLink;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Création ou modification d'une diapositive de l'accueil.
 */
class HomeSlideRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'is_published' => $this->boolean('is_published'),
            'remove_pdf_fr' => $this->boolean('remove_pdf_fr'),
            'remove_pdf_en' => $this->boolean('remove_pdf_en'),
            'remove_poster_fr' => $this->boolean('remove_poster_fr'),
            'remove_poster_en' => $this->boolean('remove_poster_en'),
        ]);
    }

    /**
     * Tailles limitées à 2 Mo par fichier (upload_max_filesize) et 8 Mo par envoi (post_max_size).
     *
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        $poster = ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:1024'];
        $pdf = ['nullable', 'file', 'mimes:pdf', 'max:2048'];

        return [
            'eyebrow' => ['required', 'string', 'max:80'],
            'title' => ['required', 'string', 'max:160'],
            'subtitle' => ['required', 'string', 'max:400'],
            'cta' => ['required', 'string', 'max:60'],
            'url' => [Rule::requiredIf(! $this->willHaveFrenchPdf()), 'nullable', 'string', 'max:2048', new SiteLink],
            'image' => [$this->slide() ? 'nullable' : 'required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'pdf_fr' => $pdf,
            'pdf_en' => $pdf,
            'poster_fr' => $poster,
            'poster_en' => $poster,
            'remove_pdf_fr' => ['boolean'],
            'remove_pdf_en' => ['boolean'],
            'remove_poster_fr' => ['boolean'],
            'remove_poster_en' => ['boolean'],
            'is_published' => ['boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:9999'],
            'translations' => ['nullable', 'array'],
            'translations.en.eyebrow' => ['nullable', 'string', 'max:80'],
            'translations.en.title' => ['nullable', 'string', 'max:160'],
            'translations.en.subtitle' => ['nullable', 'string', 'max:400'],
            'translations.en.cta' => ['nullable', 'string', 'max:60'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'eyebrow' => 'étiquette',
            'title' => 'titre',
            'subtitle' => 'texte',
            'cta' => 'texte du bouton',
            'url' => 'lien du bouton',
            'image' => 'photo de fond',
            'pdf_fr' => 'PDF en français',
            'pdf_en' => 'PDF en anglais',
            'poster_fr' => 'affiche en français',
            'poster_en' => 'affiche en anglais',
            'sort_order' => 'ordre',
            'translations.en.eyebrow' => 'étiquette en anglais',
            'translations.en.title' => 'titre en anglais',
            'translations.en.subtitle' => 'texte en anglais',
            'translations.en.cta' => 'texte du bouton en anglais',
        ];
    }

    private function slide(): ?HomeSlide
    {
        $slide = $this->route('slide');

        return $slide instanceof HomeSlide ? $slide : null;
    }

    /**
     * Le bouton ouvre le PDF français : aucun lien n'est alors nécessaire.
     */
    private function willHaveFrenchPdf(): bool
    {
        return $this->hasFile('pdf_fr')
            || (isset($this->slide()?->notice['fr']['file']) && ! $this->boolean('remove_pdf_fr'));
    }
}
