{{--
    Chatbot — « Assistant virtuel » de l'Office Ivoirien des Chargeurs, flottant en bas à droite (inclus par layouts/oic-moderne).
    Interface : resources/js/oic-chatbot.js (Shadow DOM, styles resources/css/oic/chatbot.css), en français ou en anglais
    selon la langue de la page. Réponses : route chatbot.messages (Site\ChatbotController), à partir des seuls documents
    publics de resources/chatbot/documents ; aucune conversation n'est gardée sur le serveur.
    Désactivé (OIC_CHATBOT=false) : rien n'est affiché.
    Le bouton « Revenir en haut » (x-oic.back-to-top) remonte pour laisser la place au bouton du chatbot.
--}}
@if (config('oic.chatbot.enabled'))
    <style>
        .oic-chatbot-present .oic-top{bottom:96px}
        @media (max-width:560px){.oic-chatbot-present .oic-top{bottom:84px}}
    </style>
    <div id="oic-chatbot"
        data-api="{{ route('chatbot.messages') }}"
        data-langue="{{ app()->getLocale() }}"
        data-logo="{{ asset('images/oic/logos/oic-mark.svg') }}"
        data-telephone="{{ config('oic.contact.phone') }}"
        data-question-max="{{ config('oic.chatbot.question_max') }}"
        data-jeton="{{ csrf_token() }}"></div>
    @vite('resources/js/oic-chatbot.js')
@endif
