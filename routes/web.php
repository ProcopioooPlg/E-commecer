<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProdutoController;
use App\Http\Controllers\AuthController;
use App\Models\Categoria;
// Rotas públicas
Route::get('/', [ProdutoController::class, 'index']);
Route::get('/categoria/{categoria}', [ProdutoController::class, 'categoria']);

Route::get('/buscar', [ProdutoController::class, 'buscar']);

// Rotas de autenticação
Route::get('/register', [AuthController::class, 'showRegister']);
Route::post('/register', [AuthController::class, 'register']);
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout']);

Route::get('/carrinho', function () {
    return view('carrinho');
})->middleware('auth');

// Rotas de produtos (resource)
Route::resource('products', ProdutoController::class);

// Rota para o formulário de deletar (GET)
Route::get('/deletar-produto', [ProdutoController::class, 'deleteForm'])->name('products.delete.form');

// Rota para o dashboard admin
Route::get('/admin', [ProdutoController::class, 'dashboard'])->name('admin.dashboard');