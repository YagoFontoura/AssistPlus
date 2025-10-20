<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\solicitacoesController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Http;

require base_path('routes/area.php');
require base_path('routes/cidadao.php');
require base_path('routes/order_type.php');
require base_path('routes/solicitante.php');
require base_path('routes/solicitacao.php');
require base_path('routes/categoria.php');


Route::get('/', function () {
    return view('auth.login');
})->middleware('guest');


//Register
Route::get('register', [RegisteredUserController::class, 'create'])->middleware(['auth', 'verified'])->name('register');
Route::post('register', [RegisteredUserController::class, 'store'])->middleware(['auth', 'verified']);

//Dashboard
Route::get('/dashboard', function () {
    return view('dashboard.index');
})->middleware(['auth', 'verified'])->name('dashboard');

//Buscar CEP
Route::get('/buscar-endereco/{cep}', function ($cep) {
    $response = Http::get("https://viacep.com.br/ws/{$cep}/json/");
    if ($response->successful()) {
        return response()->json($response->json());
    }
    return response()->json(['error' => 'CEP não encontrado'], 404);
});



//Middleware
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';
