<?php

use Illuminate\Support\Facades\Route;
use App\Http\Middleware\LogAcessoMiddleware;
use App\Http\Controllers\PostagemController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\PublicacaoController;
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/postagens/{postagem}', [PostagemController::class, 'show'])->name('postagens.show');
/* ========================================================
   ROTAS DE PUBLICAÇÕES / NOTÍCIAS
   ======================================================== */
// Tela pública de lista das publicações (Aluno / Visitante)
Route::get('/publicacoes', [PublicacaoController::class, 'index'])->name('publicacoes.index');

// Tela exclusiva para ver os detalhes completos de uma publicação específica ("Ler mais")
Route::get('/publicacao/{id}', [PublicacaoController::class, 'show'])->name('publicacoes.show');

// Tela do professor para gerenciar/cadastrar publicações
Route::get('/professor/publicacoes', [PublicacaoController::class, 'professorIndex'])->name('professor.publicacoes.index');

// Rota de salvamento do formulário enviando fotos
Route::post('/publicacao', [PublicacaoController::class, 'store'])->name('publicacoes.store');
// Rotas de Login e Logout (Acessíveis para todos)
Route::get('/login', [LoginController::class, 'showForm'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->name('login.post');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// Rotas protegidas (Apenas para quem inseriu Nome e E-mail no Login)
Route::middleware('auth')->group(function () {
    Route::get('/', [PostagemController::class, 'index']);
    
    // O ->parameters força o Laravel a usar {postagem} nas URLs e evita erros de parâmetros ausentes
    Route::resource('postagens', PostagemController::class)->parameters([
        'postagens' => 'postagem'
    ]);
});