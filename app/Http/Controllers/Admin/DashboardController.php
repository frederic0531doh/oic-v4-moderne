<?php

namespace App\Http\Controllers\Admin;

use App\Enums\FormType;
use App\Enums\SiteType;
use App\Enums\SubmissionStatus;
use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\FormSubmission;
use App\Models\Site;
use Illuminate\Contracts\View\View;

/**
 * Tableau de bord : demandes à traiter par formulaire, dernières demandes, contenus du site.
 */
class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $pendingByType = FormSubmission::query()
            ->unhandled()
            ->selectRaw('type, count(*) as total')
            ->groupBy('type')
            ->toBase()
            ->pluck('total', 'type');

        return view('admin.dashboard', [
            'pendingByType' => collect(FormType::cases())->mapWithKeys(fn (FormType $type): array => [$type->value => (int) ($pendingByType[$type->value] ?? 0)]),
            'pendingTotal' => (int) $pendingByType->sum(),
            'inProgressTotal' => FormSubmission::query()->where('status', SubmissionStatus::InProgress)->count(),
            'latestSubmissions' => FormSubmission::query()->latest()->limit(8)->get(),
            'articlesCount' => Article::query()->published()->count(),
            'draftsCount' => Article::query()->where('is_published', false)->count(),
            'sitesByType' => Site::query()->selectRaw('type, count(*) as total')->groupBy('type')->toBase()->pluck('total', 'type'),
            'siteTypes' => SiteType::cases(),
        ]);
    }
}
