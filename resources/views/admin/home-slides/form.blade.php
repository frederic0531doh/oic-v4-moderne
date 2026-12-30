@extends('layouts.admin')

@php($isNew = ! $slide->exists)
@php($title = $isNew ? 'Nouvelle diapositive' : 'Modifier la diapositive')
@php($en = $slide->translations['en'] ?? [])

@section('title', $title)
@section('page-title', $title)
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.home-slides.index') }}">Slide de l’accueil</a></li>
    <li class="breadcrumb-item active" aria-current="page">{{ $isNew ? 'Nouvelle' : 'Modifier' }}</li>
@endsection

@section('actions')
    @if (! $isNew && $slide->is_published)
        <a href="{{ route('home') }}" class="btn btn-outline-secondary" target="_blank" rel="noopener"><i class="bi bi-eye me-1"></i>Voir l’accueil</a>
    @endif
@endsection

@section('content')
<form method="POST" action="{{ $isNew ? route('admin.home-slides.store') : route('admin.home-slides.update', $slide) }}" enctype="multipart/form-data">
    @csrf
    @unless ($isNew) @method('PUT') @endunless
    <div class="row">
        <div class="col-lg-8">
            <div class="card card-primary card-outline mb-4">
                <div class="card-header"><h2 class="card-title h6 mb-0">Textes</h2></div>
                <div class="card-body">
                    <x-admin.field label="Étiquette" name="eyebrow" :value="$slide->eyebrow" :required="true" maxlength="80" help="Petit texte au-dessus du titre, ex. : Avis aux chargeurs." />
                    <x-admin.field label="Titre" name="title" :value="$slide->title" :required="true" maxlength="160" help="Court de préférence : il s’affiche en très grand." />
                    <x-admin.field label="Texte" name="subtitle" as="textarea" :rows="3" :value="$slide->subtitle" :required="true" maxlength="400" />
                    <div class="row">
                        <x-admin.field class="col-md-5" label="Texte du bouton" name="cta" :value="$slide->cta" :required="true" maxlength="60" />
                        <x-admin.field class="col-md-7" label="Lien du bouton" name="url" :value="$slide->url" help="Page du site (ex. : /services/sysanev, ouverte aussi en anglais) ou URL https://. Inutile si un PDF est joint : le bouton ouvre alors le PDF." />
                    </div>
                </div>
            </div>

            <div class="card mb-4">
                <div class="card-header"><h2 class="card-title h6 mb-0"><i class="bi bi-translate me-1" aria-hidden="true"></i>Version anglaise (site /en)</h2></div>
                <div class="card-body">
                    <p class="small text-body-secondary">Facultatif : un champ laissé vide affiche le texte français sur la version anglaise du site.</p>
                    <x-admin.field label="Étiquette en anglais" name="translations[en][eyebrow]" :value="$en['eyebrow'] ?? null" maxlength="80" />
                    <x-admin.field label="Titre en anglais" name="translations[en][title]" :value="$en['title'] ?? null" maxlength="160" />
                    <x-admin.field label="Texte en anglais" name="translations[en][subtitle]" as="textarea" :rows="3" :value="$en['subtitle'] ?? null" maxlength="400" />
                    <x-admin.field label="Texte du bouton en anglais" name="translations[en][cta]" :value="$en['cta'] ?? null" maxlength="60" />
                </div>
            </div>

            <div class="card mb-4">
                <div class="card-header"><h2 class="card-title h6 mb-0">Avis ou document à afficher (facultatif)</h2></div>
                <div class="card-body">
                    <p class="small text-body-secondary">Le bouton ouvre le PDF. L’affiche (image de l’avis) apparaît à droite du texte sur grand écran. Sans fichier anglais, le site anglais utilise le fichier français.</p>
                    <div class="row">
                        @foreach (['fr' => 'français', 'en' => 'anglais'] as $locale => $language)
                            <div class="col-md-6">
                                @if ($file = $slide->notice[$locale]['file'] ?? null)
                                    <p class="mb-1"><a href="{{ asset($file) }}" target="_blank" rel="noopener"><i class="bi bi-file-earmark-pdf me-1"></i>PDF actuel en {{ $language }}</a></p>
                                    <div class="form-check mb-2">
                                        <input class="form-check-input" type="checkbox" name="remove_pdf_{{ $locale }}" value="1" id="remove_pdf_{{ $locale }}">
                                        <label class="form-check-label" for="remove_pdf_{{ $locale }}">Retirer ce PDF</label>
                                    </div>
                                @endif
                                <x-admin.field :label="($file ? 'Remplacer le PDF en ' : 'PDF en ').$language" :name="'pdf_'.$locale" type="file" accept="application/pdf" help="2 Mo maximum." />
                                @if ($poster = $slide->notice[$locale]['image'] ?? null)
                                    <img src="{{ asset($poster) }}" alt="Affiche actuelle en {{ $language }}" class="img-fluid rounded border mb-2" style="max-height: 220px">
                                    <div class="form-check mb-2">
                                        <input class="form-check-input" type="checkbox" name="remove_poster_{{ $locale }}" value="1" id="remove_poster_{{ $locale }}">
                                        <label class="form-check-label" for="remove_poster_{{ $locale }}">Retirer cette affiche</label>
                                    </div>
                                @endif
                                <x-admin.field :label="($poster ? 'Remplacer l’affiche en ' : 'Affiche en ').$language" :name="'poster_'.$locale" type="file" accept="image/jpeg,image/png,image/webp" help="JPG, PNG ou WebP, 1 Mo maximum, format portrait." />
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card mb-4">
                <div class="card-header"><h2 class="card-title h6 mb-0">Photo de fond</h2></div>
                <div class="card-body">
                    @if ($slide->image)
                        <img src="{{ asset($slide->image) }}" alt="" class="img-fluid rounded mb-2">
                    @endif
                    <x-admin.field :label="$slide->image ? 'Remplacer la photo' : 'Photo'" name="image" type="file" accept="image/jpeg,image/png,image/webp" :required="$isNew" help="JPG, PNG ou WebP, 2 Mo maximum. Format paysage, 1600 px de large ou plus." />
                </div>
            </div>

            <div class="card mb-4">
                <div class="card-header"><h2 class="card-title h6 mb-0">Affichage</h2></div>
                <div class="card-body">
                    <div class="form-check form-switch mb-3">
                        <input type="hidden" name="is_published" value="0">
                        <input @class(['form-check-input', 'is-invalid' => $errors->has('is_published')]) type="checkbox" role="switch" id="is_published" name="is_published" value="1" @checked(old('is_published', $slide->is_published))>
                        <label class="form-check-label" for="is_published">Affichée sur l’accueil</label>
                        @error('is_published')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <x-admin.field label="Ordre" name="sort_order" type="number" min="0" max="9999" :value="$slide->sort_order" help="Les plus petits nombres apparaissent en premier." />
                </div>
                <div class="card-footer d-flex justify-content-between">
                    <a href="{{ route('admin.home-slides.index') }}" class="btn btn-outline-secondary">Annuler</a>
                    <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg me-1"></i>Enregistrer</button>
                </div>
            </div>
        </div>
    </div>
</form>
@endsection
