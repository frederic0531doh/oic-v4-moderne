<?php

namespace App\Http\Controllers\Admin;

use App\Enums\FormType;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SeminarRequest;
use App\Models\FormSubmission;
use App\Models\Seminar;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

/**
 * Sessions de séminaires et formations (page Services › Séminaires et formulaire d'inscription).
 * Les sessions passées restent ici mais ne sont plus proposées sur le site.
 */
class SeminarController extends Controller
{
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
        $seminar->save();

        return to_route('admin.seminars.index')->with('status', 'La session « '.$seminar->title.' » a été ajoutée.');
    }

    public function edit(Seminar $seminar): View
    {
        return view('admin.seminars.form', ['seminar' => $seminar]);
    }

    public function update(SeminarRequest $request, Seminar $seminar): RedirectResponse
    {
        $seminar->update($this->attributes($request));

        return to_route('admin.seminars.index')->with('status', 'La session « '.$seminar->title.' » a été mise à jour.');
    }

    /**
     * Les inscriptions déjà reçues sont conservées dans les demandes.
     */
    public function destroy(Seminar $seminar): RedirectResponse
    {
        $seminar->delete();

        return to_route('admin.seminars.index')->with('status', 'La session « '.$seminar->title.' » a été supprimée.');
    }

    /**
     * @return array<string, mixed>
     */
    private function attributes(SeminarRequest $request): array
    {
        return [
            ...$request->validated(),
            'sort_order' => (int) $request->validated('sort_order'),
            'translations' => Seminar::cleanTranslations($request->validated('translations')),
        ];
    }
}
