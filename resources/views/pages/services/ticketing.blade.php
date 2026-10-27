{{-- Vue provisoire (fondation) — source : docs/oic/maquette/Ticketing.dc.html, habillée par le thème moderne. --}}
@extends('layouts.oic-moderne')

@section('title', 'Ticketing & Support')

@section('content')
    <x-oic.page-head
        crumb="Services"
        title="Ticketing & Support"
        lead="Une question, une difficulté ou une réclamation sur un service de l’OIC ? Créez un ticket et suivez son traitement en ligne."
    />

    @include('pages.partials.pending', ['source' => 'Ticketing.dc.html'])
@endsection
