<?php

namespace App\Http\Controllers\Admin;

use App\Enums\FormType;
use App\Enums\SubmissionStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateSubmissionRequest;
use App\Models\FormSubmission;
use App\Models\Seminar;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * Traitement des demandes reçues par les 6 formulaires du site.
 */
class SubmissionController extends Controller
{
    public function index(Request $request): View
    {
        $type = FormType::tryFrom((string) $request->query('type'));
        $status = SubmissionStatus::tryFrom((string) $request->query('statut'));
        $search = trim((string) $request->query('q', ''));
        $seminar = Seminar::query()->firstWhere('slug', (string) $request->query('session'));

        return view('admin.submissions.index', [
            'type' => $type,
            'status' => $status,
            'search' => $search,
            'seminar' => $seminar,
            'types' => FormType::cases(),
            'statuses' => SubmissionStatus::cases(),
            'submissions' => FormSubmission::query()
                ->when($type, fn ($query) => $query->where('type', $type))
                ->when($status, fn ($query) => $query->where('status', $status))
                ->when($seminar, fn ($query) => $query->where('type', FormType::Seminar)->where('data->session_id', $seminar->slug))
                ->when($search !== '', fn ($query) => $query->where(fn ($inner) => $inner
                    ->where('reference', 'like', '%'.$search.'%')
                    ->orWhere('name', 'like', '%'.$search.'%')
                    ->orWhere('email', 'like', '%'.$search.'%')
                    ->orWhere('subject', 'like', '%'.$search.'%')))
                ->latest()
                ->paginate(20)
                ->withQueryString(),
        ]);
    }

    public function show(FormSubmission $submission): View
    {
        return view('admin.submissions.show', [
            'submission' => $submission->load('handler'),
            'statuses' => SubmissionStatus::cases(),
            'labels' => trans('validation.attributes'),
        ]);
    }

    public function update(UpdateSubmissionRequest $request, FormSubmission $submission): RedirectResponse
    {
        $submission->update([
            ...$request->validated(),
            'handled_by' => $request->user()->getKey(),
            'handled_at' => now(),
        ]);

        return to_route('admin.submissions.show', $submission)->with('status', 'La demande '.$submission->reference.' a été mise à jour.');
    }

    public function destroy(FormSubmission $submission): RedirectResponse
    {
        $submission->delete();

        return to_route('admin.submissions.index')->with('status', 'La demande '.$submission->reference.' a été supprimée, avec ses pièces jointes.');
    }

    /**
     * Téléchargement d'une pièce jointe (disque privé, jamais servi publiquement).
     */
    public function attachment(FormSubmission $submission, int $index): StreamedResponse
    {
        $attachment = $submission->attachments[$index] ?? null;

        abort_if($attachment === null || ! Storage::disk('local')->exists($attachment['path']), 404);

        return Storage::disk('local')->download($attachment['path'], $attachment['name']);
    }
}
