<?php

use App\Http\Controllers\Admin\ArticleController;
use App\Http\Controllers\Admin\AuthenticatedSessionController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\HomeSlideController;
use App\Http\Controllers\Admin\PasswordController;
use App\Http\Controllers\Admin\PortalServiceController;
use App\Http\Controllers\Admin\SeminarController;
use App\Http\Controllers\Admin\SiteController;
use App\Http\Controllers\Admin\SubmissionController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Administration (AdminLTE v4) — /admin, reprise de la v3
|--------------------------------------------------------------------------
|
| Connexion par identifiant ; le compte initial « admin » doit changer son mot de passe
| avant d'accéder au reste de l'administration (middleware password.changed).
| Fichier chargé par routes/web.php.
|
*/

// locale.default:fr : l'administration reste en français, même après une visite du site en /en.
Route::prefix('admin')->name('admin.')->middleware('locale.default:fr')->group(function () {
    Route::middleware('guest')->group(function () {
        Route::get('connexion', [AuthenticatedSessionController::class, 'create'])->name('login');
        Route::post('connexion', [AuthenticatedSessionController::class, 'store'])->middleware('throttle:admin-login')->name('login.store');
    });

    Route::middleware(['auth', 'password.changed'])->group(function () {
        Route::post('deconnexion', [AuthenticatedSessionController::class, 'destroy'])->name('logout');

        Route::get('mot-de-passe', [PasswordController::class, 'edit'])->name('password.edit');
        Route::put('mot-de-passe', [PasswordController::class, 'update'])->name('password.update');

        Route::get('/', DashboardController::class)->name('dashboard');

        Route::resource('implantations', SiteController::class)->except('show')->parameters(['implantations' => 'site'])->names('sites');
        Route::resource('actualites', ArticleController::class)->except('show')->parameters(['actualites' => 'article'])->names('articles');
        Route::resource('seminaires', SeminarController::class)->except('show')->parameters(['seminaires' => 'seminar'])->names('seminars');

        Route::resource('slides', HomeSlideController::class)->except('show')->parameters(['slides' => 'slide'])->names('home-slides');

        Route::get('portail-chargeurs', [PortalServiceController::class, 'edit'])->name('portal-services.edit');
        Route::put('portail-chargeurs/{type}/{offer}', [PortalServiceController::class, 'update'])
            ->where('type', 'digital|field')
            ->name('portal-services.update');
        Route::put('portail-chargeurs/{type}/{offer}/image', [PortalServiceController::class, 'updateImage'])
            ->where('type', 'digital|field')
            ->name('portal-services.image.update');

        Route::get('demandes', [SubmissionController::class, 'index'])->name('submissions.index');
        Route::get('demandes/{submission:reference}', [SubmissionController::class, 'show'])->name('submissions.show');
        Route::put('demandes/{submission:reference}', [SubmissionController::class, 'update'])->name('submissions.update');
        Route::delete('demandes/{submission:reference}', [SubmissionController::class, 'destroy'])->name('submissions.destroy');
        Route::get('demandes/{submission:reference}/pieces/{index}', [SubmissionController::class, 'attachment'])->whereNumber('index')->name('submissions.attachment');
    });
});
