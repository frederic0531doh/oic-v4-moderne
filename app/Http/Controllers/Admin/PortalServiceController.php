<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\PortalServiceRequest;
use App\Models\PortalServiceContent;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

class PortalServiceController extends Controller
{
    private const UPLOAD_PREFIX = 'storage/';

    public function edit(): View
    {
        $content = PortalServiceContent::content();
        $digital = array_map(fn (array $offer): array => [
            ...$offer,
            'url' => $offer['url'] ?? config('oic.platforms.'.$offer['platform'], '#'),
        ], $content['digital']);
        $field = array_map(fn (array $offer): array => [
            ...$offer,
            'url' => $offer['url'] ?? route($offer['route'], [], false),
        ], $content['field']);

        return view('admin.portal-services.edit', [
            'digital' => $digital,
            'field' => $field,
        ]);
    }

    public function update(PortalServiceRequest $request, string $type, string $offer): RedirectResponse
    {
        $validated = $request->validated();
        $attributes = [
            'title' => $validated['title'],
            'text' => $validated['text'],
            'points' => array_values(array_filter(
                array_map('trim', preg_split('/\R/u', $validated['points_text']) ?: []),
                fn (string $point): bool => $point !== '',
            )),
            'cta' => $validated['cta'],
            'url' => $validated['url'],
        ];

        if ($type === 'digital') {
            $attributes['since'] = $validated['since'];
        } else {
            $attributes['kind'] = $validated['kind'];
        }

        $this->saveOverrides($type, $offer, $attributes);

        return to_route('admin.portal-services.edit')->with('status', 'Les textes de l’offre « '.$validated['title'].' » ont été mis à jour.');
    }

    public function updateImage(PortalServiceRequest $request, string $type, string $offer): RedirectResponse
    {
        $currentOffer = $this->findOffer($type, $offer);
        $uploadedImage = $request->file('image');

        if (! $uploadedImage instanceof UploadedFile) {
            throw new RuntimeException('L’image du service n’a pas été reçue.');
        }

        $storedImage = $uploadedImage->store('portal-services', 'public');

        if (! is_string($storedImage)) {
            throw new RuntimeException('Impossible d’enregistrer l’image du service.');
        }

        $this->saveOverrides($type, $offer, [
            'image' => self::UPLOAD_PREFIX.$storedImage,
        ]);
        $this->deleteUploadedImage($currentOffer['image']);

        return to_route('admin.portal-services.edit')->with('status', 'L’image de l’offre « '.$currentOffer['title'].' » a été mise à jour.');
    }

    /**
     * @param  array<string, mixed>  $attributes
     */
    private function saveOverrides(string $type, string $offer, array $attributes): void
    {
        $portalContent = PortalServiceContent::query()->find(1) ?? new PortalServiceContent;
        $portalContent->id = 1;
        $offers = $portalContent->offers ?? [];
        $offers[$type][$offer] = array_replace($offers[$type][$offer] ?? [], $attributes);
        $portalContent->offers = $offers;
        $portalContent->save();
    }

    /**
     * @return array<string, mixed>
     */
    private function findOffer(string $type, string $offer): array
    {
        abort_unless(in_array($type, ['digital', 'field'], true), 404);

        $currentOffer = collect(config('oic-content.portal.'.$type))->firstWhere('id', $offer);
        abort_unless(is_array($currentOffer), 404);

        return $currentOffer;
    }

    private function deleteUploadedImage(string $image): void
    {
        if (str_starts_with($image, self::UPLOAD_PREFIX.'portal-services/')) {
            Storage::disk('public')->delete(substr($image, strlen(self::UPLOAD_PREFIX)));
        }
    }
}
