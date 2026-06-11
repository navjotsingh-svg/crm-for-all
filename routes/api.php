<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ChatController;

/*
|--------------------------------------------------------------------------
| Public Chatbot API
|--------------------------------------------------------------------------
| Used by website widget & future WhatsApp integration
*/

Route::post('/chat/start', [ChatController::class, 'start']);
Route::post('/chat/reply', [ChatController::class, 'reply']);
Route::post('/chat', [ChatController::class, 'reply']);
Route::post('/webhook/twilio', [ChatController::class, 'whatsApp']);
