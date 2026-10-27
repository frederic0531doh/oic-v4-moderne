<?php

use App\Enums\FormType;
use App\Models\FormSubmission;
use App\Models\Seminar;
use App\Models\User;
use Illuminate\Support\Facades\Mail;

beforeEach(function () {
    $this->actingAs(User::factory()->create());
});

it('lists the seeded sessions', function () {
    $this->get(route('admin.seminars.index'))
        ->assertOk()
        ->assertSeeInOrder(['Techniques du commerce international pour les chargeurs', 'Maîtriser le BSC en ligne et le DUT', 'Logistique durable et responsabilité sociétale']);
});

it('adds a dated session that appears on the public page', function () {
    $this->post(route('admin.seminars.store'), [
        'kind' => 'Formation',
        'title' => 'Incoterms 2020 en pratique',
        'place' => 'Yamoussoukro',
        'audience' => 'Exportateurs',
        'starts_on' => '2099-11-05',
        'sort_order' => '9',
        'is_published' => '1',
    ])->assertRedirect(route('admin.seminars.index'));

    expect(Seminar::query()->where('slug', 'incoterms-2020-en-pratique')->exists())->toBeTrue();

    $this->get(route('services.seminars'))
        ->assertSee('Incoterms 2020 en pratique')
        ->assertSee('Formation · Yamoussoukro')
        ->assertSee('>05</p>', false)
        ->assertSee('>nov.</p>', false);
});

it('keeps the session identifier when the title changes', function () {
    $seminar = Seminar::query()->where('slug', 'sysanev')->sole();

    $this->put(route('admin.seminars.update', $seminar), [
        'kind' => 'Atelier',
        'title' => 'SYSANEV : anticiper ses coûts',
        'place' => 'Abidjan',
        'is_published' => '1',
    ])->assertRedirect(route('admin.seminars.index'));

    expect($seminar->fresh())->slug->toBe('sysanev')->title->toBe('SYSANEV : anticiper ses coûts');
});

it('hides unpublished and past sessions from the page and the registration form', function () {
    Seminar::query()->where('slug', 'bsc-dut')->update(['is_published' => false]);
    Seminar::query()->where('slug', 'sysanev')->update(['starts_on' => today()->subDay()]);

    $this->get(route('services.seminars'))
        ->assertDontSee('Maîtriser le BSC en ligne et le DUT')
        ->assertDontSee('Anticiper ses coûts d’importation avec SYSANEV');

    $this->post(route('seminars.register'), ['session_id' => 'sysanev', 'nom' => 'Awa Koné', 'entreprise' => 'SARL', 'email' => 'awa@example.ci'])
        ->assertSessionHasErrors('session_id');

    $this->get(route('admin.seminars.index'))->assertSee('Passée')->assertSee('Masquée');
});

it('shows a message when no session is scheduled', function () {
    Seminar::query()->delete();

    $this->get(route('services.seminars'))
        ->assertOk()
        ->assertSee('Aucune session n’est programmée pour le moment.')
        ->assertDontSee('id="inscription"', false);
});

it('hides the calendar placeholder once every session is dated', function () {
    Seminar::query()->update(['starts_on' => today()->addMonth()]);

    $this->get(route('services.seminars'))->assertDontSee('[Calendrier et lieux à fournir par la DACCSL]');
});

it('records a registration and lists it under its session', function () {
    Mail::fake();

    $this->post(route('seminars.register'), ['session_id' => 'bsc-dut', 'nom' => 'Awa Koné', 'entreprise' => 'SARL Koné', 'email' => 'awa@example.ci'])
        ->assertSessionHas('oic_form_sent');

    expect(FormSubmission::query()->where('type', FormType::Seminar)->sole()->subject)->toBe('Maîtriser le BSC en ligne et le DUT');

    $this->get(route('admin.seminars.index'))->assertSee('1 inscription');

    $this->get(route('admin.submissions.index', ['session' => 'bsc-dut']))
        ->assertSee('Inscriptions à la session « Maîtriser le BSC en ligne et le DUT »')
        ->assertSee('Awa Koné');

    $this->get(route('admin.submissions.index', ['session' => 'sysanev']))->assertDontSee('Awa Koné');
});

it('deletes a session and keeps its registrations', function () {
    $submission = FormSubmission::factory()->create(['type' => FormType::Seminar, 'data' => ['session_id' => 'sysanev']]);
    $seminar = Seminar::query()->where('slug', 'sysanev')->sole();

    $this->delete(route('admin.seminars.destroy', $seminar))->assertRedirect(route('admin.seminars.index'));

    expect($seminar->fresh())->toBeNull()
        ->and($submission->fresh())->not->toBeNull();
});

it('validates the session', function () {
    $this->post(route('admin.seminars.store'), ['kind' => 'Conférence', 'title' => '', 'place' => '', 'starts_on' => 'demain'])
        ->assertSessionHasErrors(['kind', 'title', 'place', 'starts_on']);
});

it('requires authentication', function () {
    auth()->logout();

    $this->get(route('admin.seminars.index'))->assertRedirect(route('admin.login'));
});

/*
| Variantes limitées à l'administration des tests ci-dessus qui vérifient aussi la page publique
| et le formulaire d'inscription (ajoutées avant leur branchement sur la base ; conservées, elles restent valables).
*/

it('adds a dated session (admin)', function () {
    $this->post(route('admin.seminars.store'), [
        'kind' => 'Formation',
        'title' => 'Incoterms 2020 en pratique',
        'place' => 'Yamoussoukro',
        'audience' => 'Exportateurs',
        'starts_on' => '2099-11-05',
        'sort_order' => '9',
        'is_published' => '1',
    ])->assertRedirect(route('admin.seminars.index'));

    $seminar = Seminar::query()->where('slug', 'incoterms-2020-en-pratique')->sole();

    expect($seminar->toPresentation())->toMatchArray(['kind' => 'Formation', 'place' => 'Yamoussoukro', 'day' => '05', 'dated' => true]);
});

it('flags unpublished and past sessions (admin)', function () {
    Seminar::query()->where('slug', 'bsc-dut')->update(['is_published' => false]);
    Seminar::query()->where('slug', 'sysanev')->update(['starts_on' => today()->subDay()]);

    expect(Seminar::query()->published()->upcoming()->pluck('slug')->all())->not->toContain('bsc-dut', 'sysanev');

    $this->get(route('admin.seminars.index'))->assertSee('Passée')->assertSee('Masquée');
});

it('lists the registrations under their session (admin)', function () {
    FormSubmission::factory()->ofType(FormType::Seminar)->create([
        'name' => 'Awa Koné',
        'subject' => 'Maîtriser le BSC en ligne et le DUT',
        'data' => ['session_id' => 'bsc-dut', 'nom' => 'Awa Koné', 'entreprise' => 'SARL Koné', 'email' => 'awa@example.ci'],
    ]);

    $this->get(route('admin.seminars.index'))->assertSee('1 inscription');

    $this->get(route('admin.submissions.index', ['session' => 'bsc-dut']))
        ->assertSee('Inscriptions à la session « Maîtriser le BSC en ligne et le DUT »')
        ->assertSee('Awa Koné');

    $this->get(route('admin.submissions.index', ['session' => 'sysanev']))->assertDontSee('Awa Koné');
});
