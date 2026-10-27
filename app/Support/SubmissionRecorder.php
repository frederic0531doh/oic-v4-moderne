<?php

namespace App\Support;

use App\Enums\FormType;
use App\Mail\NewSubmission;
use App\Mail\SubmissionReceived;
use App\Models\FormSubmission;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Mail;

/**
 * Enregistre une demande reçue par un formulaire public : champs validés, pièces jointes
 * sur le disque privé, puis e-mails (alerte à l'OIC, accusé de réception au demandeur).
 *
 * Les signalements éthiques ne reçoivent pas d'accusé de réception et l'alerte ne contient
 * aucune donnée personnelle : seul le numéro de référence et le lien vers l'administration.
 * L'alerte est toujours en français ; l'accusé de réception suit la langue de la page.
 *
 * Portage de la v3 (oic-v3/app/Support/SubmissionRecorder.php). Destinataire de l'alerte :
 * config('oic.forms_recipient') (OIC_FORMS_RECIPIENT), à défaut config('oic.contact.email').
 */
class SubmissionRecorder
{
    /**
     * Champs jamais conservés dans « data » (champ piège, fichiers).
     *
     * @var list<string>
     */
    private const EXCLUDED_FIELDS = ['site_web'];

    /**
     * @param  array<string, mixed>  $validated
     * @param  list<string>  $fileFields
     */
    public function record(FormType $type, array $validated, array $fileFields = [], ?string $subject = null): FormSubmission
    {
        $attachments = [];

        foreach ($fileFields as $field) {
            $file = $validated[$field] ?? null;

            if ($file instanceof UploadedFile) {
                $attachments[] = [
                    'field' => $field,
                    'path' => $file->store('submissions/'.$type->value, 'local'),
                    'name' => $file->getClientOriginalName(),
                    'size' => $file->getSize(),
                ];
            }
        }

        $data = Arr::except($validated, [...self::EXCLUDED_FIELDS, ...$fileFields]);
        [$email, $phone] = $this->contactDetails($data);

        $submission = FormSubmission::record($type, [
            'name' => $data['nom'] ?? null,
            'email' => $email,
            'phone' => $phone,
            'subject' => $subject,
            'data' => $data,
            'attachments' => $attachments ?: null,
        ]);

        Mail::to(config('oic.forms_recipient') ?: config('oic.contact.email'))->locale(Localization::DEFAULT)->queue(new NewSubmission($submission));

        if ($submission->email && $type !== FormType::Ethics) {
            Mail::to($submission->email)->locale(app()->getLocale())->queue(new SubmissionReceived($submission));
        }

        return $submission;
    }

    /**
     * E-mail et téléphone du demandeur. Le signalement n'a qu'un champ « contact » libre.
     *
     * @param  array<string, mixed>  $data
     * @return array{0: string|null, 1: string|null}
     */
    private function contactDetails(array $data): array
    {
        if (isset($data['contact'])) {
            $isEmail = filter_var($data['contact'], FILTER_VALIDATE_EMAIL) !== false;

            return [$isEmail ? $data['contact'] : null, $isEmail ? null : $data['contact']];
        }

        return [$data['email'] ?? null, $data['telephone'] ?? null];
    }
}
