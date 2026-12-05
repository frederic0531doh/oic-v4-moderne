@extends('layouts.admin')

@section('title', 'Séminaires & formations')
@section('page-title', 'Séminaires & formations')
@section('breadcrumb')<li class="breadcrumb-item active" aria-current="page">Séminaires</li>@endsection

@section('actions')
    <a href="{{ route('admin.seminars.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>Ajouter une session</a>
@endsection

@section('content')
<p class="text-body-secondary">Les sessions publiées et à venir s’affichent sur la page <a href="{{ route('services.seminars') }}" target="_blank" rel="noopener">Séminaires &amp; formations</a> et dans son formulaire d’inscription. Une session dont la date est passée n’y est plus proposée ; sans date, la page affiche « [Mois] [JJ] ».</p>

<div class="card mb-4">
    <div class="card-header d-flex align-items-center">
        <h2 class="card-title h6 mb-0">Sessions <span class="badge text-bg-secondary ms-1">{{ $seminars->count() }}</span></h2>
    </div>
    <div class="card-body p-0">
        @if ($seminars->isEmpty())
            <p class="p-3 mb-0 text-body-secondary">Aucune session pour l’instant.</p>
        @else
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead><tr><th scope="col">Ordre</th><th scope="col">Date</th><th scope="col">Session</th><th scope="col">Public</th><th scope="col">Inscriptions</th><th scope="col">Statut</th><th scope="col" class="text-end">Actions</th></tr></thead>
                    <tbody>
                        @foreach ($seminars as $seminar)
                            @php($count = $registrations->get($seminar->slug, 0))
                            <tr>
                                <td class="text-body-secondary">{{ $seminar->sort_order }}</td>
                                <td class="text-nowrap">{{ $seminar->starts_on?->translatedFormat('j M Y') ?? '—' }}</td>
                                <td>
                                    <span class="fw-semibold">{{ $seminar->title }}</span><br>
                                    <span class="small text-body-secondary">{{ $seminar->kind }} · {{ $seminar->place }}</span>
                                </td>
                                <td class="small">{{ $seminar->audience ?: '—' }}</td>
                                <td>
                                    @if ($count)
                                        <a href="{{ route('admin.submissions.index', ['type' => \App\Enums\FormType::Seminar, 'session' => $seminar->slug]) }}">{{ $count }} inscription{{ $count > 1 ? 's' : '' }}</a>
                                    @else
                                        <span class="text-body-secondary small">Aucune</span>
                                    @endif
                                </td>
                                <td>
                                    @if (! $seminar->is_published)<span class="badge text-bg-secondary">Masquée</span>
                                    @elseif ($seminar->isPast())<span class="badge text-bg-light border">Passée</span>
                                    @else<span class="badge text-bg-success">Publiée</span>@endif
                                </td>
                                <td class="text-end text-nowrap">
                                    @if ($seminar->is_published)
                                        <a href="{{ route('seminars.show', ['slug' => $seminar->slug]) }}" class="btn btn-sm btn-outline-secondary" target="_blank" rel="noopener"><i class="bi bi-box-arrow-up-right"></i><span class="visually-hidden">Voir la fiche de {{ $seminar->title }} sur le site</span></a>
                                    @endif
                                    <a href="{{ route('admin.seminars.edit', $seminar) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i><span class="visually-hidden">Modifier {{ $seminar->title }}</span></a>
                                    <form method="POST" action="{{ route('admin.seminars.destroy', $seminar) }}" class="d-inline" data-confirm="Supprimer la session « {{ $seminar->title }} » ? Les inscriptions déjà reçues restent dans les demandes.">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i><span class="visually-hidden">Supprimer {{ $seminar->title }}</span></button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>
@endsection
