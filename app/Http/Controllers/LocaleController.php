<?php

namespace App\Http\Controllers;

use App\Support\Localization;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/**
 * Ancien sélecteur de langue (POST /langue), conservé pour ne rien casser : la langue est désormais
 * portée par l'adresse (/… en français, /en/… en anglais, comme dans la v3) et le sélecteur FR | EN
 * est un lien. Cette route redirige vers la page précédente dans la langue choisie.
 */
class LocaleController extends Controller
{
    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'locale' => ['required', Rule::in(Localization::LOCALES)],
        ]);

        return redirect()->to(Localization::switchUrl(url()->previous(), $validated['locale']));
    }
}
