{{-- Vue provisoire (fondation) — source : docs/oic/maquette/Transparence.dc.html, habillée par le thème moderne. --}}
@extends('layouts.oic-moderne')

@section('title', 'Transparence')

@section('content')
    <x-oic.page-head
        crumb="Transparence"
        title="Transparence"
        lead="Rapports annuels, rapport de responsabilité sociétale, certifications et dispositif d’éthique : l’OIC rend compte de sa gestion et de sa performance."
    />

    @include('pages.partials.pending', ['source' => 'Transparence.dc.html'])
@endsection
