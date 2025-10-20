<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\solicitanteController;



Route::prefix('cadastro')->middleware(['auth', 'verified'])->group(function () {
    Route::get('/solicitante',   [solicitanteController::class, 'index'])->middleware(['auth', 'verified'])->name('solicitante');
    Route::post('/solicitante/store', [solicitanteController::class, 'storeSolicitante'])->middleware(['auth', 'verified'])->name('solicitante.store');
    Route::patch('/solicitante/update', [solicitanteController::class, 'updateSolicitante'])->middleware(['auth', 'verified'])->name('solicitante.update');
    Route::delete('/solicitante/{id}',[solicitanteController::class, 'deleteSolicitante'])->middleware(['auth', 'verified'])->name('solicitante.destroy');
});