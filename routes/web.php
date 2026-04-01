<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProductController; // adicionei aqui

/*
|--------------------------------------------------------------------------
| Página inicial
|--------------------------------------------------------------------------
|
| Se o usuário estiver logado, redireciona para o dashboard.
| Caso contrário, mostra a página de login (ou welcome).
|
*/
Route::get('/', function () {
    return auth()->check() ? redirect()->route('dashboard') : view('auth.login');
});

/*
|--------------------------------------------------------------------------
| Rotas de autenticação
|--------------------------------------------------------------------------
|
| Importa todas as rotas do auth.php (login, register, logout, reset, etc.)
| Middleware já configurado corretamente lá.
|
*/
require __DIR__.'/auth.php';

/*
|--------------------------------------------------------------------------
| Rotas protegidas - Dashboard e Tarefas
|--------------------------------------------------------------------------
|
| Apenas usuários logados podem acessar essas rotas.
|
*/
Route::middleware(['auth'])->group(function () {

    // Dashboard principal
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    // CRUD completo de tarefas
    Route::resource('tasks', TaskController::class);

    // Marcar tarefa como concluída
    Route::patch('/tasks/{task}/concluir', [TaskController::class, 'concluir'])
        ->name('tasks.concluir');

    // **Minha adição** — rota para produtos (apenas index para listar)
    Route::resource('products', ProductController::class)->only(['index']);
});


Route::middleware(['auth'])->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Tarefas
    Route::resource('tasks', TaskController::class);
    Route::patch('/tasks/{task}/concluir', [TaskController::class, 'concluir'])->name('tasks.concluir');

    // Produtos
    Route::resource('products', ProductController::class);
});