<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Support\OicAssistant;
use App\Support\OicDocumentSearch;
use Illuminate\Http\Request;
use RuntimeException;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * Chatbot « Assistant virtuel » (x-oic.chatbot, resources/js/oic-chatbot.js) : répond aux questions des visiteurs
 * à partir des documents publics de l'OIC, en texte brut envoyé au fil de la rédaction.
 *
 * Appelé par le site lui-même (la protection CSRF refuse les autres sites). Rien n'est enregistré :
 * l'historique de la conversation reste dans le navigateur du visiteur, qui le renvoie à chaque question.
 */
class ChatbotController extends Controller
{
    /** Repère placé dans la réponse en cas de panne : le navigateur affiche alors son message « indisponible ». */
    public const ERROR_MARKER = '[[ERREUR]]';

    public function __invoke(Request $request): StreamedResponse
    {
        abort_unless(config('oic.chatbot.enabled'), 404);

        $settings = config('oic.chatbot');
        $validated = $request->validate([
            'message' => ['required', 'string', 'max:'.$settings['question_max']],
            'historique' => ['nullable', 'array', 'max:20'],
            'historique.*.role' => ['required', 'string', 'in:user,assistant'],
            'historique.*.content' => ['required', 'string', 'max:6000'],
        ]);
        $question = trim($validated['message']);

        // Derniers échanges gardés par le navigateur, puis la nouvelle question
        $messages = collect($validated['historique'] ?? [])
            ->map(fn (array $message): array => ['role' => $message['role'], 'content' => $message['content']])
            ->take(-$settings['history'])
            ->push(['role' => 'user', 'content' => $question])
            ->values()
            ->all();

        // La question précédente aide à comprendre les relances du type « et pour l'export ? »
        $previousQuestion = collect($messages)->where('role', 'user')->slice(-2, 1)->pluck('content')->first() ?? '';
        $excerpts = OicDocumentSearch::fromConfig()->search(
            trim($previousQuestion.' '.$question),
            $settings['excerpts'],
            $settings['classifications'],
        );

        return response()->stream(function () use ($messages, $excerpts, $settings): void {
            set_time_limit($settings['timeout'] + 30);

            $send = function (string $text): void {
                echo $text;
                if (ob_get_level() > 0) {
                    ob_flush();
                }
                flush();
            };

            try {
                OicAssistant::fromConfig()->answer($messages, function (string $chunk) use ($send): bool {
                    $send($chunk);

                    return ! connection_aborted(); // le visiteur a fermé la fenêtre ou cliqué sur « Arrêter »
                }, $excerpts);
            } catch (RuntimeException $e) {
                // Le détail technique (Ollama, clé API…) va dans les journaux, pas chez le visiteur
                report($e);
                $send("\n".self::ERROR_MARKER);
            }
        }, 200, [
            'Content-Type' => 'text/plain; charset=utf-8',
            'Cache-Control' => 'no-cache',
            'X-Accel-Buffering' => 'no',
        ]);
    }
}
