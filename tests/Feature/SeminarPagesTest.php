<?php

use App\Enums\FormType;
use App\Models\FormSubmission;
use App\Models\Seminar;
use App\Models\User;
use Database\Seeders\SeminarSeeder;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;

/*
| Séminaires & formations : catalogue (services.seminars), fiche de chaque formation (seminars.show)
| et page d'inscription séparée (seminars.registration, envoi vers seminars.register).
*/

function detailedSeminar(array $attributes = []): Seminar
{
    return Seminar::factory()->create([
        'slug' => 'incoterms-en-pratique',
        'kind' => 'Formation',
        'title' => 'Incoterms en pratique',
        'summary' => 'Choisir le bon Incoterm pour chaque opération.',
        'description' => "Premier paragraphe de présentation.\n\nSecond paragraphe de présentation.",
        'objectives' => "- Comprendre les Incoterms\n- Répartir les coûts et les risques",
        'program' => "Les règles Incoterms\nÉtudes de cas",
        'starts_on' => '2099-03-12',
        'ends_on' => '2099-03-14',
        'duration' => '3 jours',
        'fee' => 'Gratuit',
        ...$attributes,
    ]);
}

it('lists each training with links to its page and its registration page', function () {
    detailedSeminar();

    $this->get(route('services.seminars'))
        ->assertOk()
        ->assertSee('Choisir le bon Incoterm pour chaque opération.')
        ->assertSee(route('seminars.show', ['slug' => 'incoterms-en-pratique']), false)
        ->assertSee(route('seminars.registration', ['slug' => 'incoterms-en-pratique']), false)
        ->assertDontSee('name="session_id"', false);
});

it('shows the 2026-2028 catalogue presentation video on the catalogue page', function () {
    $this->get(route('services.seminars'))
        ->assertOk()
        ->assertSee(asset('videos/oic/catalogue-formations-2026-2028.mp4'), false);
});

it('shows the training page with its overview, objectives, programme and practical information', function () {
    detailedSeminar();

    $this->get(route('seminars.show', ['slug' => 'incoterms-en-pratique']))
        ->assertOk()
        ->assertSeeInOrder(['Premier paragraphe de présentation.', 'Second paragraphe de présentation.'])
        ->assertSeeInOrder(['<li>Comprendre les Incoterms</li>', '<li>Répartir les coûts et les risques</li>'], false)
        ->assertSeeInOrder(['<li>Les règles Incoterms</li>', '<li>Études de cas</li>'], false)
        ->assertSee('Du 12 mars 2099 au 14 mars 2099')
        ->assertSee('3 jours')
        ->assertSee('Gratuit')
        ->assertSee(route('seminars.registration', ['slug' => 'incoterms-en-pratique']), false);
});

it('shows placeholders for the details not provided yet', function () {
    $this->get(route('seminars.show', ['slug' => 'statut-oea']))
        ->assertOk()
        ->assertSee('[Programme détaillé à fournir par la DACCSL]')
        ->assertSee('À préciser')
        ->assertDontSee('[Présentation de la formation à fournir par la DACCSL]');
});

it('groups the training modules of the OIC by area in the catalogue', function () {
    $this->get(route('services.seminars'))
        ->assertOk()
        ->assertSee('href="#axe-1"', false)
        ->assertSeeInOrder([
            'Management & qualité', 'Tableau de bord et pilotage', 'Management et leadership',
            'Douane & commerce international', 'Statut OEA', 'Guichet unique et dématérialisation',
            'Transport & ports', 'Santé, sécurité et sûreté portuaires',
            'Assurance & risques', 'Gestion des risques logistiques',
            'Performance & innovation', 'Logistique durable',
        ])
        ->assertSee('2 jours (12 heures)')
        ->assertSee('+225 27 21 25 99 33')
        ->assertSee('22 formations. Découvrez le programme de chacune, puis inscrivez-vous en ligne.')
        ->assertSee('4 modules')
        ->assertDontSee('courses')
        ->assertDontSee('[Mois]');

    $this->get('/en/services/seminaires')->assertSee('22 courses. Discover the programme of each one, then register online.');
});

it('shows the key question, the area and the programme of a module day by day', function () {
    $this->get(route('seminars.show', ['slug' => 'tableau-de-bord-et-pilotage']))
        ->assertOk()
        ->assertSee('Module 01')
        ->assertSee('Axe 01 · Management & qualité')
        ->assertSee('Comment surveiller et améliorer la performance de l’entreprise via la gestion permanente des tableaux de bord.')
        ->assertSeeInOrder(['Jour 1 — 6 heures', 'Approche conceptuelle du Tableau de bord et Pilotage', 'Représentation graphique des tableaux de bord', 'Jour 2 — 6 heures', 'Le pilotage des tableaux de bord'])
        ->assertSee('2 jours (12 heures)');
});

it('replaces the v3 example sessions with the training modules in an existing database', function () {
    $example = Seminar::factory()->create(['slug' => 'sysanev', 'title' => 'Anticiper ses coûts d’importation avec SYSANEV']);
    Seminar::query()->where('slug', 'zlecaf')->delete();

    (new SeminarSeeder)->seedTrainingModules(hideV3Examples: true);

    expect($example->fresh()->is_published)->toBeFalse()
        ->and(Seminar::query()->whereNotNull('module_number')->count())->toBe(22)
        ->and(Seminar::query()->where('slug', 'zlecaf')->sole())->axis->toBe(2)->module_number->toBe(10);
});

it('shows the English version of the training page in /en', function () {
    detailedSeminar(['translations' => ['en' => ['title' => 'Incoterms in practice', 'program' => "Incoterms rules\nCase studies"]]]);

    $this->get('/en/services/seminaires/incoterms-en-pratique')
        ->assertOk()
        ->assertSee('Incoterms in practice')
        ->assertSee('<li>Case studies</li>', false)
        ->assertSee('From 12 March 2099 to 14 March 2099');
});

it('registers on a separate page and comes back to it with the request number', function () {
    Mail::fake();
    detailedSeminar();

    $this->get(route('seminars.registration', ['slug' => 'incoterms-en-pratique']))
        ->assertOk()
        ->assertSee('<input type="hidden" name="session_id" value="incoterms-en-pratique">', false)
        ->assertSee('Confirmer mon inscription');

    $this->post(route('seminars.register'), ['session_id' => 'incoterms-en-pratique', 'nom' => 'Awa Koné', 'entreprise' => 'SARL Koné', 'email' => 'awa@example.ci'])
        ->assertRedirect(route('seminars.registration', ['slug' => 'incoterms-en-pratique']))
        ->assertSessionHas('oic_form_sent');

    expect(FormSubmission::query()->where('type', FormType::Seminar)->sole()->subject)->toBe('Incoterms en pratique');
});

it('closes registration for a past training', function () {
    detailedSeminar(['starts_on' => today()->subDay(), 'ends_on' => null]);

    $this->get(route('seminars.show', ['slug' => 'incoterms-en-pratique']))
        ->assertOk()
        ->assertSee('Inscriptions closes')
        ->assertDontSee(route('seminars.registration', ['slug' => 'incoterms-en-pratique']), false);

    $this->get(route('seminars.registration', ['slug' => 'incoterms-en-pratique']))
        ->assertRedirect(route('seminars.show', ['slug' => 'incoterms-en-pratique']));
});

it('does not show unpublished or unknown trainings', function (string $slug) {
    detailedSeminar(['is_published' => false]);

    $this->get(route('seminars.show', ['slug' => $slug]))->assertNotFound();
    $this->get(route('seminars.registration', ['slug' => $slug]))->assertNotFound();
})->with(['non publiée' => 'incoterms-en-pratique', 'inconnue' => 'formation-inconnue']);

it('lists the upcoming training pages in the sitemap', function () {
    detailedSeminar();

    $this->get(route('sitemap'))->assertSee(route('seminars.show', ['slug' => 'incoterms-en-pratique']), false);
});

it('saves the training page details from the administration', function () {
    $this->actingAs(User::factory()->create());
    $seminar = Seminar::query()->where('slug', 'statut-oea')->sole();

    $this->put(route('admin.seminars.update', $seminar), [
        'kind' => 'Atelier',
        'title' => $seminar->title,
        'place' => 'Abidjan',
        'summary' => 'Réussir sa démarche d’agrément OEA.',
        'axis' => '2',
        'module_number' => '9',
        'program' => "Présentation du statut OEA\nAutodiagnostic",
        'starts_on' => '2099-05-04',
        'ends_on' => '2099-05-05',
        'fee' => 'Gratuit',
        'translations' => ['en' => ['program' => "AEO status overview\nSelf-assessment"]],
        'is_published' => '1',
    ])->assertRedirect(route('admin.seminars.index'));

    expect($seminar->fresh())
        ->summary->toBe('Réussir sa démarche d’agrément OEA.')
        ->axis->toBe(2)
        ->module_number->toBe(9)
        ->fee->toBe('Gratuit')
        ->ends_on->format('Y-m-d')->toBe('2099-05-05')
        ->translations->toBe(['en' => ['program' => "AEO status overview\nSelf-assessment"]]);
});

it('refuses an end date before the start date', function () {
    $this->actingAs(User::factory()->create());

    $this->post(route('admin.seminars.store'), ['kind' => 'Formation', 'title' => 'Test', 'place' => 'Abidjan', 'starts_on' => '2099-05-04', 'ends_on' => '2099-05-01'])
        ->assertSessionHasErrors('ends_on');
});

it('shows the image of each training in the catalogue and on its page, with a generic photo by default', function () {
    detailedSeminar(['image' => 'images/oic/photos/port-grue.jpg', 'gallery' => ['images/oic/photos/port-abidjan.jpg', 'images/oic/photos/train-camions.jpg']]);
    Seminar::query()->where('slug', 'zlecaf')->update(['image' => null]);

    $this->get(route('services.seminars'))
        ->assertSee(asset('images/oic/photos/port-grue.jpg'), false)
        ->assertSee(asset('images/oic/photos/seminaire-formation.jpg'), false);

    $this->get(route('seminars.show', ['slug' => 'incoterms-en-pratique']))
        ->assertSee(asset('images/oic/photos/port-grue.jpg'), false)
        ->assertSee('sem-gallery', false)
        ->assertSeeInOrder([asset('images/oic/photos/port-abidjan.jpg'), asset('images/oic/photos/train-camions.jpg')], false)
        ->assertSee('Photo 2 de la formation « Incoterms en pratique »');

    $this->get(route('seminars.show', ['slug' => 'statut-oea']))
        ->assertSee(asset('images/oic/photos/port-abidjan.jpg'), false)
        ->assertDontSee('sem-gallery', false);
});

it('uploads, replaces and removes the images of a training from the administration', function () {
    Storage::fake('public');
    $this->actingAs(User::factory()->create());
    $seminar = Seminar::query()->where('slug', 'statut-oea')->sole();
    $fields = ['kind' => 'Atelier', 'title' => $seminar->title, 'place' => 'Abidjan', 'is_published' => '1'];

    $this->put(route('admin.seminars.update', $seminar), [
        ...$fields,
        'image' => UploadedFile::fake()->image('affiche.jpg', 1200, 675),
        'image_alt' => 'Participants en atelier',
        'gallery' => [UploadedFile::fake()->image('photo-1.jpg'), UploadedFile::fake()->image('photo-2.png')],
    ])->assertSessionHasNoErrors();

    $seminar->refresh();
    expect($seminar->image)->toStartWith('storage/seminars/')
        ->and($seminar->image_alt)->toBe('Participants en atelier')
        ->and($seminar->gallery)->toHaveCount(2);
    Storage::disk('public')->assertExists(str_replace('storage/', '', [$seminar->image, ...$seminar->gallery]));

    [$removedPhoto, $keptPhoto] = $seminar->gallery;
    $oldImage = $seminar->image;

    $this->put(route('admin.seminars.update', $seminar), [
        ...$fields,
        'image' => UploadedFile::fake()->image('nouvelle.jpg'),
        'remove_gallery' => [$removedPhoto],
        'gallery' => [UploadedFile::fake()->image('photo-3.jpg')],
    ])->assertSessionHasNoErrors();

    $seminar->refresh();
    expect($seminar->image)->not->toBe($oldImage)
        ->and($seminar->gallery)->toHaveCount(2)->toContain($keptPhoto)->not->toContain($removedPhoto);
    Storage::disk('public')->assertMissing(str_replace('storage/', '', [$oldImage, $removedPhoto]));

    $this->delete(route('admin.seminars.destroy', $seminar));
    Storage::disk('public')->assertMissing(str_replace('storage/', '', [$seminar->image, ...$seminar->gallery]));
});

it('keeps the photos of the site when an image is replaced', function () {
    Storage::fake('public');
    $this->actingAs(User::factory()->create());
    $seminar = Seminar::query()->where('slug', 'statut-oea')->sole();

    $this->put(route('admin.seminars.update', $seminar), ['kind' => 'Atelier', 'title' => $seminar->title, 'place' => 'Abidjan', 'remove_image' => '1'])
        ->assertSessionHasNoErrors();

    expect($seminar->fresh()->image)->toBeNull()
        ->and(file_exists(public_path('images/oic/photos/port-abidjan.jpg')))->toBeTrue();
});

it('refuses non-image files and galleries over the limit', function () {
    Storage::fake('public');
    $this->actingAs(User::factory()->create());
    $seminar = Seminar::query()->where('slug', 'statut-oea')->sole();
    $fields = ['kind' => 'Atelier', 'title' => $seminar->title, 'place' => 'Abidjan'];

    $this->put(route('admin.seminars.update', $seminar), [...$fields, 'image' => UploadedFile::fake()->create('programme.pdf', 100, 'application/pdf')])
        ->assertSessionHasErrors('image');

    $seminar->update(['gallery' => array_fill(0, Seminar::GALLERY_MAX, 'images/oic/photos/port-grue.jpg')]);

    $this->put(route('admin.seminars.update', $seminar), [...$fields, 'gallery' => [UploadedFile::fake()->image('en-trop.jpg')]])
        ->assertSessionHasErrors('gallery');
});
