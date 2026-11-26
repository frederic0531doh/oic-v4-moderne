@extends('layouts.admin')

@section('title', 'Intranet SME — '.$page->label())
@section('page-title', 'Intranet SME')
@section('breadcrumb')<li class="breadcrumb-item active" aria-current="page">Intranet SME</li>@endsection

@section('actions')
    <a href="{{ route('admin.sme.create', ['page' => $page]) }}" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>Ajouter un élément</a>
@endsection

@section('content')
<p class="text-body-secondary">Textes, info-bulles et liens des pages de l’<a href="{{ route('intranet.index') }}" target="_blank" rel="noopener">intranet SME</a>. Lors d’une nouvelle version d’un document, il suffit de remplacer son adresse : les liens de l’intranet ne changent pas. Les éléments sont regroupés par section, dans l’ordre d’affichage.</p>

<ul class="nav nav-pills mb-3">
    @foreach (\App\Enums\SmePage::cases() as $smePage)
        <li class="nav-item">
            <a href="{{ route('admin.sme.index', ['page' => $smePage]) }}" @class(['nav-link', 'active' => $smePage === $page]) @if ($smePage === $page) aria-current="page" @endif><i class="bi {{ $smePage->icon() }} me-1" aria-hidden="true"></i>{{ $smePage->label() }}</a>
        </li>
    @endforeach
</ul>

<div class="card mb-4">
    <div class="card-header d-flex align-items-center">
        <h2 class="card-title h6 mb-0">{{ $page->label() }} <span class="badge text-bg-secondary ms-1">{{ $entries->count() }}</span></h2>
        <a href="{{ route('intranet.show', $page) }}" class="ms-auto small" target="_blank" rel="noopener"><i class="bi bi-box-arrow-up-right me-1"></i>Voir la page</a>
    </div>
    <div class="card-body p-0">
        @if ($entries->isEmpty())
            <p class="p-3 mb-0 text-body-secondary">Aucun élément pour l’instant.</p>
        @else
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead><tr><th scope="col">Ordre</th><th scope="col">Élément</th><th scope="col">Info-bulle</th><th scope="col">Liens</th><th scope="col">Statut</th><th scope="col" class="text-end">Actions</th></tr></thead>
                    <tbody>
                        @foreach ($entries->groupBy('section') as $section => $sectionEntries)
                            <tr class="table-light"><th scope="colgroup" colspan="6">{{ $section }}</th></tr>
                            @foreach ($sectionEntries as $entry)
                                <tr>
                                    <td class="text-body-secondary">{{ $entry->sort_order }}</td>
                                    <td>
                                        <span class="fw-semibold">{{ $entry->label }}</span>
                                        @if ($entry->tags || $entry->source)
                                            <br><span class="small text-body-secondary">{{ collect([$entry->tags, $entry->source?->label()])->filter()->implode(' · ') }}</span>
                                        @endif
                                    </td>
                                    <td class="small">
                                        @if ($entry->tooltip)
                                            {{ \Illuminate\Support\Str::limit($entry->tooltip, 80) }}
                                        @else
                                            <span class="badge text-bg-warning">À compléter</span>
                                        @endif
                                    </td>
                                    <td class="text-nowrap">
                                        @php($linkCount = collect(\App\Models\SmeEntry::LINKS)->filter(fn ($column) => filled($entry->{$column}))->count())
                                        @if ($linkCount)
                                            <span class="badge text-bg-success">{{ $linkCount }} lien{{ $linkCount > 1 ? 's' : '' }}</span>
                                        @else
                                            <span class="badge text-bg-warning">Aucun lien</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if ($entry->is_published)<span class="badge text-bg-success">Publié</span>@else<span class="badge text-bg-secondary">Masqué</span>@endif
                                    </td>
                                    <td class="text-end text-nowrap">
                                        <a href="{{ route('admin.sme.edit', $entry) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i><span class="visually-hidden">Modifier {{ $entry->label }}</span></a>
                                        <form method="POST" action="{{ route('admin.sme.destroy', $entry) }}" class="d-inline" data-confirm="Supprimer l’élément « {{ $entry->label }} » de l’intranet ?">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i><span class="visually-hidden">Supprimer {{ $entry->label }}</span></button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>
@endsection
