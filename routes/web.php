<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\VoipcomChatController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');
Route::get('/sitemap.xml', function () {
    $canonicalUrl = rtrim(config('app.canonical_url'), '/').'/';
    $homeUrl = htmlspecialchars($canonicalUrl, ENT_XML1 | ENT_QUOTES, 'UTF-8');
    $xml = '<?xml version="1.0" encoding="UTF-8"?>'
        .'<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">'
        .'<url><loc>'.$homeUrl.'</loc></url>'
        .'</urlset>';

    return response($xml, 200, ['Content-Type' => 'application/xml; charset=UTF-8']);
})->name('sitemap');
Route::post('/chat/voipcom', VoipcomChatController::class)
    ->middleware('throttle:voipcom-chat')
    ->name('chat.voipcom');
