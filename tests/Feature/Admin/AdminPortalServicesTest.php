<?php

use App\Models\PortalServiceContent;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

beforeEach(function () {
    $this->actingAs(User::factory()->create());
});

/**
 * @return array<string, array<string, array<string, string>>>
 */
function portalServiceAdminPayload(): array
{
    $payload = [];

    foreach (['digital', 'field'] as $type) {
        foreach (config('oic-content.portal.'.$type) as $offer) {
            $payload[$type][$offer['id']] = [
                'title' => $offer['title'],
                'text' => $offer['text'],
                'points_text' => implode("\n", $offer['points']),
                'cta' => $offer['cta'],
            ];

            if ($type === 'digital') {
                $payload[$type][$offer['id']]['since'] = $offer['since'];
            } else {
                $payload[$type][$offer['id']]['kind'] = $offer['kind'];
            }
        }
    }

    return $payload;
}

it('allows administrators to edit portal services and replace their images', function () {
    Storage::fake('public');
    $this->get(route('admin.portal-services.edit'))
        ->assertOk()
        ->assertSee('Offres numériques')
        ->assertSee('Offres de terrain')
        ->assertSee('Remplacer l’image');

    $payload = portalServiceAdminPayload();
    $payload['digital']['bsc']['title'] = 'BSC actualisé';
    $payload['digital']['bsc']['text'] = 'Description actualisée du BSC.';
    $payload['digital']['bsc']['points_text'] = "Premier avantage\nDeuxième avantage";
    $payload['digital']['bsc']['cta'] = 'Ouvrir le BSC';
    $payload['digital']['bsc']['image'] = UploadedFile::fake()->image('bsc.png');
    $payload['field']['transit']['title'] = 'Transit actualisé';

    $this->put(route('admin.portal-services.update'), $payload)
        ->assertRedirect(route('admin.portal-services.edit'));

    $savedOffers = PortalServiceContent::query()->findOrFail(1)->offers;
    $bscImage = $savedOffers['digital']['bsc']['image'];

    expect($savedOffers['digital']['bsc']['points'])->toBe(['Premier avantage', 'Deuxième avantage'])
        ->and($savedOffers['field']['transit']['title'])->toBe('Transit actualisé')
        ->and($bscImage)->toStartWith('storage/portal-services/');

    Storage::disk('public')->assertExists(substr($bscImage, strlen('storage/')));

    $this->get(route('services.portal'))
        ->assertOk()
        ->assertSee('BSC actualisé')
        ->assertSee('Description actualisée du BSC.')
        ->assertSee('Premier avantage')
        ->assertSee(asset($bscImage), false)
        ->assertSee('Transit actualisé');
});

it('validates required service content and keeps the configured portal unchanged', function () {
    $payload = portalServiceAdminPayload();
    $payload['digital']['bsc']['title'] = '';

    $this->put(route('admin.portal-services.update'), $payload)
        ->assertSessionHasErrors('digital.bsc.title');

    expect(PortalServiceContent::query()->find(1))->toBeNull();
});

it('rejects portal images larger than the server upload limit', function () {
    $payload = portalServiceAdminPayload();
    $payload['digital']['bsc']['image'] = UploadedFile::fake()->image('bsc.jpg')->size(2049);

    $this->put(route('admin.portal-services.update'), $payload)
        ->assertSessionHasErrors('digital.bsc.image');

    expect(PortalServiceContent::query()->find(1))->toBeNull();
});

it('requires authentication to manage portal services', function () {
    auth()->logout();

    $this->get(route('admin.portal-services.edit'))
        ->assertRedirect(route('admin.login'));
});
