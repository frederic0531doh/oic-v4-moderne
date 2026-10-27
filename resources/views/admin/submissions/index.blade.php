@extends('layouts.admin')

@section('title', 'Demandes')
@section('page-title', $type ? 'Demandes — '.$type->label() : 'Demandes reçues')
@section('breadcrumb')<li class="breadcrumb-item active" aria-current="page">Demandes</li>@endsection

@section('content')
<div class="card mb-4">
    <div class="card-header">
        @if ($seminar)
            <div class="alert alert-info d-flex flex-wrap justify-content-between align-items-center gap-2 py-2">
                <span><i class="bi bi-mortarboard me-1" aria-hidden="true"></i>Inscriptions à la session « {{ $seminar->title }} »</span>
                <a href="{{ route('admin.submissions.index', array_filter(['type' => $type, 'statut' => $status, 'q' => $search ?: null])) }}" class="btn btn-sm btn-outline-secondary">Retirer ce filtre</a>
            </div>
        @endif
        <form method="GET" action="{{ route('admin.submissions.index') }}" class="row g-2 align-items-end" role="search">
            @if ($seminar)<input type="hidden" name="session" value="{{ $seminar->slug }}">@endif
            <div class="col-md-3">
                <label for="type" class="form-label small mb-1">Formulaire</label>
                <select id="type" name="type" class="form-select">
                    <option value="">Tous</option>
                    @foreach ($types as $formType)
                        <option value="{{ $formType->value }}" @selected($type === $formType)>{{ $formType->label() }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label for="statut" class="form-label small mb-1">État</label>
                <select id="statut" name="statut" class="form-select">
                    <option value="">Tous</option>
                    @foreach ($statuses as $state)
                        <option value="{{ $state->value }}" @selected($status === $state)>{{ $state->label() }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4">
                <label for="q" class="form-label small mb-1">Recherche</label>
                <input type="search" id="q" name="q" value="{{ $search }}" class="form-control" placeholder="Référence, nom, e-mail, objet">
            </div>
            <div class="col-md-2 d-grid">
                <button type="submit" class="btn btn-outline-primary"><i class="bi bi-funnel me-1"></i>Filtrer</button>
            </div>
        </form>
    </div>
    <div class="card-body p-0">
        @if ($submissions->isEmpty())
            <p class="p-3 mb-0 text-body-secondary">Aucune demande ne correspond.</p>
        @else
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead><tr><th scope="col">Référence</th><th scope="col">Formulaire</th><th scope="col">Demandeur</th><th scope="col">Objet</th><th scope="col">Reçue le</th><th scope="col">État</th></tr></thead>
                    <tbody>
                        @foreach ($submissions as $submission)
                            <tr>
                                <td class="text-nowrap"><a href="{{ route('admin.submissions.show', $submission) }}" class="fw-semibold">{{ $submission->reference }}</a>@if ($submission->attachments)<i class="bi bi-paperclip ms-1" title="Pièce(s) jointe(s)"></i>@endif</td>
                                <td class="text-nowrap"><i class="bi {{ $submission->type->icon() }} me-1" aria-hidden="true"></i>{{ $submission->type->label() }}</td>
                                <td>{{ $submission->name ?? 'Anonyme' }}@if ($submission->email)<div class="small text-body-secondary">{{ $submission->email }}</div>@endif</td>
                                <td class="small">{{ \Illuminate\Support\Str::limit($submission->subject ?? '—', 60) }}</td>
                                <td class="text-nowrap">{{ $submission->created_at->format('d/m/Y H:i') }}</td>
                                <td><span class="badge {{ $submission->status->badge() }}">{{ $submission->status->label() }}</span></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
    @if ($submissions->hasPages())
        <div class="card-footer">{{ $submissions->links('pagination::bootstrap-5') }}</div>
    @endif
</div>
@endsection
