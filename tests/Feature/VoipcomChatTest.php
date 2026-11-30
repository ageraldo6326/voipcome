<?php

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;

beforeEach(function () {
    config()->set('services.n8n.chat.webhook_url', 'https://n8n.example.test/webhook/chat');
    config()->set('services.n8n.chat.username', null);
    config()->set('services.n8n.chat.password', null);
    config()->set('services.n8n.chat.message_max_length', 2000);
    config()->set('services.n8n.chat.rate_limit_per_minute', 10);
});

it('forwards the n8n chat protocol including the session', function () {
    Http::fake([
        'https://n8n.example.test/*' => Http::response(['output' => 'Claro, conversemos.']),
    ]);

    $payload = [
        'action' => 'sendMessage',
        'sessionId' => 'session-123',
        'chatInput' => 'Necesito VICIdial para 7 agentes.',
        'metadata' => ['channel' => 'voipcom.net'],
    ];

    $this->postJson(route('chat.voipcom'), $payload)
        ->assertOk()
        ->assertJson(['output' => 'Claro, conversemos.']);

    Http::assertSent(fn ($request) =>
        $request->url() === 'https://n8n.example.test/webhook/chat'
        && $request->data() === $payload
    );
});

it('uses optional basic authentication for n8n', function () {
    config()->set('services.n8n.chat.username', 'voipcom-server');
    config()->set('services.n8n.chat.password', 'private-test-password');
    Http::fake(['*' => Http::response(['output' => 'ok'])]);

    $this->postJson(route('chat.voipcom'), [
        'action' => 'sendMessage',
        'sessionId' => 'session-auth',
        'chatInput' => 'Hola',
    ])->assertOk();

    Http::assertSent(fn ($request) =>
        $request->hasHeader('Authorization', 'Basic '.base64_encode('voipcom-server:private-test-password'))
    );
});

it('rejects invalid or oversized messages without contacting n8n', function () {
    Http::fake();

    $this->postJson(route('chat.voipcom'), [
        'action' => 'loadPreviousSession',
        'sessionId' => 'invalid session',
        'chatInput' => str_repeat('a', 2001),
    ])->assertStatus(422)
        ->assertJsonStructure(['output']);

    Http::assertNothingSent();
});

it('requires an https destination', function () {
    config()->set('services.n8n.chat.webhook_url', 'http://n8n.example.test/webhook/chat');
    Http::fake();

    $this->postJson(route('chat.voipcom'), [
        'action' => 'sendMessage',
        'sessionId' => 'session-https',
        'chatInput' => 'Hola',
    ])->assertStatus(503)
        ->assertJson(['output' => 'El asistente no está disponible en este momento.']);

    Http::assertNothingSent();
});

it('returns a safe user-facing message when n8n times out', function () {
    Http::fake(fn () => throw new ConnectionException('private transport detail'));

    $this->postJson(route('chat.voipcom'), [
        'action' => 'sendMessage',
        'sessionId' => 'session-timeout',
        'chatInput' => 'Hola',
    ])->assertStatus(504)
        ->assertJson([
            'output' => 'No pude conectar con el asistente. Comprueba tu conexión e inténtalo otra vez.',
        ])
        ->assertDontSee('private transport detail');
});

it('limits chat requests by client ip', function () {
    Http::fake(['*' => Http::response(['output' => 'ok'])]);
    $payload = [
        'action' => 'sendMessage',
        'sessionId' => 'session-rate-limit',
        'chatInput' => 'Hola',
    ];

    foreach (range(1, 10) as $attempt) {
        $this->withServerVariables(['REMOTE_ADDR' => '203.0.113.20'])
            ->postJson(route('chat.voipcom'), $payload)
            ->assertOk();
    }

    $this->withServerVariables(['REMOTE_ADDR' => '203.0.113.20'])
        ->postJson(route('chat.voipcom'), $payload)
        ->assertStatus(429)
        ->assertJsonStructure(['output']);
});
