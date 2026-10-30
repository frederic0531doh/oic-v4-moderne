{{--
    Séminaires & formations — version moderne. Source : docs/oic/maquette/Seminaires.dc.html, habillée par theme-moderne.css.
    Contenus : sessions en base (Seminar::toPresentation()), profils et supports dans config/oic-content.php (« seminars »),
    via ServiceController@seminars. Styles : resources/css/oic/pages/services.css.
    Choix de la session : Alpine (équivalent de this.state.picked) ; la session choisie est transmise par le champ caché
    session_id. Sans JavaScript, la première session (ou celle déjà envoyée) reste sélectionnée.
    Inscription : POST vers seminars.register (SeminarRegistrationRequest, champ piège, limitation de débit) ;
    la demande est enregistrée (FormController) et son numéro revient dans session('oic_form_sent'), comme dans la v3.
    Sessions : base de données (administration › Séminaires), publiées et à venir ; sans session, le message de la v3
    « Aucune session n’est programmée pour le moment. » remplace la liste et le formulaire.
--}}
@extends('layouts.oic-moderne')

@section('title', __('Séminaires & formations'))
@section('description', __('L’OIC encadre les chargeurs et renforce leurs capacités par la formation continue, des ateliers et des colloques sur le commerce international, la logistique et le management.'))

@php
    $ids = array_column($sessions, 'id');
    $picked = array_search(old('session_id'), $ids, true);
    $picked = $picked === false ? 0 : $picked;
@endphp

@section('content')
<div class="svc" style="font-family: var(--font-body); color: var(--ink); background: var(--surface);">
    <x-oic.page-head
        :crumb="__('Services')"
        :title="__('Séminaires & formations')"
        :lead="__('L’OIC encadre les chargeurs et renforce leurs capacités par la formation continue, des ateliers et des colloques sur le commerce international, la logistique et le management.')"
        :image="asset('images/oic/photos/seminaire-formation.jpg')"
    />

    <section style="padding: 64px 24px;">
        @if ($sessions === [])
        <div style="max-width: 1200px; margin: 0 auto; display: flex; flex-direction: column; gap: 20px;">
            <x-oic.section-title :strong="__('Prochaines')" :light="__('sessions')" />
            <p class="body" style="margin: 0; color: var(--ink-muted);">{{ __('Aucune session n’est programmée pour le moment.') }}</p>
        </div>
        @else
        <div x-data="{ picked: {{ $picked }}, sessions: @js(array_map(fn ($s) => ['id' => $s['id'], 'title' => $s['title']], $sessions)) }" style="max-width: 1200px; margin: 0 auto; display: flex; flex-wrap: wrap; gap: 40px; align-items: flex-start;">
            <div style="flex: 1 1 620px; min-width: 0; display: flex; flex-direction: column; gap: 20px;">
                <x-oic.section-title :strong="__('Prochaines')" :light="__('sessions')">{{ __('Choisissez une session pour vous inscrire.') }}</x-oic.section-title>
                @foreach ($sessions as $i => $s)
                    <article @class(['sem-card', 'on' => $i === $picked]) :class="{ on: picked === {{ $i }} }" style="display: flex; flex-wrap: wrap; gap: 20px; align-items: flex-start; padding: 20px; border-radius: var(--radius-lg); background: var(--surface);">
                        <div style="flex: none; width: 88px; text-align: center; padding: 10px 0; border-radius: var(--radius-md); background: var(--bleu-brume);">
                            <p class="caption" style="margin: 0; color: var(--bleu); text-transform: uppercase;">{{ $s['month'] }}</p>
                            <p class="stat" style="margin: 0; color: var(--bleu); font-family: var(--font-condensed); font-size: 36px; line-height: 40px;">{{ $s['day'] }}</p>
                        </div>
                        <div style="flex: 1 1 auto; min-width: 0; display: flex; flex-direction: column; gap: 6px;">
                            <span class="eyebrow" style="color: var(--ink-muted); text-transform: uppercase;">{{ $s['kind'] }} · {{ $s['place'] }}</span>
                            <h3 class="h4" style="margin: 0; color: var(--bleu-nuit); font-family: var(--font-display);">{{ $s['title'] }}</h3>
                            <p class="small" style="margin: 0; color: var(--ink-muted);">{{ $s['audience'] }}</p>
                        </div>
                        <button type="button" @click="picked = {{ $i }}"
                                aria-pressed="{{ $i === $picked ? 'true' : 'false' }}" :aria-pressed="picked === {{ $i }} ? 'true' : 'false'"
                                class="oic-btn oic-btn--secondary oic-btn--sm button" style="align-self: center;"><span x-text="picked === {{ $i }} ? @js(__('Sélectionnée')) : @js(__('Choisir'))">{{ $i === $picked ? __('Sélectionnée') : __('Choisir') }}</span><span class="oic-sr"> : {{ $s['title'] }}</span></button>
                    </article>
                @endforeach
                @if (collect($sessions)->contains('dated', false))
                    <p class="caption" style="margin: 0; color: var(--ink-muted);">{{ __('[Calendrier et lieux à fournir par la DACCSL]') }}</p>
                @endif
            </div>

            <form method="POST" action="{{ route('seminars.register') }}" novalidate style="position: relative; flex: 1 1 380px; min-width: 0; display: flex; flex-direction: column; gap: 16px; padding: 28px; border: 1px solid var(--border); border-radius: var(--radius-lg); box-shadow: var(--shadow-sm); background: var(--surface);">
                @csrf
                <x-oic.honeypot />
                <h2 class="h3" style="margin: 0; color: var(--bleu); font-family: var(--font-display);">{{ __('Inscription') }}</h2>
                @if (session('oic_form_sent'))
                    <x-oic.notice tone="succes" :title="__('oic.forms.sent_title')">{{ __('oic.forms.sent', ['reference' => session('oic_form_sent')]) }}</x-oic.notice>
                @endif
                <input type="hidden" name="session_id" value="{{ $ids[$picked] }}" :value="sessions[picked].id">
                <div style="padding: 12px 16px; border-radius: var(--radius-md); background: var(--surface-alt);" aria-live="polite">
                    <p class="caption" style="margin: 0; color: var(--ink-muted);">{{ __('Session choisie') }}</p>
                    <p class="body-strong" style="margin: 2px 0 0; color: var(--bleu-nuit);" x-text="sessions[picked].title">{{ $sessions[$picked]['title'] }}</p>
                </div>
                @error('session_id')
                    <p class="oic-field__err caption" style="margin: 0;"><x-oic.icon name="x" :size="14" />{{ $message }}</p>
                @enderror
                <x-oic.form-field :label="__('Nom et prénom')" name="nom" id="sem-nom" autocomplete="name" :value="old('nom')" :error="$errors->first('nom')" required />
                <x-oic.form-field :label="__('Entreprise')" name="entreprise" id="sem-entreprise" autocomplete="organization" :value="old('entreprise')" :error="$errors->first('entreprise')" required />
                <x-oic.form-field :label="__('Profil')" as="select" name="profil" id="sem-profil" :options="\App\Support\Localization::options($profiles)" :value="old('profil')" :error="$errors->first('profil')" />
                <x-oic.form-field :label="__('Adresse e-mail')" type="email" name="email" id="sem-email" autocomplete="email" :value="old('email')" :error="$errors->first('email')" required />
                <x-oic.form-field :label="__('Téléphone')" type="tel" name="telephone" id="sem-telephone" autocomplete="tel" :hint="__('Format : +225 07 00 00 00 00')" :value="old('telephone')" :error="$errors->first('telephone')" />
                <x-oic.button variant="primary" type="submit" icon-right="arrow-right">{{ __('Confirmer mon inscription') }}</x-oic.button>
                <p class="caption" style="margin: 0; color: var(--ink-muted);">{{ __('Vous recevrez une confirmation par e-mail, puis une attestation de participation à l’issue de la session.') }}</p>
            </form>
        </div>
        @endif
    </section>

    <section style="padding: 64px 24px; background: var(--surface-alt);">
        <div style="max-width: 1200px; margin: 0 auto; display: flex; flex-direction: column; gap: 24px;">
            <x-oic.section-title :strong="__('Supports')" :light="__('à télécharger')" />
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(min(300px, 100%), 1fr)); gap: 16px;">
                @foreach ($materials as $m)
                    {{-- Supports à fournir par l'OIC : le lien mène au Centre de documentation. --}}
                    <a href="{{ route('resources.docs') }}" style="display: flex; gap: 12px; align-items: center; padding: 18px; background: var(--surface); border-radius: var(--radius-md); text-decoration: none; color: var(--ink);"><span class="caption" style="padding: 4px 8px; border-radius: var(--radius-sm); background: var(--bleu-brume); color: var(--bleu);">{{ $m['format'] }}</span><span class="small">{{ $m['name'] }}</span></a>
                @endforeach
            </div>
        </div>
    </section>
</div>
@endsection
