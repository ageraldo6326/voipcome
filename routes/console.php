<?php

use App\Support\VoipcomChat;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('voipcom-chat:disable', function () {
    VoipcomChat::disable();
    $this->warn('Chat desactivado. Las solicitudes nuevas se rechazarán antes de llegar a n8n.');
})->purpose('Desactivar inmediatamente el chat y proteger el presupuesto de IA');

Artisan::command('voipcom-chat:enable', function () {
    VoipcomChat::enable();
    $this->info('Chat activado.');
})->purpose('Volver a activar el chat');

Artisan::command('voipcom-chat:status', function () {
    $this->line(VoipcomChat::isEnabled() ? 'enabled' : 'disabled');
})->purpose('Mostrar el estado efectivo del chat');
