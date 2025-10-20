<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\cidadaoController;
use App\Http\Controllers\ReportCidadaoController;

Route::prefix('cadastro')->middleware(['auth', 'verified'])->group(function () {

    //Relatório
    Route::get('/cidadao/relatorio-cidadao', [ReportCidadaoController::class, 'index'])->name('cidadao.relatorio.index');
    Route::get('/cidadao/gerar-relatorio-cidadao', [ReportCidadaoController::class, 'generateReport'])->name('gerar.relatorio.cidadao');
    Route::get('/cidadao/aniversariantes', [ReportCidadaoController::class, 'reportAniversariante'])->name('relatorio.aniversariante');


    Route::get('/cidadao', [cidadaoController::class, 'index'])->middleware(['auth', 'verified'])->name('cidadao');
    Route::post('/cidadao/search', [cidadaoController::class, 'searchCidadao'])->middleware(['auth', 'verified'])->name('cidadao.search');
    Route::post('/cidadao/store', [cidadaoController::class, 'storeCidadao'])->middleware(['auth', 'verified'])->name('cidadao.store');
    Route::patch('/cidadao/update', [cidadaoController::class, 'updateCidadao'])->middleware(['auth', 'verified'])->name('cidadao.update');
    Route::delete('/cidadao/{id}', [cidadaoController::class, 'deleteCidadao'])->middleware(['auth', 'verified'])->name('cidadao.destroy');
    Route::get('/cidadao/history/{id}', [cidadaoController::class, 'getHistory'])->middleware(['auth', 'verified'])->name('cidadao.history');


});