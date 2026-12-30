@extends('layouts.admin')

@section('title', 'Slide de l’accueil')
@section('page-title', 'Slide de l’accueil')
@section('breadcrumb')<li class="breadcrumb-item active" aria-current="page">Slide de l’accueil</li>@endsection

@section('actions')
    <a href="{{ route('home') }}" class="btn btn-outline-secondary" target="_blank" rel="noopener"><i class="bi bi-eye me-1"></i>Voir l’accueil</a>
    <a href="{{ route('admin.home-slides.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>Nouvelle diapositive</a>
@endsection

@section('content')
@error('is_published')
    <div class="alert alert-danger" role="alert">{{ $message }}</div>
@enderror
<p class="text-body-secondary">Les diapositives défilent dans l’ordre de cette liste. Pour en déplacer une, modifiez son ordre : les plus petits nombres passent en premier.</p>
<div class="card mb-4">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead><tr><th scope="col">Ordre</th><th scope="col">Photo</th><th scope="col">Titre</th><th scope="col">Bouton</th><th scope="col">Anglais</th><th scope="col">Statut</th><th scope="col" class="text-end">Actions</th></tr></thead>
                <tbody>
                    @foreach ($slides as $slide)
                        <tr>
                            <td>{{ $slide->sort_order }}</td>
                            <td><img src="{{ asset($slide->image) }}" alt="" class="oic-admin-thumb"></td>
                            <td>
                                <a href="{{ route('admin.home-slides.edit', $slide) }}" class="fw-semibold">{{ $slide->title }}</a>
                                <div class="small text-body-secondary">{{ $slide->eyebrow }}</div>
                            </td>
                            <td>
                                {{ $slide->cta }}
                                @if ($slide->noticePath('file'))<span class="badge text-bg-info">PDF</span>@endif
                            </td>
                            <td>@if (isset($slide->translations['en']['title']))<span class="badge text-bg-success">Traduite</span>@else<span class="badge text-bg-warning">À traduire</span>@endif</td>
                            <td>@if ($slide->is_published)<span class="badge text-bg-success">Affichée</span>@else<span class="badge text-bg-secondary">Masquée</span>@endif</td>
                            <td class="text-end text-nowrap">
                                <a href="{{ route('admin.home-slides.edit', $slide) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i><span class="visually-hidden">Modifier</span></a>
                                <form method="POST" action="{{ route('admin.home-slides.destroy', $slide) }}" class="d-inline" data-confirm="Supprimer la diapositive « {{ $slide->title }} » ?">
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
    </div>
</div>
@endsection
