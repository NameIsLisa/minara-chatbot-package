<?php

use Aranus\MinaraChatbot\Http\Controllers\ChatLogController;
use Aranus\MinaraChatbot\Http\Controllers\SuggestedQuestionsController;
use Illuminate\Support\Facades\Route;

Route::post('/chat-log', [ChatLogController::class, 'store'])->name('minara-chatbot.chat-log.store');
Route::get('/widget/suggested', [SuggestedQuestionsController::class, 'index'])->name('minara-chatbot.widget.suggested');

