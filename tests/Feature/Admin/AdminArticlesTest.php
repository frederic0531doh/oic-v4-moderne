<?php

use App\Models\Article;
use App\Models\User;
use Database\Seeders\ArticleSeeder;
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

it('publishes the seeded AIP article with its source as canonical URL', function () {
    $sourceUrl = 'https://www.aip.ci/cote-divoire-aip-le-sysanev-presente-aux-operateurs-economiques-de-san-pedro-pour-mieux-maitriser-les-couts-dimportation/';

    $this->get(route('news.show', 'sysanev-presente-aux-operateurs-economiques-de-san-pedro'))
        ->assertOk()
        ->assertSee('<link rel="canonical" href="'.$sourceUrl.'">', false)
        ->assertSee('images/oic/photos/sysanev-sensibilisation-san-pedro.jpg')
        ->assertSeeInOrder(['Luc Kambou', 'Source :', 'Agence Ivoirienne de Presse (AIP)']);

    $this->get(route('news.show', 'lancement-de-sysanev'))
        ->assertSee('<link rel="canonical" href="'.route('news.show', 'lancement-de-sysanev').'">', false)
        ->assertDontSee('Source :');
});

it('lists the AIP article on the Korhogo shippers committee with its source as canonical URL', function () {
    $slug = 'transporteurs-assemblee-generale-comite-chargeurs-korhogo';
    $sourceUrl = 'https://www.aip.ci/cote-divoire-aip-transport-routier-les-transporteurs-exposent-leurs-difficultes-a-lassemblee-generale-du-comite-des-chargeurs-a-korhogo/';

    $this->get(route('news.index'))
        ->assertOk()
        ->assertSee(route('news.show', $slug));

    $this->get(route('news.show', $slug))
        ->assertOk()
        ->assertSee('<link rel="canonical" href="'.$sourceUrl.'">', false)
        ->assertSee('images/oic/photos/assemblee-generale-comite-chargeurs-korhogo.jpg')
        ->assertSeeInOrder(['Karim Diarrassouba', 'Source :', 'Agence Ivoirienne de Presse (AIP)']);
});

it('lists the AIP article on the Man shippers committee with its source as canonical URL', function () {
    $slug = 'comite-chargeurs-man-qualification-conducteurs-routiers';
    $sourceUrl = 'https://www.aip.ci/cote-divoire-aip-le-comite-des-chargeurs-de-man-plaide-pour-une-meilleure-qualification-des-conducteurs-routiers/';

    $this->get(route('news.index'))
        ->assertOk()
        ->assertSee(route('news.show', $slug));

    $this->get(route('news.show', $slug))
        ->assertOk()
        ->assertSee('<link rel="canonical" href="'.$sourceUrl.'">', false)
        ->assertSeeInOrder(['Djè Bi Irié Wilson', 'Source :', 'Agence Ivoirienne de Presse (AIP)']);
});

it('shows the AIP article in the home slider, before the services, in French and in English', function () {
    $this->get(route('home'))
        ->assertSeeInOrder([
            'images/oic/photos/sysanev-sensibilisation-san-pedro.jpg',
            'images/oic/photos/sysanev-donnees.jpg',
            'Le SYSANEV présenté aux opérateurs économiques de San Pedro',
            'href="'.route('news.show', 'sysanev-presente-aux-operateurs-economiques-de-san-pedro').'"',
            'Anticipez et maîtrisez le coût de vos importations',
        ], false)
        ->assertSee('01</span> / 09', false);

    $this->get('/en')->assertSee('SYSANEV presented to economic operators in San Pedro');
});

it('adds the later news items to a filled database only once', function () {
    $slug = 'sysanev-presente-aux-operateurs-economiques-de-san-pedro';
    Article::query()->where('slug', $slug)->delete();

    (new ArticleSeeder)->seedAddedArticles();
    (new ArticleSeeder)->seedAddedArticles();

    expect(Article::query()->where('slug', $slug)->count())->toBe(1)
        ->and(Article::query()->where('slug', 'lancement-de-sysanev')->count())->toBe(1);
});

it('saves the source of a news item taken from another media', function () {
    $this->post(route('admin.articles.store'), articlePayload([
        'source_name' => 'AIP',
        'source_url' => 'https://www.aip.ci/un-article/',
    ]))->assertRedirect();

    expect(Article::query()->where('slug', 'atelier-sysanev-a-san-pedro')->sole()->only(['source_name', 'source_url']))
        ->toBe(['source_name' => 'AIP', 'source_url' => 'https://www.aip.ci/un-article/']);

    $this->post(route('admin.articles.store'), articlePayload(['title' => 'Autre', 'source_url' => 'javascript:alert(1)']))
        ->assertSessionHasErrors('source_url');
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
