{{--
    Layout de la version moderne du site oic.ci.
    - Le conteneur racine porte .th-moderne : active resources/css/oic/theme-moderne.css.
    - L'accueil (AccueilModerne.dc.html) a son propre menu flottant : la vue définit
      @section('hide_header', true) pour ne pas afficher l'en-tête commun.
    - Variables attendues : $active (rubrique du menu), @section('title'), @section('description'),
      @section('canonical') facultative (URL canonique, par défaut l'adresse de la page).
--}}
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>

    <script async src="https://www.googletagmanager.com/gtm.js?id=GTM-MKMP9CRB"></script>
    <script>
        window.dataLayer = window.dataLayer || [];

        function gtag() {
            dataLayer.push(arguments);
        }
        gtag('js', new Date());
    </script>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>
        @hasSection('title')
            @yield('title') —
        @endif
        {{ __('oic.site_name') }} (OIC)
    </title>
    @hasSection('description')
        <meta name="description" content="@yield('description')">
    @endif
    {{-- Versions linguistiques de la page (comme la v3) : /… en français, /en/… en anglais. --}}
    @php($alternates = \App\Support\Localization::alternates())
    {{-- Article repris d'un média : la vue définit @section('canonical') avec l'URL de la source. --}}
    <link rel="canonical" href="@hasSection('canonical')@yield('canonical')@else{{ $alternates[app()->getLocale()] ?? url()->current() }}@endif">
    @foreach ($alternates as $alternateLocale => $alternateUrl)
        <link rel="alternate" hreflang="{{ $alternateLocale }}" href="{{ $alternateUrl }}">
    @endforeach
    <link rel="alternate" hreflang="x-default" href="{{ $alternates[\App\Support\Localization::DEFAULT] }}">

    <link rel="icon" href="{{ asset('images/oic/logos/oic-mark.svg') }}" type="image/svg+xml">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css2?family=Jost:wght@300;400;500;600;700&family=Barlow+Condensed:wght@500;600;800&family=Montserrat:wght@300;400;500;600;700&display=swap">

    @vite(['resources/css/app.css', 'resources/js/oic.js'])
    @stack('head')
</head>

<body>
    <div class="th-moderne">
        @unless (View::hasSection('hide_header'))
            <x-oic.header :active="$active ?? 'Accueil'" />
        @endunless

        <main id="contenu" tabindex="-1">
            @yield('content')
        </main>

        <x-oic.footer />
        <x-oic.back-to-top />
    </div>
    <x-oic.chatbot />
    @stack('scripts')
</body>

</html>
