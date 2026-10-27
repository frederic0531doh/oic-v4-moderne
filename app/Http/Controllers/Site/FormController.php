<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Http\Requests\Oic\AppointmentRequest;
use App\Http\Requests\Oic\CareerApplicationRequest;
use App\Http\Requests\Oic\ContactMessageRequest;
use App\Http\Requests\Oic\EthicsReportRequest;
use App\Http\Requests\Oic\SeminarRegistrationRequest;
use App\Http\Requests\Oic\TicketRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

/**
 * Formulaires publics (docs/oic/routes.md, section « Formulaires »).
 *
 * PROVISOIRE : la validation est en place (FormRequest, messages en français, anti-robot,
 * limitation de débit sur les routes), mais l'envoi n'est pas encore branché.
 * À faire lors de l'intégration de chaque page : Mailable en file d'attente, enregistrement,
 * fichiers sur le disque privé (« local » → storage/app/private), message de succès
 * <x-oic.notice tone="succes">.
 */
class FormController extends Controller
{
    public function contact(ContactMessageRequest $request): RedirectResponse
    {
        $request->validated();

        return $this->pending();
    }

    public function ticket(TicketRequest $request): RedirectResponse
    {
        $request->validated();

        return $this->pending();
    }

    public function trackTicket(Request $request): RedirectResponse
    {
        $request->validate(
            ['numero' => ['required', 'string', 'max:40']],
            ['numero.required' => 'Saisissez votre numéro de ticket, par exemple TCK-2026-0000.'],
        );

        return redirect()->route('services.ticketing')->withInput()->with('status', __('oic.forms.not_connected'));
    }

    public function appointment(AppointmentRequest $request): RedirectResponse
    {
        $request->validated();

        return $this->pending();
    }

    public function seminar(SeminarRegistrationRequest $request): RedirectResponse
    {
        $request->validated();

        return $this->pending();
    }

    public function ethics(EthicsReportRequest $request): RedirectResponse
    {
        // Si « anonyme » est coché, nom et contact sont exclus de validated() (exclude_if).
        $request->validated();

        return $this->pending();
    }

    public function career(CareerApplicationRequest $request): RedirectResponse
    {
        $request->validated();

        return $this->pending();
    }

    private function pending(): RedirectResponse
    {
        return back()->withInput()->with('status', __('oic.forms.not_connected'));
    }
}
