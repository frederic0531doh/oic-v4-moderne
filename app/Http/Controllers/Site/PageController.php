<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;

/** Pages du pied de page : espace presse, transparence, recrutement, informations légales. */
class PageController extends Controller
{
    private const ACTIVE = 'Aucun';

    public function press(): View
    {
        return view('pages.press', ['active' => self::ACTIVE]);
    }

    public function transparency(): View
    {
        return view('pages.transparency', ['active' => self::ACTIVE]);
    }

    public function careers(): View
    {
        return view('pages.careers', ['active' => self::ACTIVE]);
    }

    public function legal(?string $section = null): View
    {
        /** @var array<string, string> $sections */
        $sections = config('oic.legal_sections', []);

        return view('pages.legal', [
            'active' => self::ACTIVE,
            'sections' => $sections,
            'section' => $section ?? array_key_first($sections),
        ]);
    }
}
