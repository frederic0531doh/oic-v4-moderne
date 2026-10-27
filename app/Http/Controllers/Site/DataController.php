<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;

/** Rubrique « Données & Statistiques ». */
class DataController extends Controller
{
    private const ACTIVE = 'Données & Statistiques';

    public function indicators(): View
    {
        return view('pages.data.indicators', ['active' => self::ACTIVE]);
    }

    public function observatory(): View
    {
        return view('pages.data.observatory', ['active' => self::ACTIVE]);
    }
}
