{{--
    Inscription à une formation (Services › Séminaires & formations › formation › Inscription).
    Contenu : Seminar::toDetail() via ServiceController@seminarRegistration (formation publiée et à venir ; passée :
    retour à sa fiche). Styles : services.css (.sem-*).
    Envoi : POST vers seminars.register (SeminarRegistrationRequest, champ piège, limitation de débit), la formation
    est transmise par le champ caché session_id. La demande est enregistrée (FormController@seminar) et son numéro
    revient sur cette page dans session('oic_form_sent'), comme dans la v3.
--}}
@extends('layouts.oic-moderne')

@section('title', __('Inscription').' — '.$seminar['title'])
@section('description', __('Inscrivez-vous en ligne à la formation « :title » de l’Office Ivoirien des Chargeurs.', ['title' => $seminar['title']]))

@section('content')
<div class="svc" style="font-family: var(--font-body); color: var(--ink); background: var(--surface);">
    <x-oic.page-head
        :crumb="__('Séminaires & formations')"
        :title="__('Inscription')"
        :lead="$seminar['title']"
        :image="$seminar['image']"
    />

    <section style="padding: 48px 24px 72px;">
        <div style="max-width: 1200px; margin: 0 auto 24px;">
            <a href="{{ $seminar['url'] }}" class="small">← {{ __('Retour au programme de la formation') }}</a>
        </div>

        <div class="sem-layout">
            <form method="POST" action="{{ route('seminars.register') }}" novalidate class="sem-main" style="gap: 16px; padding: 28px; border: 1px solid var(--border); border-radius: var(--radius-lg); box-shadow: var(--shadow-sm); background: var(--surface);">
                @csrf
                <x-oic.honeypot />
                <input type="hidden" name="session_id" value="{{ $seminar['id'] }}">
                <h2 class="h3" style="margin: 0; color: var(--bleu); font-family: var(--font-display);">{{ __('Vos coordonnées') }}</h2>
                @if (session('oic_form_sent'))
                    <x-oic.notice tone="succes" :title="__('oic.forms.sent_title')">{{ __('oic.forms.sent', ['reference' => session('oic_form_sent')]) }}</x-oic.notice>
                @endif
                @error('session_id')
                    <p class="oic-field__err caption" style="margin: 0;"><x-oic.icon name="x" :size="14" />{{ $message }}</p>
                @enderror
                <x-oic.form-field :label="__('Nom et prénom')" name="nom" id="sem-nom" autocomplete="name" :value="old('nom')" :error="$errors->first('nom')" required />
                <x-oic.form-field :label="__('Entreprise')" name="entreprise" id="sem-entreprise" autocomplete="organization" :value="old('entreprise')" :error="$errors->first('entreprise')" required />
                <x-oic.form-field :label="__('Profil')" as="select" name="profil" id="sem-profil" :options="\App\Support\Localization::options($profiles)" :value="old('profil')" :error="$errors->first('profil')" />
                <x-oic.form-field :label="__('Adresse e-mail')" type="email" name="email" id="sem-email" autocomplete="email" :value="old('email')" :error="$errors->first('email')" required />
                <x-oic.form-field :label="__('Téléphone')" type="tel" name="telephone" id="sem-telephone" autocomplete="tel" :hint="__('Format : +225 07 00 00 00 00')" :value="old('telephone')" :error="$errors->first('telephone')" />
                <div>
                    <x-oic.button variant="primary" type="submit" icon-right="arrow-right">{{ __('Confirmer mon inscription') }}</x-oic.button>
                </div>
                <p class="caption" style="margin: 0; color: var(--ink-muted);">{{ __('Vous recevrez une confirmation par e-mail, puis une attestation de participation à l’issue de la session.') }}</p>
            </form>

            <aside class="sem-aside" aria-labelledby="sem-recap">
                <p class="eyebrow" style="margin: 0; color: var(--ink-muted); text-transform: uppercase;">{{ __('Formation choisie') }}</p>
                <h2 id="sem-recap" class="h4" style="margin: 0; color: var(--bleu-nuit); font-family: var(--font-display);">{{ $seminar['title'] }}</h2>
                @include('pages.services.partials.seminar-facts', ['seminar' => $seminar])
                @if ($seminar['audience'] !== '')
                    <p class="small" style="margin: 0; color: var(--ink-muted);"><strong>{{ __('Public visé') }} :</strong> {{ $seminar['audience'] }}</p>
                @endif
                <a href="{{ route('services.seminars') }}" class="small">{{ __('Choisir une autre formation') }}</a>
            </aside>
        </div>
    </section>
</div>
@endsection
