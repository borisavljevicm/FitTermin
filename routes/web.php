<?php

use App\Http\Controllers\BookingController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RoomController;
use App\Http\Controllers\TrainingSessionController;
use App\Http\Controllers\TrainingTypeController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return auth()->check()
        ? redirect()->route('training-sessions.index')
        : view('welcome');
});

// Posle prijave korisnik ide na raspored termina.
Route::get('/dashboard', function () {
    return redirect()->route('training-sessions.index');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Samo trener: upravljanje salama, tipovima treninga i terminima.
    // Ove rute moraju biti PRE training-sessions index/show,
    // inače bi /training-sessions/create bio shvaćen kao show.
    Route::middleware('role:trainer')->group(function () {
        Route::resource('rooms', RoomController::class);
        Route::resource('training-types', TrainingTypeController::class);
        Route::resource('training-sessions', TrainingSessionController::class)->except(['index', 'show']);
    });

    // Svi prijavljeni korisnici: raspored i detalji termina.
    Route::resource('training-sessions', TrainingSessionController::class)->only(['index', 'show']);

    // Rezervacije: prava po metodi proverava BookingPolicy.
    Route::patch('bookings/{booking}/cancel', [BookingController::class, 'cancel'])->name('bookings.cancel');
    Route::resource('bookings', BookingController::class);
});

require __DIR__.'/auth.php';
