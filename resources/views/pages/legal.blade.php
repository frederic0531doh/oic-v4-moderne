{{-- Vue provisoire (fondation) — source : docs/oic/maquette/Legal.dc.html, habillée par le thème moderne. --}}
@extends('layouts.oic-moderne')

@section('title', 'Informations légales')

@section('content')
    <x-oic.page-head
        crumb="Informations légales"
        title="Informations légales"
        lead="Mentions légales, politique de confidentialité, conditions générales d’utilisation et gestion des cookies du site oic.ci."
    />

    @include('pages.partials.pending', ['source' => 'Legal.dc.html'])
@endsection
