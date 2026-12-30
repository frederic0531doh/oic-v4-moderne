<?php

use App\Models\PortalServiceContent;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

beforeEach(function () {
    $this->actingAs(User::factory()->create());
});

/**
 * @return array<string, string>
 */
function portalServiceAdminPayload(string $type, string $offerId): array
{
    $offer = collect(config('oic-content.portal.'.$type))->firstWhere('id', $offerId);

    $payload = [
        'title' => $offer['title'],
        'text' => $offer['text'],
        'points_text' => implode("\n", $offer['points']),
        'cta' => $offer['cta'],
        'url' => $offer['url'] ?? ($type === 'digital'
            ? config('oic.platforms.'.$offer['platform'], '#')
            : route($offer['route'], [], false)),
    ];

    if ($type === 'digital') {
        $payload['since'] = $offer['since'];
    } else {
        $payload['kind'] = $offer['kind'];
    }

    return $payload;
}

it('allows administrators to edit portal services and replace their images', function () {
    Storage::fake('public');
    $this->get(route('admin.portal-services.edit'))
        ->assertOk()
        ->assertSee('Offres numériques')
        ->assertSee('Offres de terrain')
        ->assertSee('Nouvelle image')
        ->assertSee('Enregistrer uniquement cette image')
        ->assertSee('name="points_text"', false)
        ->assertSee('name="url"', false)
        ->assertSee(route('admin.portal-services.image.update', ['type' => 'digital', 'offer' => 'bsc']), false)
        ->assertSee(route('admin.portal-services.update', ['type' => 'field', 'offer' => 'transit']), false);

    $this->put(route('admin.portal-services.update', ['type' => 'digital', 'offer' => 'bsc']), [
        ...portalServiceAdminPayload('digital', 'bsc'),
        'title' => 'BSC actualisé',
        'text' => 'Description actualisée du BSC.',
        'points_text' => "Premier avantage\nDeuxième avantage",
        'cta' => 'Ouvrir le BSC',
        'url' => 'https://bsc.example.test/portail',
    ])->assertRedirect(route('admin.portal-services.edit'));

    $this->put(route('admin.portal-services.image.update', ['type' => 'digital', 'offer' => 'bsc']), [
        'image' => UploadedFile::fake()->image('bsc.png'),
    ])->assertRedirect(route('admin.portal-services.edit'));

    $this->put(route('admin.portal-services.update', ['type' => 'field', 'offer' => 'transit']), [
        ...portalServiceAdminPayload('field', 'transit'),
        'title' => 'Transit actualisé',
        'url' => 'https://transit.example.test/service',
    ])
        ->assertRedirect(route('admin.portal-services.edit'));

    $savedOffers = PortalServiceContent::query()->findOrFail(1)->offers;
    $bscImage = $savedOffers['digital']['bsc']['image'];

    expect($savedOffers['digital']['bsc']['points'])->toBe(['Premier avantage', 'Deuxième avantage'])
        ->and($savedOffers['field']['transit']['title'])->toBe('Transit actualisé')
        ->and($bscImage)->toStartWith('storage/portal-services/');

    Storage::disk('public')->assertExists(substr($bscImage, strlen('storage/')));

    $response = $this->get(route('services.portal'))
        ->assertOk()
        ->assertSee('BSC actualisé')
        ->assertSee('Description actualisée du BSC.')
        ->assertSee('Premier avantage')
        ->assertSee(asset($bscImage), false)
        ->assertSee('Transit actualisé')
        ->assertSee('href="https://bsc.example.test/portail"', false);

    expect($response->getContent())->toMatch('#href="https://transit\.example\.test/service"\s+target="_blank"#');
});

it('validates required service content and keeps the configured portal unchanged', function () {
    $payload = portalServiceAdminPayload('digital', 'bsc');
    $payload['title'] = '';

    $this->put(route('admin.portal-services.update', ['type' => 'digital', 'offer' => 'bsc']), $payload)
        ->assertSessionHasErrors('title');

    expect(PortalServiceContent::query()->find(1))->toBeNull();
});

it('rejects unsafe service URLs', function () {
    $payload = portalServiceAdminPayload('digital', 'bsc');
    $payload['url'] = 'javascript:alert(1)';

    $this->put(route('admin.portal-services.update', ['type' => 'digital', 'offer' => 'bsc']), $payload)
        ->assertSessionHasErrors('url');

    expect(PortalServiceContent::query()->find(1))->toBeNull();
});

it('rejects portal images larger than the server upload limit', function () {
    $this->put(route('admin.portal-services.image.update', ['type' => 'digital', 'offer' => 'bsc']), [
        'image' => UploadedFile::fake()->image('bsc.jpg')->size(2049),
    ])
        ->assertSessionHasErrors('image');

    expect(PortalServiceContent::query()->find(1))->toBeNull();
});

it('requires an image on the image-only upload form', function () {
    $this->put(route('admin.portal-services.image.update', ['type' => 'digital', 'offer' => 'bsc']))
        ->assertSessionHasErrors('image');
});

it('requires authentication to manage portal services', function () {
    auth()->logout();

    $this->get(route('admin.portal-services.edit'))
        ->assertRedirect(route('admin.login'));
});
