<?php

namespace App\Services\Prefill;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Throwable;

/**
 * Pre-fill with a small Claude model. Falls back to the heuristic on any error,
 * so the site keeps working when the API is down or the budget is reached.
 */
class AnthropicPrefill implements PrefillAssistant
{
    public function __construct(private HeuristicPrefill $fallback) {}

    /**
     * @param  list<string>  $brackets
     * @return array<string, string>
     */
    public function prefill(string $request, array $brackets): array
    {
        $fallback = $this->fallback->prefill($request, $brackets);

        if ($brackets === [] || ! config('prompteo.ai.anthropic_key')) {
            return $fallback;
        }

        $instructions = "Tu remplis les crochets d'un prompt à partir de la demande d'un client. "
            .'Réponds uniquement avec un objet JSON dont les clés sont exactement les crochets donnés. '
            .'Ne donne une valeur que si la demande la contient clairement, sinon une chaîne vide. '
            ."N'invente rien. Écris en français, en quelques mots.";

        try {
            $response = Http::withHeaders([
                'x-api-key' => config('prompteo.ai.anthropic_key'),
                'anthropic-version' => '2023-06-01',
            ])->timeout(15)->post('https://api.anthropic.com/v1/messages', [
                'model' => config('prompteo.ai.anthropic_model'),
                'max_tokens' => 400,
                'system' => $instructions,
                'messages' => [[
                    'role' => 'user',
                    'content' => json_encode(['demande' => $request, 'crochets' => $brackets], JSON_UNESCAPED_UNICODE),
                ]],
            ])->throw();

            $text = (string) data_get($response->json(), 'content.0.text', '');
            $decoded = json_decode(trim(preg_replace('/^```(json)?|```$/m', '', $text) ?? ''), true);

            if (! is_array($decoded)) {
                return $fallback;
            }

            $values = [];
            foreach ($brackets as $bracket) {
                $value = trim((string) ($decoded[$bracket] ?? ''));
                if ($value !== '') {
                    $values[$bracket] = $value;
                }
            }

            return $values + $fallback;
        } catch (Throwable $exception) {
            Log::warning('Prefill IA indisponible', ['error' => $exception->getMessage()]);

            return $fallback;
        }
    }
}
