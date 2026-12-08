<?php

use App\Http\Controllers\Admin\EventController;
use App\Http\Controllers\Admin\EventStatusController;
use App\Http\Controllers\Admin\GatewayKeyController;
use App\Http\Controllers\Admin\ParticipantController;
use App\Http\Controllers\Admin\ScanMonitorController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PublicLeaderboardController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PublicLeaderboardController::class, 'home'])->name('leaderboard.home');
Route::get('/events/{event}/leaderboard', [PublicLeaderboardController::class, 'show'])->name('leaderboard.show');

Route::get('/dashboard', function () {
    return redirect()->route('admin.events.index');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware(['auth', 'verified'])->prefix('admin')->name('admin.')->group(function () {
    Route::resource('events', EventController::class);
    Route::post('events/{event}/status/registration', [EventStatusController::class, 'registration'])->name('events.status.registration');
    Route::post('events/{event}/status/live', [EventStatusController::class, 'live'])->name('events.status.live');
    Route::post('events/{event}/status/finish', [EventStatusController::class, 'finish'])->name('events.status.finish');
    Route::post('events/{event}/participants', [ParticipantController::class, 'store'])->name('events.participants.store');
    Route::delete('events/{event}/participants/{participant}', [ParticipantController::class, 'destroy'])->name('events.participants.destroy');
    Route::get('events/{event}/scans', ScanMonitorController::class)->name('events.scans');
    Route::resource('gateway-keys', GatewayKeyController::class)->only(['index', 'create', 'store', 'destroy']);
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';