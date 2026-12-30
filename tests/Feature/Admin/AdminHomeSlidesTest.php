<?php

use App\Models\HomeSlide;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

beforeEach(function () {
    Storage::fake('public');
    $this->actingAs(User::factory()->create());
});

/**
 * @param  array<string, mixed>  $overrides
 * @return array<string, mixed>
 */
function homeSlidePayload(array $overrides = []): array
{
    return [
        'eyebrow' => 'Communiqué',
        'title' => 'Nouvelle diapositive de test',
        'subtitle' => 'Texte de la diapositive.',
        'cta' => 'Nous contacter',
        'url' => '/contact',
        'is_published' => '1',
        'sort_order' => '5',
        'translations' => ['en' => ['title' => 'New test slide']],
        ...$overrides,
    ];
}

it('lists the initial slides and opens their form', function () {
    $slide = HomeSlide::query()->ordered()->first();

    $this->get(route('admin.home-slides.index'))->assertOk()->assertSee($slide->title);
    $this->get(route('admin.home-slides.create'))->assertOk();
    $this->get(route('admin.home-slides.edit', $slide))->assertOk()->assertSee('18% VAT on CTN services')->assertSee('PDF actuel en anglais');
});

it('publishes a new slide in both languages, with its link in the language of the page', function () {
    $this->post(route('admin.home-slides.store'), homeSlidePayload(['image' => UploadedFile::fake()->image('fond.jpg')]))
        ->assertSessionHasNoErrors();

    $slide = HomeSlide::query()->where('title', 'Nouvelle diapositive de test')->sole();
    Storage::disk('public')->assertExists(substr($slide->image, strlen('storage/')));

    // Ordre 5 : avant l'avis aux chargeurs (10).
    $this->get('/')
        ->assertSeeInOrder(['Nouvelle diapositive de test', 'TVA de 18'])
        ->assertSee(asset($slide->image), false)
        ->assertSee('href="'.url('/contact').'" class="mx-btn mx-btn--accent"', false)
        ->assertSee('/ 10</span>', false);
    $this->get('/en')
        ->assertSee('New test slide')
        ->assertDontSee('Nouvelle diapositive de test')
        ->assertSee('Texte de la diapositive.')
        ->assertSee('href="'.url('/en/contact').'" class="mx-btn mx-btn--accent"', false);
});

it('replaces then removes the notice files', function () {
    $slide = HomeSlide::factory()->create();

    $this->put(route('admin.home-slides.update', $slide), homeSlidePayload([
        'url' => null,
        'pdf_fr' => UploadedFile::fake()->create('avis.pdf', 100, 'application/pdf'),
        'poster_fr' => UploadedFile::fake()->image('avis.jpg'),
    ]))->assertSessionHasNoErrors();

    $notice = $slide->refresh()->notice['fr'];
    Storage::disk('public')->assertExists(substr($notice['file'], strlen('storage/')));

    // Sans PDF anglais, la page anglaise ouvre le PDF français.
    foreach (['/', '/en'] as $page) {
        $this->get($page)->assertSee('href="'.asset($notice['file']).'"', false)->assertSee(asset($notice['image']), false);
    }

    $this->put(route('admin.home-slides.update', $slide), homeSlidePayload(['remove_pdf_fr' => '1', 'remove_poster_fr' => '1']))
        ->assertSessionHasNoErrors();

    expect($slide->refresh()->notice)->toBeNull();
    Storage::disk('public')->assertMissing(substr($notice['file'], strlen('storage/')));
    Storage::disk('public')->assertMissing(substr($notice['image'], strlen('storage/')));
});

it('hides and deletes a slide, but never the last one displayed', function () {
    $last = HomeSlide::query()->ordered()->first();
    $other = HomeSlide::query()->ordered()->skip(1)->first();
    HomeSlide::query()->whereKeyNot([$last->id, $other->id])->delete();

    $this->put(route('admin.home-slides.update', $other), homeSlidePayload(['title' => 'Masquée', 'is_published' => '0']))
        ->assertSessionHasNoErrors();
    $this->get('/')->assertDontSee('Masquée')->assertSee('/ 01</span>', false);

    $this->put(route('admin.home-slides.update', $last), homeSlidePayload(['is_published' => '0']))->assertSessionHasErrors('is_published');
    $this->delete(route('admin.home-slides.destroy', $last))->assertSessionHasErrors('is_published');
    $this->delete(route('admin.home-slides.destroy', $other))->assertRedirect(route('admin.home-slides.index'));

    expect(HomeSlide::query()->pluck('id')->all())->toBe([$last->id]);
});

it('refuses invalid slides', function (array $overrides, string $field) {
    $slide = HomeSlide::factory()->create();

    $this->put(route('admin.home-slides.update', $slide), homeSlidePayload($overrides))->assertSessionHasErrors($field);
})->with([
    'unsafe link' => [['url' => 'javascript:alert(1)'], 'url'],
    'neither link nor PDF' => [['url' => null], 'url'],
    'PDF that is not one' => fn () => [['pdf_fr' => UploadedFile::fake()->create('page.html', 5, 'text/html')], 'pdf_fr'],
    'photo too large' => fn () => [['image' => UploadedFile::fake()->image('fond.jpg')->size(2049)], 'image'],
]);

it('requires a photo for a new slide', function () {
    $this->post(route('admin.home-slides.store'), homeSlidePayload())->assertSessionHasErrors('image');
});

it('requires authentication to manage the slides', function () {
    auth()->logout();

    $this->get(route('admin.home-slides.index'))->assertRedirect(route('admin.login'));
});
