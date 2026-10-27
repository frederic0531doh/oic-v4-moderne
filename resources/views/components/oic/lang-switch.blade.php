{{--
    Sélecteur de langue FR | EN (bloc v-moderne de Header.dc.html, classes .lg .lg-m).
    Formulaire POST vers route('locale.switch') : fonctionne sans JavaScript.
--}}
@php
    $locale = app()->getLocale();
@endphp
<form method="POST" action="{{ route('locale.switch') }}" role="group" aria-label="{{ __('oic.header.lang_label') }}" style="display: inline-flex; margin: 0; padding: 3px; border-radius: 999px; border: 1px solid rgba(255,255,255,.3)">
    @csrf
    <button type="submit" name="locale" value="fr" @class(['lg', 'lg-m', 'on' => $locale === 'fr']) aria-pressed="{{ $locale === 'fr' ? 'true' : 'false' }}" lang="fr">FR</button>
    <button type="submit" name="locale" value="en" @class(['lg', 'lg-m', 'on' => $locale === 'en']) aria-pressed="{{ $locale === 'en' ? 'true' : 'false' }}" lang="en">EN</button>
</form>
