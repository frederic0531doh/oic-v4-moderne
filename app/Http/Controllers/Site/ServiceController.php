<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;

/** Rubrique « Services ». */
class ServiceController extends Controller
{
    private const ACTIVE = 'Services';

    public function portal(): View
    {
        return view('pages.services.portal', ['active' => self::ACTIVE]);
    }

    public function sysanev(): View
    {
        return view('pages.services.sysanev', ['active' => self::ACTIVE]);
    }

    public function seminars(): View
    {
        return view('pages.services.seminars', ['active' => self::ACTIVE]);
    }

    public function ticketing(): View
    {
        return view('pages.services.ticketing', ['active' => self::ACTIVE]);
    }
}
