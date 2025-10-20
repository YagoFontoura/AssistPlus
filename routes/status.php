<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\statusController;

Route::prefix('cadastro')->middleware(['auth', 'verified'])->group(function () {
    Route::get('/status', [statusController::class, 'index'])->middleware(['auth', 'verified'])->name('status');
    Route::post('/status/store', [statusController::class, 'storeStatus'])->middleware(['auth', 'verified'])->name('status.store');
    Route::patch('/status/{id}', [statusController::class, 'updateStatus'])->middleware(['auth', 'verified'])->name('status.edit');
    Route::delete('/status/{id}',[statusController::class, 'deleteStatus'])->middleware(['auth', 'verified'])->name('status.destroy');
});

