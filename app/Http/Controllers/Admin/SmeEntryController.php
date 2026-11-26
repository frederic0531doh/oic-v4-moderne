<?php

namespace App\Http\Controllers\Admin;

use App\Enums\SmePage;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SmeEntryRequest;
use App\Models\SmeEntry;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

/**
 * Intranet SME (département PSMP) : textes, info-bulles et liens vers le Cloud Maîtrise des quatre pages.
 * Lors d'une nouvelle version d'un document, seule l'adresse est à changer ici : les liens de l'intranet
 * (route intranet.link) restent les mêmes.
 */
class SmeEntryController extends Controller
{
    public function index(Request $request): View
    {
        $page = SmePage::tryFrom((string) $request->query('page')) ?? SmePage::Components;

        return view('admin.sme.index', [
            'page' => $page,
            'entries' => SmeEntry::query()->where('page', $page)->ordered()->get(),
        ]);
    }

    public function create(Request $request): View
    {
        $page = SmePage::tryFrom((string) $request->query('page')) ?? SmePage::Components;

        return view('admin.sme.form', [
            'entry' => new SmeEntry([
                'page' => $page,
                'is_published' => true,
                'sort_order' => (int) SmeEntry::query()->where('page', $page)->max('sort_order') + 10,
            ]),
            'sections' => $this->sections(),
        ]);
    }

    public function store(SmeEntryRequest $request): RedirectResponse
    {
        $entry = SmeEntry::query()->create($this->attributes($request));

        return to_route('admin.sme.index', ['page' => $entry->page])->with('status', 'L’élément « '.$entry->label.' » a été ajouté.');
    }

    public function edit(SmeEntry $entry): View
    {
        return view('admin.sme.form', ['entry' => $entry, 'sections' => $this->sections()]);
    }

    public function update(SmeEntryRequest $request, SmeEntry $entry): RedirectResponse
    {
        $entry->update($this->attributes($request));

        return to_route('admin.sme.index', ['page' => $entry->page])->with('status', 'L’élément « '.$entry->label.' » a été mis à jour.');
    }

    public function destroy(SmeEntry $entry): RedirectResponse
    {
        $entry->delete();

        return to_route('admin.sme.index', ['page' => $entry->page])->with('status', 'L’élément « '.$entry->label.' » a été supprimé.');
    }

    /**
     * @return array<string, mixed>
     */
    private function attributes(SmeEntryRequest $request): array
    {
        return [
            ...$request->validated(),
            'sort_order' => (int) $request->validated('sort_order'),
        ];
    }

    /**
     * Sections existantes par page, proposées à la saisie.
     *
     * @return array<string, list<string>>
     */
    private function sections(): array
    {
        return SmeEntry::query()->ordered()->get(['page', 'section'])
            ->groupBy(fn (SmeEntry $entry): string => $entry->page->value)
            ->map(fn ($entries): array => $entries->pluck('section')->unique()->values()->all())
            ->all();
    }
}
