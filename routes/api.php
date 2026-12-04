<?php

use App\Http\Controllers\Api\EvenementController;
use App\Http\Controllers\Api\SessionTokenController;
use Illuminate\Support\Facades\Route;

// La consultation est publique, mais reste limitée pour freiner les abus.
Route::middleware('throttle:60,1')->group(function (): void {
    Route::get('/evenements', [EvenementController::class, 'index'])
        ->name('api.evenements.index');
    Route::get('/evenements/{evenement}', [EvenementController::class, 'show'])
        ->whereNumber('evenement')
        ->name('api.evenements.show');
});

// La connexion a une limite plus stricte pour ralentir les essais de mots de passe.
Route::post('/login', [SessionTokenController::class, 'store'])
    ->middleware('throttle:6,1')
    ->name('api.login');

// Les opérations d'écriture exigent un jeton Bearer valide.
Route::middleware(['auth:sanctum', 'throttle:60,1'])->group(function (): void {
    Route::post('/logout', [SessionTokenController::class, 'destroy'])
        ->name('api.logout');

    Route::post('/evenements', [EvenementController::class, 'store'])
        ->name('api.evenements.store');
    Route::put('/evenements/{evenement}', [EvenementController::class, 'update'])
        ->whereNumber('evenement')
        ->name('api.evenements.update');
    Route::delete('/evenements/{evenement}', [EvenementController::class, 'destroy'])
        ->whereNumber('evenement')
        ->name('api.evenements.destroy');
});
