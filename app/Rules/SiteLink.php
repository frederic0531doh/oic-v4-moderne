<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

/**
 * Lien saisi dans l'administration : URL http(s), chemin interne commençant par « / », ou « # » (aucun lien).
 */
class SiteLink implements ValidationRule
{
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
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
    }
}
