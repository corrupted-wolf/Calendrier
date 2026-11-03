<?php

use App\Http\Controllers\AuthentificationController;
use App\Http\Controllers\EvenementController;
use App\Http\Controllers\UtilisateurController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/liste');
Route::redirect('/recit.php', '/recits');
Route::view('/recits', 'recits.index')->name('recits.index');

Route::get('/liste', [EvenementController::class, 'index'])->name('evenements.index');
Route::get('/ressource/{id}', [EvenementController::class, 'show'])
    ->whereNumber('id')
    ->name('evenements.show');

Route::get('/utilisateur/{id}', [UtilisateurController::class, 'show'])
    ->whereNumber('id')
    ->name('utilisateurs.show');
Route::get('/utilisateur-ajouter', [UtilisateurController::class, 'create'])
    ->name('utilisateurs.create');
Route::post('/utilisateur-ajouter', [UtilisateurController::class, 'store'])
    ->name('utilisateurs.store');
Route::get('/confirmer-suppression/{id}', [UtilisateurController::class, 'confirmDelete'])
    ->whereNumber('id')
    ->name('utilisateurs.confirm-delete');
Route::post('/utilisateur-supprimer', [UtilisateurController::class, 'destroy'])
    ->name('utilisateurs.destroy');

Route::get('/connexion', [AuthentificationController::class, 'formulaireConnexion'])
    ->name('connexion');
Route::post('/authentifier', [AuthentificationController::class, 'connecter'])
    ->name('authentifier');
Route::get('/inscription', [AuthentificationController::class, 'formulaireInscription'])
    ->name('inscription');
Route::post('/inscription', [AuthentificationController::class, 'inscrire'])
    ->name('inscription.store');
Route::post('/deconnexion', [AuthentificationController::class, 'deconnecter'])
    ->name('deconnexion');
