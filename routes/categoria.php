<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\categoriaController;

Route::prefix('cadastro')
    ->middleware(['auth', 'verified'])
    ->group(function () {
        Route::get('/categoria', [categoriaController::class, 'index'])->name('categoria');
        Route::post('/categoria/store', [categoriaController::class, 'storecategoria'])->name('categoria.store');
        Route::patch('/categoria/update', [categoriaController::class, 'updatecategoria'])->name('categoria.update');
        Route::delete('/categoria/{CD_CATEGORIA}', [categoriaController::class, 'destroycategoria'])->name('categoria.destroy');
    });
