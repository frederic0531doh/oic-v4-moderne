<?php

use App\Mail\NewSubmission;
use App\Mail\SubmissionReceived;
use App\Models\Article;
use App\Models\FormSubmission;
use App\Models\Seminar;
use App\Models\User;
use App\Support\Localization;
use Illuminate\Support\Facades\Mail;

/*
| Version anglaise du site (/en), portage de oic-v3/tests/Feature/LocalizationTest.php adapté à la
| version moderne : routes, sélecteur de langue, textes, contenus en base, formulaires.
| L'administration reste en français.
*/

it('renders each public screen in English under /en', function (string $path) {
    $response = $this->get('/en'.$path)
        ->assertOk()
        ->assertSee('<html lang="en">', false)
        ->assertSee('>About<', false)
        ->assertDontSee('>À propos<', false);

    // En-tête commun (sauf l'accueil, qui a son menu flottant) : barre utilitaire en anglais.
    if ($path !== '') {
        $response->assertSee('Press room')->assertDontSee('Espace presse');
    }
})->with([
    'accueil' => [''],
    'missions' => ['/a-propos/missions-vision'],
    'valeurs' => ['/a-propos/valeurs-engagements'],
    'mot du DG' => ['/a-propos/mot-du-directeur-general'],
    'histoire' => ['/a-propos/histoire-chiffres-cles'],
    'gouvernance' => ['/a-propos/gouvernance'],
    'partenaires' => ['/a-propos/partenaires'],
    'portail chargeurs' => ['/services/portail-chargeurs'],
    'sysanev' => ['/services/sysanev'],
    'séminaires' => ['/services/seminaires'],
    'ticketing' => ['/services/ticketing'],
    'indicateurs' => ['/donnees/indicateurs-cles'],
    'observatoire' => ['/donnees/observatoire'],
    'documentation' => ['/ressources/documentation'],
    'faq' => ['/ressources/faq'],
    'contact' => ['/contact'],
    'rendez-vous' => ['/contact/rendez-vous'],
    'cartographie' => ['/contact/cartographie'],
    'actualités' => ['/actualites'],
    'article' => ['/actualites/lancement-de-sysanev'],
    'hommage' => ['/actualites/hommage-issoufou-sidibe'],
    'espace presse' => ['/espace-presse'],
    'transparence' => ['/transparence'],
    'recrutement' => ['/recrutement'],
    'informations légales' => ['/informations-legales/cgu'],
]);

it('keeps the French site at the root', function () {
    $this->get('/a-propos/missions-vision')
        ->assertOk()
        ->assertSee('<html lang="fr">', false)
        ->assertSee('sommes-nous ?')
        ->assertSee('Espace presse');
});

it('translates the page content, not only the interface', function () {
    $this->get('/en')
        ->assertSee('Discover SYSANEV')
        ->assertSee('Data &amp; Statistics', false)
        ->assertDontSee('Découvrir SYSANEV');

    $this->get('/en/a-propos/missions-vision')
        ->assertSee('Our values and commitments')
        ->assertDontSee('Nos valeurs et engagements');

    $this->get('/en/ressources/faq')
        ->assertSee('What is a shippers’ council?')
        ->assertSee('How can I contact the OIC?');
});

it('generates English links on English pages and French links on French pages', function () {
    $this->get('/en/contact')->assertSee('href="'.url('/en/services/ticketing').'"', false);
    $this->get('/contact')->assertSee('href="'.url('/services/ticketing').'"', false)
        ->assertDontSee('href="'.url('/en/services/ticketing').'"', false);
});

it('links each page to its other language version', function () {
    $this->get('/donnees/indicateurs-cles?mode=routier')
        ->assertSee('<link rel="alternate" hreflang="en" href="'.url('/en/donnees/indicateurs-cles?mode=routier').'">', false)
        ->assertSee('<link rel="alternate" hreflang="x-default" href="'.url('/donnees/indicateurs-cles?mode=routier').'">', false)
        ->assertSee('<link rel="canonical" href="'.url('/donnees/indicateurs-cles?mode=routier').'">', false)
        ->assertSee('href="'.url('/en/donnees/indicateurs-cles?mode=routier').'" hreflang="en"', false);

    $this->get('/en/actualites/lancement-de-sysanev')
        ->assertSee('<link rel="canonical" href="'.url('/en/actualites/lancement-de-sysanev').'">', false)
        ->assertSee('href="'.url('/actualites/lancement-de-sysanev').'" hreflang="fr"', false);
});

it('redirects the former POST language switch to the same page in the chosen language', function () {
    $this->from('/donnees/indicateurs-cles?mode=routier')
        ->post('/langue', ['locale' => 'en'])
        ->assertRedirect(url('/en/donnees/indicateurs-cles?mode=routier'));

    $this->from('/en/contact')
        ->post('/langue', ['locale' => 'fr'])
        ->assertRedirect(url('/contact'));
});

it('keeps the administration in French', function () {
    $this->actingAs(User::factory()->create());

    expect(route('admin.dashboard', absolute: false))->toBe('/admin');

    $this->get('/en/contact')->assertOk();
    $this->get('/admin')->assertOk()->assertSee('<html lang="fr"', false);
    $this->get('/en/admin')->assertNotFound();
});

it('shows the administration login page in French after an English page', function () {
    $this->get('/en/contact')->assertSee('<html lang="en">', false);

    $this->get('/admin/connexion')->assertOk()->assertSee('<html lang="fr"', false)->assertDontSee('lang="en"', false);
});

it('keeps French values in the forms and translates their labels', function () {
    $this->get('/en/services/ticketing')
        ->assertSee('<option value="Réclamation" >Complaint</option>', false);
});

it('validates and confirms an English form in English, and records the French values', function () {
    Mail::fake();

    $this->post('/en/contact', ['nom' => 'Jane Doe', 'email' => 'jane@company.com', 'message' => 'Hello'])
        ->assertSessionHasErrors(['consentement' => 'You must tick the consent box.']);

    $this->from('/en/contact')
        ->followingRedirects()
        ->post('/en/contact', [
            'nom' => 'Jane Doe',
            'email' => 'jane@company.com',
            'objet' => 'Partenariat',
            'message' => 'Hello, we would like a meeting.',
            'consentement' => '1',
        ])
        ->assertOk()
        ->assertSee('<html lang="en">', false)
        ->assertSee('Your request has been sent under number MSG-'.now()->year.'-00001', false);

    expect(FormSubmission::query()->sole()->subject)->toBe('Partenariat');
    Mail::assertQueued(SubmissionReceived::class, fn (SubmissionReceived $mail): bool => $mail->locale === 'en');
    Mail::assertQueued(NewSubmission::class, fn (NewSubmission $mail): bool => $mail->locale === 'fr');
});

it('shows English validation errors after an empty English form', function () {
    $this->from('/en/contact')
        ->followingRedirects()
        ->post('/en/contact', [])
        ->assertOk()
        ->assertSee('<html lang="en">', false)
        ->assertSee('The full name field is required.')
        ->assertDontSee('est obligatoire');
});

it('redirects an English ticket to the English ticketing page', function () {
    Mail::fake();

    $this->post('/en/services/ticketing', [
        'service' => 'SYSANEV',
        'nom' => 'Jane Doe',
        'email' => 'jane@company.com',
        'description' => 'Login problem.',
        'consentement' => '1',
    ])->assertRedirect(url('/en/services/ticketing'));
});

it('shows the English version of a news item, or the French text when it is missing', function () {
    $article = Article::factory()->create([
        'slug' => 'atelier-san-pedro',
        'title' => 'Atelier à San Pedro',
        'excerpt' => 'Un atelier pour les importateurs.',
        'category' => 'Événement',
        'translations' => ['en' => ['title' => 'Workshop in San Pedro']],
    ]);

    $this->get('/en/actualites/'.$article->slug)
        ->assertOk()
        ->assertSee('Workshop in San Pedro')
        ->assertSee('Un atelier pour les importateurs.')
        ->assertSee('Event');

    $this->get('/actualites/'.$article->slug)
        ->assertSee('Atelier à San Pedro')
        ->assertDontSee('Workshop in San Pedro');
});

it('seeds the English version of the initial news items and seminars', function () {
    $article = Article::query()->where('slug', 'lancement-de-sysanev')->sole();

    expect($article->translated('title', 'en'))->toBe('The OIC officially launches SYSANEV, a platform serving importers')
        ->and($article->translated('body', 'en'))->toContain('## Forecast, assess, simulate, optimise')
        ->and(Seminar::query()->where('slug', 'bsc-dut')->sole()->translated('title', 'en'))->toBe('Mastering the online BSC and the DUT');
});

it('shows the English seminar titles in /en', function () {
    $this->get('/en/services/seminaires')->assertSee('Mastering the online BSC and the DUT');
    $this->get('/services/seminaires')->assertDontSee('Mastering the online BSC and the DUT');
});

it('restores the French configuration after an English page', function () {
    $this->get('/en');
    $this->get('/a-propos/missions-vision')->assertSee('Le rôle de l’OIC auprès des chargeurs')->assertSee('Données');

    expect(config('oic.menu.1.label'))->toBe('À propos')
        ->and(Localization::routeName('en.contact.index', 'fr'))->toBe('contact.index');
});

it('shows the interactive map with the published sites, in French and in English', function () {
    $this->get('/contact/cartographie')
        ->assertOk()
        ->assertSee('x-data="oicMap(', false)
        ->assertSee('aria-label="Carte des implantations de l’OIC"', false)
        // Données des sites (positions des marqueurs) sérialisées dans la page.
        ->assertSee('[5.30625,-4.02178]', false)
        ->assertSee('Me localiser');

    $this->get('/en/contact/cartographie')
        ->assertOk()
        ->assertSee('aria-label="Map of OIC locations"', false)
        ->assertSee('Locate me')
        ->assertSee('Head office — Abidjan');
});
