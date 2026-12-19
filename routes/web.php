<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';


Route::resource('rooms', App\Http\Controllers\RoomController::class);

Route::resource('training-types', App\Http\Controllers\TrainingTypeController::class);

Route::resource('training-sessions', App\Http\Controllers\TrainingSessionController::class);

Route::resource('bookings', App\Http\Controllers\BookingController::class);
