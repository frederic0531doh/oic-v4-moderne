<?php

namespace App\Http\Controllers\Admin;

use App\Enums\FormType;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SeminarRequest;
use App\Models\FormSubmission;
use App\Models\Seminar;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Storage;

/**
 * Sessions de séminaires et formations (catalogue Services › Séminaires, fiche et page d'inscription de chaque formation).
 * Les sessions passées restent ici mais ne sont plus proposées sur le site.
 * Les images envoyées (image principale et galerie) sont stockées sur le disque public (storage/app/public/seminars).
 */
class SeminarController extends Controller
{
    /**
     * Préfixe des images envoyées depuis l'administration (servies par le lien public/storage).
     */
    private const UPLOAD_PREFIX = 'storage/';

    public function index(): View
    {
        return view('admin.seminars.index', [
            'seminars' => Seminar::query()->ordered()->get(),
            'registrations' => FormSubmission::query()->where('type', FormType::Seminar)->pluck('data')->countBy('session_id'),
        ]);
    }

    public function create(): View
    {
        return view('admin.seminars.form', [
            'seminar' => new Seminar(['kind' => Seminar::KINDS[0], 'is_published' => true, 'sort_order' => 0]),
        ]);
    }

    public function store(SeminarRequest $request): RedirectResponse
    {
        $seminar = new Seminar($this->attributes($request));
        $seminar->slug = Seminar::uniqueSlug($seminar->title);
        $seminar->image = $this->storeImage($request->file('image'));
        $seminar->gallery = $this->storeGallery($request) ?: null;
        $seminar->save();

        return to_route('admin.seminars.index')->with('status', 'La session « '.$seminar->title.' » a été ajoutée.');
    }

    public function edit(Seminar $seminar): View
    {
        return view('admin.seminars.form', ['seminar' => $seminar]);
    }

    public function update(SeminarRequest $request, Seminar $seminar): RedirectResponse
    {
        $seminar->fill($this->attributes($request));

        $newImage = $this->storeImage($request->file('image'));
        if ($newImage !== null || $request->boolean('remove_image')) {
            $this->deleteUploadedImage($seminar->image);
            $seminar->image = $newImage;
        }

        $removed = array_values(array_intersect($seminar->gallery ?? [], (array) $request->validated('remove_gallery', [])));
        array_map($this->deleteUploadedImage(...), $removed);
        $seminar->gallery = [...array_values(array_diff($seminar->gallery ?? [], $removed)), ...$this->storeGallery($request)] ?: null;

        $seminar->save();

        return to_route('admin.seminars.index')->with('status', 'La session « '.$seminar->title.' » a été mise à jour.');
    }

    /**
     * Les inscriptions déjà reçues sont conservées dans les demandes ; les images envoyées sont supprimées.
     */
    public function destroy(Seminar $seminar): RedirectResponse
    {
        $seminar->delete();
        array_map($this->deleteUploadedImage(...), [$seminar->image, ...($seminar->gallery ?? [])]);

        return to_route('admin.seminars.index')->with('status', 'La session « '.$seminar->title.' » a été supprimée.');
    }

    /**
     * @return array<string, mixed>
     */
    private function attributes(SeminarRequest $request): array
    {
        return [
            ...Arr::except($request->validated(), ['image', 'remove_image', 'gallery', 'remove_gallery']),
            'sort_order' => (int) $request->validated('sort_order'),
            'translations' => Seminar::cleanTranslations($request->validated('translations')),
        ];
    }

    private function storeImage(?UploadedFile $file): ?string
    {
        return $file ? self::UPLOAD_PREFIX.$file->store('seminars', 'public') : null;
    }

    /**
     * @return list<string>
     */
    private function storeGallery(SeminarRequest $request): array
    {
        return array_values(array_map(
            fn (UploadedFile $file): string => (string) $this->storeImage($file),
            (array) $request->file('gallery', []),
        ));
    }

    /**
     * Supprime une image envoyée depuis l'administration (les photos fournies avec le site restent intactes).
     */
    private function deleteUploadedImage(?string $image): void
    {
        if ($image !== null && str_starts_with($image, self::UPLOAD_PREFIX.'seminars/')) {
            Storage::disk('public')->delete(substr($image, strlen(self::UPLOAD_PREFIX)));
        }
    }
}
