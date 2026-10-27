{{-- Vue provisoire (fondation) — source : docs/oic/maquette/Gouvernance.dc.html, habillée par le thème moderne. --}}
@extends('layouts.oic-moderne')

@section('title', 'Gouvernance & Équipe dirigeante')

@section('content')
    <x-oic.page-head
        crumb="À propos"
        title="Gouvernance & Équipe dirigeante"
        lead="Trois organes collaborent pour garantir la transparence de la gestion, l’efficacité des activités et la satisfaction des chargeurs."
    />

    @include('pages.partials.pending', ['source' => 'Gouvernance.dc.html'])
@endsection
