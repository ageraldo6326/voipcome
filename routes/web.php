<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\VoipcomChatController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');
Route::post('/chat/voipcom', VoipcomChatController::class)
    ->middleware('throttle:voipcom-chat')
    ->name('chat.voipcom');
