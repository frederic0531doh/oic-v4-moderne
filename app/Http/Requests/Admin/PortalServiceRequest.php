<?php

namespace App\Http\Requests\Admin;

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
        $rules = [];

        foreach (['digital', 'field'] as $type) {
            $offers = config('oic-content.portal.'.$type);
            $ids = array_column($offers, 'id');
            $rules[$type] = ['required', 'array:'.implode(',', $ids)];

            foreach ($offers as $offer) {
                $prefix = $type.'.'.$offer['id'];
                $keys = ['title', 'text', 'points_text', 'cta', 'image'];
                $rules[$prefix] = ['required', 'array:'.implode(',', $keys)];
                $rules[$prefix.'.title'] = ['required', 'string', 'max:255'];
                $rules[$prefix.'.text'] = ['required', 'string', 'max:3000'];
                $rules[$prefix.'.points_text'] = ['required', 'string', 'max:2000'];
                $rules[$prefix.'.cta'] = ['required', 'string', 'max:120'];
                $rules[$prefix.'.image'] = ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'];

                if ($type === 'digital') {
                    $keys[] = 'since';
                    $rules[$prefix] = ['required', 'array:'.implode(',', $keys)];
                    $rules[$prefix.'.since'] = ['required', 'string', 'max:255'];
                } else {
                    $keys[] = 'kind';
                    $rules[$prefix] = ['required', 'array:'.implode(',', $keys)];
                    $rules[$prefix.'.kind'] = ['required', 'string', 'max:100'];
                }
            }
        }

        return $rules;
    }
}
