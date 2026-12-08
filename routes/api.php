<?php

use App\Http\Controllers\Api\RfidReadController;
use App\Http\Controllers\PublicLeaderboardController;
use App\Http\Middleware\VerifyRfidWebhookSignature;
use Illuminate\Support\Facades\Route;

Route::get('/events/{event}/leaderboard', [PublicLeaderboardController::class, 'json']);

Route::post('/rfid/reads', [RfidReadController::class, 'store'])
    ->middleware(['throttle:rfid-reads', VerifyRfidWebhookSignature::class]);