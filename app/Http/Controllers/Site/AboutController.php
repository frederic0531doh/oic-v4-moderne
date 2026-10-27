<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;

/** Rubrique « À propos ». */
class AboutController extends Controller
{
    private const ACTIVE = 'À propos';

    public function missions(): View
    {
        return view('pages.about.missions', ['active' => self::ACTIVE]);
    }

    public function values(): View
    {
        return view('pages.about.values', ['active' => self::ACTIVE]);
    }

    public function dg(): View
    {
        return view('pages.about.dg', ['active' => self::ACTIVE]);
    }

    public function history(): View
    {
        return view('pages.about.history', ['active' => self::ACTIVE]);
    }

    public function governance(): View
    {
        return view('pages.about.governance', ['active' => self::ACTIVE]);
    }

    public function partners(): View
    {
        return view('pages.about.partners', ['active' => self::ACTIVE]);
    }
}
