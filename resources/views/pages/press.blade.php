{{-- Vue provisoire (fondation) — source : docs/oic/maquette/Presse.dc.html, habillée par le thème moderne. --}}
@extends('layouts.oic-moderne')

@section('title', 'Espace presse')

@section('content')
    <x-oic.page-head
        crumb="Espace presse"
        title="Espace presse"
        lead="Communiqués, dossiers de presse, photos et logos officiels de l’OIC à disposition des journalistes."
    />

    @include('pages.partials.pending', ['source' => 'Presse.dc.html'])
@endsection
