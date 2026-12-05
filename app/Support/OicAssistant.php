<?php

namespace App\Support;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;
use RuntimeException;

/**
 * Rédaction des réponses du chatbot « Assistant virtuel » par un modèle Ollama (local ou Ollama Cloud),
 * reçues morceau par morceau. Reprise de l'Assistant OIC (oic-gpt), réglages dans config('oic.chatbot').
 */
class OicAssistant
{
    public function __construct(
        private string $url,
        private string $model,
        private int $timeout,
        private int $context,
        private string $instructions,
        private ?string $apiKey = null,
        private string $keepAlive = '-1',
    ) {}

    /**
     * @throws RuntimeException si le fichier de consignes est introuvable
     */
    public static function fromConfig(): self
    {
        $file = (string) config('oic.chatbot.instructions');
        if (! is_file($file)) {
            throw new RuntimeException("Le fichier de consignes du chatbot est introuvable : {$file}");
        }

        // Coordonnées du siège (modifiables dans l'administration, voir App\Support\OicDirectory)
        $instructions = strtr((string) file_get_contents($file), [
            '{phone}' => (string) config('oic.contact.phone'),
            '{email}' => (string) config('oic.contact.email'),
        ]);

        return new self(
            rtrim((string) config('oic.chatbot.ollama_url'), '/'),
            (string) config('oic.chatbot.model'),
            (int) config('oic.chatbot.timeout'),
            (int) config('oic.chatbot.context'),
            $instructions,
            config('oic.chatbot.api_key') ?: null,
            (string) config('oic.chatbot.keep_alive'),
        );
    }

    /**
     * @param  array<int, array{role: string, content: string}>  $messages  conversation, la nouvelle question en dernier
     * @param  callable(string): bool  $onChunk  reçoit chaque morceau de texte ; renvoie false pour arrêter
     * @param  array<int, array{short: string, section: string, version: string, note: string, text: string}>  $excerpts  passages trouvés par OicDocumentSearch
     *
     * @throws RuntimeException quand le modèle ne répond pas ou renvoie une erreur
     */
    public function answer(array $messages, callable $onChunk, array $excerpts): void
    {
        array_unshift($messages, ['role' => 'system', 'content' => $this->systemPrompt($excerpts)]);

        $request = Http::withOptions(['stream' => true])
            ->connectTimeout(10)
            ->timeout($this->timeout);
        if ($this->apiKey) {
            $request = $request->withToken($this->apiKey);
        }

        $body = [
            'model' => $this->model,
            'messages' => $messages,
            'stream' => true,
            'think' => false,
            'options' => [
                'num_ctx' => $this->context,
                'temperature' => 0.2, // réponses factuelles, peu d'invention
            ],
        ];
        if (! $this->apiKey) {
            $body['keep_alive'] = is_numeric($this->keepAlive) ? (int) $this->keepAlive : $this->keepAlive;
        }

        try {
            $response = $request->post($this->url.'/api/chat', $body);
        } catch (ConnectionException $e) {
            throw new RuntimeException("Ollama ne répond pas à l'adresse {$this->url} : ".$e->getMessage(), previous: $e);
        }

        if ($response->failed()) {
            throw new RuntimeException("Ollama a renvoyé une erreur (code {$response->status()}, modèle {$this->model}).");
        }

        // Ollama envoie une ligne JSON par morceau : {"message":{"content":"..."},"done":false}
        $stream = $response->toPsrResponse()->getBody();
        $buffer = '';
        while (! $stream->eof()) {
            $buffer .= $stream->read(1024);
            while (($position = strpos($buffer, "\n")) !== false) {
                $line = json_decode(substr($buffer, 0, $position), true);
                $buffer = substr($buffer, $position + 1);
                if (isset($line['error'])) {
                    throw new RuntimeException('Erreur du modèle : '.$line['error']);
                }
                $text = $line['message']['content'] ?? '';
                if ($text !== '' && $onChunk($text) === false) {
                    return;
                }
            }
        }
    }

    /**
     * Consignes, puis passages utiles des documents publics.
     *
     * @param  array<int, array{short: string, section: string, version: string, note: string, text: string}>  $excerpts
     */
    private function systemPrompt(array $excerpts): string
    {
        $prompt = trim($this->instructions)."\n\n===== EXTRAITS DES DOCUMENTS DE L'OFFICE IVOIRIEN DES CHARGEURS =====\n";
        $prompt .= $excerpts === []
            ? "Aucun extrait pertinent n'a été trouvé pour cette question.\n"
            : implode("\n\n", array_map(fn (array $excerpt): string => sprintf(
                "[%s — %s — version %s%s]\n%s",
                $excerpt['short'],
                $excerpt['section'],
                $excerpt['version'],
                $excerpt['note'] ? ' — remarque : '.$excerpt['note'] : '',
                $excerpt['text'],
            ), $excerpts));

        return $prompt."\n===== FIN DES EXTRAITS =====";
    }
}
