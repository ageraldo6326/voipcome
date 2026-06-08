<?php

namespace App\Http\Livewire;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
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

    $webhook = config('services.n8n.webhook') ?? env('N8N_WEBHOOK_URL');
    $secret = config('services.n8n.secret') ?? env('N8N_WEBHOOK_SECRET');
    $username = config('services.n8n.username') ?? env('N8N_WEBHOOK_USERNAME');
    $password = config('services.n8n.password') ?? env('N8N_WEBHOOK_PASSWORD');

    if (empty($webhook)) {
      Log::warning('n8n webhook not configured');
      $this->addError('form', 'Webhook n8n no configurado. Contacta al administrador.');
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
      $body = json_encode($payload, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
      $signature = $secret ? hash_hmac('sha256', $body, $secret) : null;

      $headers = ['Content-Type' => 'application/json'];
      if ($signature) {
        $headers['X-N8N-Signature'] = $signature;
      }

      $request = Http::timeout(10)->acceptJson()->withHeaders($headers);
      if (!empty($username) && !empty($password)) {
        $request = $request->withBasicAuth($username, $password);
      }

      $response = $request->withBody($body, 'application/json')->post($webhook);

      if ($response->successful()) {
        $this->submitted = true;
        $this->reset(['name', 'company', 'email', 'whatsapp', 'service', 'message']);
        $this->dispatch('lead-submitted');
        return;
      }

      $status = $response->status();
      $body = $response->body();
      $message = match ($status) {
        401 => 'Autenticación fallida en el webhook n8n. Revisa usuario/clave.',
        403 => 'Acceso denegado al webhook n8n. Revisa permisos y credenciales.',
        404 => 'El webhook n8n no está activo o no existe. Verifica el flujo en n8n.',
        default => 'Hubo un problema enviando los datos. Intenta más tarde.',
      };

      Log::warning('n8n webhook non-success', [
        'status' => $status,
        'response_body' => $body,
        'payload_summary' => [
          'email' => $payload['email'],
          'service' => $payload['service'],
        ],
      ]);

      $this->addError('form', $message);
    } catch (\Throwable $e) {
      Log::error('n8n webhook error', [
        'error' => $e->getMessage(),
        'payload_summary' => [
          'email' => $payload['email'],
          'service' => $payload['service'],
        ],
      ]);

      $this->addError('form', 'Error de conexión al enviar los datos.');
    }
  }

  public function render()
  {
    return view('livewire.lead-capture-form');
  }
}
