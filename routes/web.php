<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MencaoController;

// Rota principal
Route::get('/', function () {
    return redirect()->route('mencao');
});

// Suas rotas do back-end
Route::get('/mencao', [MencaoController::class, 'index'])->name('mencao');
Route::post('/mencao', [MencaoController::class, 'store'])->name('mencao.store');

// Rotas temporárias só pro seu menu não quebrar (depois o seu amigo substitui)
Route::get('/inicio', function () { return view('mencao'); })->name('inicio');
Route::get('/sobre', function () { return view('mencao'); })->name('sobre');
Route::get('/galeria', function () { return view('mencao'); })->name('galeria');
Route::get('/biblioteca', function () { return view('mencao'); })->name('biblioteca');
Route::get('/escolha', function () { return view('mencao'); })->name('escolha');
Route::get('/entrar', function () { return view('mencao'); })->name('entrar');