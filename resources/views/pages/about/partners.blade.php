{{-- Vue provisoire (fondation) — source : docs/oic/maquette/Partenaires.dc.html, habillée par le thème moderne. --}}
@extends('layouts.oic-moderne')

@section('title', 'Partenaires & Institutions')

@section('content')
    <x-oic.page-head
        crumb="À propos"
        title="Partenaires & Institutions"
        lead="L’OIC agit avec les ports, les administrations, le patronat et les organisations de transporteurs pour fluidifier la chaîne logistique ivoirienne."
        :image="asset('images/oic/photos/abidjan-multimodal.jpg')"
    />

    @include('pages.partials.pending', ['source' => 'Partenaires.dc.html'])
@endsection
