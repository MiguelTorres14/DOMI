<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use RuntimeException;

class AiService
{
    /**
     * Envía una conversación a la IA configurada (gemini o anthropic)
     * y devuelve el texto de la respuesta.
     *
     * @param  array  $messages  [['role' => 'user'|'assistant', 'content' => '...'], ...]
     */
    public function complete(string $system, array $messages, int $maxTokens = 800): string
    {
        return config('services.ai.provider') === 'anthropic'
            ? $this->anthropic($system, $messages, $maxTokens)
            : $this->gemini($system, $messages, $maxTokens);
    }

    // ------------------------------------------------------------
    // Google Gemini (tiene capa gratuita)
    // ------------------------------------------------------------
    private function gemini(string $system, array $messages, int $maxTokens): string
    {
        $key = config('services.gemini.key');

        if (!$key) {
            throw new RuntimeException('Falta configurar GEMINI_API_KEY en el archivo .env');
        }

        $model = config('services.gemini.model');

        $contents = array_map(fn ($m) => [
            'role' => $m['role'] === 'assistant' ? 'model' : 'user',
            'parts' => [['text' => $m['content']]],
        ], $messages);

        $response = Http::withHeaders(['x-goog-api-key' => $key])
            ->timeout(60)
            ->post("https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent", [
                'system_instruction' => ['parts' => [['text' => $system]]],
                'contents' => $contents,
                // Los modelos nuevos gastan tokens "pensando"; se deja margen para que no se corte el texto
                'generationConfig' => ['maxOutputTokens' => $maxTokens * 4],
            ]);

        if ($response->failed()) {
            Log::error('Error en la API de Gemini', [
                'status' => $response->status(),
                'body' => $response->body(),
            ]);

            throw new RuntimeException($this->friendlyError($response->status()));
        }

        $parts = $response->json('candidates.0.content.parts', []);

        $text = trim(collect($parts)->pluck('text')->filter()->implode("\n"));

        if ($text === '') {
            Log::warning('Gemini devolvió una respuesta vacía', ['body' => $response->body()]);
            throw new RuntimeException('La IA no devolvió una respuesta. Intenta de nuevo.');
        }

        return $text;
    }

    // ------------------------------------------------------------
    // Anthropic (Claude) - de paga
    // ------------------------------------------------------------
    private function anthropic(string $system, array $messages, int $maxTokens): string
    {
        $key = config('services.anthropic.key');

        if (!$key) {
            throw new RuntimeException('Falta configurar ANTHROPIC_API_KEY en el archivo .env');
        }

        $response = Http::withHeaders([
            'x-api-key' => $key,
            'anthropic-version' => '2023-06-01',
        ])->timeout(60)->post('https://api.anthropic.com/v1/messages', [
            'model' => config('services.anthropic.model'),
            'max_tokens' => $maxTokens,
            'system' => $system,
            'messages' => $messages,
        ]);

        if ($response->failed()) {
            Log::error('Error en la API de Anthropic', [
                'status' => $response->status(),
                'body' => $response->body(),
            ]);

            throw new RuntimeException($this->friendlyError($response->status()));
        }

        return trim(collect($response->json('content', []))
            ->where('type', 'text')
            ->pluck('text')
            ->implode("\n"));
    }

    private function friendlyError(int $status): string
    {
        return match (true) {
            $status === 429 => 'La IA llegó a su límite de uso gratuito. Espera un minuto e intenta de nuevo.',
            $status === 404 => 'El modelo de IA configurado no existe. Revisa GEMINI_MODEL en el .env.',
            in_array($status, [401, 403], true) => 'La clave de la IA no es válida o no tiene permiso. Revisa el .env.',
            $status === 400 => 'La IA rechazó la solicitud. Revisa el log (storage/logs/laravel.log).',
            default => 'El servicio de IA no está disponible en este momento.',
        };
    }
}
