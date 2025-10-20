<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\order_typeController;

Route::prefix('cadastro')->middleware(['auth', 'verified'])->group(function () {
    Route::get('/tipo_pedido', [order_typeController::class, 'index'])->name('pedido');
    Route::post('/tipo_pedido/store', [order_typeController::class, 'storeOrder_Type'])->name('pedido.store');
    Route::patch('/tipo_pedido/update', [order_typeController::class, 'updateOrder_Type'])->name('pedido.update');
    Route::delete('/tipo_pedido/{CD_TIP_PED}', [order_typeController::class, 'destroyOrder_type'])->name('pedido.destroy');
});