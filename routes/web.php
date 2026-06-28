<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\ChatbotController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/waterboom', [HomeController::class, 'waterboom'])->name('waterboom');
Route::get('/taman-satwa', [HomeController::class, 'tamanSatwa'])->name('taman-satwa');
Route::get('/chatbot', [ChatbotController::class, 'index'])->name('chatbot.index');
Route::post('/chatbot/send', [ChatbotController::class, 'sendMessage'])->name('chatbot.send');