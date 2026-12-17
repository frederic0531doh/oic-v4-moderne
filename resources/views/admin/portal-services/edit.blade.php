@extends('layouts.admin')

@section('title', 'Portail Chargeurs')
@section('page-title', 'Portail Chargeurs')
@section('breadcrumb')
    <li class="breadcrumb-item active" aria-current="page">Portail Chargeurs</li>
@endsection

@section('content')
@if ($errors->any())
    <div class="alert alert-danger" role="alert">
        <p class="mb-1">Cette offre n’a pas été enregistrée. Corrigez les erreurs suivantes :</p>
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<p class="text-body-secondary">Chaque offre s’enregistre séparément. Vous pouvez remplacer une seule image sans modifier les autres services.</p>

@foreach (['digital' => ['title' => 'Offres numériques', 'offers' => $digital], 'field' => ['title' => 'Offres de terrain', 'offers' => $field]] as $type => $section)
    <h2 class="h4 mt-4 mb-3">{{ $section['title'] }}</h2>
    @foreach ($section['offers'] as $offer)
        @php($pointsText = implode("\n", $offer['points']))
        <div class="card mb-4">
            <div class="card-header">
                <h3 class="card-title h6 mb-0">{{ $offer['title'] }}</h3>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-lg-8">
                        <form method="POST" action="{{ route('admin.portal-services.update', ['type' => $type, 'offer' => $offer['id']]) }}">
                            @csrf
                            @method('PUT')
                            <div class="row">
                                @if ($type === 'digital')
                                    <x-admin.field class="col-md-6" label="Sigle" name="sigle" :value="$offer['sigle']" :disabled="true" />
                                    <x-admin.field class="col-md-6" label="Repère" name="since" :value="$offer['since']" :required="true" />
                                @else
                                    <x-admin.field class="col-md-6" label="Type de service" name="kind" :value="$offer['kind']" :required="true" />
                                @endif
                                <x-admin.field class="{{ $type === 'digital' ? 'col-12' : 'col-md-6' }}" label="Intitulé" name="title" :value="$offer['title']" :required="true" />
                            </div>
                            <x-admin.field label="Description" name="text" as="textarea" :rows="3" :value="$offer['text']" :required="true" />
                            <x-admin.field label="Points clés" name="points_text" as="textarea" :rows="3" :value="$pointsText" help="Un point par ligne." :required="true" />
                            <x-admin.field label="Texte du bouton" name="cta" :value="$offer['cta']" :required="true" />
                            <x-admin.field label="Lien du bouton" name="url" :value="$offer['url']" help="URL http:// ou https://, chemin interne commençant par /, ou # pour désactiver le lien." :required="true" />
                            <div class="text-end">
                                <button type="submit" class="btn btn-outline-primary"><i class="bi bi-check-lg me-1"></i>Enregistrer les textes et le lien</button>
                            </div>
                        </form>
                    </div>
                    <div class="col-lg-4">
                        <img src="{{ asset($offer['image']) }}" alt="" class="img-fluid rounded mb-2" style="width: 100%; aspect-ratio: 16 / 9; object-fit: cover;">
                        <form method="POST" action="{{ route('admin.portal-services.image.update', ['type' => $type, 'offer' => $offer['id']]) }}" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')
                            <x-admin.field label="Nouvelle image" name="image" type="file" accept="image/jpeg,image/png,image/webp" help="JPG, PNG ou WebP, 2 Mo maximum." :required="true" />
                            <button type="submit" class="btn btn-primary w-100"><i class="bi bi-image me-1"></i>Enregistrer uniquement cette image</button>
                        </form>
                    </div>
                </div>
            </div>
            <div class="card-footer text-end">
                <a href="{{ route('services.portal') }}" target="_blank" rel="noopener">Voir le portail</a>
            </div>
        </div>
    @endforeach
@endforeach
@endsection
