@extends('layouts.admin')

@php($isNew = ! $article->exists)
@php($title = $isNew ? 'Nouvelle actualité' : 'Modifier l’actualité')

@section('title', $title)
@section('page-title', $title)
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.articles.index') }}">Actualités</a></li>
    <li class="breadcrumb-item active" aria-current="page">{{ $isNew ? 'Nouvelle' : 'Modifier' }}</li>
@endsection

@section('actions')
    @if (! $isNew && $article->is_published)
        <a href="{{ route('news.show', $article->slug) }}" class="btn btn-outline-secondary" target="_blank" rel="noopener"><i class="bi bi-eye me-1"></i>Voir sur le site</a>
    @endif
@endsection

@section('content')
<form method="POST" action="{{ $isNew ? route('admin.articles.store') : route('admin.articles.update', $article) }}" enctype="multipart/form-data">
    @csrf
    @unless ($isNew) @method('PUT') @endunless
    <div class="row">
        <div class="col-lg-8">
            <div class="card card-primary card-outline mb-4">
                <div class="card-header"><h2 class="card-title h6 mb-0">Carte de l’actualité</h2></div>
                <div class="card-body">
                    <x-admin.field label="Titre" name="title" :value="$article->title" :required="true" help="Affiché sur les cartes (accueil, liste) et dans le fil d’Ariane." />
                    <div class="row">
                        <x-admin.field class="col-md-4" label="Catégorie" name="category" as="select" :options="array_combine(\App\Models\Article::CATEGORIES, \App\Models\Article::CATEGORIES)" :value="$article->category" :required="true" />
                        <x-admin.field class="col-md-4" label="Date affichée" name="date_label" :value="$article->date_label" :required="true" help="Texte libre : « 20 mai 2026 », « Octobre 2024 »…" />
                        <x-admin.field class="col-md-4" label="Adresse (slug)" name="slug" :value="$article->slug" help="Laisser vide pour la générer à partir du titre." pattern="[a-z0-9]+(-[a-z0-9]+)*" />
                    </div>
                    <x-admin.field label="Résumé" name="excerpt" as="textarea" :rows="2" :value="$article->excerpt" :required="true" maxlength="500" />
                    <x-admin.field label="Résumé sur l’accueil" name="home_excerpt" as="textarea" :rows="2" :value="$article->home_excerpt" maxlength="500" help="Facultatif : remplace le résumé dans le bloc Actualités de l’accueil." />
                </div>
            </div>

            <div class="card mb-4">
                <div class="card-header"><h2 class="card-title h6 mb-0">Page article</h2></div>
                <div class="card-body">
                    <x-admin.field label="Titre de la page article" name="headline" :value="$article->headline" help="Facultatif : par défaut, le titre de la carte." />
                    <div class="row">
                        <x-admin.field class="col-md-8" label="Fil d’Ariane" name="crumb" :value="$article->crumb" help="Facultatif : titre court (ex. : Lancement de SYSANEV)." />
                        <x-admin.field class="col-md-4" label="Temps de lecture" name="reading_time" :value="$article->reading_time" help="Ex. : Lecture 3 min" />
                    </div>
                    <x-admin.field label="Chapeau" name="lead" as="textarea" :rows="3" :value="$article->lead" help="Facultatif : par défaut, le résumé." />
                    <x-admin.field label="Contenu" name="body" as="textarea" :rows="14" :value="$article->body" help="Séparez les paragraphes par une ligne vide. Commencez un bloc par « ## » pour un intertitre et par « > » pour une citation. Aucun HTML n’est interprété." />
                    <x-admin.field label="Articles « À lire aussi »" name="related[]" as="select" :options="$otherArticles->all()" :value="$article->related ?? []" multiple size="6" help="3 au maximum (Ctrl + clic pour en choisir plusieurs). Sans choix, les 3 premiers autres articles sont proposés." />
                    @error('related.*')<div class="text-danger small mb-3">{{ $message }}</div>@enderror
                    @if ($article->cta)
                        <p class="small text-body-secondary mb-0"><i class="bi bi-info-circle me-1"></i>Encadré d’appel à l’action conservé : « {{ $article->cta['text'] }} » → {{ $article->cta['label'] }}.</p>
                    @endif
                </div>
            </div>

            @php($en = $article->translations['en'] ?? [])
            <div class="card mb-4">
                <div class="card-header"><h2 class="card-title h6 mb-0"><i class="bi bi-translate me-1" aria-hidden="true"></i>Version anglaise (site /en)</h2></div>
                <div class="card-body">
                    <p class="small text-body-secondary">Facultatif : un champ laissé vide affiche le texte français sur la version anglaise du site. La catégorie est traduite automatiquement.</p>
                    <x-admin.field label="Titre en anglais" name="translations[en][title]" :value="$en['title'] ?? null" />
                    <div class="row">
                        <x-admin.field class="col-md-6" label="Date affichée en anglais" name="translations[en][date_label]" :value="$en['date_label'] ?? null" help="Ex. : 20 May 2026" />
                        <x-admin.field class="col-md-6" label="Temps de lecture en anglais" name="translations[en][reading_time]" :value="$en['reading_time'] ?? null" help="Ex. : 3 min read" />
                    </div>
                    <x-admin.field label="Résumé en anglais" name="translations[en][excerpt]" as="textarea" :rows="2" :value="$en['excerpt'] ?? null" maxlength="500" />
                    <x-admin.field label="Résumé sur l’accueil en anglais" name="translations[en][home_excerpt]" as="textarea" :rows="2" :value="$en['home_excerpt'] ?? null" maxlength="500" />
                    <x-admin.field label="Titre de la page article en anglais" name="translations[en][headline]" :value="$en['headline'] ?? null" />
                    <x-admin.field label="Fil d’Ariane en anglais" name="translations[en][crumb]" :value="$en['crumb'] ?? null" />
                    <x-admin.field label="Chapeau en anglais" name="translations[en][lead]" as="textarea" :rows="3" :value="$en['lead'] ?? null" />
                    <x-admin.field label="Contenu en anglais" name="translations[en][body]" as="textarea" :rows="10" :value="$en['body'] ?? null" help="Même mise en forme que le contenu français (ligne vide, « ## », « > »)." />
                    <div class="row">
                        <x-admin.field class="col-md-6" label="Texte alternatif de l’image en anglais" name="translations[en][image_alt]" :value="$en['image_alt'] ?? null" />
                        <x-admin.field class="col-md-6" label="Légende en anglais" name="translations[en][image_caption]" :value="$en['image_caption'] ?? null" />
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card mb-4">
                <div class="card-header"><h2 class="card-title h6 mb-0">Publication</h2></div>
                <div class="card-body">
                    <div class="form-check form-switch mb-2">
                        <input type="hidden" name="is_published" value="0">
                        <input class="form-check-input" type="checkbox" role="switch" id="is_published" name="is_published" value="1" @checked(old('is_published', $article->is_published))>
                        <label class="form-check-label" for="is_published">Publiée (sinon brouillon)</label>
                    </div>
                    <div class="form-check form-switch mb-3">
                        <input type="hidden" name="is_featured" value="0">
                        <input class="form-check-input" type="checkbox" role="switch" id="is_featured" name="is_featured" value="1" @checked(old('is_featured', $article->is_featured))>
                        <label class="form-check-label" for="is_featured">« À la une » de la page Actualités</label>
                        <div class="form-text">Une seule actualité à la une : cocher ici retire la précédente.</div>
                    </div>
                    <x-admin.field label="Position sur l’accueil" name="home_position" as="select" :options="['' => 'Pas sur l’accueil', 1 => '1re carte', 2 => '2e carte', 3 => '3e carte']" :value="$article->home_position" help="Une seule actualité par position." />
                    <x-admin.field label="Ordre dans la liste" name="sort_order" type="number" min="0" :value="$article->sort_order" help="Les plus petits nombres apparaissent en premier." />
                </div>
            </div>

            <div class="card mb-4">
                <div class="card-header"><h2 class="card-title h6 mb-0">Image</h2></div>
                <div class="card-body">
                    @if ($article->image)
                        <img src="{{ asset($article->image) }}" alt="" class="img-fluid rounded mb-2">
                        <div class="form-check mb-3">
                            <input class="form-check-input" type="checkbox" name="remove_image" value="1" id="remove_image">
                            <label class="form-check-label" for="remove_image">Retirer l’image</label>
                        </div>
                    @endif
                    <x-admin.field :label="$article->image ? 'Remplacer l’image' : 'Image'" name="image" type="file" accept="image/jpeg,image/png,image/webp" help="JPG, PNG ou WebP, 4 Mo maximum." />
                    <x-admin.field label="Texte alternatif" name="image_alt" :value="$article->image_alt" help="Décrit l’image pour les lecteurs d’écran." />
                    <x-admin.field label="Légende" name="image_caption" :value="$article->image_caption" />
                </div>
            </div>

            <div class="card mb-4">
                <div class="card-header"><h2 class="card-title h6 mb-0">Source</h2></div>
                <div class="card-body">
                    <x-admin.field label="Média d’origine" name="source_name" :value="$article->source_name" help="Pour un article repris d’un autre média, ex. Agence Ivoirienne de Presse (AIP)." />
                    <x-admin.field label="Adresse de l’article d’origine" name="source_url" type="url" :value="$article->source_url" help="Affichée sous l’article et utilisée comme URL canonique de la page." />
                </div>
                <div class="card-footer d-flex justify-content-between">
                    <a href="{{ route('admin.articles.index') }}" class="btn btn-outline-secondary">Annuler</a>
                    <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg me-1"></i>Enregistrer</button>
                </div>
            </div>
        </div>
    </div>
</form>
@endsection
