{{--
    Chatbot — « Assistant virtuel » de l'Office Ivoirien des Chargeurs, flottant en bas à droite (inclus par layouts/oic-moderne).
    Le script et les réponses viennent de l'application Assistant OIC (config oic.chatbot.url, variable OIC_CHATBOT_URL) :
    elle ne consulte que les documents publics et ne garde aucune conversation. Interface isolée (Shadow DOM),
    en français ou en anglais selon la langue de la page. Sans adresse configurée, rien n'est affiché.
    Le bouton « Revenir en haut » (x-oic.back-to-top) remonte pour laisser la place au bouton du chatbot.
--}}
@if ($chatbotUrl = rtrim((string) config('oic.chatbot.url'), '/'))
    <style>
        .oic-chatbot-present .oic-top{bottom:96px}
        @media (max-width:560px){.oic-chatbot-present .oic-top{bottom:84px}}
    </style>
    <script src="{{ $chatbotUrl }}/oic-chatbot/oic-chatbot.js?v={{ config('oic.chatbot.version') }}" defer
        data-langue="{{ app()->getLocale() }}"
        data-logo="{{ asset('images/oic/logos/oic-mark.svg') }}"></script>
@endif
