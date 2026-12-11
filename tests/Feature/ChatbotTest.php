<?php

use App\Models\Article;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Http;

/*
| Chatbot « Assistant virtuel » (x-oic.chatbot, Site\ChatbotController) : widget sur toutes les pages publiques,
| réponses rédigées par un modèle Ollama à partir des seuls documents publics (« Non classifié »).
*/

beforeEach(function () {
    $this->documents = storage_path('framework/testing/chatbot-documents');
    File::ensureDirectoryExists($this->documents);
    File::put($this->documents.'/01-public.txt', "---\ncourt: Site internet\nversion: 2026\nclassification: Non classifié\n---\n\n## Bordereau de Suivi des Cargaisons\nLe BSC se demande en ligne sur la plateforme BSC, avant le chargement de la marchandise au port.\n");
    File::put($this->documents.'/02-interne.txt', "---\ncourt: Note interne\nversion: 2026\nclassification: Usage interne\n---\n\n## Bordereau de Suivi des Cargaisons interne\nLe BSC : chiffres internes réservés au personnel, ne pas diffuser.\n");

    config([
        'oic.chatbot.enabled' => true,
        'oic.chatbot.ollama_url' => 'https://ollama.test',
        'oic.chatbot.api_key' => 'cle-de-test',
        'oic.chatbot.model' => 'modele-test',
        'oic.chatbot.documents' => $this->documents,
        'oic.chatbot.index' => null,
    ]);
});

afterEach(function () {
    File::deleteDirectory($this->documents);
});

/** Réponse d'Ollama en continu : une ligne JSON par morceau. */
function ollamaStream(string ...$chunks): string
{
    return collect($chunks)
        ->map(fn (string $chunk) => json_encode(['message' => ['role' => 'assistant', 'content' => $chunk], 'done' => false]))
        ->push(json_encode(['done' => true]))
        ->implode("\n")."\n";
}

it('shows the chatbot on public pages, in the language of the page', function (string $path, string $locale) {
    $this->get($path)
        ->assertOk()
        ->assertSee('id="oic-chatbot"', false)
        ->assertSee('data-api="'.route('chatbot.messages').'"', false)
        ->assertSee('data-langue="'.$locale.'"', false)
        ->assertSee('.oic-chatbot-present .oic-top{bottom:96px}', false);
})->with([
    'accueil' => ['/', 'fr'],
    'page intérieure' => ['/a-propos/missions-vision', 'fr'],
    'anglais' => ['/en/a-propos/missions-vision', 'en'],
]);

it('shows no chatbot and answers nothing when it is disabled', function () {
    config(['oic.chatbot.enabled' => false]);

    $this->get('/')->assertOk()->assertDontSee('id="oic-chatbot"', false);
    $this->postJson(route('chatbot.messages'), ['message' => 'Bonjour'])->assertNotFound();
});

it('streams the answer written from the public documents only', function () {
    Http::fake(['ollama.test/*' => Http::response(ollamaStream('Le BSC se demande ', 'en ligne.'))]);

    $response = $this->postJson(route('chatbot.messages'), [
        'message' => 'Comment obtenir le BSC ?',
        'historique' => [
            ['role' => 'user', 'content' => 'Bonjour'],
            ['role' => 'assistant', 'content' => 'Bonjour, que puis-je faire pour vous ?'],
        ],
    ]);

    $response->assertOk();
    expect($response->streamedContent())->toBe('Le BSC se demande en ligne.');

    Http::assertSent(function (Request $request) {
        $system = $request['messages'][0]['content'];

        return $request->url() === 'https://ollama.test/api/chat'
            && $request->hasHeader('Authorization', 'Bearer cle-de-test')
            && $request['model'] === 'modele-test'
            && str_contains($system, 'avant le chargement de la marchandise')
            && str_contains($system, config('oic.contact.phone'))
            && ! str_contains($system, 'chiffres internes')
            && collect($request['messages'])->pluck('content')->slice(1)->values()->all() === [
                'Bonjour', 'Bonjour, que puis-je faire pour vous ?', 'Comment obtenir le BSC ?',
            ];
    });
});

it('answers from the published news of the site, read in the database', function () {
    Http::fake(['ollama.test/*' => Http::response(ollamaStream('Le comité s’est réuni à Korhogo.'))]);

    Article::factory()->create([
        'slug' => 'assemblee-generale-a-korhogo',
        'title' => 'Assemblée générale du comité des chargeurs à Korhogo',
        'body' => "## Les difficultés des transporteurs\n\nLes tracasseries routières coûtent entre 150 000 et 200 000 FCFA par mois à chaque poids lourd.",
        'source_name' => 'Agence Ivoirienne de Presse (AIP)',
    ]);
    Article::factory()->draft()->create(['title' => 'Brouillon sur Korhogo', 'body' => 'Tracasseries routières : chiffres non validés.']);
    Article::factory()->create(['title' => '[Compte rendu à rédiger sur Korhogo]']);

    $response = $this->postJson(route('chatbot.messages'), ['message' => 'Combien coûtent les tracasseries routières à Korhogo ?']);

    expect($response->streamedContent())->toBe('Le comité s’est réuni à Korhogo.');

    Http::assertSent(function (Request $request) {
        $system = $request['messages'][0]['content'];

        return str_contains($system, 'entre 150 000 et 200 000 FCFA par mois')
            && str_contains($system, route('news.show', 'assemblee-generale-a-korhogo').' (article repris de : Agence Ivoirienne de Presse (AIP))')
            && ! str_contains($system, 'chiffres non validés')
            && ! str_contains($system, 'Compte rendu à rédiger');
    });
});

it('hides technical details from the visitor when the model fails', function () {
    Http::fake(['ollama.test/*' => Http::response(['error' => 'unauthorized'], 401)]);

    $response = $this->postJson(route('chatbot.messages'), ['message' => 'Comment obtenir le BSC ?']);

    $response->assertOk();
    expect($response->streamedContent())->toBe("\n[[ERREUR]]");
});

it('rejects questions that are too long', function () {
    Http::fake();

    $this->postJson(route('chatbot.messages'), ['message' => str_repeat('a', 1001)])
        ->assertUnprocessable()
        ->assertJsonValidationErrors('message');

    Http::assertNothingSent();
});
