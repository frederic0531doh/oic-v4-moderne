<?php

namespace App\Http\Requests\Admin;

use App\Rules\SiteLink;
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
            'url' => ['required', 'string', 'max:2048', new SiteLink],
        ];

        if ($type === 'digital') {
            $rules['since'] = ['required', 'string', 'max:255'];
        } else {
            $rules['kind'] = ['required', 'string', 'max:100'];
        }

        return $rules;
    }
}
