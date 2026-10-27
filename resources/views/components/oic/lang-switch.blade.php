{{--
    Sélecteur de langue FR | EN (bloc v-moderne de Header.dc.html, classes .lg .lg-m).
    Liens vers la même page dans chaque langue, paramètres de requête conservés
    (App\Support\Localization::alternates(), comme dans la v3) : fonctionne sans JavaScript.
--}}
@php
    $locale = app()->getLocale();
    $alternates = \App\Support\Localization::alternates();
    $names = ['fr' => 'Français', 'en' => 'English'];
@endphp
<div role="group" aria-label="{{ __('oic.header.lang_label') }}" style="display: inline-flex; margin: 0; padding: 3px; border-radius: 999px; border: 1px solid rgba(255,255,255,.3)">
    @foreach ($alternates as $code => $url)
        <a href="{{ $url }}" hreflang="{{ $code }}" lang="{{ $code }}" @class(['lg', 'lg-m', 'on' => $locale === $code]) aria-label="{{ $names[$code] ?? strtoupper($code) }}" @if ($locale === $code) aria-current="true" @endif>{{ strtoupper($code) }}</a>
    @endforeach
</div>
