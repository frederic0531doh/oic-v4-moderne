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

        return view('admin.portal-services.edit', [
            'digital' => $content['digital'],
            'field' => $content['field'],
        ]);
    }

    public function update(PortalServiceRequest $request): RedirectResponse
    {
        $content = PortalServiceContent::content();
        $validated = $request->validated();
        $offers = [];
        $replacedImages = [];

        foreach (['digital', 'field'] as $type) {
            foreach ($content[$type] as $offer) {
                $id = $offer['id'];
                $attributes = $validated[$type][$id];
                $image = $offer['image'];
                $uploadedImage = $request->file($type.'.'.$id.'.image');

                if ($uploadedImage instanceof UploadedFile) {
                    $replacedImages[] = $image;
                    $storedImage = $uploadedImage->store('portal-services', 'public');

                    if (! is_string($storedImage)) {
                        throw new RuntimeException('Impossible d’enregistrer l’image du service.');
                    }

                    $image = self::UPLOAD_PREFIX.$storedImage;
                }

                $offers[$type][$id] = [
                    'title' => $attributes['title'],
                    'text' => $attributes['text'],
                    'points' => array_values(array_filter(
                        array_map('trim', preg_split('/\R/u', $attributes['points_text']) ?: []),
                        fn (string $point): bool => $point !== '',
                    )),
                    'cta' => $attributes['cta'],
                    'image' => $image,
                ];

                if ($type === 'digital') {
                    $offers[$type][$id]['since'] = $attributes['since'];
                } else {
                    $offers[$type][$id]['kind'] = $attributes['kind'];
                }
            }
        }

        $portalContent = PortalServiceContent::query()->find(1) ?? new PortalServiceContent;
        $portalContent->id = 1;
        $portalContent->offers = $offers;
        $portalContent->save();

        foreach ($replacedImages as $image) {
            $this->deleteUploadedImage($image);
        }

        return to_route('admin.portal-services.edit')->with('status', 'Les offres du Portail Chargeurs ont été mises à jour.');
    }

    private function deleteUploadedImage(string $image): void
    {
        if (str_starts_with($image, self::UPLOAD_PREFIX.'portal-services/')) {
            Storage::disk('public')->delete(substr($image, strlen(self::UPLOAD_PREFIX)));
        }
    }
}
