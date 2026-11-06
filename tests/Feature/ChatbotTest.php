<?php

/*
| Chatbot « Assistant virtuel » (x-oic.chatbot) : script servi par l'application Assistant OIC (oic-gpt),
| chargé sur toutes les pages publiques quand OIC_CHATBOT_URL est renseignée.
*/

it('loads the chatbot on public pages, in the language of the page', function (string $path, string $locale) {
    config(['oic.chatbot.url' => 'https://oic-gpt.test/', 'oic.chatbot.version' => '3']);

    $this->get($path)
        ->assertOk()
        ->assertSee('<script src="https://oic-gpt.test/oic-chatbot/oic-chatbot.js?v=3" defer', false)
        ->assertSee('data-langue="'.$locale.'"', false)
        ->assertSee('.oic-chatbot-present .oic-top{bottom:96px}', false);
})->with([
    'accueil' => ['/', 'fr'],
    'page intérieure' => ['/a-propos/missions-vision', 'fr'],
    'anglais' => ['/en/a-propos/missions-vision', 'en'],
]);

it('shows no chatbot when its address is not configured', function () {
    config(['oic.chatbot.url' => null]);

    $this->get('/')
        ->assertOk()
        ->assertDontSee('oic-chatbot.js', false);
});
