<?php

use App\Http\Controllers\LocaleController;
use App\Http\Controllers\Site\AboutController;
use App\Http\Controllers\Site\ChatbotController;
use App\Http\Controllers\Site\ContactController;
use App\Http\Controllers\Site\DataController;
use App\Http\Controllers\Site\FormController;
use App\Http\Controllers\Site\HomeController;
use App\Http\Controllers\Site\NewsController;
use App\Http\Controllers\Site\PageController;
use App\Http\Controllers\Site\ResourceController;
use App\Http\Controllers\Site\SeoController;
use App\Http\Controllers\Site\ServiceController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Site oic.ci — version moderne (docs/oic/routes.md)
|--------------------------------------------------------------------------
|
| Comme dans la v3, les routes publiques sont déclarées une fois et enregistrées deux fois :
| en français à la racine, puis en anglais sous /en (noms préfixés par « en. »).
| route('nom') renvoie la version de la langue courante (App\Routing\LocalizedUrlGenerator,
| App\Support\Localization). L'administration (routes/admin.php) n'existe qu'en français.
|
*/

$publicRoutes = function (): void {
    Route::get('/', HomeController::class)->name('home');

    Route::prefix('a-propos')->name('about.')->controller(AboutController::class)->group(function () {
        Route::get('missions-vision', 'missions')->name('missions');
        Route::get('valeurs-engagements', 'values')->name('values');
        Route::get('mot-du-directeur-general', 'dg')->name('dg');
        Route::get('histoire-chiffres-cles', 'history')->name('history');
        Route::get('gouvernance', 'governance')->name('governance');
        Route::get('partenaires', 'partners')->name('partners');
    });

    Route::prefix('services')->name('services.')->controller(ServiceController::class)->group(function () {
        Route::get('portail-chargeurs', 'portal')->name('portal');
        Route::get('sysanev', 'sysanev')->name('sysanev');
        Route::get('seminaires', 'seminars')->name('seminars');
        Route::get('ticketing', 'ticketing')->name('ticketing');
    });

    // Fiche d'une formation, puis sa page d'inscription (envoi : seminars.register, plus bas).
    Route::prefix('services/seminaires')->name('seminars.')->controller(ServiceController::class)->group(function () {
        Route::get('{slug}', 'seminar')->where('slug', '[a-z0-9-]+')->name('show');
        Route::get('{slug}/inscription', 'seminarRegistration')->where('slug', '[a-z0-9-]+')->name('registration');
    });

    Route::prefix('donnees')->name('data.')->controller(DataController::class)->group(function () {
        Route::get('indicateurs-cles', 'indicators')->name('indicators');
        Route::get('observatoire', 'observatory')->name('observatory');
    });

    Route::prefix('ressources')->name('resources.')->controller(ResourceController::class)->group(function () {
        Route::get('documentation', 'docs')->name('docs');
        Route::get('faq', 'faq')->name('faq');
    });

    Route::prefix('contact')->name('contact.')->controller(ContactController::class)->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('rendez-vous', 'appointment')->name('appointment');
        Route::get('cartographie', 'map')->name('map');
    });

    // « news.tribute » est déclarée avant « news.show » pour ne pas être captée par {slug}.
    Route::prefix('actualites')->name('news.')->controller(NewsController::class)->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('hommage-issoufou-sidibe', 'tribute')->name('tribute');
        Route::get('{slug}', 'show')->where('slug', '[a-z0-9-]+')->name('show');
    });

    Route::controller(PageController::class)->group(function () {
        Route::get('espace-presse', 'press')->name('press');
        Route::get('transparence', 'transparency')->name('transparency');
        Route::get('recrutement', 'careers')->name('careers');
        Route::get('informations-legales/{section?}', 'legal')
            ->whereIn('section', array_keys(config('oic.legal_sections', [])))
            ->name('legal');
    });

    // Formulaires (POST) : anti-robot (champ piège + limitation de débit).
    Route::controller(FormController::class)->middleware('throttle:6,1')->group(function () {
        Route::post('contact', 'contact')->name('contact.store');
        Route::post('services/ticketing', 'ticket')->name('tickets.store');
        Route::post('contact/rendez-vous', 'appointment')->name('appointments.store');
        Route::post('services/seminaires/inscription', 'seminar')->name('seminars.register');
        Route::post('transparence/signalement', 'ethics')->name('ethics.store');
        Route::post('recrutement/candidature', 'career')->name('careers.apply');
    });
    Route::get('services/ticketing/suivi', [FormController::class, 'trackTicket'])
        ->middleware('throttle:30,1')
        ->name('tickets.track');
};

Route::group([], $publicRoutes);
Route::prefix('en')->name('en.')->group($publicRoutes);

// Référencement : plan du site (toutes les langues) et consignes aux robots, hors préfixe de langue.
Route::get('sitemap.xml', [SeoController::class, 'sitemap'])->name('sitemap');
Route::get('robots.txt', [SeoController::class, 'robots'])->name('robots');

// Chatbot « Assistant virtuel » (x-oic.chatbot) : une seule adresse, la langue vient de la question.
Route::post('assistant/messages', ChatbotController::class)->middleware('throttle:oic-chatbot')->name('chatbot.messages');

// Ancien sélecteur de langue (formulaire POST) : redirige vers la même page dans la langue choisie.
Route::post('langue', [LocaleController::class, 'update'])->middleware('throttle:30,1')->name('locale.switch');

// Page de démonstration des composants : environnement local uniquement.
if (app()->environment('local')) {
    Route::view('_oic/composants', 'dev.oic-components', ['active' => 'Aucun'])->name('dev.oic-components');
}

/*
|--------------------------------------------------------------------------
| Administration (AdminLTE v4, reprise de la v3) : /admin
|--------------------------------------------------------------------------
*/

require __DIR__.'/admin.php';

/*
|--------------------------------------------------------------------------
| Kit de démarrage (Inertia) : tableau de bord et réglages — DÉSACTIVÉS
|--------------------------------------------------------------------------
|
| Remplacés par l'administration (/admin). Pour les réactiver, décommenter
| les lignes ci-dessous (et voir config/fortify.php, FortifyServiceProvider).
|
*/

// Route::middleware(['auth', 'verified'])->group(function () {
//     Route::inertia('dashboard', 'Dashboard')->name('dashboard');
// });

// require __DIR__.'/settings.php';
