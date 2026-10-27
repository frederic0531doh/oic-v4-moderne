{{--
    Transparence — version moderne. Source : docs/oic/maquette/Transparence.dc.html, habillée par theme-moderne.css.
    Contenus : config/oic-content.php (« transparency », repris de la v3), via PageController@transparency.
    Styles : resources/css/oic/pages/institution.css.
    Seules ISO 9001 et ISO 27001 sont des certifications (AFNOR) ; ISO 37001 est cité comme référentiel de la politique de bonne gouvernance.

    Vidéo du code d'éthique (v3, « transparency.ethics_video ») : lecteur x-oic.video, sous le texte « Éthique et signalement ».
    Signalement : POST vers ethics.store (EthicsReportRequest : champ piège, limitation de débit, pièce jointe PDF/image ≤ 5 Mo).
    Anonyme par défaut : tant que la case est cochée, les champs d'identité sont masqués (CSS :has(), sans JavaScript)
    et désactivés par Alpine (ils ne sont pas envoyés ; la règle exclude_if les écarte aussi côté serveur).
    Le signalement est enregistré (FormController, pièce jointe sur le disque privé, sans identité si « anonyme ») ;
    le message de succès affiche le numéro de référence renvoyé dans session('ethics_sent').
--}}
@extends('layouts.oic-moderne')

@section('title', __('Transparence'))
@section('description', __('Rapports annuels, rapport de responsabilité sociétale, certifications et dispositif d’éthique : l’OIC rend compte de sa gestion et de sa performance.'))

@section('content')
<div class="pg" style="font-family: var(--font-body); color: var(--ink); background: var(--surface);">
    <x-oic.page-head
        :crumb="__('Transparence')"
        :title="__('Transparence')"
        :lead="__('Rapports annuels, rapport de responsabilité sociétale, certifications et dispositif d’éthique : l’OIC rend compte de sa gestion et de sa performance.')"
    />

    <section style="padding: 56px 24px;">
        <div style="max-width: 1200px; margin: 0 auto; display: grid; grid-template-columns: repeat(auto-fit, minmax(min(340px, 100%), 1fr)); gap: 24px;">
            <article style="padding: 28px; border: 1px solid var(--border); border-radius: var(--radius-lg); display: flex; flex-direction: column; gap: 12px;">
                <span class="eyebrow" style="color: var(--ink-muted); text-transform: uppercase;">{{ __('Rapports') }}</span>
                <h2 class="h3" style="margin: 0; color: var(--bleu); font-family: var(--font-display);">{{ __('Rapports annuels') }}</h2>
                <ul style="list-style: none; margin: 0; padding: 0; display: flex; flex-direction: column; gap: 8px;">
                    @foreach ($annualReports as $report)
                        <li style="display: flex; justify-content: space-between;"><span class="small">{{ $report['title'] }}</span><a href="{{ $report['url'] }}" class="caption">{{ __('PDF') }}<span class="oic-sr"> — {{ $report['title'] }}</span></a></li>
                    @endforeach
                </ul>
            </article>
            <article style="padding: 28px; border: 1px solid var(--border); border-radius: var(--radius-lg); display: flex; flex-direction: column; gap: 12px;">
                <span class="eyebrow" style="color: var(--ink-muted); text-transform: uppercase;">{{ __('RSE · GRI') }}</span>
                <h2 class="h3" style="margin: 0; color: var(--bleu); font-family: var(--font-display);">{{ __('Rapport de responsabilité sociétale') }}</h2>
                <p class="small" style="margin: 0;">{{ __('Établi selon les bonnes pratiques de la Global Reporting Initiative : fondamentaux de l’engagement sociétal, avancées de l’année écoulée et état de conformité légale, environnementale, sociale et sociétale.') }}</p>
                <a href="{{ $csrReportUrl }}" class="oic-btn oic-btn--primary oic-btn--sm button" style="align-self: flex-start;">{{ __('Télécharger le rapport [année]') }}</a>
            </article>
            <article id="certifications" style="padding: 28px; border: 1px solid var(--border); border-radius: var(--radius-lg); display: flex; flex-direction: column; gap: 12px;">
                <span class="eyebrow" style="color: var(--ink-muted); text-transform: uppercase;">{{ __('Certifications') }}</span>
                <h2 class="h3" style="margin: 0; color: var(--bleu); font-family: var(--font-display);">{{ __('Certifié ISO 9001 et ISO 27001') }}</h2>
                <div style="display: flex; gap: 16px; align-items: center;">
                    @foreach ($certifications as $logo)
                        <img src="{{ $logo['src'] }}" alt="{{ $logo['alt'] }}" style="width: 88px; height: auto;">
                    @endforeach
                </div>
                <p class="small" style="margin: 0;">{{ __('Deux certifications délivrées par AFNOR Certification : qualité (ISO 9001) et sécurité de l’information (ISO 27001). Le périmètre figure dans les certificats. Un diagnostic de performance globale et durable est réalisé chaque année depuis janvier 2018.') }}</p>
                <x-oic.button variant="secondary" size="sm" :href="$afnorUrl" :external="true" style="align-self: flex-start;">{{ __('Certificats AFNOR') }}</x-oic.button>
            </article>
        </div>
    </section>

    <section id="signalement" style="padding: 72px 24px; background: var(--surface-alt);">
        <div style="max-width: 1200px; margin: 0 auto; display: flex; flex-wrap: wrap; gap: 48px; align-items: flex-start;">
            <div style="flex: 1 1 420px; min-width: 0; display: flex; flex-direction: column; gap: 18px;">
                <x-oic.section-title :strong="__('Éthique')" :light="__('et signalement')" />
                <p class="body" style="margin: 0;">{{ __('Le code d’éthique et de conduite de l’OIC décline ses sept valeurs. Le Comité d’éthique veille à leur respect et traite en toute indépendance les signalements et remontées d’alerte.') }}</p>
                <p class="body" style="margin: 0;">{{ __('La politique de bonne gouvernance (ISO 37001) engage l’OIC à des services transparents et équitables, au respect des intérêts de chaque partie et à une gestion conforme des flux financiers.') }}</p>
                <a href="{{ $ethicsCodeUrl }}" class="oic-btn oic-btn--secondary oic-btn--md button" style="align-self: flex-start;">{{ __('Lire le code d’éthique (PDF)') }}</a>
                {{-- Ajout (v3) : vidéo de présentation du code d'éthique et de conduite. --}}
                <x-oic.video :src="$ethicsVideo['src']" :title="$ethicsVideo['title']" :duration="$ethicsVideo['duration'] ?? null" :poster="$ethicsVideo['poster'] ?? null" :captions="$ethicsVideo['captions'] ?? null" style="margin-top: 8px;" />
            </div>

            <form method="POST" action="{{ route('ethics.store') }}" enctype="multipart/form-data" novalidate class="pg-ethics"
                  x-data="{ anonymous: @js($isAnonymous) }"
                  style="position: relative; flex: 1 1 520px; min-width: 0; display: flex; flex-direction: column; gap: 16px; padding: 28px; background: var(--surface); border-radius: var(--radius-lg); border: 1px solid var(--border);">
                @csrf
                <x-oic.honeypot />
                <h2 class="h3" style="margin: 0; color: var(--bleu-nuit); font-family: var(--font-display);">{{ __('Signaler un manquement') }}</h2>
                @if (session('ethics_sent'))
                    <x-oic.notice tone="succes" :title="__('oic.forms.ethics_sent_title')">{{ __('oic.forms.ethics_sent', ['reference' => session('ethics_sent')]) }}</x-oic.notice>
                @endif
                @if ($errors->any())
                    <x-oic.notice tone="danger" :title="__('Le signalement n’a pas été envoyé')">{{ __('Corrigez les champs signalés ci-dessous.') }}</x-oic.notice>
                @endif
                <x-oic.notice :title="__('Confidentiel')">{{ __('Votre signalement est transmis uniquement au Comité d’éthique. Vous pouvez rester anonyme.') }}</x-oic.notice>
                <label for="tr-anonyme" class="small" style="display: flex; gap: 10px; align-items: center;"><input type="checkbox" id="tr-anonyme" name="anonyme" value="1" x-model="anonymous" @checked($isAnonymous)> {{ __('Je souhaite rester anonyme') }}</label>
                <div class="pg-identity">
                    <x-oic.form-field :label="__('Nom et prénom')" name="nom" id="tr-nom" autocomplete="name" :value="$isAnonymous ? null : old('nom')" :error="$errors->first('nom')" x-bind:disabled="anonymous" />
                    <x-oic.form-field :label="__('E-mail ou téléphone')" name="contact" id="tr-contact" :value="$isAnonymous ? null : old('contact')" :error="$errors->first('contact')" x-bind:disabled="anonymous" />
                </div>
                <x-oic.form-field :label="__('Nature du signalement')" as="select" name="nature" id="tr-nature" :options="\App\Support\Localization::options($reportKinds)" :value="old('nature')" :error="$errors->first('nature')" />
                <x-oic.form-field :label="__('Description des faits')" as="textarea" name="description" id="tr-description" :value="old('description')" :error="$errors->first('description')" required />
                <x-oic.form-field :label="__('Pièce jointe')" type="file" name="piece_jointe" id="tr-piece" accept=".pdf,.jpg,.jpeg,.png,application/pdf,image/jpeg,image/png" :hint="__('PDF ou image, 5 Mo maximum.')" :error="$errors->first('piece_jointe')" />
                <x-oic.button variant="primary" type="submit">{{ __('Envoyer au Comité d’éthique') }}</x-oic.button>
            </form>
        </div>
    </section>
</div>
@endsection
