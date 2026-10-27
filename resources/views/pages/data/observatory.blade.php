{{-- Vue provisoire (fondation) — source : docs/oic/maquette/Observatoire.dc.html, habillée par le thème moderne. --}}
@extends('layouts.oic-moderne')

@section('title', 'Observatoire logistique')

@section('content')
    <x-oic.page-head
        crumb="Données & Statistiques"
        title="Observatoire logistique"
        lead="Une plateforme unique d’information sur la chaîne logistique ivoirienne, pour éclairer les décisions de l’ensemble des acteurs."
        :image="asset('images/oic/photos/convoi-savane.jpg')"
    />

    @include('pages.partials.pending', ['source' => 'Observatoire.dc.html'])
@endsection
