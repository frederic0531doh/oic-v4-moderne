<?php

namespace App\Mail;

use App\Enums\FormType;
use App\Models\FormSubmission;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

/**
 * Accusé de réception envoyé au demandeur, avec son numéro de référence
 * (et le lien de suivi pour un ticket), dans la langue de la page du formulaire.
 */
class SubmissionReceived extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public function __construct(public FormSubmission $submission) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: __('Office Ivoirien des Chargeurs — demande :reference reçue', ['reference' => $this->submission->reference]),
        );
    }

    public function content(): Content
    {
        return new Content(
            markdown: 'mail.submission-received',
            with: [
                'trackingUrl' => $this->submission->type === FormType::Ticket
                    ? route('tickets.track', ['numero' => $this->submission->reference])
                    : null,
            ],
        );
    }
}
