<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;

/** Rubrique « Contact & Support ». */
class ContactController extends Controller
{
    private const ACTIVE = 'Contact & Support';

    public function index(): View
    {
        return view('pages.contact.index', ['active' => self::ACTIVE]);
    }

    public function appointment(): View
    {
        return view('pages.contact.appointment', ['active' => self::ACTIVE]);
    }

    public function map(): View
    {
        return view('pages.contact.map', ['active' => self::ACTIVE]);
    }
}
