<?php

namespace App\Http\Requests\Oic;

use App\Enums\FormType;
use App\Enums\SubmissionStatus;
use App\Models\FormSubmission;
use App\Support\Localization;
use App\Support\OicDirectory;
use Illuminate\Support\Carbon;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

/**
 * Rendez-vous en ligne (RendezVous.dc.html). Règles reprises de la v3 (StoreAppointmentRequest) :
 * objet et créneau parmi les listes de la page, lieu parmi les implantations publiées,
 * jour ouvré à venir (31 jours au plus), et créneau encore libre pour ce lieu
 * (un rendez-vous non clôturé au même lieu, même date et même heure le rend indisponible).
 */
class AppointmentRequest extends OicFormRequest
{
    protected function fieldRules(): array
    {
        $content = config('oic-content.appointment');

        return [
            'objet' => ['required', Rule::in($content['services'])],
            'site' => ['required', Rule::in(OicDirectory::appointmentSites())],
            'date' => ['required', 'date_format:Y-m-d', 'after:today', 'before_or_equal:'.now()->addDays(31)->toDateString()],
            'creneau' => ['required', Rule::in($content['slots'])],
            'nom' => ['required', 'string', 'max:150'],
            'entreprise' => ['nullable', 'string', 'max:150'],
            'email' => ['required', 'email', 'max:190'],
            'telephone' => ['nullable', 'string', 'max:40'],
        ];
    }

    protected function fieldAttributes(): array
    {
        return [
            'objet' => 'Objet du rendez-vous',
            'site' => 'Site OIC',
            'date' => 'Date',
            'creneau' => 'Créneau',
            'nom' => 'Nom et prénom',
            'entreprise' => 'Entreprise',
            'email' => 'Adresse e-mail',
            'telephone' => 'Téléphone',
        ];
    }

    /**
     * @return array<string, string|array<string, string>>
     */
    public function messages(): array
    {
        // Messages propres au français ; en anglais, ceux de Laravel et de lang/en/validation.php.
        if (! Localization::isDefault()) {
            return parent::messages();
        }

        return [
            ...parent::messages(),
            'date.date_format' => 'Choisissez l’une des dates proposées.',
            'date.after' => 'Choisissez une date à partir de demain.',
            'date.before_or_equal' => 'Choisissez une date dans le mois qui vient.',
        ];
    }

    /**
     * @return array<int, callable(Validator): void>
     */
    public function after(): array
    {
        return [
            function (Validator $validator): void {
                if ($validator->errors()->hasAny(['date', 'site', 'creneau'])) {
                    return;
                }

                if (Carbon::parse($this->input('date'))->isWeekend()) {
                    $validator->errors()->add('date', __('validation.custom.date.weekday'));

                    return;
                }

                $isTaken = FormSubmission::query()
                    ->where('type', FormType::Appointment)
                    ->where('status', '!=', SubmissionStatus::Closed)
                    ->where('data->site', $this->input('site'))
                    ->where('data->date', $this->input('date'))
                    ->where('data->creneau', $this->input('creneau'))
                    ->exists();

                if ($isTaken) {
                    $validator->errors()->add('creneau', __('validation.custom.creneau.taken'));
                }
            },
        ];
    }
}
