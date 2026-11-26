@extends('layouts.admin')

@php($isNew = ! $entry->exists)
@php($title = $isNew ? 'Nouvel élément' : $entry->label)
@php($pageOptions = collect(\App\Enums\SmePage::cases())->mapWithKeys(fn ($smePage) => [$smePage->value => $smePage->label()])->all())
@php($sourceOptions = ['' => 'Aucun (pas de document)'] + collect(\App\Enums\SmeSource::cases())->mapWithKeys(fn ($source) => [$source->value => $source->label()])->all())

@section('title', $title)
@section('page-title', $title)
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.sme.index', ['page' => $entry->page]) }}">Intranet SME</a></li>
    <li class="breadcrumb-item active" aria-current="page">{{ $isNew ? 'Nouveau' : 'Modifier' }}</li>
@endsection

@section('content')
<form method="POST" action="{{ $isNew ? route('admin.sme.store') : route('admin.sme.update', $entry) }}">
    @csrf
    @unless ($isNew) @method('PUT') @endunless
    <div class="row">
        <div class="col-lg-8">
            <div class="card card-primary card-outline mb-4">
                <div class="card-header"><h2 class="card-title h6 mb-0">Élément</h2></div>
                <div class="card-body">
                    <div class="row">
                        <x-admin.field class="col-md-5" label="Page" name="page" as="select" :options="$pageOptions" :value="$entry->page?->value" :required="true" />
                        <x-admin.field class="col-md-7" label="Section" name="section" :value="$entry->section" :required="true" list="sme-sections" help="Étape, processus ou niveau de l’organisation. Reprendre exactement le nom d’une section existante pour y ranger l’élément." />
                        <datalist id="sme-sections">
                            @foreach (collect($sections)->flatten()->unique() as $section)
                                <option value="{{ $section }}"></option>
                            @endforeach
                        </datalist>
                    </div>
                    <x-admin.field label="Libellé" name="label" :value="$entry->label" :required="true" help="Ex. : Fiche processus, Qualité, Comité de direction" />
                    <x-admin.field label="Info-bulle" name="tooltip" as="textarea" rows="3" :value="$entry->tooltip" help="Définition et une ligne d’explication ; pour un thème, ses objectifs et sa finalité ; pour une instance, ses missions." />
                    <x-admin.field label="Texte affiché" name="details" as="textarea" rows="3" :value="$entry->details" help="Facultatif, visible sous le libellé : reconnaissance obtenue, composition d’une instance (profil des membres)…" />
                    <div class="row">
                        <x-admin.field class="col-md-6" label="Repères" name="tags" :value="$entry->tags" help="Ex. : [Q] [SI] [C], 4 fois par an, 1 par direction" />
                        <x-admin.field class="col-md-6" label="Emplacement du document" name="source" as="select" :options="$sourceOptions" :value="$entry->source?->value" />
                    </div>
                </div>
            </div>

            <div class="card mb-4">
                <div class="card-header"><h2 class="card-title h6 mb-0"><i class="bi bi-link-45deg me-1" aria-hidden="true"></i>Liens</h2></div>
                <div class="card-body">
                    <p class="small text-body-secondary">De préférence, un lien de partage qui ne change pas d’une version à l’autre, ou le lien du répertoire. Un lien vide affiche « Lien à venir ».</p>
                    <x-admin.field label="Document ou répertoire (Cloud Maîtrise / Enregistrement)" name="document_url" type="url" :value="$entry->document_url" help="Fiche de poste, procédure, répertoire des comptes rendus…" />
                    <x-admin.field label="Certificat ou déclaration de conformité" name="certificate_url" type="url" :value="$entry->certificate_url" />
                    <x-admin.field label="Vidéo « Oui Mais Moi »" name="video_url" type="url" :value="$entry->video_url" />

                    @unless ($isNew)
                        @php($permalinks = collect(['document' => 'Document', 'certificat' => 'Certificat', 'video' => 'Vidéo'])->mapWithKeys(fn ($label, $kind) => [$label => $entry->permalink($kind)])->filter())
                        @if ($permalinks->isNotEmpty())
                            <p class="small mb-1 fw-semibold">Liens permanents de l’intranet (à partager dans Teams ou OS365) :</p>
                            <ul class="small mb-0">
                                @foreach ($permalinks as $label => $permalink)
                                    <li>{{ $label }} : <code>{{ $permalink }}</code></li>
                                @endforeach
                            </ul>
                        @endif
                    @endunless
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card mb-4">
                <div class="card-header"><h2 class="card-title h6 mb-0">Publication</h2></div>
                <div class="card-body">
                    <x-admin.field label="Ordre d’affichage" name="sort_order" type="number" min="0" :value="$entry->sort_order" help="Les sections apparaissent dans l’ordre de leur premier élément." />
                    <div class="form-check form-switch">
                        <input type="hidden" name="is_published" value="0">
                        <input class="form-check-input" type="checkbox" role="switch" id="is_published" name="is_published" value="1" @checked(old('is_published', $entry->is_published))>
                        <label class="form-check-label" for="is_published">Affiché sur l’intranet</label>
                    </div>
                </div>
                <div class="card-footer d-flex justify-content-between">
                    <a href="{{ route('admin.sme.index', ['page' => $entry->page]) }}" class="btn btn-outline-secondary">Annuler</a>
                    <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg me-1"></i>Enregistrer</button>
                </div>
            </div>
        </div>
    </div>
</form>
@endsection
