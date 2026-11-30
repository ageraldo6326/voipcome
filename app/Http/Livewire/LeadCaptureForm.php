<?php

namespace App\Http\Livewire;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\RateLimiter;
use Livewire\Component;

class LeadCaptureForm extends Component
{
    public string $name = '';

    public string $company = '';

    public string $email = '';

    public string $whatsapp = '';

    public string $service = '';

    public string $message = '';

    public bool $submitted = false;

    protected function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:80'],
            'company' => ['nullable', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:120'],
            'whatsapp' => ['nullable', 'string', 'max:30'],
            'service' => ['required', 'string', 'max:80'],
            'message' => ['nullable', 'string', 'max:500'],
        ];
    }

    public function submit(): void
    {
        $validated = $this->validate();

        $webhook = (string) config('services.n8n.lead.webhook_url');
        $secret = (string) config('services.n8n.lead.secret');
        $username = (string) config('services.n8n.lead.username');
        $password = (string) config('services.n8n.lead.password');

        if (! $this->isValidHttpsUrl($webhook) || ($username === '') !== ($password === '')) {
            Log::warning('n8n webhook not configured');
            $this->addError('form', 'No pudimos enviar tu solicitud en este momento.');

            return;
        }

        $rateLimitKey = 'voipcom-lead:'.hash('sha256', request()->ip() ?: 'unknown');
        $minuteLimit = max(1, (int) config('services.n8n.lead.rate_limit_per_minute'));
        $hourLimit = max(1, (int) config('services.n8n.lead.rate_limit_per_hour'));

        if (
            RateLimiter::tooManyAttempts("{$rateLimitKey}:minute", $minuteLimit)
            || RateLimiter::tooManyAttempts("{$rateLimitKey}:hour", $hourLimit)
        ) {
            $this->addError('form', 'Has enviado varias solicitudes. Espera un momento e inténtalo otra vez.');

            return;
        }

        $payload = [
            'name' => $validated['name'],
            'company' => $validated['company'] ?? null,
            'email' => $validated['email'],
            'whatsapp' => $validated['whatsapp'] ?? null,
            'service' => $validated['service'],
            'message' => $validated['message'] ?? null,
            'sent_at' => now()->toIso8601String(),
        ];

        try {
            RateLimiter::hit("{$rateLimitKey}:minute", 60);
            RateLimiter::hit("{$rateLimitKey}:hour", 3600);

            $body = json_encode($payload, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
            $signature = $secret ? hash_hmac('sha256', $body, $secret) : null;

            $headers = ['Content-Type' => 'application/json'];
            if ($signature) {
                $headers['X-N8N-Signature'] = $signature;
            }

            $request = Http::connectTimeout(5)
                ->timeout((int) config('services.n8n.lead.timeout'))
                ->withoutRedirecting()
                ->acceptJson()
                ->withHeaders($headers);
            if ($username !== '' && $password !== '') {
                $request = $request->withBasicAuth($username, $password);
            }

            $response = $request->withBody($body, 'application/json')->post($webhook);

            if ($response->successful()) {
                $this->submitted = true;
                $this->reset(['name', 'company', 'email', 'whatsapp', 'service', 'message']);
                $this->dispatch('lead-submitted');

                return;
            }

            Log::warning('n8n webhook non-success', [
                'status' => $response->status(),
            ]);

            $this->addError('form', 'Hubo un problema enviando los datos. Intenta más tarde.');
        } catch (\Throwable) {
            Log::error('n8n webhook request failed');

            $this->addError('form', 'Error de conexión al enviar los datos.');
        }
    }

    private function isValidHttpsUrl(string $url): bool
    {
        $parts = parse_url($url);

        return is_array($parts)
          && ($parts['scheme'] ?? null) === 'https'
          && ! empty($parts['host']);
    }

    public function render()
    {
        return view('livewire.lead-capture-form');
    }
}
