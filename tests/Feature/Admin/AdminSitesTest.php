<?php

use App\Enums\SiteType;
use App\Models\Site;
use App\Models\User;
use App\Support\OicDirectory;
use Illuminate\Support\Facades\Cache;

beforeEach(function () {
    $this->actingAs(User::factory()->create());
});

it('lists the whole network grouped by type', function () {
    $this->get(route('admin.sites.index'))
        ->assertOk()
        ->assertSeeInOrder(['Siège', 'Siège — Abidjan', 'Délégations', 'Délégation régionale — San Pedro', 'Antennes', 'Antenne — Korhogo', 'Parcs'])
        ->assertSee('Antenne — Abidjan Vridi');
});

it('updates the headquarters and shows the new details across the site', function () {
    $headquarters = Site::query()->where('type', SiteType::Headquarters)->sole();

    $this->put(route('admin.sites.update', $headquarters), [
        'type' => 'siege',
        'name' => 'Abidjan',
        'address' => 'Treichville, boulevard de la Paix',
        'postal_box' => '01 BP 3709 Abidjan 01',
        'phone' => '+225 27 21 00 00 00',
        'email' => 'contact@oic.ci',
        'is_published' => '1',
    ])->assertRedirect(route('admin.sites.index', ['type' => 'siege']));

    $this->get(route('contact.index'))
        ->assertSee('+225 27 21 00 00 00 · contact@oic.ci')
        ->assertSee('Treichville, boulevard de la Paix');

    // Version moderne : l'accueil n'a pas la ligne « Siège : … » de la v3 ; le pied de page et l'appel à l'action
    // affichent l'adresse et le téléphone du siège.
    $this->get(route('home'))
        ->assertSee('Treichville, boulevard de la Paix<br>01 BP 3709 Abidjan 01', false)
        ->assertSee('+225 27 21 00 00 00 · contact@oic.ci');
});

it('adds an antenna that appears on the map with its marker', function () {
    $this->post(route('admin.sites.store'), [
        'type' => 'antenne',
        'name' => 'Takikro',
        'phone' => '+225 01 02 03 04 05',
        'latitude' => '7.18',
        'longitude' => '-3.05',
        'is_published' => '1',
    ])->assertRedirect(route('admin.sites.index', ['type' => 'antenne']));

    $sites = collect($this->get(route('contact.map'))->viewData('sites'))->where('name', 'Antenne — Takikro');

    expect($sites)->toHaveCount(2)
        ->and($sites->whereNotNull('position')->first()['position'])->toBe([7.18, -3.05])
        ->and($sites->whereNotNull('position')->first()['info'])->toBe('+225 01 02 03 04 05');
});

it('hides an unpublished site from the public pages', function () {
    $antenna = Site::query()->where('name', 'Korhogo')->sole();

    $this->put(route('admin.sites.update', $antenna), ['type' => 'antenne', 'name' => 'Korhogo', 'is_published' => '0'])->assertRedirect();

    $this->get(route('contact.map'))->assertDontSee('Antenne — Korhogo');
});

it('updates the map key figures from the network', function () {
    Site::query()->where('name', 'Korhogo')->delete();

    // Version moderne : 23 antennes au départ (v3 : 21), donc 22 après la suppression de Korhogo.
    $this->get(route('contact.map'))
        ->assertSee('<p class="oic-stat__value stat">22<span class="oic-stat__unit"> antennes</span></p>', false);
});

it('refuses a second headquarters', function () {
    $this->post(route('admin.sites.store'), ['type' => 'siege', 'name' => 'Yamoussoukro', 'is_published' => '1'])
        ->assertSessionHasErrors('type');
});

it('never deletes the headquarters', function () {
    $headquarters = Site::query()->where('type', SiteType::Headquarters)->sole();

    $this->delete(route('admin.sites.destroy', $headquarters))->assertForbidden();

    expect($headquarters->fresh())->not->toBeNull();
});

it('deletes a parking area', function () {
    $park = Site::query()->where('type', SiteType::Park)->first();

    $this->delete(route('admin.sites.destroy', $park))->assertRedirect();

    expect(Site::query()->where('type', SiteType::Park)->count())->toBe(1);
});

it('requires both coordinates together', function () {
    $this->post(route('admin.sites.store'), ['type' => 'antenne', 'name' => 'Pogo', 'latitude' => '10.3', 'is_published' => '1'])
        ->assertSessionHasErrors('longitude');
});

/*
| Variantes limitées à l'administration des tests de ce fichier qui vérifient aussi les pages publiques
| (Contact, Cartographie, accueil ; ajoutées avant leur branchement sur la base ; conservées, elles restent valables).
*/

it('updates the headquarters (admin)', function () {
    $headquarters = Site::query()->where('type', SiteType::Headquarters)->sole();

    $this->put(route('admin.sites.update', $headquarters), [
        'type' => 'siege',
        'name' => 'Abidjan',
        'address' => 'Treichville, boulevard de la Paix',
        'postal_box' => '01 BP 3709 Abidjan 01',
        'phone' => '+225 27 21 00 00 00',
        'email' => 'contact@oic.ci',
        'is_published' => '1',
    ])->assertRedirect(route('admin.sites.index', ['type' => 'siege']));

    expect($headquarters->fresh())->address->toBe('Treichville, boulevard de la Paix')->phone->toBe('+225 27 21 00 00 00');
});

it('adds an antenna with its position (admin)', function () {
    $this->post(route('admin.sites.store'), [
        'type' => 'antenne',
        'name' => 'Takikro',
        'phone' => '+225 01 02 03 04 05',
        'latitude' => '7.18',
        'longitude' => '-3.05',
        'is_published' => '1',
    ])->assertRedirect(route('admin.sites.index', ['type' => 'antenne']));

    $site = Site::query()->where('name', 'Takikro')->whereNotNull('latitude')->where('phone', '+225 01 02 03 04 05')->sole();

    expect($site->position())->toBe([7.18, -3.05])
        ->and($site->displayName())->toBe('Antenne — Takikro');
});

it('unpublishes a site (admin)', function () {
    $antenna = Site::query()->where('name', 'Korhogo')->sole();

    $this->put(route('admin.sites.update', $antenna), ['type' => 'antenne', 'name' => 'Korhogo', 'is_published' => '0'])->assertRedirect();

    expect($antenna->fresh()->is_published)->toBeFalse();
});

it('reads the network from a cache store that serializes its values', function () {
    config(['cache.default' => 'file']);
    Cache::forget(Site::CACHE_KEY);

    OicDirectory::sites();

    // Version moderne : 28 implantations (1 siège, 2 délégations, 2 parcs, 23 antennes ; v3 : 26 avec 21 antennes).
    expect(OicDirectory::sites())->toHaveCount(28)
        ->and(OicDirectory::headquarters()->type)->toBe(SiteType::Headquarters);

    Cache::forget(Site::CACHE_KEY);
});
