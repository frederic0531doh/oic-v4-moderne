<?php

it('opens the home slider with the VAT notice in the language of the page', function (string $url, string $title, string $name, string $otherName) {
    $this->get($url)
        ->assertOk()
        ->assertSee(asset("images/oic/avis/{$name}.jpg"), false)
        ->assertSee('href="'.asset("documents/avis/{$name}.pdf").'"', false)
        ->assertSee($title)
        ->assertDontSee($otherName);

    expect(public_path("documents/avis/{$name}.pdf"))->toBeFile()
        ->and(public_path("images/oic/avis/{$name}.jpg"))->toBeFile();
})->with([
    'French' => ['/', "TVA de 18\u{00A0}% sur les prestations BSC", 'avis-aux-chargeurs-tva-bsc', 'notice-to-shippers-vat-ctn'],
    'English' => ['/en', '18% VAT on CTN services', 'notice-to-shippers-vat-ctn', 'avis-aux-chargeurs-tva-bsc'],
]);
