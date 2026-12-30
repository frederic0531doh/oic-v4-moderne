<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\HomeSlideRequest;
use App\Models\HomeSlide;
use App\Support\Localization;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use RuntimeException;

/**
 * Espace de gestion du slide de l'accueil : textes (français, anglais), photo, lien ou avis PDF, ordre.
 * Les fichiers envoyés sont stockés sur le disque public (storage/app/public/home-slides).
 */
class HomeSlideController extends Controller
{
    /**
     * Préfixe des fichiers envoyés depuis l'administration (servis par le lien public/storage).
     */
    private const UPLOAD_PREFIX = 'storage/';

    /**
     * Champs du formulaire => fichiers de l'avis dans la colonne « notice ».
     */
    private const NOTICE_FIELDS = ['pdf' => 'file', 'poster' => 'image'];

    public function index(): View
    {
        return view('admin.home-slides.index', [
            'slides' => HomeSlide::query()->ordered()->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.home-slides.form', [
            'slide' => new HomeSlide([
                'is_published' => true,
                'sort_order' => (int) HomeSlide::query()->max('sort_order') + 10,
            ]),
        ]);
    }

    public function store(HomeSlideRequest $request): RedirectResponse
    {
        $slide = new HomeSlide($this->attributes($request));
        $this->applyFiles($request, $slide);
        $slide->save();

        return to_route('admin.home-slides.edit', $slide)->with('status', 'La diapositive a été créée.');
    }

    public function edit(HomeSlide $slide): View
    {
        return view('admin.home-slides.form', ['slide' => $slide]);
    }

    public function update(HomeSlideRequest $request, HomeSlide $slide): RedirectResponse
    {
        if (! $request->validated('is_published')) {
            $this->ensureNotLastPublished($slide);
        }

        $previousFiles = $this->files($slide);
        $slide->fill($this->attributes($request));
        $this->applyFiles($request, $slide);
        $slide->save();
        $this->deleteUploads(array_diff($previousFiles, $this->files($slide)));

        return to_route('admin.home-slides.edit', $slide)->with('status', 'La diapositive a été mise à jour.');
    }

    public function destroy(HomeSlide $slide): RedirectResponse
    {
        $this->ensureNotLastPublished($slide);
        $slide->delete();
        $this->deleteUploads($this->files($slide));

        return to_route('admin.home-slides.index')->with('status', 'La diapositive « '.$slide->title.' » a été supprimée.');
    }

    /**
     * @return array<string, mixed>
     */
    private function attributes(HomeSlideRequest $request): array
    {
        return [
            ...Arr::only($request->validated(), ['eyebrow', 'title', 'subtitle', 'cta', 'url', 'is_published']),
            'sort_order' => (int) $request->validated('sort_order'),
            'translations' => HomeSlide::cleanTranslations($request->validated('translations')),
        ];
    }

    /**
     * Enregistre les fichiers envoyés et retire de l'avis ceux dont la case « Retirer » est cochée.
     */
    private function applyFiles(HomeSlideRequest $request, HomeSlide $slide): void
    {
        $slide->image = $this->storeFile($request, 'image') ?? $slide->image;
        $notice = $slide->notice ?? [];

        foreach (Localization::LOCALES as $locale) {
            foreach (self::NOTICE_FIELDS as $field => $kind) {
                $path = $this->storeFile($request, $field.'_'.$locale);

                if ($path !== null) {
                    $notice[$locale][$kind] = $path;
                } elseif ($request->boolean('remove_'.$field.'_'.$locale)) {
                    unset($notice[$locale][$kind]);
                }
            }
        }

        $slide->notice = array_filter($notice) ?: null;
    }

    private function storeFile(HomeSlideRequest $request, string $field): ?string
    {
        $file = $request->file($field);

        if (! $file instanceof UploadedFile) {
            return null;
        }

        $path = $file->store('home-slides', 'public');

        if (! is_string($path)) {
            throw new RuntimeException('Impossible d’enregistrer le fichier de la diapositive.');
        }

        return self::UPLOAD_PREFIX.$path;
    }

    /**
     * @return list<string>
     */
    private function files(HomeSlide $slide): array
    {
        return array_values(array_filter([$slide->image, ...Arr::flatten($slide->notice ?? [])]));
    }

    /**
     * Supprime les fichiers envoyés depuis l'administration (ceux fournis avec le site restent intacts).
     *
     * @param  array<int, string>  $paths
     */
    private function deleteUploads(array $paths): void
    {
        foreach ($paths as $path) {
            if (str_starts_with($path, self::UPLOAD_PREFIX.'home-slides/')) {
                Storage::disk('public')->delete(substr($path, strlen(self::UPLOAD_PREFIX)));
            }
        }
    }

    private function ensureNotLastPublished(HomeSlide $slide): void
    {
        if ($slide->isLastPublished()) {
            throw ValidationException::withMessages([
                'is_published' => 'C’est la dernière diapositive affichée : publiez-en une autre avant de la masquer ou de la supprimer.',
            ]);
        }
    }
}
