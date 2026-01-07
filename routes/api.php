<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\FermeController;
use App\Http\Controllers\BovinController;
use App\Http\Controllers\MouvementController;
use App\Http\Controllers\VaccinationController;
use App\Http\Controllers\TraitementController;
use App\Http\Controllers\SanitaireController;

// Routes médicales des bovins (protégées)
Route::middleware('auth:api')->prefix('bovins')->group(function () {

    // Vaccinations
    Route::get('/{bovinId}/vaccinations', [VaccinationController::class, 'index'])
        ->name('api.bovins.vaccinations.index');
    Route::post('/{bovinId}/vaccinations', [VaccinationController::class, 'store'])
        ->name('api.bovins.vaccinations.store');

    // Traitements
    Route::get('/{bovinId}/traitements', [TraitementController::class, 'index'])
        ->name('api.bovins.traitements.index');
    Route::post('/{bovinId}/traitements', [TraitementController::class, 'store'])
        ->name('api.bovins.traitements.store');

    // Maladies / sanitaires
    Route::get('/{bovinId}/sanitaires', [SanitaireController::class, 'index'])
        ->name('api.bovins.sanitaires.index');
    Route::post('/{bovinId}/sanitaires', [SanitaireController::class, 'store'])
        ->name('api.bovins.sanitaires.store');

});




// Routes d'authentification publiques
    Route::post('/login', [AuthController::class, 'login'])->name('api.auth.login');
    Route::post('/verify-code', [AuthController::class, 'verifyCode'])->name('api.auth.verify-code');
    Route::post('/resend-code', [AuthController::class, 'resendCode'])->name('api.auth.resend-code');


// Routes protégées par authentification Passport
Route::middleware('auth:api')->prefix('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('api.auth.logout');
    Route::get('/me', [AuthController::class, 'me'])->name('api.auth.me');
});

// Routes pour les fermes (protégées)
Route::middleware('auth:api')->prefix('fermes')->group(function () {
    Route::post('/', [FermeController::class, 'store'])->name('api.fermes.store');
    Route::get('/', [FermeController::class, 'index'])->name('api.fermes.index');
    Route::get('/{id}/bovins', [BovinController::class, 'index'])->name('api.fermes.bovins.index');
    Route::put('/{id}', [FermeController::class, 'update'])->name('api.fermes.update');
    Route::patch('/{id}', [FermeController::class, 'update'])->name('api.fermes.update');
});

// Routes pour les bovins (protégées)
Route::middleware('auth:api')->prefix('bovins')->group(function () {
    Route::post('/', [BovinController::class, 'store'])->name('api.bovins.store');
});

Route::get('/test', function () {
    return response()->json([
        'message' => 'API OK',
    ]);
});

// Routes pour les mouvements (protégées)
Route::middleware('auth:api')->group(function () {

    // Récupérer les mouvements d’un bovin
    Route::get('/bovins/{bovinId}/mouvements', [MouvementController::class, 'index'])
        ->name('api.mouvements.index');

    // Enregistrer un nouveau mouvement
    Route::post('/mouvements', [MouvementController::class, 'store'])
        ->name('api.mouvements.store');

});

