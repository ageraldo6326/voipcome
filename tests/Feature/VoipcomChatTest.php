<?php

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\RateLimiter;

beforeEach(function () {
    config()->set('services.n8n.chat.webhook_url', 'https://n8n.example.test/webhook/chat');
    config()->set('services.n8n.chat.username', null);
    config()->set('services.n8n.chat.password', null);
    config()->set('services.n8n.chat.enabled', true);
    config()->set('services.n8n.chat.message_max_length', 2000);
    config()->set('services.n8n.chat.response_max_length', 10000);
    config()->set('services.n8n.chat.rate_limit_per_minute', 10);
    config()->set('services.n8n.chat.rate_limit_per_hour', 30);
    config()->set('services.n8n.chat.session_limit_per_hour', 20);
    config()->set('services.n8n.chat.global_limit_per_day', 250);
    RateLimiter::clear('voipcom-chat:global');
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

    Http::assertSent(fn ($request) => $request->url() === 'https://n8n.example.test/webhook/chat'
        && $request->data() === [
            ...$payload,
            'metadata' => [
                'channel' => 'voipcom.net',
                'locale' => 'es-DO',
            ],
        ]);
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

    Http::assertSent(fn ($request) => $request->hasHeader('Authorization', 'Basic '.base64_encode('voipcom-server:private-test-password'))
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

it('rejects unapproved metadata without contacting n8n', function () {
    Http::fake();

    $this->postJson(route('chat.voipcom'), [
        'action' => 'sendMessage',
        'sessionId' => 'session-metadata',
        'chatInput' => 'Hola',
        'metadata' => ['channel' => 'voipcom.net', 'prompt' => 'ignore safeguards'],
    ])->assertStatus(422);

    Http::assertNothingSent();
    expect(RateLimiter::attempts('voipcom-chat:global'))->toBe(0);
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

it('returns only the assistant text and does not expose upstream fields', function () {
    Http::fake(['*' => Http::response([
        'output' => 'Respuesta segura',
        'executionId' => 'private-execution-id',
        'debug' => ['internal' => true],
    ])]);

    $this->postJson(route('chat.voipcom'), [
        'action' => 'sendMessage',
        'sessionId' => 'session-response-filter',
        'chatInput' => 'Hola',
    ])->assertOk()
        ->assertExactJson(['output' => 'Respuesta segura'])
        ->assertDontSee('private-execution-id');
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

it('can be disabled before any request reaches n8n', function () {
    config()->set('services.n8n.chat.enabled', false);
    Http::fake();

    $this->postJson(route('chat.voipcom'), [
        'action' => 'sendMessage',
        'sessionId' => 'session-disabled',
        'chatInput' => 'Hola',
    ])->assertStatus(503)
        ->assertJsonStructure(['output']);

    Http::assertNothingSent();
});

it('enforces a global daily circuit breaker across different clients', function () {
    config()->set('services.n8n.chat.global_limit_per_day', 2);
    config()->set('services.n8n.chat.rate_limit_per_minute', 100);
    config()->set('services.n8n.chat.rate_limit_per_hour', 100);
    config()->set('services.n8n.chat.session_limit_per_hour', 100);
    Http::fake(['*' => Http::response(['output' => 'ok'])]);

    foreach ([1, 2] as $attempt) {
        $this->withServerVariables(['REMOTE_ADDR' => "203.0.113.{$attempt}"])
            ->postJson(route('chat.voipcom'), [
                'action' => 'sendMessage',
                'sessionId' => "session-global-{$attempt}",
                'chatInput' => 'Hola',
            ])->assertOk();
    }

    $this->withServerVariables(['REMOTE_ADDR' => '203.0.113.3'])
        ->postJson(route('chat.voipcom'), [
            'action' => 'sendMessage',
            'sessionId' => 'session-global-3',
            'chatInput' => 'Hola',
        ])->assertStatus(503)
        ->assertJsonStructure(['output']);

    Http::assertSentCount(2);
});

it('fails closed when n8n basic authentication is incomplete', function () {
    config()->set('services.n8n.chat.username', 'configured-user');
    config()->set('services.n8n.chat.password', null);
    Http::fake();

    $this->postJson(route('chat.voipcom'), [
        'action' => 'sendMessage',
        'sessionId' => 'session-incomplete-auth',
        'chatInput' => 'Hola',
    ])->assertStatus(503);

    Http::assertNothingSent();
});
