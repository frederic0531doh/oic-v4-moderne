{{--
    Layout de la version moderne du site oic.ci.
    - Le conteneur racine porte .th-moderne : active resources/css/oic/theme-moderne.css.
    - L'accueil (AccueilModerne.dc.html) a son propre menu flottant : la vue définit
      @section('hide_header', true) pour ne pas afficher l'en-tête commun.
    - Variables attendues : $active (rubrique du menu), @section('title'), @section('description').
--}}
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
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

    <link rel="icon" href="/favicon.ico" sizes="any">
    <link rel="icon" href="/favicon.svg" type="image/svg+xml">
    <link rel="apple-touch-icon" href="/apple-touch-icon.png">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Jost:wght@300;400;500;600;700&family=Barlow+Condensed:wght@500;600;800&family=Montserrat:wght@300;400;500;600;700&display=swap">

    @vite(['resources/css/app.css', 'resources/js/oic.js'])
    @stack('head')
</head>
<body>
    <div class="th-moderne">
        @unless (View::hasSection('hide_header'))
            <x-oic.header :active="$active ?? 'Accueil'" />
        @endunless

        <main id="contenu">
            @yield('content')
        </main>

        <x-oic.footer />
    </div>
    @stack('scripts')
</body>
</html>
