@extends('layouts.admin')

@section('title', $submission->reference)
@section('page-title', $submission->type->label().' '.$submission->reference)
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.submissions.index') }}">Demandes</a></li>
    <li class="breadcrumb-item active" aria-current="page">{{ $submission->reference }}</li>
@endsection

@section('content')
<div class="row">
    <div class="col-lg-8">
        <div class="card mb-4">
            <div class="card-header d-flex align-items-center gap-2">
                <h2 class="card-title h6 mb-0">Contenu de la demande</h2>
                <span class="badge {{ $submission->status->badge() }} ms-auto">{{ $submission->status->label() }}</span>
            </div>
            <div class="card-body">
                <dl class="row mb-0">
                    <dt class="col-sm-4">Reçue le</dt>
                    <dd class="col-sm-8">{{ $submission->created_at->format('d/m/Y à H:i') }}</dd>
                    @foreach ($submission->data as $field => $value)
                        <dt class="col-sm-4">{{ \Illuminate\Support\Str::ucfirst($labels[$field] ?? str_replace('_', ' ', $field)) }}</dt>
                        <dd class="col-sm-8">
                            @if (is_bool($value) || in_array($field, ['consentement', 'anonyme'], true))
                                {{ $value ? 'Oui' : 'Non' }}
                            @elseif ($field === 'email' && $value)
                                <a href="mailto:{{ $value }}">{{ $value }}</a>
                            @else
                                <pre class="oic-admin-pre">{{ filled($value) ? $value : '—' }}</pre>
                            @endif
                        </dd>
                    @endforeach
                    @if ($submission->type === \App\Enums\FormType::Ethics && ! $submission->name && ! $submission->email && ! $submission->phone)
                        <dt class="col-sm-4">Identité</dt>
                        <dd class="col-sm-8"><span class="badge text-bg-secondary">Signalement anonyme</span></dd>
                    @endif
                </dl>
            </div>
        </div>

        @if ($submission->attachments)
            <div class="card mb-4">
                <div class="card-header"><h2 class="card-title h6 mb-0">Pièces jointes</h2></div>
                <ul class="list-group list-group-flush">
                    @foreach ($submission->attachments as $index => $attachment)
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <span><i class="bi bi-file-earmark me-2" aria-hidden="true"></i>{{ \Illuminate\Support\Str::ucfirst($labels[$attachment['field']] ?? $attachment['field']) }} : {{ $attachment['name'] }} <span class="text-body-secondary small">({{ \Illuminate\Support\Number::fileSize($attachment['size'] ?? 0) }})</span></span>
                            <a href="{{ route('admin.submissions.attachment', [$submission, $index]) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-download me-1"></i>Télécharger</a>
                        </li>
                    @endforeach
                </ul>
            </div>
        @endif
    </div>

    <div class="col-lg-4">
        <div class="card card-primary card-outline mb-4">
            <div class="card-header"><h2 class="card-title h6 mb-0">Traitement</h2></div>
            <form method="POST" action="{{ route('admin.submissions.update', $submission) }}">
                @csrf
                @method('PUT')
                <div class="card-body">
                    <x-admin.field label="État" name="status" as="select" :options="collect($statuses)->mapWithKeys(fn ($state) => [$state->value => $state->label()])->all()" :value="$submission->status->value" :required="true" :help="$submission->type === \App\Enums\FormType::Ticket ? 'Le demandeur voit cet état dans le suivi de son ticket.' : null" />
                    <x-admin.field label="Note interne" name="admin_note" as="textarea" :rows="5" :value="$submission->admin_note" help="Jamais visible du demandeur." />
                    @if ($submission->handled_at)
                        <p class="small text-body-secondary mb-0">Dernière mise à jour le {{ $submission->handled_at->format('d/m/Y à H:i') }}@if ($submission->handler) par {{ $submission->handler->name }}@endif.</p>
                    @endif
                </div>
                <div class="card-footer d-flex justify-content-end">
                    <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg me-1"></i>Enregistrer</button>
                </div>
            </form>
        </div>

        @if ($submission->email && $submission->type !== \App\Enums\FormType::Ethics)
            <a href="mailto:{{ $submission->email }}?subject={{ rawurlencode('Votre demande '.$submission->reference.' — Office Ivoirien des Chargeurs') }}" class="btn btn-outline-primary w-100 mb-3"><i class="bi bi-reply me-1"></i>Répondre par e-mail</a>
        @endif

        <form method="POST" action="{{ route('admin.submissions.destroy', $submission) }}" data-confirm="Supprimer définitivement la demande {{ $submission->reference }} et ses pièces jointes ?">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-outline-danger w-100"><i class="bi bi-trash me-1"></i>Supprimer la demande</button>
        </form>
    </div>
</div>
@endsection
