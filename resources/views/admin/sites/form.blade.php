@extends('layouts.admin')

@php($isNew = ! $site->exists)
@php($title = $isNew ? 'Nouvelle implantation' : $site->displayName())

@section('title', $title)
@section('page-title', $title)
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.sites.index') }}">Implantations</a></li>
    <li class="breadcrumb-item active" aria-current="page">{{ $isNew ? 'Nouvelle' : 'Modifier' }}</li>
@endsection

@section('content')
<form method="POST" action="{{ $isNew ? route('admin.sites.store') : route('admin.sites.update', $site) }}">
    @csrf
    @unless ($isNew) @method('PUT') @endunless
    <div class="row">
        <div class="col-lg-8">
            <div class="card card-primary card-outline mb-4">
                <div class="card-header"><h2 class="card-title h6 mb-0">Informations</h2></div>
                <div class="card-body">
                    <div class="row">
                        <x-admin.field class="col-md-5" label="Type" name="type" as="select" :options="collect($types)->mapWithKeys(fn ($type) => [$type->value => $type->label()])->all()" :value="$site->type?->value" :required="true" />
                        <x-admin.field class="col-md-7" label="Nom" name="name" :value="$site->name" :required="true" help="Ville pour le siège, une délégation ou une antenne (ex. : Korhogo) ; nom complet pour un parc." />
                    </div>
                    <div class="row">
                        <x-admin.field class="col-md-8" label="Adresse" name="address" :value="$site->address" />
                        <x-admin.field class="col-md-4" label="Boîte postale" name="postal_box" :value="$site->postal_box" help="Siège : ex. 01 BP 3709 Abidjan 01" />
                    </div>
                    <div class="row">
                        <x-admin.field class="col-md-4" label="Téléphone" name="phone" type="tel" :value="$site->phone" />
                        <x-admin.field class="col-md-4" label="E-mail" name="email" type="email" :value="$site->email" />
                        <x-admin.field class="col-md-4" label="Horaires" name="opening_hours" :value="$site->opening_hours" help="Ex. : Lun.–ven. 7 h 30 – 16 h 30" />
                    </div>
                    <x-admin.field label="Description" name="description" :value="$site->description" help="Affichée sur la carte quand il n’y a ni adresse, ni téléphone, ni horaires (ex. : parcs)." />
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card mb-4">
                <div class="card-header"><h2 class="card-title h6 mb-0">Cartographie</h2></div>
                <div class="card-body">
                    <x-admin.field label="Latitude" name="latitude" type="number" step="0.000001" min="-90" max="90" :value="$site->latitude" help="Ex. : 5.293000" />
                    <x-admin.field label="Longitude" name="longitude" type="number" step="0.000001" min="-180" max="180" :value="$site->longitude" help="Ex. : -4.008000. Sans position, le site n’a pas de marqueur." />
                </div>
            </div>
            <div class="card mb-4">
                <div class="card-header"><h2 class="card-title h6 mb-0">Publication</h2></div>
                <div class="card-body">
                    <x-admin.field label="Ordre d’affichage" name="sort_order" type="number" min="0" :value="$site->sort_order" />
                    <div class="form-check form-switch">
                        <input type="hidden" name="is_published" value="0">
                        <input class="form-check-input" type="checkbox" role="switch" id="is_published" name="is_published" value="1" @checked(old('is_published', $site->is_published))>
                        <label class="form-check-label" for="is_published">Publié sur le site</label>
                    </div>
                </div>
                <div class="card-footer d-flex justify-content-between">
                    <a href="{{ route('admin.sites.index', ['type' => $site->type]) }}" class="btn btn-outline-secondary">Annuler</a>
                    <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg me-1"></i>Enregistrer</button>
                </div>
            </div>
        </div>
    </div>
</form>
@endsection
