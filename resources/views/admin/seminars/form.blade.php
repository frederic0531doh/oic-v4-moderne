@extends('layouts.admin')

@php($isNew = ! $seminar->exists)
@php($title = $isNew ? 'Nouvelle session' : $seminar->title)

@section('title', $title)
@section('page-title', $title)
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.seminars.index') }}">Séminaires</a></li>
    <li class="breadcrumb-item active" aria-current="page">{{ $isNew ? 'Nouvelle' : 'Modifier' }}</li>
@endsection

@section('content')
<form method="POST" action="{{ $isNew ? route('admin.seminars.store') : route('admin.seminars.update', $seminar) }}" enctype="multipart/form-data">
    @csrf
    @unless ($isNew) @method('PUT') @endunless
    <div class="row">
        <div class="col-lg-8">
            <div class="card card-primary card-outline mb-4">
                <div class="card-header"><h2 class="card-title h6 mb-0">Session</h2></div>
                <div class="card-body">
                    <x-admin.field label="Intitulé" name="title" :value="$seminar->title" :required="true" help="Ex. : Techniques du commerce international pour les chargeurs" />
                    <div class="row">
                        <x-admin.field class="col-md-6" label="Type" name="kind" as="select" :options="array_combine(\App\Models\Seminar::KINDS, \App\Models\Seminar::KINDS)" :value="$seminar->kind" :required="true" />
                        <x-admin.field class="col-md-6" label="Lieu" name="place" :value="$seminar->place" :required="true" help="Ex. : Abidjan, ou « À préciser »" />
                    </div>
                    <div class="row">
                        <x-admin.field class="col-md-6" label="Axe de formation" name="axis" as="select" :options="['' => 'Hors catalogue'] + \App\Models\Seminar::AXES" :value="$seminar->axis" help="Regroupe la formation sous son axe dans le catalogue." />
                        <x-admin.field class="col-md-6" label="N° de module" name="module_number" type="number" min="1" :value="$seminar->module_number" help="Ex. : 9 pour « Module 09 »." />
                    </div>
                    <div class="row">
                        <x-admin.field class="col-md-3" label="Date de début" name="starts_on" type="date" :value="$seminar->starts_on?->format('Y-m-d')" help="Vide tant que la date n’est pas fixée." />
                        <x-admin.field class="col-md-3" label="Date de fin" name="ends_on" type="date" :value="$seminar->ends_on?->format('Y-m-d')" help="Formation sur plusieurs jours." />
                        <x-admin.field class="col-md-3" label="Durée" name="duration" :value="$seminar->duration" help="Ex. : 3 jours (24 heures)" />
                        <x-admin.field class="col-md-3" label="Participation" name="fee" :value="$seminar->fee" help="Ex. : Gratuit, 150 000 FCFA" />
                    </div>
                    <x-admin.field label="Public visé" name="audience" :value="$seminar->audience" help="Ex. : Importateurs, exportateurs, transitaires" />
                </div>
            </div>

            <div class="card mb-4">
                <div class="card-header"><h2 class="card-title h6 mb-0"><i class="bi bi-file-text me-1" aria-hidden="true"></i>Fiche de la formation (page publique)</h2></div>
                <div class="card-body">
                    <p class="small text-body-secondary">Un champ laissé vide affiche « à fournir par la DACCSL » sur la fiche.</p>
                    <x-admin.field label="Résumé" name="summary" as="textarea" :rows="2" :value="$seminar->summary" help="Problématique ou résumé en une ou deux phrases, affiché sur la carte du catalogue et en tête de la fiche (300 caractères au plus)." />
                    <x-admin.field label="Présentation" name="description" as="textarea" :rows="6" :value="$seminar->description" help="Séparez les paragraphes par une ligne vide. Le premier paragraphe (ex. : sous-titre du module) s’affiche en tête de la fiche." />
                    <x-admin.field label="Objectifs pédagogiques" name="objectives" as="textarea" :rows="5" :value="$seminar->objectives" help="Un objectif par ligne." />
                    <x-admin.field label="Programme" name="program" as="textarea" :rows="6" :value="$seminar->program" help="Une séquence par ligne, dans l’ordre. Une ligne « Jour 1 — 6 heures » ouvre une journée." />
                </div>
            </div>

            <div class="card mb-4">
                <div class="card-header"><h2 class="card-title h6 mb-0"><i class="bi bi-translate me-1" aria-hidden="true"></i>Version anglaise (site /en)</h2></div>
                <div class="card-body">
                    <p class="small text-body-secondary">Facultatif : un champ laissé vide affiche le texte français sur la version anglaise du site. Le type de session est traduit automatiquement.</p>
                    <x-admin.field label="Intitulé en anglais" name="translations[en][title]" :value="$seminar->translations['en']['title'] ?? null" help="Ex. : International trade techniques for shippers" />
                    <x-admin.field label="Public visé en anglais" name="translations[en][audience]" :value="$seminar->translations['en']['audience'] ?? null" help="Ex. : Importers, exporters, freight forwarders" />
                    <x-admin.field label="Texte alternatif de l’image en anglais" name="translations[en][image_alt]" :value="$seminar->translations['en']['image_alt'] ?? null" />
                    <x-admin.field label="Résumé en anglais" name="translations[en][summary]" as="textarea" :rows="2" :value="$seminar->translations['en']['summary'] ?? null" />
                    <x-admin.field label="Présentation en anglais" name="translations[en][description]" as="textarea" :rows="5" :value="$seminar->translations['en']['description'] ?? null" />
                    <x-admin.field label="Objectifs en anglais" name="translations[en][objectives]" as="textarea" :rows="4" :value="$seminar->translations['en']['objectives'] ?? null" help="Un objectif par ligne." />
                    <x-admin.field label="Programme en anglais" name="translations[en][program]" as="textarea" :rows="5" :value="$seminar->translations['en']['program'] ?? null" help="Un module par ligne." />
                    <div class="row">
                        <x-admin.field class="col-md-6" label="Durée en anglais" name="translations[en][duration]" :value="$seminar->translations['en']['duration'] ?? null" help="Ex. : 3 days (24 hours)" />
                        <x-admin.field class="col-md-6" label="Participation en anglais" name="translations[en][fee]" :value="$seminar->translations['en']['fee'] ?? null" help="Ex. : Free of charge" />
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card mb-4">
                <div class="card-header"><h2 class="card-title h6 mb-0">Publication</h2></div>
                <div class="card-body">
                    <x-admin.field label="Ordre d’affichage" name="sort_order" type="number" min="0" :value="$seminar->sort_order" help="À ordre égal, les sessions sont classées par date." />
                    <div class="form-check form-switch">
                        <input type="hidden" name="is_published" value="0">
                        <input class="form-check-input" type="checkbox" role="switch" id="is_published" name="is_published" value="1" @checked(old('is_published', $seminar->is_published))>
                        <label class="form-check-label" for="is_published">Publiée sur le site</label>
                    </div>
                </div>
                <div class="card-footer d-flex justify-content-between">
                    <a href="{{ route('admin.seminars.index') }}" class="btn btn-outline-secondary">Annuler</a>
                    <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg me-1"></i>Enregistrer</button>
                </div>
            </div>

            <div class="card mb-4">
                <div class="card-header"><h2 class="card-title h6 mb-0"><i class="bi bi-image me-1" aria-hidden="true"></i>Image principale</h2></div>
                <div class="card-body">
                    <p class="small text-body-secondary">Affichée sur la carte du catalogue et en tête de la fiche. Sans image, une photo générique de formation est utilisée.</p>
                    @if ($seminar->image)
                        <img src="{{ asset($seminar->image) }}" alt="" class="img-fluid rounded mb-2">
                        <div class="form-check mb-3">
                            <input class="form-check-input" type="checkbox" name="remove_image" value="1" id="remove_image">
                            <label class="form-check-label" for="remove_image">Retirer l’image</label>
                        </div>
                    @endif
                    <x-admin.field :label="$seminar->image ? 'Remplacer l’image' : 'Image'" name="image" type="file" accept="image/jpeg,image/png,image/webp" help="JPG, PNG ou WebP, 4 Mo maximum. Format paysage conseillé." />
                    <x-admin.field label="Texte alternatif" name="image_alt" :value="$seminar->image_alt" help="Décrit l’image pour les lecteurs d’écran." />
                </div>
            </div>

            <div class="card mb-4">
                <div class="card-header"><h2 class="card-title h6 mb-0"><i class="bi bi-images me-1" aria-hidden="true"></i>Galerie de photos</h2></div>
                <div class="card-body">
                    <p class="small text-body-secondary">Photos affichées sur la fiche de la formation (« En images »), {{ \App\Models\Seminar::GALLERY_MAX }} au plus.</p>
                    @if ($seminar->gallery)
                        <div class="row g-2 mb-3">
                            @foreach ($seminar->gallery as $index => $photo)
                                <div class="col-6">
                                    <img src="{{ asset($photo) }}" alt="" class="img-fluid rounded mb-1" style="aspect-ratio: 4 / 3; object-fit: cover; width: 100%;">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="remove_gallery[]" value="{{ $photo }}" id="remove_gallery_{{ $index }}">
                                        <label class="form-check-label small" for="remove_gallery_{{ $index }}">Retirer</label>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                    <x-admin.field label="Ajouter des photos" name="gallery[]" type="file" accept="image/jpeg,image/png,image/webp" multiple help="Plusieurs fichiers possibles : JPG, PNG ou WebP, 4 Mo maximum chacun." />
                    @foreach ($errors->get('gallery.*') as $photoErrors)
                        <div class="text-danger small">{{ $photoErrors[0] }}</div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</form>
@endsection
