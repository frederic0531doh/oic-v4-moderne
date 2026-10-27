@extends('layouts.admin')

@section('title', 'Actualités')
@section('page-title', 'Actualités')
@section('breadcrumb')<li class="breadcrumb-item active" aria-current="page">Actualités</li>@endsection

@section('actions')
    <a href="{{ route('admin.articles.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>Nouvelle actualité</a>
@endsection

@section('content')
<div class="card mb-4">
    <div class="card-header">
        <form method="GET" action="{{ route('admin.articles.index') }}" class="d-flex gap-2" role="search">
            <label for="q" class="visually-hidden">Rechercher une actualité</label>
            <input type="search" id="q" name="q" value="{{ $search }}" class="form-control" placeholder="Rechercher par titre ou résumé">
            <button type="submit" class="btn btn-outline-secondary"><i class="bi bi-search"></i><span class="visually-hidden">Rechercher</span></button>
        </form>
    </div>
    <div class="card-body p-0">
        @if ($articles->isEmpty())
            <p class="p-3 mb-0 text-body-secondary">Aucune actualité.</p>
        @else
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead><tr><th scope="col">Image</th><th scope="col">Titre</th><th scope="col">Catégorie</th><th scope="col">Date</th><th scope="col">Mise en avant</th><th scope="col">Statut</th><th scope="col" class="text-end">Actions</th></tr></thead>
                    <tbody>
                        @foreach ($articles as $article)
                            <tr>
                                <td>@if ($article->image)<img src="{{ asset($article->image) }}" alt="" class="oic-admin-thumb">@else<span class="oic-admin-thumb d-inline-block"></span>@endif</td>
                                <td>
                                    <a href="{{ route('admin.articles.edit', $article) }}" class="fw-semibold">{{ $article->title }}</a>
                                    <div class="small text-body-secondary">/actualites/{{ $article->slug }}</div>
                                </td>
                                <td>{{ $article->category }}</td>
                                <td class="text-nowrap">{{ $article->date_label }}</td>
                                <td>
                                    @if ($article->is_featured)<span class="badge text-bg-warning">À la une</span>@endif
                                    @if ($article->home_position)<span class="badge text-bg-info">Accueil n° {{ $article->home_position }}</span>@endif
                                </td>
                                <td>@if ($article->is_published)<span class="badge text-bg-success">Publiée</span>@else<span class="badge text-bg-secondary">Brouillon</span>@endif</td>
                                <td class="text-end text-nowrap">
                                    @if ($article->is_published)
                                        <a href="{{ route('news.show', $article->slug) }}" class="btn btn-sm btn-outline-secondary" target="_blank" rel="noopener"><i class="bi bi-eye"></i><span class="visually-hidden">Voir sur le site (nouvel onglet)</span></a>
                                    @endif
                                    <a href="{{ route('admin.articles.edit', $article) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i><span class="visually-hidden">Modifier</span></a>
                                    <form method="POST" action="{{ route('admin.articles.destroy', $article) }}" class="d-inline" data-confirm="Supprimer l’actualité « {{ $article->title }} » ?">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i><span class="visually-hidden">Supprimer</span></button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
    @if ($articles->hasPages())
        <div class="card-footer">{{ $articles->links('pagination::bootstrap-5') }}</div>
    @endif
</div>
@endsection
