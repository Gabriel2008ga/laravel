<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AlunoController;

// Redireciona a raiz para a tela do professor
Route::get('/', function () {
    return redirect()->route('professor.index');
})->name('inicio');

// Área do Professor (Listagem de Alunos + Painel)
Route::get('/professor', [AlunoController::class, 'index'])->name('professor.index');

// Operações do CRUD de Alunos (Modais e Ações)
Route::post('/alunos', [AlunoController::class, 'store'])->name('alunos.store');
Route::put('/alunos/{aluno}', [AlunoController::class, 'update'])->name('alunos.update');
Route::delete('/alunos/{aluno}', [AlunoController::class, 'destroy'])->name('alunos.destroy');

// Rotas auxiliares para os links do cabeçalho
Route::get('/sobre', function () { return view('sobre'); })->name('sobre');
Route::get('/galeria', function () { return view('galeria'); })->name('galeria');
Route::get('/biblioteca', function () { return view('biblioteca'); })->name('biblioteca');
Route::get('/mencao', function () { return view('mencao'); })->name('mencao');