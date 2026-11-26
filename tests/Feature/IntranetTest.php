<?php

use App\Enums\SmePage;
use App\Models\SmeEntry;

/*
| Intranet du système de management (TDR « Intranet SME ») : pages publiques, liens permanents vers le Cloud.
*/

it('is reachable from the footer', function () {
    $this->get(route('home'))->assertSee('href="'.route('intranet.index').'"', false);
});

it('shows the four pages on the intranet home, out of search engines', function () {
    $this->get(route('intranet.index'))
        ->assertOk()
        ->assertSee('<meta name="robots" content="noindex, nofollow">', false)
        ->assertSeeInOrder(['Composantes du SME', 'Documents par thèmes', 'Documents par processus', 'Organisation']);
});

it('renders each page with its seeded sections', function (SmePage $page, string $section, string $label) {
    $this->get(route('intranet.show', $page))
        ->assertOk()
        ->assertSee($section)
        ->assertSee($label);
})->with([
    'composantes' => [SmePage::Components, 'Dispositions de maîtrise (méthodes, main-d’œuvre, moyens)', 'Fiche processus'],
    'thèmes' => [SmePage::Themes, 'Thèmes intégrés au management de l’OIC', 'Reconnaissance : certifié ISO 27001 (AFNOR Certification).'],
    'processus' => [SmePage::Processes, 'Systèmes d’information', 'Plan de reprise informatique'],
    'organisation' => [SmePage::Organisation, 'Revues', 'Revue stratégique'],
]);

it('shows the tooltip and a permanent link instead of the cloud address', function () {
    $entry = SmeEntry::factory()->create([
        'label' => 'Procédure achats',
        'tooltip' => 'Règles de passation des achats.',
        'document_url' => 'https://cloud.example.com/maitrise/achats-v3.pdf',
    ]);

    $this->get(route('intranet.show', SmePage::Processes))
        ->assertSee('Règles de passation des achats.')
        ->assertSee('href="'.route('intranet.link', ['entry' => $entry, 'kind' => 'document']).'"', false)
        ->assertDontSee('achats-v3.pdf');

    $this->get(route('intranet.link', ['entry' => $entry, 'kind' => 'document']))
        ->assertRedirect('https://cloud.example.com/maitrise/achats-v3.pdf');
});

it('hides unpublished entries and their links', function () {
    $entry = SmeEntry::factory()->hidden()->create(['label' => 'Brouillon de procédure']);

    $this->get(route('intranet.show', SmePage::Processes))->assertDontSee('Brouillon de procédure');
    $this->get(route('intranet.link', ['entry' => $entry, 'kind' => 'document']))->assertNotFound();
});

it('announces a pending link when no address is set', function () {
    $entry = SmeEntry::factory()->withoutLink()->create(['label' => 'Document sans lien']);

    $this->get(route('intranet.show', SmePage::Processes))->assertSee('Lien à venir');
    $this->get(route('intranet.link', ['entry' => $entry, 'kind' => 'document']))->assertNotFound();
});

it('is left out of the sitemap', function () {
    $this->get('/sitemap.xml')->assertDontSee('/intranet');
});
