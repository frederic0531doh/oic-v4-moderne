<?php

use App\Models\Article;

/*
| Référencement : plan du site (/sitemap.xml) et consignes aux robots (/robots.txt).
*/

it('lists the public pages in every language with hreflang alternates', function () {
    $response = $this->get('/sitemap.xml')
        ->assertOk()
        ->assertHeader('Content-Type', 'application/xml; charset=UTF-8');

    $xml = simplexml_load_string($response->getContent());

    expect($xml)->not->toBeFalse();

    $locations = collect(iterator_to_array($xml->url, false))->map(fn (SimpleXMLElement $url): string => (string) $url->loc)->all();

    expect($locations)
        ->toContain(url('/'), url('/en'), url('/a-propos/missions-vision'), url('/en/a-propos/missions-vision'))
        ->toContain(url('/informations-legales/cgu'), url('/en/informations-legales/cgu'))
        ->not->toContain(url('/admin'));

    $response->assertSee('hreflang="en" href="'.url('/en/actualites').'"', false)
        ->assertSee('hreflang="x-default" href="'.url('/actualites').'"', false);
});

it('includes published articles only', function () {
    Article::factory()->create(['slug' => 'article-publie']);
    Article::factory()->draft()->create(['slug' => 'brouillon']);

    $this->get('/sitemap.xml')
        ->assertOk()
        ->assertSee('<loc>'.url('/actualites/article-publie').'</loc>', false)
        ->assertSee('<loc>'.url('/en/actualites/article-publie').'</loc>', false)
        ->assertDontSee('brouillon');
});

it('points robots to the sitemap and away from the administration', function () {
    $this->get('/robots.txt')
        ->assertOk()
        ->assertHeader('Content-Type', 'text/plain; charset=UTF-8')
        ->assertSee('Disallow: /admin')
        ->assertSee('Sitemap: '.url('sitemap.xml'));
});
