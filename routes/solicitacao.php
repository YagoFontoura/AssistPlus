<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\solicitacoesController;
use App\Http\Controllers\ReportSolicitacaoController;


//Relatório

Route::get('/solicitacao/relatorio-solicitacoes', [ReportSolicitacaoController::class, 'index'])->name('relatorio.index');
Route::get('/solicitacao/relatorio-atendimentos', [ReportSolicitacaoController::class, 'generateReport'])->name('relatorio.solicitacoes');

Route::get('/solicitacao',   [solicitacoesController::class, 'index'])->middleware(['auth', 'verified'])->name('solicitacao');
Route::get('/solicitacao/{CD_REGISTRO}', [solicitacoesController::class, 'consultaSolicitacao'])->name('solicitacao.consulta');
Route::post('/solicitacao/search', [solicitacoesController::class, 'searchSolicitacao'])->middleware(['auth', 'verified'])->name('solicitacao.search');
Route::post('/solicitacao/store', [solicitacoesController::class, 'storeSolicitacao'])->middleware(['auth', 'verified'])->name('solicitacao.store');
Route::post('/solicitacao/itstore', [solicitacoesController::class, 'storeItSolicitacao'])->middleware(['auth', 'verified'])->name('solicitacao.itstore');
Route::patch('/solicitacao/{id}', [solicitacoesController::class, 'updateSolicitacao'])->middleware(['auth', 'verified'])->name('solicitacao.edit');
Route::delete('/solicitacao/{id}', [solicitacoesController::class, 'deleteSolicitacao'])->middleware(['auth', 'verified'])->name('solicitacao.destroy');


Route::delete('/solicitacao/itdestroy/{id}', [solicitacoesController::class, 'itdestroy'])->name('solicitacao.itdestroy');
Route::put('/solicitacao/itupdate/{id}', [solicitacoesController::class, 'itupdate'])->name('solicitacao.itupdate');
