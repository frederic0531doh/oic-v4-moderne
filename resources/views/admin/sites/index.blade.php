@extends('layouts.admin')

@section('title', 'Implantations')
@section('page-title', $type ? $type->filterLabel() : 'Implantations')
@section('breadcrumb')
    <li @class(['breadcrumb-item', 'active' => ! $type])>@if ($type)<a href="{{ route('admin.sites.index') }}">Implantations</a>@else Implantations @endif</li>
    @if ($type)<li class="breadcrumb-item active" aria-current="page">{{ $type->filterLabel() }}</li>@endif
@endsection

@section('actions')
    @if ($type !== \App\Enums\SiteType::Headquarters)
        <a href="{{ route('admin.sites.create', ['type' => $type ?? \App\Enums\SiteType::Antenna]) }}" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>Ajouter {{ $type ? mb_strtolower($type->label()) : 'une implantation' }}</a>
    @endif
@endsection

@section('content')
<p class="text-body-secondary">Les modifications s’affichent aussitôt sur le site : pages Contact et Cartographie, en-tête et pied de page (coordonnées du siège). Seules les implantations publiées apparaissent sur le site ; celles sans latitude ni longitude n’ont pas de marqueur sur la carte.</p>

@foreach ($types as $siteType)
    @continue($type && $type !== $siteType)
    @php($group = $sites->get($siteType->value, collect()))
    <div class="card mb-4">
        <div class="card-header d-flex align-items-center">
            <h2 class="card-title h6 mb-0">{{ $siteType->filterLabel() }} <span class="badge text-bg-secondary ms-1">{{ $group->count() }}</span></h2>
        </div>
        <div class="card-body p-0">
            @if ($group->isEmpty())
                <p class="p-3 mb-0 text-body-secondary">Aucune implantation de ce type.</p>
            @else
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead><tr><th scope="col">Ordre</th><th scope="col">Nom</th><th scope="col">Adresse et contact</th><th scope="col">Carte</th><th scope="col">Statut</th><th scope="col" class="text-end">Actions</th></tr></thead>
                        <tbody>
                            @foreach ($group as $site)
                                <tr>
                                    <td class="text-body-secondary">{{ $site->sort_order }}</td>
                                    <td class="fw-semibold">{{ $site->displayName() }}</td>
                                    <td class="small">
                                        {{ collect([$site->address, $site->postal_box])->filter()->implode(' — ') ?: '—' }}
                                        @if ($site->phone || $site->email)<br><span class="text-body-secondary">{{ collect([$site->phone, $site->email])->filter()->implode(' · ') }}</span>@endif
                                    </td>
                                    <td>@if ($site->position())<i class="bi bi-geo-alt-fill text-success" title="Position : {{ $site->latitude }}, {{ $site->longitude }}"></i><span class="visually-hidden">Positionné sur la carte</span>@else<span class="text-body-secondary small">Sans position</span>@endif</td>
                                    <td>@if ($site->is_published)<span class="badge text-bg-success">Publié</span>@else<span class="badge text-bg-secondary">Masqué</span>@endif</td>
                                    <td class="text-end text-nowrap">
                                        <a href="{{ route('admin.sites.edit', $site) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i><span class="visually-hidden">Modifier {{ $site->displayName() }}</span></a>
                                        @if ($site->type !== \App\Enums\SiteType::Headquarters)
                                            <form method="POST" action="{{ route('admin.sites.destroy', $site) }}" class="d-inline" data-confirm="Supprimer {{ $site->displayName() }} ?">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i><span class="visually-hidden">Supprimer {{ $site->displayName() }}</span></button>
                                            </form>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
@endforeach
@endsection
