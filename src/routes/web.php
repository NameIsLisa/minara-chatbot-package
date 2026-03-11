<?php

use Aranus\MinaraChatbot\Http\Controllers\ChatLogController;
use Aranus\MinaraChatbot\Http\Controllers\SuggestedQuestionsController;
use Illuminate\Support\Facades\Route;

$prefix = trim((string) config('minara-chatbot.routes.prefix', ''), '/');
$middleware = (array) config('minara-chatbot.routes.middleware', ['web']);
$savePath = trim((string) config('minara-chatbot.routes.save_path', 'chat-log'), '/');
$suggestedPath = trim((string) config('minara-chatbot.routes.suggested_path', 'widget/suggested'), '/');

$group = ['middleware' => $middleware];
if ($prefix !== '') {
    $group['prefix'] = $prefix;
}

Route::group($group, function () use ($savePath, $suggestedPath) {
    Route::post($savePath, [ChatLogController::class, 'store'])->name('minara-chatbot.chat-log.store');
    Route::get($suggestedPath, [SuggestedQuestionsController::class, 'index'])->name('minara-chatbot.widget.suggested');
});
