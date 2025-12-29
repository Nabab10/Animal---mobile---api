<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\FermeController;
use App\Http\Controllers\BovinController;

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
