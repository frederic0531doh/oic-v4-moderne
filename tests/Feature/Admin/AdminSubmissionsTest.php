<?php

use App\Enums\FormType;
use App\Enums\SubmissionStatus;
use App\Models\FormSubmission;
use App\Models\User;
use Illuminate\Support\Facades\Storage;

beforeEach(function () {
    $this->admin = User::factory()->create(['name' => 'Agent OIC']);
    $this->actingAs($this->admin);
});

it('counts the pending requests on the dashboard', function () {
    FormSubmission::factory()->count(2)->create();
    FormSubmission::factory()->ofType(FormType::Ticket)->create();
    FormSubmission::factory()->withStatus(SubmissionStatus::Closed)->create();

    $this->get(route('admin.dashboard'))
        ->assertOk()
        ->assertViewHas('pendingTotal', 3)
        ->assertViewHas('pendingByType', fn ($counts): bool => $counts['contact'] === 2 && $counts['ticket'] === 1);
});

it('filters the requests by form and status', function () {
    $ticket = FormSubmission::factory()->ofType(FormType::Ticket)->create();
    $message = FormSubmission::factory()->create();

    $this->get(route('admin.submissions.index', ['type' => 'ticket']))
        ->assertOk()
        ->assertSee($ticket->reference)
        ->assertDontSee($message->reference);
});

it('shows the details of a request', function () {
    $message = FormSubmission::factory()->create(['data' => ['nom' => 'Awa Koné', 'email' => 'awa@entreprise.ci', 'message' => 'Bonjour l’OIC']]);

    $this->get(route('admin.submissions.show', $message))
        ->assertOk()
        ->assertSee('Bonjour l’OIC')
        ->assertSee('Nom et prénom')
        ->assertSee('mailto:awa@entreprise.ci', false);
});

it('updates the status of a ticket, which the visitor then sees', function () {
    $ticket = FormSubmission::factory()->ofType(FormType::Ticket)->create(['data' => ['service' => 'SYSANEV', 'type' => 'Réclamation']]);

    $this->put(route('admin.submissions.update', $ticket), ['status' => 'resolu', 'admin_note' => 'Accès rétabli.'])
        ->assertRedirect(route('admin.submissions.show', $ticket));

    $ticket->refresh();

    expect($ticket->status)->toBe(SubmissionStatus::Resolved)
        ->and($ticket->admin_note)->toBe('Accès rétabli.')
        ->and($ticket->handled_by)->toBe($this->admin->id);

    // Version moderne : le suivi renvoie sur la page Ticketing avec session('tracked_ticket') (redirection à suivre).
    $this->followingRedirects()->get(route('tickets.track', ['numero' => $ticket->reference]))
        ->assertSee('Résolu')
        ->assertDontSee('Accès rétabli.');
});

it('downloads an attachment from the private disk', function () {
    Storage::fake('local');
    Storage::disk('local')->put('submissions/candidature/cv.pdf', '%PDF-1.4');
    $application = FormSubmission::factory()->ofType(FormType::JobApplication)->create([
        'attachments' => [['field' => 'cv', 'path' => 'submissions/candidature/cv.pdf', 'name' => 'cv-awa.pdf', 'size' => 8]],
    ]);

    $this->get(route('admin.submissions.attachment', [$application, 0]))
        ->assertOk()
        ->assertDownload('cv-awa.pdf');

    $this->get(route('admin.submissions.attachment', [$application, 1]))->assertNotFound();
});

it('deletes a request with its attachments', function () {
    Storage::fake('local');
    Storage::disk('local')->put('submissions/signalement/piece.pdf', '%PDF-1.4');
    $report = FormSubmission::factory()->ofType(FormType::Ethics)->create([
        'attachments' => [['field' => 'piece_jointe', 'path' => 'submissions/signalement/piece.pdf', 'name' => 'piece.pdf', 'size' => 8]],
    ]);

    $this->delete(route('admin.submissions.destroy', $report))->assertRedirect(route('admin.submissions.index'));

    expect(FormSubmission::query()->count())->toBe(0);
    Storage::disk('local')->assertMissing('submissions/signalement/piece.pdf');
});

it('keeps the attachments out of reach of visitors', function () {
    auth()->logout();
    $application = FormSubmission::factory()->ofType(FormType::JobApplication)->create([
        'attachments' => [['field' => 'cv', 'path' => 'submissions/candidature/cv.pdf', 'name' => 'cv.pdf', 'size' => 8]],
    ]);

    $this->get(route('admin.submissions.attachment', [$application, 0]))->assertRedirect(route('admin.login'));
});

it('numbers the requests per form and per year', function () {
    $first = FormSubmission::record(FormType::Ticket, ['data' => []]);
    $second = FormSubmission::record(FormType::Ticket, ['data' => []]);
    $message = FormSubmission::record(FormType::Contact, ['data' => []]);

    expect($first->reference)->toBe('TCK-'.now()->year.'-00001')
        ->and($second->reference)->toBe('TCK-'.now()->year.'-00002')
        ->and($message->reference)->toBe('MSG-'.now()->year.'-00001');
});

/*
| Variante limitée à l'administration du test qui vérifie aussi le suivi public du ticket
| (pas encore branché sur la base dans la version moderne).
*/

it('updates the status of a ticket (admin)', function () {
    $ticket = FormSubmission::factory()->ofType(FormType::Ticket)->create(['data' => ['service' => 'SYSANEV', 'type' => 'Réclamation']]);

    $this->put(route('admin.submissions.update', $ticket), ['status' => 'resolu', 'admin_note' => 'Accès rétabli.'])
        ->assertRedirect(route('admin.submissions.show', $ticket));

    $ticket->refresh();

    expect($ticket->status)->toBe(SubmissionStatus::Resolved)
        ->and($ticket->admin_note)->toBe('Accès rétabli.')
        ->and($ticket->handled_by)->toBe($this->admin->id);
});
