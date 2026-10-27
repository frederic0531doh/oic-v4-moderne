{{-- Vue provisoire (fondation) — source : docs/oic/maquette/Missions.dc.html, habillée par le thème moderne. --}}
@extends('layouts.oic-moderne')

@section('title', 'Missions & Vision')

@section('content')
    <x-oic.page-head
        crumb="À propos"
        title="Missions & Vision"
        lead="Premier conseil des chargeurs créé en Afrique au sud du Sahara, l’OIC représente et défend les intérêts des importateurs et exportateurs, utilisateurs des services de transport."
        :image="asset('images/oic/photos/corridor-rail-route.jpg')"
    />

    @include('pages.partials.pending', ['source' => 'Missions.dc.html'])
@endsection
