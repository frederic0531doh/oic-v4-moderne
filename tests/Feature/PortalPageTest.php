<?php

it('shows a representative image for every digital and field service', function () {
    $offers = [
        ...config('oic-content.portal.digital'),
        ...config('oic-content.portal.field'),
    ];

    $response = $this->get(route('services.portal'))
        ->assertOk();

    foreach ($offers as $offer) {
        expect(file_exists(public_path($offer['image'])))->toBeTrue();

        $response->assertSee(asset($offer['image']), false)
            ->assertSee('alt="'.$offer['title'].'" loading="lazy"', false);
    }
});
