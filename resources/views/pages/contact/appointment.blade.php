{{-- Vue provisoire (fondation) — source : docs/oic/maquette/RendezVous.dc.html, habillée par le thème moderne. --}}
@extends('layouts.oic-moderne')

@section('title', 'Rendez-vous en ligne')

@section('content')
    <x-oic.page-head
        crumb="Contact & Support"
        title="Rendez-vous en ligne"
        lead="Réservez un créneau avec un conseiller de l’OIC, au siège, dans une délégation régionale ou dans l’une de nos 23 antennes."
    />

    @include('pages.partials.pending', ['source' => 'RendezVous.dc.html'])
@endsection
