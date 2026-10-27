@extends('layouts.admin')

@section('title', 'Tableau de bord')
@section('page-title', 'Tableau de bord')

@section('content')
<div class="row">
    <div class="col-lg-3 col-6">
        <div class="small-box text-bg-primary">
            <div class="inner"><h3>{{ $pendingTotal }}</h3><p>Demandes à traiter</p></div>
            <i class="small-box-icon bi bi-inbox" aria-hidden="true"></i>
            <a href="{{ route('admin.submissions.index', ['statut' => \App\Enums\SubmissionStatus::Received]) }}" class="small-box-footer link-light link-underline-opacity-0 link-underline-opacity-50-hover">Voir les demandes <i class="bi bi-arrow-right"></i></a>
        </div>
    </div>
    <div class="col-lg-3 col-6">
        <div class="small-box text-bg-warning">
            <div class="inner"><h3>{{ $inProgressTotal }}</h3><p>Demandes en cours</p></div>
            <i class="small-box-icon bi bi-hourglass-split" aria-hidden="true"></i>
            <a href="{{ route('admin.submissions.index', ['statut' => \App\Enums\SubmissionStatus::InProgress]) }}" class="small-box-footer link-dark link-underline-opacity-0 link-underline-opacity-50-hover">Voir les demandes <i class="bi bi-arrow-right"></i></a>
        </div>
    </div>
    <div class="col-lg-3 col-6">
        <div class="small-box text-bg-success">
            <div class="inner"><h3>{{ $articlesCount }}</h3><p>Actualités publiées @if ($draftsCount)· {{ $draftsCount }} brouillon(s)@endif</p></div>
            <i class="small-box-icon bi bi-newspaper" aria-hidden="true"></i>
            <a href="{{ route('admin.articles.index') }}" class="small-box-footer link-light link-underline-opacity-0 link-underline-opacity-50-hover">Gérer les actualités <i class="bi bi-arrow-right"></i></a>
        </div>
    </div>
    <div class="col-lg-3 col-6">
        <div class="small-box text-bg-danger">
            <div class="inner"><h3>{{ $sitesByType->sum() }}</h3><p>Implantations</p></div>
            <i class="small-box-icon bi bi-geo-alt" aria-hidden="true"></i>
            <a href="{{ route('admin.sites.index') }}" class="small-box-footer link-light link-underline-opacity-0 link-underline-opacity-50-hover">Gérer le réseau <i class="bi bi-arrow-right"></i></a>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card mb-4">
            <div class="card-header"><h2 class="card-title h6 mb-0">Dernières demandes reçues</h2></div>
            <div class="card-body p-0">
                @if ($latestSubmissions->isEmpty())
                    <p class="p-3 mb-0 text-body-secondary">Aucune demande pour l’instant.</p>
                @else
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead><tr><th scope="col">Référence</th><th scope="col">Formulaire</th><th scope="col">Demandeur</th><th scope="col">Reçue le</th><th scope="col">État</th></tr></thead>
                            <tbody>
                                @foreach ($latestSubmissions as $submission)
                                    <tr>
                                        <td><a href="{{ route('admin.submissions.show', $submission) }}">{{ $submission->reference }}</a></td>
                                        <td><i class="bi {{ $submission->type->icon() }} me-1" aria-hidden="true"></i>{{ $submission->type->label() }}</td>
                                        <td>{{ $submission->name ?? 'Anonyme' }}</td>
                                        <td>{{ $submission->created_at->format('d/m/Y H:i') }}</td>
                                        <td><span class="badge {{ $submission->status->badge() }}">{{ $submission->status->label() }}</span></td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
            <div class="card-footer text-end"><a href="{{ route('admin.submissions.index') }}">Toutes les demandes</a></div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card mb-4">
            <div class="card-header"><h2 class="card-title h6 mb-0">À traiter, par formulaire</h2></div>
            <ul class="list-group list-group-flush">
                @foreach (\App\Enums\FormType::cases() as $formType)
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <a href="{{ route('admin.submissions.index', ['type' => $formType, 'statut' => \App\Enums\SubmissionStatus::Received]) }}" class="link-body-emphasis link-underline-opacity-0"><i class="bi {{ $formType->icon() }} me-2" aria-hidden="true"></i>{{ $formType->label() }}</a>
                        <span @class(['badge rounded-pill', 'text-bg-warning' => $pendingByType[$formType->value] > 0, 'text-bg-light' => $pendingByType[$formType->value] === 0])>{{ $pendingByType[$formType->value] }}</span>
                    </li>
                @endforeach
            </ul>
        </div>
        <div class="card mb-4">
            <div class="card-header"><h2 class="card-title h6 mb-0">Réseau d’implantations</h2></div>
            <ul class="list-group list-group-flush">
                @foreach ($siteTypes as $siteType)
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <a href="{{ route('admin.sites.index', ['type' => $siteType]) }}" class="link-body-emphasis link-underline-opacity-0">{{ $siteType->filterLabel() }}</a>
                        <span class="badge rounded-pill text-bg-secondary">{{ $sitesByType[$siteType->value] ?? 0 }}</span>
                    </li>
                @endforeach
            </ul>
        </div>
    </div>
</div>
@endsection
