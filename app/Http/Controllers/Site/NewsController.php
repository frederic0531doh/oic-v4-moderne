<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;

/** Actualités, article et hommage à M. Issoufou SIDIBÉ. */
class NewsController extends Controller
{
    private const ACTIVE = 'Aucun';

    public function index(): View
    {
        return view('pages.news.index', ['active' => self::ACTIVE]);
    }

    public function show(string $slug): View
    {
        // Provisoire : les articles seront chargés depuis config/oic-content.php puis un modèle Eloquent.
        return view('pages.news.show', ['active' => self::ACTIVE, 'slug' => $slug]);
    }

    public function tribute(): View
    {
        return view('pages.news.tribute', ['active' => self::ACTIVE]);
    }
}
