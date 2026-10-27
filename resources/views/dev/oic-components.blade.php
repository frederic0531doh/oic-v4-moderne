{{--
    Page de démonstration des composants OIC dans le thème moderne (/_oic/composants, environnement local uniquement).
    Les textes d'exemple viennent des fiches et aperçus du design system (docs/oic/design-system/components/*/preview.html)
    et de config/oic.php ; ce ne sont pas des contenus de production.
--}}
@extends('layouts.oic-moderne')

@section('title', 'Composants (démonstration)')

@php
    $menuItems = collect(config('oic.menu'))->map(fn (array $item, int $i) => [
        'label' => $item['label'],
        'href' => isset($item['route']) ? route($item['route']) : null,
        'active' => $i === 1,
        'title' => $item['title'] ?? null,
        'description' => $item['description'] ?? null,
        'children' => collect($item['children'] ?? [])->map(fn (array $c) => ['label' => $c['label'], 'href' => route($c['route']), 'description' => $c['description']])->all(),
        'featured' => isset($item['featured']) ? [...$item['featured'], 'href' => route($item['featured']['route'])] : null,
    ])->all();
    $footerColumns = collect(config('oic.footer_columns'))->map(fn (array $col) => [
        'title' => $col['title'],
        'links' => collect($col['links'])->map(fn (array $l) => ['label' => $l['label'], 'href' => route($l['route'], $l['params'] ?? [])])->all(),
    ])->all();
    $contact = config('oic.contact');
    $icons = ['arrow-right', 'external-link', 'chevron-down', 'alert', 'info', 'check', 'x', 'clock', 'phone', 'mail', 'map-pin', 'calendar', 'trending-up', 'globe', 'search', 'menu', 'download'];
    $block = 'display: flex; flex-direction: column; gap: 24px; padding: 48px 0; border-top: 1px solid var(--border)';
    $label = 'margin: 0; font-family: \'Barlow Condensed\', sans-serif; font-weight: 600; font-size: 15px; letter-spacing: .16em; text-transform: uppercase; color: #B4500E';
@endphp

@section('content')
    <x-oic.page-head crumb="Développement" title="Composants OIC" lead="Les composants Blade x-oic.* dans le thème moderne : en-tête, bandeau de page et pied de page modernes, puis les 16 composants du design system." :image="asset('images/oic/photos/port-abidjan.jpg')" />

    <section style="padding: 24px 24px 96px; background: var(--surface)">
        <div style="max-width: 1240px; margin: 0 auto">

            <div style="{{ $block }}">
                <p style="{{ $label }}">1 · Button</p>
                <div style="display: flex; flex-wrap: wrap; gap: 12px; align-items: center">
                    <x-oic.button variant="primary">Se connecter</x-oic.button>
                    <x-oic.button variant="accent" icon-right="arrow-right" :href="route('services.sysanev')">Accéder à SYSANEV</x-oic.button>
                    <x-oic.button variant="secondary" icon="download">Télécharger le guide</x-oic.button>
                    <x-oic.button variant="ghost" icon-right="arrow-right">En savoir plus</x-oic.button>
                    <x-oic.button variant="primary" size="sm" :href="config('oic.platforms.bourse_fret')" :external="true">Bourse de Fret</x-oic.button>
                    <x-oic.button variant="primary" size="lg">Se connecter</x-oic.button>
                    <x-oic.button variant="primary" :disabled="true">Se connecter</x-oic.button>
                </div>
                <div style="display: flex; gap: 12px; padding: 24px; border-radius: 22px; background: #061A33">
                    <x-oic.button variant="inverse">Nous contacter</x-oic.button>
                </div>
            </div>

            <div style="{{ $block }}">
                <p style="{{ $label }}">2 · Badge</p>
                <div style="display: flex; flex-wrap: wrap; gap: 12px">
                    <x-oic.badge tone="info">BSC · En cours de traitement</x-oic.badge>
                    <x-oic.badge tone="succes">DUT · Traité</x-oic.badge>
                    <x-oic.badge tone="attente">Ticket · En attente</x-oic.badge>
                    <x-oic.badge tone="danger">Rejeté</x-oic.badge>
                    <x-oic.badge tone="neutre">Brouillon</x-oic.badge>
                    <x-oic.badge tone="info" :icon="false">Sans icône</x-oic.badge>
                </div>
            </div>

            <div style="{{ $block }}">
                <p style="{{ $label }}">3 · Icon</p>
                <div style="display: flex; flex-wrap: wrap; gap: 20px; color: #065495">
                    @foreach ($icons as $icon)
                        <span style="display: inline-flex; flex-direction: column; align-items: center; gap: 6px; width: 88px; font-size: 12px; color: var(--ink-muted)"><x-oic.icon :name="$icon" :size="24" style="color: #065495" />{{ $icon }}</span>
                    @endforeach
                </div>
            </div>

            <div style="{{ $block }}">
                <p style="{{ $label }}">4 · SectionTitle</p>
                <x-oic.section-title number="1" strong="Nos" light="services">Des outils numériques pour simplifier les opérations des chargeurs, importateurs et exportateurs.</x-oic.section-title>
                <div style="padding: 48px 32px; border-radius: 22px; background: #061A33">
                    <x-oic.section-title number="2" strong="Chiffres" light="clés" :inverse="true" />
                </div>
            </div>

            <div style="{{ $block }}">
                <p style="{{ $label }}">5 · FlagLine</p>
                <x-oic.flag-line />
                <x-oic.flag-line width="240px" align="center" />
            </div>

            <div style="{{ $block }}">
                <p style="{{ $label }}">6 · NavBar (méga-menu du design system ; le site utilise x-oic.header)</p>
                <x-oic.nav-bar :logo-src="asset('images/oic/logos/oic-logo.svg')" :items="$menuItems" lang="FR" :home-href="route('home')" />
            </div>

            <div style="{{ $block }}">
                <p style="{{ $label }}">7 · Hero</p>
                <x-oic.hero :pattern-src="asset('images/oic/motifs/motif-transports-blanc.svg')" :slides="3" eyebrow="Office Ivoirien des Chargeurs" title="L’OIC, catalyseur d’une logistique nationale moderne et durable," subtitle="au service des chargeurs et de la compétitivité de la Côte d’Ivoire.">
                    <x-oic.button variant="accent" icon-right="arrow-right">Découvrir nos services</x-oic.button>
                </x-oic.hero>
            </div>

            <div style="{{ $block }}">
                <p style="{{ $label }}">8 · ServiceCard</p>
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 24px">
                    <x-oic.service-card sigle="BSC" title="Bordereau de Suivi de Cargaison" description="Document permettant de suivre et d’autoriser l’importation de marchandises." link-label="Se connecter" :href="config('oic.platforms.bsc')" :external="true" />
                    <x-oic.service-card sigle="DUT" title="Document Unique de Transport" description="Document unifiant les informations requises pour le transport des marchandises." link-label="Se connecter" :href="config('oic.platforms.dut')" :external="true" />
                    <x-oic.service-card sigle="FRET" title="Bourse de Fret" description="Mise en relation des chargeurs et des transporteurs routiers." link-label="Accéder à la plateforme" :href="config('oic.platforms.bourse_fret')" :external="true" />
                </div>
            </div>

            <div style="{{ $block }}">
                <p style="{{ $label }}">9 · NewsCard (exemples du design system)</p>
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 24px; align-items: start">
                    <x-oic.news-card :placeholder-src="asset('images/oic/logos/oic-filigrane.svg')" category="Communiqué" date="10 avril 2024" title="Lancement d’un nouveau service numérique" excerpt="Nous sommes heureux d’annoncer le lancement de notre nouvelle plateforme dédiée aux chargeurs." />
                    <div style="display: grid; gap: 12px">
                        <x-oic.news-card layout="row" :placeholder-src="asset('images/oic/logos/oic-filigrane.svg')" category="Événement" date="22 mars 2024" title="Conférence annuelle au Port d’Abidjan" />
                        <x-oic.news-card layout="row" :image="asset('images/oic/photos/port-grue.jpg')" category="Actualité" date="12 mars 2024" title="Expansion de la capacité de stockage" />
                    </div>
                </div>
            </div>

            <div style="{{ $block }}">
                <p style="{{ $label }}">10 · StatTile</p>
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 24px">
                    <x-oic.stat-tile value="1969" label="Création par la loi n° 69-240 du 9 juin 1969" />
                    <x-oic.stat-tile value="2" unit="délégations" label="San Pedro et Bouaké" />
                    <x-oic.stat-tile value="23" unit="antennes" label="Antennes de l’OIC" />
                </div>
                <div style="padding: 32px; border-radius: 22px; background: #061A33">
                    <x-oic.stat-tile :inverse="true" value="1968" label="CNUCED de New Delhi, à l’origine des conseils de chargeurs" />
                </div>
            </div>

            <div style="{{ $block }}">
                <p style="{{ $label }}">11 · Timeline (exemple du design system)</p>
                <x-oic.timeline :items="[
                    ['year' => '1968', 'title' => 'CNUCED à New Delhi', 'text' => 'La conférence souligne le rôle des transports maritimes dans le développement.'],
                    ['year' => '1969', 'title' => 'Création du CIC', 'text' => 'Loi n° 69-240 du 9 juin 1969 : naissance du Conseil Ivoirien des Chargeurs.', 'highlight' => true],
                    ['year' => 'Puis', 'title' => 'Le CIC devient l’OIC', 'text' => 'Office Ivoirien des Chargeurs.'],
                    ['year' => '2025', 'title' => 'Refonte numérique', 'text' => 'Nouveau site et application mobile.'],
                ]" />
            </div>

            <div style="{{ $block }}">
                <p style="{{ $label }}">12 · CircleFrame</p>
                <x-oic.circle-frame :src="asset('images/oic/photos/multimodal-fleuve.jpg')" alt="" :size="280" />
            </div>

            <div style="{{ $block }}">
                <p style="{{ $label }}">13 · Quote (exemple du design system)</p>
                <x-oic.quote author="Lindon Leader" role="Designer">En terme de design, il y a selon moi deux choses essentielles : la simplicité et la clarté.</x-oic.quote>
            </div>

            <div style="{{ $block }}">
                <p style="{{ $label }}">14 · Notice</p>
                <x-oic.notice title="Ces règles s’adressent à tous nos partenaires"><p style="margin: 0">En cas de difficulté, nous vous invitons à prendre contact avec la Direction de la Communication.</p></x-oic.notice>
                <x-oic.notice tone="attente" title="Maintenance programmée"><p style="margin: 0">La plateforme BSC sera indisponible le samedi de 22 h à 2 h.</p></x-oic.notice>
                <x-oic.notice tone="succes" title="Votre ticket a été créé"><p style="margin: 0">Référence TCK-2025-0412. Un agent vous répond sous 48 h.</p></x-oic.notice>
                <x-oic.notice tone="danger" title="Rejeté" />
            </div>

            <div style="{{ $block }}">
                <p style="{{ $label }}">15 · FormField</p>
                <form action="#" onsubmit="return false" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 20px">
                    <x-oic.form-field label="Raison sociale" name="demo_raison" :required="true" placeholder="Ex. : Société Ivoirienne de Négoce" />
                    <x-oic.form-field label="Objet de la demande" name="demo_objet" as="select" :options="['Bordereau de Suivi de Cargaison (BSC)', 'Document Unique de Transport (DUT)', 'Séminaire de formation', 'Autre']" />
                    <x-oic.form-field label="Adresse e-mail" name="demo_email" type="email" :required="true" value="contact@exemple" error="Saisissez une adresse e-mail valide, par exemple nom@entreprise.ci" />
                    <x-oic.form-field label="Numéro BSC" name="demo_bsc" hint="Il figure en haut à droite de votre bordereau." />
                    <x-oic.form-field label="Message" name="demo_message" as="textarea" placeholder="Décrivez votre demande" style="grid-column: 1 / -1" />
                </form>
            </div>

            <div style="{{ $block }}">
                <p style="{{ $label }}">16 · Footer (pied de page du design system ; le site utilise x-oic.footer, ci-dessous)</p>
                <x-oic.ds-footer :logo-src="asset('images/oic/logos/oic-logo-blanc.svg')" :contact="['address' => $contact['address'].' — '.$contact['postal'], 'phone' => $contact['phone'], 'email' => $contact['email']]" :columns="$footerColumns" legal="© 2026 Office Ivoirien des Chargeurs (OIC) · SA au capital de 752 740 000 FCFA · Certifié ISO 9001 et ISO 27001" />
            </div>

        </div>
    </section>
@endsection
