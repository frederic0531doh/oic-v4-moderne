{{-- Vue provisoire (fondation) — source : docs/oic/maquette/Cartographie.dc.html, habillée par le thème moderne. --}}
@extends('layouts.oic-moderne')

@section('title', 'Cartographie OIC')

@section('content')
    <x-oic.page-head
        crumb="Contact & Support"
        title="Cartographie OIC"
        lead="Le siège d’Abidjan, 2 délégations régionales, 23 antennes et les parcs de stationnement des camions : l’OIC est présent sur tout le territoire."
    />

    @include('pages.partials.pending', ['source' => 'Cartographie.dc.html'])
@endsection
