<?php

use App\Models\Article;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

beforeEach(function () {
    $this->actingAs(User::factory()->create());
});

/**
 * @return array<string, mixed>
 */
function articlePayload(array $overrides = []): array
{
    return [
        'title' => 'Atelier SYSANEV à San Pedro',
        'category' => 'Événement',
        'date_label' => '15 novembre 2026',
        'excerpt' => 'Un atelier pour les importateurs de la région.',
        'body' => "Premier paragraphe.\n\n## Programme\n\nDeuxième paragraphe.\n\n> Une citation.",
        'is_published' => '1',
        ...$overrides,
    ];
}

it('lists the news', function () {
    $this->get(route('admin.articles.index'))
        ->assertOk()
        ->assertSee('L’OIC lance officiellement SYSANEV, une plateforme au service des importateurs')
        ->assertSee('À la une');
});

it('creates a news item with an image and publishes it on the site', function () {
    Storage::fake('public');

    $this->post(route('admin.articles.store'), articlePayload([
        'image' => UploadedFile::fake()->image('atelier.jpg', 1200, 800),
        'image_alt' => 'Participants à l’atelier',
    ]))->assertRedirect(route('admin.articles.edit', 'atelier-sysanev-a-san-pedro'));

    $article = Article::query()->where('slug', 'atelier-sysanev-a-san-pedro')->sole();

    expect($article->image)->toStartWith('storage/articles/');
    Storage::disk('public')->assertExists(substr($article->image, strlen('storage/')));

    $this->get(route('news.index'))->assertSee('Atelier SYSANEV à San Pedro');
    $this->get(route('news.show', $article->slug))
        ->assertOk()
        ->assertSeeInOrder([
            '<p class="body" style="margin: 0;">Premier paragraphe.</p>',
            '>Programme</h2>',
            'Deuxième paragraphe.',
            // Version moderne : citation sans la classe « oic-article-quote » de la v3 (mise en page de la maquette).
            '<blockquote',
            'Une citation.',
        ], false);
});

it('keeps drafts off the public site', function () {
    $this->post(route('admin.articles.store'), articlePayload(['is_published' => '0']))->assertRedirect();

    $this->get(route('news.show', 'atelier-sysanev-a-san-pedro'))->assertNotFound();
    $this->get(route('news.index'))->assertDontSee('Atelier SYSANEV à San Pedro');
});

it('keeps a single featured news item', function () {
    $this->post(route('admin.articles.store'), articlePayload(['is_featured' => '1']))->assertRedirect();

    expect(Article::query()->where('is_featured', true)->pluck('slug')->all())->toBe(['atelier-sysanev-a-san-pedro']);

    $this->get(route('news.index'))->assertViewHas('featured', fn (array $featured): bool => $featured['slug'] === 'atelier-sysanev-a-san-pedro');
});

it('places a news item on the home page and frees the previous one', function () {
    $this->post(route('admin.articles.store'), articlePayload(['home_position' => '1']))->assertRedirect();

    expect(Article::query()->where('home_position', 1)->pluck('slug')->all())->toBe(['atelier-sysanev-a-san-pedro'])
        ->and(Article::query()->where('slug', 'lancement-de-sysanev')->value('home_position'))->toBeNull();

    $this->get(route('home'))->assertSeeInOrder(['Atelier SYSANEV à San Pedro', 'SYSANEV et Bourse de Fret'], false);
});

it('updates a news item and keeps its address', function () {
    $article = Article::query()->where('slug', 'sysanev-et-bourse-de-fret')->sole();

    $this->put(route('admin.articles.update', $article), articlePayload(['title' => 'SYSANEV et Bourse de Fret : le point']))
        ->assertRedirect(route('admin.articles.edit', 'sysanev-et-bourse-de-fret'));

    $this->get(route('news.show', 'sysanev-et-bourse-de-fret'))->assertSee('SYSANEV et Bourse de Fret : le point');
});

it('refuses an address already used by another news item', function () {
    $this->post(route('admin.articles.store'), articlePayload(['slug' => 'lancement-de-sysanev']))
        ->assertSessionHasErrors('slug');
});

it('deletes a news item and its uploaded image', function () {
    Storage::fake('public');
    $this->post(route('admin.articles.store'), articlePayload(['image' => UploadedFile::fake()->image('atelier.jpg')]));
    $article = Article::query()->where('slug', 'atelier-sysanev-a-san-pedro')->sole();

    $this->delete(route('admin.articles.destroy', $article))->assertRedirect(route('admin.articles.index'));

    expect(Article::query()->where('slug', 'atelier-sysanev-a-san-pedro')->exists())->toBeFalse();
    Storage::disk('public')->assertMissing(substr($article->image, strlen('storage/')));
});

it('converts the article body between text and blocks', function () {
    $blocks = [['type' => 'p', 'text' => 'Texte.'], ['type' => 'h2', 'text' => 'Titre'], ['type' => 'quote', 'text' => '« Citation »']];

    expect(Article::blocksFromText(Article::textFromBlocks($blocks)))->toBe($blocks);
});

/*
| Variantes limitées à l'administration des tests ci-dessus qui vérifient aussi les pages publiques
| (ajoutées avant le branchement des pages publiques sur la base ; conservées, elles restent valables).
*/

it('creates a news item with an image (admin)', function () {
    Storage::fake('public');

    $this->post(route('admin.articles.store'), articlePayload([
        'image' => UploadedFile::fake()->image('atelier.jpg', 1200, 800),
        'image_alt' => 'Participants à l’atelier',
    ]))->assertRedirect(route('admin.articles.edit', 'atelier-sysanev-a-san-pedro'));

    $article = Article::query()->where('slug', 'atelier-sysanev-a-san-pedro')->sole();

    expect($article->image)->toStartWith('storage/articles/')
        ->and($article->is_published)->toBeTrue()
        ->and(array_column($article->bodyBlocks(), 'type'))->toBe(['p', 'h2', 'p', 'quote']);
    Storage::disk('public')->assertExists(substr($article->image, strlen('storage/')));

    $this->get(route('admin.articles.index'))->assertSee('Atelier SYSANEV à San Pedro');
});

it('keeps a single featured news item (admin)', function () {
    $this->post(route('admin.articles.store'), articlePayload(['is_featured' => '1']))->assertRedirect();

    expect(Article::query()->where('is_featured', true)->pluck('slug')->all())->toBe(['atelier-sysanev-a-san-pedro']);
});

it('places a news item on the home page and frees the previous one (admin)', function () {
    $this->post(route('admin.articles.store'), articlePayload(['home_position' => '1']))->assertRedirect();

    expect(Article::query()->where('home_position', 1)->pluck('slug')->all())->toBe(['atelier-sysanev-a-san-pedro'])
        ->and(Article::query()->where('slug', 'lancement-de-sysanev')->value('home_position'))->toBeNull();
});

it('updates a news item and keeps its address (admin)', function () {
    $article = Article::query()->where('slug', 'sysanev-et-bourse-de-fret')->sole();

    $this->put(route('admin.articles.update', $article), articlePayload(['title' => 'SYSANEV et Bourse de Fret : le point']))
        ->assertRedirect(route('admin.articles.edit', 'sysanev-et-bourse-de-fret'));

    expect($article->fresh()->title)->toBe('SYSANEV et Bourse de Fret : le point');
});
