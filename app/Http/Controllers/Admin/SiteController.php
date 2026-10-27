<?php

namespace App\Http\Controllers\Admin;

use App\Enums\SiteType;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SiteRequest;
use App\Models\Site;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

/**
 * Implantations : siège, délégations régionales, antennes, parcs de stationnement.
 * Les modifications s'affichent aussitôt sur le site (Contact, Cartographie, en-tête, pied de page…).
 */
class SiteController extends Controller
{
    public function index(Request $request): View
    {
        $type = SiteType::tryFrom((string) $request->query('type'));

        return view('admin.sites.index', [
            'type' => $type,
            'types' => SiteType::cases(),
            'sites' => Site::query()->when($type, fn ($query) => $query->where('type', $type))->ordered()->get()->groupBy(fn (Site $site): string => $site->type->value),
        ]);
    }

    public function create(Request $request): View
    {
        $type = SiteType::tryFrom((string) $request->query('type')) ?? SiteType::Antenna;

        return view('admin.sites.form', [
            'site' => new Site(['type' => $type, 'is_published' => true, 'sort_order' => (int) Site::query()->max('sort_order') + 1]),
            'types' => $this->creatableTypes(),
        ]);
    }

    public function store(SiteRequest $request): RedirectResponse
    {
        $site = Site::create($request->validated());

        return to_route('admin.sites.index', ['type' => $site->type])->with('status', $site->displayName().' a été ajouté(e).');
    }

    public function edit(Site $site): View
    {
        return view('admin.sites.form', [
            'site' => $site,
            'types' => $site->type === SiteType::Headquarters ? [SiteType::Headquarters] : $this->creatableTypes(),
        ]);
    }

    public function update(SiteRequest $request, Site $site): RedirectResponse
    {
        $site->update($request->validated());

        return to_route('admin.sites.index', ['type' => $site->type])->with('status', $site->displayName().' a été mis(e) à jour.');
    }

    public function destroy(Site $site): RedirectResponse
    {
        abort_if($site->type === SiteType::Headquarters, 403, 'Le siège ne peut pas être supprimé.');

        $site->delete();

        return to_route('admin.sites.index', ['type' => $site->type])->with('status', $site->displayName().' a été supprimé(e).');
    }

    /**
     * Types proposés à la création (le siège est unique).
     *
     * @return list<SiteType>
     */
    private function creatableTypes(): array
    {
        return array_values(array_filter(SiteType::cases(), fn (SiteType $type): bool => $type !== SiteType::Headquarters));
    }
}
