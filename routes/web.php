<?php

use App\Http\Controllers\Admin\CompteController as AdminCompteController;
use App\Http\Controllers\AuthentificationController;
use App\Http\Controllers\CompteController;
use App\Http\Controllers\EvenementController;
use App\Http\Controllers\LocaleController;
use App\Http\Controllers\UtilisateurController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/liste');
Route::redirect('/recit.php', '/recits');
Route::view('/recits', 'recits.index')->name('recits.index');
Route::post('/langue', [LocaleController::class, 'update'])->name('locale.update');

Route::get('/liste', [EvenementController::class, 'index'])->name('evenements.index');
Route::get('/evenements/recherche', [EvenementController::class, 'rechercher'])
    ->name('evenements.search');
Route::middleware(['auth', 'can:gerer-evenements'])->group(function (): void {
    Route::get('/evenements/creer', [EvenementController::class, 'create'])->name('evenements.create');
    Route::post('/evenements', [EvenementController::class, 'store'])->name('evenements.store');
    Route::get('/ressource/{id}/modifier', [EvenementController::class, 'edit'])
        ->whereNumber('id')
        ->name('evenements.edit');
    Route::put('/ressource/{id}', [EvenementController::class, 'update'])
        ->whereNumber('id')
        ->name('evenements.update');
    Route::delete('/ressource/{id}/plan', [EvenementController::class, 'supprimerPlan'])
        ->whereNumber('id')
        ->name('evenements.plan.destroy');
});
Route::get('/ressource/{id}', [EvenementController::class, 'show'])
    ->whereNumber('id')
    ->name('evenements.show');
Route::get('/ressource/{id}/plan', [EvenementController::class, 'telechargerPlan'])
    ->whereNumber('id')
    ->name('evenements.plan.download');

Route::middleware(['auth', 'can:gerer-comptes'])->group(function (): void {
    Route::get('/ressource/{id}/participants', [EvenementController::class, 'ajouterParticipants'])
        ->whereNumber('id')
        ->name('evenements.participants');
    Route::post('/ressource/{id}/participants', [EvenementController::class, 'inscrireParticipant'])
        ->whereNumber('id')
        ->name('evenements.participants.store');
    Route::delete('/ressource/{id}/participants/{idUtilisateur}', [EvenementController::class, 'retirerParticipant'])
        ->whereNumber(['id', 'idUtilisateur'])
        ->name('evenements.participants.destroy');
});

Route::get('/utilisateur/{id}', [UtilisateurController::class, 'show'])
    ->whereNumber('id')
    ->name('utilisateurs.show');

Route::get('/compte/compte', [CompteController::class, 'compte'])
    ->middleware('auth')
    ->name('compte.compte');

Route::middleware(['auth', 'can:gerer-comptes'])->group(function (): void {
    Route::prefix('admin/comptes')->name('admin.comptes.')->group(function (): void {
        Route::get('/', [AdminCompteController::class, 'index'])->name('index');
        Route::get('/creer', [AdminCompteController::class, 'create'])->name('create');
        Route::post('/', [AdminCompteController::class, 'store'])->name('store');
        Route::get('/{id}/modifier', [AdminCompteController::class, 'edit'])
            ->whereNumber('id')
            ->name('edit');
        Route::put('/{id}', [AdminCompteController::class, 'update'])
            ->whereNumber('id')
            ->name('update');
        Route::get('/{id}/confirmer-suppression', [AdminCompteController::class, 'confirmDelete'])
            ->whereNumber('id')
            ->name('confirm-delete');
        Route::delete('/{id}', [AdminCompteController::class, 'destroy'])
            ->whereNumber('id')
            ->name('destroy');
    });

    Route::get('/utilisateur-ajouter', [UtilisateurController::class, 'create'])
        ->name('utilisateurs.create');
    Route::post('/utilisateur-ajouter', [UtilisateurController::class, 'store'])
        ->name('utilisateurs.store');
    Route::get('/confirmer-suppression/{id}', [UtilisateurController::class, 'confirmDelete'])
        ->whereNumber('id')
        ->name('utilisateurs.confirm-delete');
    Route::post('/utilisateur-supprimer', [UtilisateurController::class, 'destroy'])
        ->name('utilisateurs.destroy');
});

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
