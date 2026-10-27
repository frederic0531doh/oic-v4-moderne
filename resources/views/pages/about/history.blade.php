{{-- Vue provisoire (fondation) — source : docs/oic/maquette/Histoire.dc.html, habillée par le thème moderne. --}}
@extends('layouts.oic-moderne')

@section('title', 'Histoire & Chiffres clés')

@section('content')
    <x-oic.page-head
        crumb="À propos"
        title="Histoire & Chiffres clés"
        lead="Plus de 55 ans au service des opérateurs économiques de la chaîne des transports, du Conseil Ivoirien des Chargeurs de 1969 à SYSANEV en 2026."
        :image="asset('images/oic/photos/port-abidjan.jpg')"
    />

    @include('pages.partials.pending', ['source' => 'Histoire.dc.html'])
@endsection
