<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;

/** Rubrique « Ressources ». */
class ResourceController extends Controller
{
    private const ACTIVE = 'Ressources';

    public function docs(): View
    {
        return view('pages.resources.docs', ['active' => self::ACTIVE]);
    }

    public function faq(): View
    {
        return view('pages.resources.faq', ['active' => self::ACTIVE]);
    }
}
