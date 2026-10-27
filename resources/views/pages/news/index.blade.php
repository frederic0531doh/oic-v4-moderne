{{-- Vue provisoire (fondation) — source : docs/oic/maquette/Actualites.dc.html, habillée par le thème moderne. --}}
@extends('layouts.oic-moderne')

@section('title', 'Actualités')

@section('content')
    <x-oic.page-head
        crumb="Actualités"
        title="Actualités"
        lead="Communiqués, événements et nouvelles de l’Office Ivoirien des Chargeurs et de la logistique ivoirienne."
    />

    @include('pages.partials.pending', ['source' => 'Actualites.dc.html'])
@endsection
