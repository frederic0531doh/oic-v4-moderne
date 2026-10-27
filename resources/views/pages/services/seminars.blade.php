{{-- Vue provisoire (fondation) — source : docs/oic/maquette/Seminaires.dc.html, habillée par le thème moderne. --}}
@extends('layouts.oic-moderne')

@section('title', 'Séminaires & formations')

@section('content')
    <x-oic.page-head
        crumb="Services"
        title="Séminaires & formations"
        lead="L’OIC encadre les chargeurs et renforce leurs capacités par la formation continue, des ateliers et des colloques sur le commerce international, la logistique et le management."
        :image="asset('images/oic/photos/train-camions.jpg')"
    />

    @include('pages.partials.pending', ['source' => 'Seminaires.dc.html'])
@endsection
