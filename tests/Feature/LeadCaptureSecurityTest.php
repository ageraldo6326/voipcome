<?php

use App\Http\Livewire\LeadCaptureForm;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Livewire\Livewire;

beforeEach(function () {
    config()->set('services.n8n.lead.webhook_url', 'https://n8n.example.test/webhook/lead');
    config()->set('services.n8n.lead.secret', 'test-signing-secret');
    config()->set('services.n8n.lead.username', null);
    config()->set('services.n8n.lead.password', null);
    config()->set('services.n8n.lead.timeout', 10);
    config()->set('services.n8n.lead.rate_limit_per_minute', 5);
    config()->set('services.n8n.lead.rate_limit_per_hour', 30);
});

it('sends a signed lead request without exposing configuration to the browser', function () {
    Http::fake(['https://n8n.example.test/*' => Http::response(['ok' => true])]);

    Livewire::test(LeadCaptureForm::class)
        ->set('name', 'Ana')
        ->set('email', 'ana@example.test')
        ->set('service', 'VICIdial')
        ->call('submit')
        ->assertSet('submitted', true);

    Http::assertSent(function ($request) {
        $body = $request->body();

        return $request->url() === 'https://n8n.example.test/webhook/lead'
            && $request->hasHeader('X-N8N-Signature', hash_hmac('sha256', $body, 'test-signing-secret'));
    });
});

it('rejects a non-https lead destination without making a request', function () {
    config()->set('services.n8n.lead.webhook_url', 'http://n8n.example.test/webhook/lead');
    Http::fake();

    Livewire::test(LeadCaptureForm::class)
        ->set('name', 'Ana')
        ->set('email', 'ana@example.test')
        ->set('service', 'VICIdial')
        ->call('submit')
        ->assertHasErrors(['form']);

    Http::assertNothingSent();
});

it('does not log lead personal data or upstream response bodies', function () {
    Log::spy();
    Http::fake(['*' => Http::response(['private' => 'upstream detail'], 500)]);

    Livewire::test(LeadCaptureForm::class)
        ->set('name', 'Ana')
        ->set('email', 'private@example.test')
        ->set('service', 'VICIdial')
        ->call('submit')
        ->assertHasErrors(['form']);

    Log::shouldHaveReceived('warning')->once()->with(
        'n8n webhook non-success',
        ['status' => 500],
    );
});
