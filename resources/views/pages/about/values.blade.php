{{-- Vue provisoire (fondation) — source : docs/oic/maquette/Valeurs.dc.html, habillée par le thème moderne. --}}
@extends('layouts.oic-moderne')

@section('title', 'Valeurs & Engagements')

@section('content')
    <x-oic.page-head
        crumb="À propos"
        title="Valeurs & Engagements"
        lead="Sept valeurs cadrent l’action commune. L’OIC est certifié ISO 9001 et ISO 27001 par AFNOR Certification, au sein d’un système de management intégré."
        :image="asset('images/oic/photos/logistique-durable.jpg')"
    />

    @include('pages.partials.pending', ['source' => 'Valeurs.dc.html'])
@endsection
