{{-- Vue provisoire (fondation) — source : docs/oic/maquette/Sysanev.dc.html, habillée par le thème moderne. --}}
@extends('layouts.oic-moderne')

@section('title', 'SYSANEV')

@section('content')
    <x-oic.page-head
        crumb="Services"
        title="SYSANEV"
        lead="Le Système d’Analyse et d’Évaluation des Opérations d’Importation : un outil moderne d’aide à la décision pour maîtriser et anticiper le coût de vos importations."
        :image="asset('images/oic/photos/port-grue.jpg')"
    />

    @include('pages.partials.pending', ['source' => 'Sysanev.dc.html'])
@endsection
