@extends('layouts.admin')

@section('title', 'Portail Chargeurs')
@section('page-title', 'Portail Chargeurs')
@section('breadcrumb')
    <li class="breadcrumb-item active" aria-current="page">Portail Chargeurs</li>
@endsection

@section('content')
<form method="POST" action="{{ route('admin.portal-services.update') }}" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    @if ($errors->any())
        <div class="alert alert-danger" role="alert">
            <p class="mb-1">Les modifications ne sont pas enregistrées. Corrigez les erreurs suivantes :</p>
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @foreach (['digital' => ['title' => 'Offres numériques', 'offers' => $digital], 'field' => ['title' => 'Offres de terrain', 'offers' => $field]] as $type => $section)
        <h2 class="h4 mt-4 mb-3">{{ $section['title'] }}</h2>
        @foreach ($section['offers'] as $offer)
            <div class="card mb-4">
                <div class="card-header">
                    <h3 class="card-title h6 mb-0">{{ $offer['title'] }}</h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-lg-8">
                            <div class="row">
                                @if ($type === 'digital')
                                    <x-admin.field class="col-md-6" label="Sigle" name="digital[{{ $offer['id'] }}][sigle]" :value="$offer['sigle']" :disabled="true" />
                                    <x-admin.field class="col-md-6" label="Repère" name="digital[{{ $offer['id'] }}][since]" :value="$offer['since']" :required="true" />
                                @else
                                    <x-admin.field class="col-md-6" label="Type de service" name="field[{{ $offer['id'] }}][kind]" :value="$offer['kind']" :required="true" />
                                @endif
                                <x-admin.field class="{{ $type === 'digital' ? 'col-12' : 'col-md-6' }}" label="Intitulé" name="{{ $type }}[{{ $offer['id'] }}][title]" :value="$offer['title']" :required="true" />
                            </div>
                            <x-admin.field label="Description" name="{{ $type }}[{{ $offer['id'] }}][text]" as="textarea" :rows="3" :value="$offer['text']" :required="true" />
                            <x-admin.field label="Points clés" name="{{ $type }}[{{ $offer['id'] }}][points_text]" as="textarea" :rows="3" :value="implode("\n", $offer['points'])" help="Un point par ligne." :required="true" />
                            <x-admin.field label="Texte du bouton" name="{{ $type }}[{{ $offer['id'] }}][cta]" :value="$offer['cta']" :required="true" />
                        </div>
                        <div class="col-lg-4">
                            <img src="{{ asset($offer['image']) }}" alt="" class="img-fluid rounded mb-2" style="width: 100%; aspect-ratio: 16 / 9; object-fit: cover;">
                            <x-admin.field label="Remplacer l’image" name="{{ $type }}[{{ $offer['id'] }}][image]" type="file" accept="image/jpeg,image/png,image/webp" help="JPG, PNG ou WebP, 2 Mo maximum. Laissez vide pour garder l’image actuelle." />
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    @endforeach

    <div class="d-flex justify-content-end gap-2 mb-4">
        <a href="{{ route('services.portal') }}" class="btn btn-outline-secondary" target="_blank" rel="noopener">Voir le portail</a>
        <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg me-1"></i>Enregistrer les modifications</button>
    </div>
</form>
@endsection
