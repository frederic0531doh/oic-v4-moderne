{{-- Vue provisoire (fondation) — source : docs/oic/maquette/Indicateurs.dc.html, habillée par le thème moderne. --}}
@extends('layouts.oic-moderne')

@section('title', 'Indicateurs clés')

@section('content')
    <x-oic.page-head
        crumb="Données & Statistiques"
        title="Indicateurs clés"
        lead="Les statistiques maritimes, portuaires et routières sur le trafic des navires, des marchandises et des camions en Côte d’Ivoire, issues du BSC, du DUT et de l’Observatoire."
    />

    @include('pages.partials.pending', ['source' => 'Indicateurs.dc.html'])
@endsection
