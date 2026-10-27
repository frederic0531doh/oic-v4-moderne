<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/** Sélecteur de langue FR | EN de l'en-tête. */
class LocaleController extends Controller
{
    public function update(Request $request): RedirectResponse
    {
        /** @var array<int, string> $locales */
        $locales = config('oic.locales', ['fr', 'en']);

        $validated = $request->validate([
            'locale' => ['required', Rule::in($locales)],
        ]);

        $request->session()->put('locale', $validated['locale']);

        return back();
    }
}
