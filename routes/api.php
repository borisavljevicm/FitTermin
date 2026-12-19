<?php

use App\Http\Controllers\Api\TrainingSessionController;
use Illuminate\Support\Facades\Route;

// REST API resurs za termine. Javan je (bez autentifikacije) – pojednostavljenje
// za lokalno razvojno okruženje, opisano u README-u.
// Imena ruta imaju prefiks "api." (npr. api.training-sessions.index) da se ne bi
// poklopila sa istoimenim web rutama.
Route::name('api.')->group(function () {
    Route::apiResource('training-sessions', TrainingSessionController::class);
});
