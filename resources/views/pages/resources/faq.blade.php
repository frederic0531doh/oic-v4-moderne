{{-- Vue provisoire (fondation) — source : docs/oic/maquette/Faq.dc.html, habillée par le thème moderne. --}}
@extends('layouts.oic-moderne')

@section('title', 'FAQ & Tutoriels')

@section('content')
    <x-oic.page-head
        crumb="Ressources"
        title="FAQ & Tutoriels"
        lead="Les réponses aux questions les plus fréquentes sur nos services, et des tutoriels vidéo pour réaliser vos démarches pas à pas."
    />

    @include('pages.partials.pending', ['source' => 'Faq.dc.html'])
@endsection
