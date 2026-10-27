{{-- Vue provisoire (fondation) — source : docs/oic/maquette/MotDG.dc.html, habillée par le thème moderne. --}}
@extends('layouts.oic-moderne')

@section('title', 'Mot du Directeur Général')

@section('content')
    <x-oic.page-head
        crumb="À propos"
        title="Mot du Directeur Général"
        lead="L’engagement de la Direction générale pour une logistique nationale moderne et durable au service des chargeurs."
    />

    @include('pages.partials.pending', ['source' => 'MotDG.dc.html'])
@endsection
