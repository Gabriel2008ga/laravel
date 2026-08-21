<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AlunoController;

// Redireciona a página inicial para /alunos
Route::get('/', function () {
    return redirect()->route('alunos.index');
});

Route::get('/alunos', [AlunoController::class, 'index'])->name('alunos.index');
Route::post('/alunos', [AlunoController::class, 'store'])->name('alunos.store');
Route::put('/alunos/{aluno}', [AlunoController::class, 'update'])->name('alunos.update');
Route::delete('/alunos/{aluno}', [AlunoController::class, 'destroy'])->name('alunos.destroy');