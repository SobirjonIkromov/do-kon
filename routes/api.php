<?php

use App\Http\Controllers\TelegramBotController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TelegramNotificationController;

Route::post('/telegram/webhook', [TelegramNotificationController::class, 'webhook']);


Route::post('telegram/webhook', [TelegramBotController::class, 'handle']);
