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
<form method="POST" action="{{ $isNew ? route('admin.seminars.store') : route('admin.seminars.update', $seminar) }}">
    @csrf
    @unless ($isNew) @method('PUT') @endunless
    <div class="row">
        <div class="col-lg-8">
            <div class="card card-primary card-outline mb-4">
                <div class="card-header"><h2 class="card-title h6 mb-0">Session</h2></div>
                <div class="card-body">
                    <x-admin.field label="Intitulé" name="title" :value="$seminar->title" :required="true" help="Ex. : Techniques du commerce international pour les chargeurs" />
                    <div class="row">
                        <x-admin.field class="col-md-4" label="Type" name="kind" as="select" :options="array_combine(\App\Models\Seminar::KINDS, \App\Models\Seminar::KINDS)" :value="$seminar->kind" :required="true" />
                        <x-admin.field class="col-md-4" label="Lieu" name="place" :value="$seminar->place" :required="true" help="Ex. : Abidjan" />
                        <x-admin.field class="col-md-4" label="Date" name="starts_on" type="date" :value="$seminar->starts_on?->format('Y-m-d')" help="Laisser vide tant que la date n’est pas fixée." />
                    </div>
                    <x-admin.field label="Public visé" name="audience" :value="$seminar->audience" help="Ex. : Importateurs, exportateurs, transitaires" />
                </div>
            </div>

            <div class="card mb-4">
                <div class="card-header"><h2 class="card-title h6 mb-0"><i class="bi bi-translate me-1" aria-hidden="true"></i>Version anglaise (site /en)</h2></div>
                <div class="card-body">
                    <p class="small text-body-secondary">Facultatif : un champ laissé vide affiche le texte français sur la version anglaise du site. Le type de session est traduit automatiquement.</p>
                    <x-admin.field label="Intitulé en anglais" name="translations[en][title]" :value="$seminar->translations['en']['title'] ?? null" help="Ex. : International trade techniques for shippers" />
                    <x-admin.field label="Public visé en anglais" name="translations[en][audience]" :value="$seminar->translations['en']['audience'] ?? null" help="Ex. : Importers, exporters, freight forwarders" />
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
        </div>
    </div>
</form>
@endsection
