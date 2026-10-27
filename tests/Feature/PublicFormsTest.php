<?php

use App\Enums\FormType;
use App\Enums\SubmissionStatus;
use App\Mail\NewSubmission;
use App\Mail\SubmissionReceived;
use App\Models\FormSubmission;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;

/*
| Formulaires publics de la version moderne, branchés sur la base comme dans la v3 :
| enregistrement (FormSubmission), pièces jointes sur le disque privé, e-mails en file d'attente
| et numéro de référence renvoyé dans la clé de session attendue par chaque vue.
*/

beforeEach(function () {
    Mail::fake();
});

function nextWorkingDay(): string
{
    $date = Carbon::tomorrow();

    while ($date->isWeekend()) {
        $date->addDay();
    }

    return $date->toDateString();
}

it('records a contact message and shows its reference', function () {
    $this->from(route('contact.index'))->post(route('contact.store'), [
        'nom' => 'Awa Koné', 'email' => 'awa@example.ci', 'objet' => 'Partenariat', 'message' => 'Bonjour', 'consentement' => '1',
    ])->assertRedirect(route('contact.index'))->assertSessionHas('contact_sent');

    $submission = FormSubmission::query()->where('type', FormType::Contact)->sole();

    expect($submission->reference)->toStartWith('MSG-')->and($submission->subject)->toBe('Partenariat')
        ->and($submission->data)->not->toHaveKey('site_web');

    Mail::assertQueued(NewSubmission::class);
    Mail::assertQueued(SubmissionReceived::class, fn ($mail) => $mail->hasTo('awa@example.ci'));

    $this->get(route('contact.index'))->assertSee('sous le numéro '.$submission->reference);
});

it('rejects a message from a robot', function () {
    $this->post(route('contact.store'), [
        'nom' => 'Robot', 'email' => 'robot@example.ci', 'message' => 'Spam', 'consentement' => '1', 'site_web' => 'http://spam.example',
    ])->assertSessionHasErrors('site_web');

    expect(FormSubmission::query()->count())->toBe(0);
});

it('creates a ticket that the visitor can then track', function () {
    $this->post(route('tickets.store'), [
        'service' => 'SYSANEV', 'type' => 'Réclamation', 'nom' => 'Awa Koné', 'email' => 'awa@example.ci', 'description' => 'Accès impossible', 'consentement' => '1',
    ])->assertRedirect(route('services.ticketing'))->assertSessionHas('ticket_number');

    $ticket = FormSubmission::query()->where('type', FormType::Ticket)->sole();

    $this->get(route('services.ticketing'))->assertSee('Votre ticket '.$ticket->reference.' a été créé');

    $this->get(route('tickets.track', ['numero' => strtolower($ticket->reference)]))
        ->assertRedirect(route('services.ticketing'))
        ->assertSessionHas('tracked_ticket', fn (array $tracked): bool => $tracked['number'] === $ticket->reference
            && $tracked['status'] === 'Reçu' && $tracked['tone'] === 'attente' && $tracked['step'] === 1);

    $ticket->update(['status' => SubmissionStatus::Resolved]);

    $this->followingRedirects()->get(route('tickets.track', ['numero' => $ticket->reference]))
        ->assertSee($ticket->reference.' · SYSANEV · Réclamation')
        ->assertSee('oic-badge--succes', false)
        ->assertDontSee('awa@example.ci');
});

it('tells the visitor when a ticket does not exist', function () {
    $this->followingRedirects()->get(route('tickets.track', ['numero' => 'TCK-2026-99999']))
        ->assertSee('Ticket introuvable')
        ->assertSee('Aucun ticket ne correspond au numéro TCK-2026-99999.');
});

it('books an appointment and refuses a slot already taken', function () {
    $payload = ['objet' => 'SYSANEV', 'site' => 'Siège — Abidjan', 'date' => nextWorkingDay(), 'creneau' => '09:30', 'nom' => 'Awa Koné', 'email' => 'awa@example.ci'];

    $this->from(route('contact.appointment'))->post(route('appointments.store'), $payload)
        ->assertRedirect(route('contact.appointment'))
        ->assertSessionHas('appointment_confirmed');

    $reference = FormSubmission::query()->where('type', FormType::Appointment)->sole()->reference;
    $this->get(route('contact.appointment'))->assertSee('Numéro de référence : '.$reference);

    $this->post(route('appointments.store'), $payload)->assertSessionHasErrors('creneau');
    $this->post(route('appointments.store'), [...$payload, 'site' => 'Autres antennes…'])->assertSessionHasErrors('site');

    expect(FormSubmission::query()->where('type', FormType::Appointment)->count())->toBe(1);
});

it('offers the published sites for an appointment', function () {
    $this->get(route('contact.appointment'))
        ->assertOk()
        ->assertSeeInOrder(['Siège — Abidjan', 'Délégation régionale — San Pedro', 'Antenne — Abidjan Yopougon'])
        ->assertDontSee('Antenne — [Antenne 22 à préciser]')
        ->assertSee('l’une de nos 23 antennes');
});

it('records a seminar registration under a session of the database', function () {
    $this->post(route('seminars.register'), ['session_id' => 'sysanev', 'nom' => 'Awa Koné', 'entreprise' => 'SARL Koné', 'email' => 'awa@example.ci'])
        ->assertSessionHas('oic_form_sent');

    $this->post(route('seminars.register'), ['session_id' => 'sysanev-abidjan', 'nom' => 'Awa Koné', 'entreprise' => 'SARL Koné', 'email' => 'awa@example.ci'])
        ->assertSessionHasErrors('session_id');

    expect(FormSubmission::query()->where('type', FormType::Seminar)->sole()->subject)->toBe('Anticiper ses coûts d’importation avec SYSANEV');
});

it('records an anonymous ethics report without identity nor acknowledgement', function () {
    Storage::fake('local');

    $this->post(route('ethics.store'), [
        'anonyme' => '1', 'nom' => 'Awa Koné', 'contact' => 'awa@example.ci', 'description' => 'Des faits.',
        'piece_jointe' => UploadedFile::fake()->create('preuve.pdf', 20, 'application/pdf'),
    ])->assertSessionHas('ethics_sent');

    $report = FormSubmission::query()->where('type', FormType::Ethics)->sole();

    expect($report->name)->toBeNull()->and($report->email)->toBeNull()
        ->and($report->data)->not->toHaveKeys(['nom', 'contact'])
        ->and($report->attachments[0]['name'])->toBe('preuve.pdf');
    Storage::disk('local')->assertExists($report->attachments[0]['path']);

    Mail::assertQueued(NewSubmission::class);
    Mail::assertNotQueued(SubmissionReceived::class);
});

it('records a job application with its files on the private disk', function () {
    Storage::fake('local');

    $this->post(route('careers.apply'), [
        'nom' => 'Awa Koné', 'email' => 'awa@example.ci',
        'cv' => UploadedFile::fake()->create('cv.pdf', 50, 'application/pdf'),
    ])->assertSessionHas('career_sent');

    $application = FormSubmission::query()->where('type', FormType::JobApplication)->sole();

    expect($application->attachments)->toHaveCount(1);
    Storage::disk('local')->assertExists($application->attachments[0]['path']);

    $this->get(route('careers'))->assertSee('sous le numéro '.$application->reference);
});
