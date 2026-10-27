{{-- Vue provisoire (fondation) — source : docs/oic/maquette/PortailChargeurs.dc.html, habillée par le thème moderne. --}}
@extends('layouts.oic-moderne')

@section('title', 'Portail Chargeurs')

@section('content')
    <x-oic.page-head
        crumb="Services"
        title="Portail Chargeurs"
        lead="Toutes les offres de l’OIC pour les chargeurs : plateformes numériques accessibles 24h/7 et services de terrain dans les zones portuaires et sur les corridors."
        :image="asset('images/oic/photos/autoroute-camions.jpg')"
    />

    @include('pages.partials.pending', ['source' => 'PortailChargeurs.dc.html'])
@endsection
