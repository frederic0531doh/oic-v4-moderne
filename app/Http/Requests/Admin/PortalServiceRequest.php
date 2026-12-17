<?php

namespace App\Http\Requests\Admin;

use Closure;
use Illuminate\Foundation\Http\FormRequest;

class PortalServiceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        if ($this->routeIs('admin.portal-services.image.update')) {
            return [
                'image' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            ];
        }

        $type = $this->route('type');
        $offerId = $this->route('offer');
        $offer = collect(config('oic-content.portal.'.$type))->firstWhere('id', $offerId);

        abort_unless(is_array($offer), 404);

        $rules = [
            'title' => ['required', 'string', 'max:255'],
            'text' => ['required', 'string', 'max:3000'],
            'points_text' => ['required', 'string', 'max:2000'],
            'cta' => ['required', 'string', 'max:120'],
            'url' => [
                'required',
                'string',
                'max:2048',
                function (string $attribute, mixed $value, Closure $fail): void {
                    if (! is_string($value)) {
                        $fail('Indiquez une URL complète, un chemin interne ou utilisez #.');

                        return;
                    }

                    if ($value === '#') {
                        return;
                    }

                    if (str_starts_with($value, '/') && ! str_starts_with($value, '//') && ! str_contains($value, '\\')) {
                        return;
                    }

                    $scheme = parse_url($value, PHP_URL_SCHEME);

                    if (! filter_var($value, FILTER_VALIDATE_URL) || ! in_array($scheme, ['http', 'https'], true)) {
                        $fail('Indiquez une URL http:// ou https://, un chemin interne commençant par /, ou utilisez #.');
                    }
                },
            ],
        ];

        if ($type === 'digital') {
            $rules['since'] = ['required', 'string', 'max:255'];
        } else {
            $rules['kind'] = ['required', 'string', 'max:100'];
        }

        return $rules;
    }
}
