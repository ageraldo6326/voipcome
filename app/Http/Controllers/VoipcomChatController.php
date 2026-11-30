<?php

namespace App\Http\Controllers;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Validator;
use JsonException;
use Throwable;

class VoipcomChatController extends Controller
{
    public function __invoke(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'action' => ['required', 'string', 'in:sendMessage'],
            'sessionId' => ['required', 'string', 'max:128', 'regex:/^[A-Za-z0-9._:-]+$/'],
            'chatInput' => ['required', 'string', 'max:'.config('services.n8n.chat.message_max_length')],
            'metadata' => ['sometimes', 'array:channel,locale'],
            'metadata.channel' => ['sometimes', 'string', 'in:voipcom.net'],
            'metadata.locale' => ['sometimes', 'string', 'in:es-DO'],
        ]);

        if ($validator->fails()) {
            return $this->chatError(
                'No pude enviar el mensaje. Revisa que tenga texto y no exceda el límite permitido.',
                422
            );
        }

        $webhookUrl = (string) config('services.n8n.chat.webhook_url');
        $parts = parse_url($webhookUrl);

        if (
            ! is_array($parts)
            || ($parts['scheme'] ?? null) !== 'https'
            || empty($parts['host'])
        ) {
            return $this->chatError('El asistente no está disponible en este momento.', 503);
        }

        $payload = $validator->validated();
        $payload['metadata'] = [
            'channel' => 'voipcom.net',
            'locale' => 'es-DO',
        ];

        $username = (string) config('services.n8n.chat.username');
        $password = (string) config('services.n8n.chat.password');

        if (($username === '') !== ($password === '')) {
            return $this->chatError('El asistente no está disponible en este momento.', 503);
        }

        $globalLimit = max(1, (int) config('services.n8n.chat.global_limit_per_day'));

        if (RateLimiter::tooManyAttempts('voipcom-chat:global', $globalLimit)) {
            return $this->chatError('El asistente alcanzó su capacidad diaria. Inténtalo más tarde.', 503);
        }

        RateLimiter::hit('voipcom-chat:global', 86400);

        try {
            $client = Http::asJson()
                ->acceptJson()
                ->withoutRedirecting()
                ->connectTimeout((int) config('services.n8n.chat.connect_timeout'))
                ->timeout((int) config('services.n8n.chat.timeout'));

            if ($username !== '' && $password !== '') {
                $client = $client->withBasicAuth($username, $password);
            }

            $response = $client->post($webhookUrl, $payload);

            if (! $response->successful()) {
                return $this->chatError(
                    'El asistente no pudo responder ahora. Inténtalo de nuevo en unos minutos.',
                    502
                );
            }

            try {
                $body = json_decode($response->body(), true, 512, JSON_THROW_ON_ERROR);
            } catch (JsonException) {
                return $this->chatError('Recibí una respuesta no válida del asistente.', 502);
            }

            if (! is_array($body)) {
                return $this->chatError('Recibí una respuesta no válida del asistente.', 502);
            }

            $output = collect(['output', 'text', 'message'])
                ->map(fn (string $key) => $body[$key] ?? null)
                ->first(fn (mixed $value) => is_string($value) && trim($value) !== '');

            if (
                ! is_string($output)
                || mb_strlen($output) > (int) config('services.n8n.chat.response_max_length')
            ) {
                return $this->chatError('Recibí una respuesta no válida del asistente.', 502);
            }

            return response()->json(['output' => $output]);
        } catch (ConnectionException) {
            return $this->chatError(
                'No pude conectar con el asistente. Comprueba tu conexión e inténtalo otra vez.',
                504
            );
        } catch (Throwable) {
            // Deliberately avoid logging the exception context because it may include chat content.
            return $this->chatError('El asistente no está disponible en este momento.', 500);
        }
    }

    private function chatError(string $message, int $status): JsonResponse
    {
        // @n8n/chat renders `output` as an assistant message, including non-2xx responses.
        return response()->json(['output' => $message], $status);
    }
}
