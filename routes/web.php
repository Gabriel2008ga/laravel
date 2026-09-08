<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MencaoController;

// Rotas de gerenciamento de menção (Professor)
Route::get('/professor/mencao/{id}/edit', [MencaoController::class, 'edit'])->name('mencao.edit');
Route::put('/professor/mencao/{id}', [MencaoController::class, 'update'])->name('mencao.update');
Route::delete('/professor/mencao/{id}', [MencaoController::class, 'destroy'])->name('mencao.destroy');

// Rota inicial redireciona para a tela do Professor
Route::get('/', function () {
    return redirect()->route('professor.mencao');
});

// Área do Professor (Painel de Criação e Listagem)
Route::get('/professor/mencao', [MencaoController::class, 'indexProfessor'])->name('professor.mencao');
Route::post('/professor/mencao', [MencaoController::class, 'store'])->name('mencao.store');

// Área do Aluno
Route::get('/aluno/mencao', [MencaoController::class, 'indexAluno'])->name('aluno.mencao');

// Área Pública (Visitantes)
Route::get('/mencao', [MencaoController::class, 'indexPublico'])->name('publico.mencao');

// Visualizar detalhes da menção
Route::get('/mencao/{id}', [MencaoController::class, 'show'])->name('mencao.show');

// Rotas auxiliares de navegação
Route::get('/inicio', function () { return view('mencao'); })->name('inicio');
Route::get('/sobre', function () { return view('mencao'); })->name('sobre');
Route::get('/galeria', function () { return view('mencao'); })->name('galeria');
Route::get('/biblioteca', function () { return view('mencao'); })->name('biblioteca');
Route::get('/escolha', function () { return view('mencao'); })->name('escolha');
Route::get('/entrar', function () { return view('mencao'); })->name('entrar');