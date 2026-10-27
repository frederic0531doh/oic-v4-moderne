<?php

namespace App\Mail;

use App\Models\FormSubmission;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

/**
 * Alerte à l'OIC : une nouvelle demande attend dans l'administration.
 * Aucune donnée personnelle dans l'e-mail (référence, type et lien seulement).
 */
class NewSubmission extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public function __construct(public FormSubmission $submission) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: $this->submission->type->label().' reçu(e) — '.$this->submission->reference,
        );
    }

    public function content(): Content
    {
        return new Content(
            markdown: 'mail.new-submission',
            with: ['url' => route('admin.submissions.show', $this->submission)],
        );
    }
}
