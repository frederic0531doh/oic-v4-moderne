{{-- Vue provisoire (fondation) — source : docs/oic/maquette/Recrutement.dc.html, habillée par le thème moderne. --}}
@extends('layouts.oic-moderne')

@section('title', 'Rejoindre l’OIC')

@section('content')
    <x-oic.page-head
        crumb="Recrutement"
        title="Rejoindre l’OIC"
        lead="Contribuez à une logistique nationale moderne et durable, dans une entreprise qui place le professionnalisme, le partage et le bien-être au cœur de son action."
        :image="asset('images/oic/photos/logistique-durable.jpg')"
    />

    @include('pages.partials.pending', ['source' => 'Recrutement.dc.html'])
@endsection
