{{-- Vue provisoire (fondation) — source : docs/oic/maquette/Contact.dc.html, habillée par le thème moderne. --}}
@extends('layouts.oic-moderne')

@section('title', 'Nous contacter')

@section('content')
    <x-oic.page-head
        crumb="Contact & Support"
        title="Nous contacter"
        lead="Un siège à Abidjan, 2 délégations régionales et 23 antennes : choisissez le canal qui vous convient, nos équipes vous répondent."
    />

    @include('pages.partials.pending', ['source' => 'Contact.dc.html'])
@endsection
