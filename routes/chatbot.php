<?php

use App\Http\Controllers\ChatbotController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth', 'chatbot.enabled'])
    ->prefix('chatbot')->name('chatbot.')
    ->group(function () {
        Route::get('/token',     [ChatbotController::class, 'token'])->name('token');
        Route::get('/history',   [ChatbotController::class, 'history'])->name('history');
        Route::post('/message',  [ChatbotController::class, 'message'])->name('message');
        Route::delete('/history', [ChatbotController::class, 'clear'])->name('clear');
    });
