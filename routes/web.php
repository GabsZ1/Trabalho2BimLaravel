<?php

use App\Http\Controllers\ClientController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\TarefaController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/teste', function () {
    return 'Chegou aqui';
});

// rotas dos clientes

Route::get('/clients', [ClientController::class, 'index'])->name('clients.index');

Route::get('/clients/create', [ClientController::class, 'create'])->name('clients.create');

Route::get('/clients/{id}', [ClientController::class, 'show'])->name('clients.show');

Route::get('/clients/{id}/edit', [ClientController::class, 'edit'])->name('clients.edit');

Route::post('/clients', [ClientController::class, 'store'])->name('clients.store');

// rotas dos produtos

Route::get('/products', [ProductController::class, 'index'])->name('products.index');

Route::get('/products/create', [ProductController::class, 'create'])->name('products.create');

Route::get('/products/{id}', [ProductController::class, 'show'])->name('products.show');

Route::get('/products/{id}/edit', [ProductController::class, 'edit'])->name('products.edit');

Route::post('/products', [ProductController::class, 'store'])->name('products.store');

// rotas do trabalho 2 BIMESTRE

//http:127.0.0.1:8000/tarefas
Route::get('/tarefas', [TarefaController::class, 'index'])->name('tarefas.index');

//http:127.0.0.1:8000/tarefas/create
Route::get('/tarefas/create', [TarefaController::class, 'create'])->name('tarefas.create');

//http:127.0.0.1:8000/tarefas/1
Route::get('/tarefas/{id}', [TarefaController::class, 'show'])->name('tarefas.show');

//http:127.0.0.1:8000/tarefas/edit
Route::get('/tarefas/{id}/edit', [TarefaController::class, 'edit'])->name('tarefas.edit');

Route::post('/tarefas', [TarefaController::class, 'store'])->name('tarefas.store');

Route::put('/tarefas/{id}', [TarefaController::class, 'update'])->name('tarefas.update');

Route::delete('/tarefas/{id}', [TarefaController::class, 'destroy'])->name('tarefas.destroy');
