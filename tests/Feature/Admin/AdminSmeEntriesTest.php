<?php

use App\Enums\SmePage;
use App\Models\SmeEntry;
use App\Models\User;

beforeEach(function () {
    $this->actingAs(User::factory()->create());
});

it('lists the seeded entries of a page and flags missing tooltips', function () {
    $this->get(route('admin.sme.index', ['page' => SmePage::Organisation]))
        ->assertOk()
        ->assertSeeInOrder(['Gouvernance', 'Assemblée générale', 'Revues', 'Revue stratégique'])
        ->assertSee('À compléter');
});

it('updates the cloud address without changing the intranet link', function () {
    $entry = SmeEntry::query()->where('page', SmePage::Processes)->where('label', 'Plan de reprise informatique')->sole();
    $permalink = route('intranet.link', ['entry' => $entry, 'kind' => 'document']);

    $this->put(route('admin.sme.update', $entry), [
        'page' => 'processus',
        'section' => 'Systèmes d’information',
        'label' => 'Plan de reprise informatique',
        'tooltip' => 'Procédures de reprise.',
        'source' => 'maitrise',
        'document_url' => 'https://cloud.example.com/maitrise/pri-v2.pdf',
        'is_published' => '1',
    ])->assertRedirect(route('admin.sme.index', ['page' => 'processus']));

    $this->get($permalink)->assertRedirect('https://cloud.example.com/maitrise/pri-v2.pdf');
});

it('adds an entry that appears on the intranet', function () {
    $this->post(route('admin.sme.store'), [
        'page' => 'organisation',
        'section' => 'Direction générale',
        'label' => 'Secrétariat général',
        'tooltip' => 'Coordonne les services de la direction générale.',
        'details' => 'Composition : secrétaire général et assistants.',
        'sort_order' => '15',
        'is_published' => '1',
    ])->assertRedirect(route('admin.sme.index', ['page' => 'organisation']));

    $this->get(route('intranet.show', SmePage::Organisation))
        ->assertSee('Secrétariat général')
        ->assertSee('Composition : secrétaire général et assistants.');
});

it('rejects invalid pages and links', function () {
    $this->post(route('admin.sme.store'), [
        'page' => 'inconnue',
        'section' => 'Section',
        'label' => 'Élément',
        'document_url' => 'javascript:alert(1)',
    ])->assertSessionHasErrors(['page', 'document_url']);
});

it('deletes an entry', function () {
    $entry = SmeEntry::factory()->create();

    $this->delete(route('admin.sme.destroy', $entry))->assertRedirect();

    expect(SmeEntry::query()->find($entry->id))->toBeNull();
});

it('keeps the intranet administration for signed-in users', function () {
    auth()->logout();

    $this->get(route('admin.sme.index'))->assertRedirect(route('admin.login'));
});
