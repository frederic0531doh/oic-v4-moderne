{{-- Vue provisoire (fondation) — source : docs/oic/maquette/Documentation.dc.html, habillée par le thème moderne. --}}
@extends('layouts.oic-moderne')

@section('title', 'Centre de documentation')

@section('content')
    <x-oic.page-head
        crumb="Ressources"
        title="Centre de documentation"
        lead="Guides pratiques, textes réglementaires, formulaires, bulletins statistiques et rapports : tous les documents utiles aux chargeurs."
    />

    @include('pages.partials.pending', ['source' => 'Documentation.dc.html'])
@endsection
