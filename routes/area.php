<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\areaController;

Route::prefix('cadastro')->middleware(['auth', 'verified'])->group(function () {
    Route::get('/area', [areaController::class, 'index'])->name('area');
    Route::post('/area/store', [areaController::class, 'storeArea'])->name('area.store');
    Route::patch('/area/update', [areaController::class, 'updateArea'])->name('area.update');
    Route::delete('/area/{CD_AREA}', [areaController::class, 'destroyArea'])->name('area.destroy');
});