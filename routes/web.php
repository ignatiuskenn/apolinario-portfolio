<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ChatbotController;

Route::get('/', function () {
    return view('home');
});

Route::post('/chat', [ChatbotController::class, 'chat'])->name('chat');