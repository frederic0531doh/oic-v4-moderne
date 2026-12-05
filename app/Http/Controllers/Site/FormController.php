<?php

namespace App\Http\Controllers\Site;

use App\Enums\FormType;
use App\Http\Controllers\Controller;
use App\Http\Requests\Oic\AppointmentRequest;
use App\Http\Requests\Oic\CareerApplicationRequest;
use App\Http\Requests\Oic\ContactMessageRequest;
use App\Http\Requests\Oic\EthicsReportRequest;
use App\Http\Requests\Oic\SeminarRegistrationRequest;
use App\Http\Requests\Oic\TicketRequest;
use App\Models\FormSubmission;
use App\Models\Seminar;
use App\Support\SubmissionRecorder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

/**
 * Formulaires publics (docs/oic/routes.md, section « Formulaires »), branchés comme dans la v3 :
 * chaque demande est enregistrée (FormSubmission, traitée dans l'administration /admin/demandes),
 * les pièces jointes vont sur le disque privé « local », puis les e-mails partent en file d'attente
 * (App\Support\SubmissionRecorder). Le numéro de référence est renvoyé dans la clé de session
 * attendue par la vue de chaque page.
 */
class FormController extends Controller
{
    public function __construct(private readonly SubmissionRecorder $recorder) {}

    public function contact(ContactMessageRequest $request): RedirectResponse
    {
        $submission = $this->recorder->record(FormType::Contact, $request->validated(), [], $request->validated('objet'));

        return back()->with('contact_sent', $submission->reference);
    }

    public function ticket(TicketRequest $request): RedirectResponse
    {
        $submission = $this->recorder->record(FormType::Ticket, $request->validated(), [], $request->validated('service'));

        return to_route('services.ticketing')->with('ticket_number', $submission->reference);
    }

    /**
     * Suivi d'un ticket (?numero=) : service, type et état seulement (aucune donnée personnelle n'est affichée).
     * Le résultat est renvoyé dans session('tracked_ticket') ; « step » va de 1 à 4 (étapes de la vue).
     */
    public function trackTicket(Request $request): RedirectResponse
    {
        $validated = $request->validate(
            ['numero' => ['required', 'string', 'max:40']],
            ['numero.required' => __('Saisissez votre numéro de ticket, par exemple TCK-2026-0000.')],
        );

        $number = strtoupper(trim($validated['numero']));
        $ticket = FormSubmission::query()
            ->where('type', FormType::Ticket)
            ->where('reference', $number)
            ->first();

        $redirect = to_route('services.ticketing')->withInput(['numero' => $number]);

        if ($ticket === null) {
            return $redirect->with('ticket_not_found', $number);
        }

        return $redirect->with('tracked_ticket', [
            'number' => $ticket->reference,
            // Valeurs enregistrées en français, traduites pour la langue de la page.
            'service' => __($ticket->data['service'] ?? ''),
            'type' => __($ticket->data['type'] ?? ''),
            'status' => __($ticket->status->label()),
            'tone' => $ticket->status->tone(),
            'step' => $ticket->status->step() + 1,
        ]);
    }

    public function appointment(AppointmentRequest $request): RedirectResponse
    {
        $submission = $this->recorder->record(FormType::Appointment, $request->validated(), [], $request->validated('objet'));

        return back()->with('appointment_confirmed', $submission->reference);
    }

    public function seminar(SeminarRegistrationRequest $request): RedirectResponse
    {
        $seminar = Seminar::query()->where('slug', $request->validated('session_id'))->sole();
        $submission = $this->recorder->record(FormType::Seminar, $request->validated(), [], $seminar->title);

        // Retour à la page d'inscription de la formation ; même clé de session que la v3.
        return to_route('seminars.registration', ['slug' => $seminar->slug])->with('oic_form_sent', $submission->reference);
    }

    public function ethics(EthicsReportRequest $request): RedirectResponse
    {
        // Si « anonyme » est coché, nom et contact sont exclus de validated() (exclude_if) : ils ne sont jamais conservés.
        $submission = $this->recorder->record(FormType::Ethics, $request->validated(), ['piece_jointe'], $request->validated('nature'));

        return back()->with('ethics_sent', $submission->reference);
    }

    public function career(CareerApplicationRequest $request): RedirectResponse
    {
        $submission = $this->recorder->record(FormType::JobApplication, $request->validated(), ['cv', 'lettre'], $request->validated('domaine'));

        return back()->with('career_sent', $submission->reference);
    }
}
