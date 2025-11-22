<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\FermeController;

// Routes d'authentification publiques
Route::prefix('auth')->group(function () {
    Route::post('/login', [AuthController::class, 'login'])->name('api.auth.login');
    
    // Vérification du code (pour connexion email)
    Route::post('/verify-code', [AuthController::class, 'verifyCode'])->name('api.auth.verify-code');
    
    // Renvoyer le code de vérification
    Route::post('/resend-code', [AuthController::class, 'resendCode'])->name('api.auth.resend-code');
});

// Routes protégées par authentification Passport
Route::middleware('auth:api')->prefix('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('api.auth.logout');
    
    // Informations de l'utilisateur connecté
    Route::get('/me', [AuthController::class, 'me'])->name('api.auth.me');
});

// Routes pour les fermes (protégées)
Route::middleware('auth:api')->prefix('fermes')->group(function () {
    // Enregistrer une nouvelle ferme
    Route::post('/', [FermeController::class, 'store'])->name('api.fermes.store');
    
    // Lister les fermes de l'utilisateur connecté
    Route::get('/', [FermeController::class, 'index'])->name('api.fermes.index');
    
    // Mettre à jour une ferme
    Route::put('/{id}', [FermeController::class, 'update'])->name('api.fermes.update');
    Route::patch('/{id}', [FermeController::class, 'update'])->name('api.fermes.update');
});

