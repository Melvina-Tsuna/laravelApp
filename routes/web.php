<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BaseController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\ProduitController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\CommandeController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return Auth::check()
        ? redirect()->route('bases.index')
        : redirect()->route('login.form');
})->name('home');

Route::get('/connexion', [AuthController::class, 'showLogin'])->name('login.form');
Route::post('/connexion', [AuthController::class, 'login'])->name('login');
Route::get('/inscription', [AuthController::class, 'showRegister'])->name('register.form');
Route::post('/inscription', [AuthController::class, 'register'])->name('register');
Route::post('/deconnexion', [AuthController::class, 'logout'])->name('logout');

// Decommente ce groupe pour exiger une connexion avant d'acceder au CRUD Base.
Route::middleware('auth')->group(function () {
    Route::get('/bases', [BaseController::class, 'index'])->name('bases.index');
    Route::get('/bases/creer', [BaseController::class, 'create'])->name('bases.create');
    Route::post('/bases', [BaseController::class, 'store'])->name('bases.store');
    Route::get('/bases/{base}', [BaseController::class, 'show'])->name('bases.show');
    Route::get('/bases/{base}/modifier', [BaseController::class, 'edit'])->name('bases.edit');
    Route::put('/bases/{base}', [BaseController::class, 'update'])->name('bases.update');
    Route::delete('/bases/{base}', [BaseController::class, 'destroy'])->name('bases.destroy');
});

// Decommente ce groupe pour exiger une connexion avant d'acceder au CRUD Base.
Route::middleware('auth')->group(function () {
    Route::get('/clients', [ClientController::class, 'index'])->name('clients.index');
    Route::get('/clients/creer', [ClientController::class, 'create'])->name('clients.create');
    Route::post('/clients', [ClientController::class, 'store'])->name('clients.store');
    Route::get('/clients/{client}', [ClientController::class, 'show'])->name('clients.show');
    Route::get('/clients/{client}/modifier', [ClientController::class, 'edit'])->name('clients.edit');
    Route::put('/clients/{client}', [ClientController::class, 'update'])->name('clients.update');
    Route::delete('/clients/{client}', [ClientController::class, 'destroy'])->name('clients.destroy');
});
// Decommente ce groupe pour exiger une connexion avant d'acceder au CRUD Base.
Route::middleware('auth')->group(function () {
    Route::get('/produits', [ProduitController::class, 'index'])->name('produits.index');
    Route::get('/produits/creer', [ProduitController::class, 'create'])->name('produits.create');
    Route::post('/produits', [ProduitController::class, 'store'])->name('produits.store');
    Route::get('/produits/{produit}', [ProduitController::class, 'show'])->name('produits.show');
    Route::get('/produits/{produit}/modifier', [ProduitController::class, 'edit'])->name('produits.edit');
    Route::put('/produits/{produit}', [ProduitController::class, 'update'])->name('produits.update');
    Route::delete('/produits/{produit}', [ProduitController::class, 'destroy'])->name('produits.destroy');
});
// Decommente ce groupe pour exiger une connexion avant d'acceder au CRUD Base.
Route::middleware('auth')->group(function () {
    Route::get('/articles', [ArticleController::class, 'index'])->name('articles.index');
    Route::get('/articles/creer', [ArticleController::class, 'create'])->name('articles.create');
    Route::post('/articles', [ArticleController::class, 'store'])->name('articles.store');
    Route::get('/articles/{article}', [ArticleController::class, 'show'])->name('articles.show');
    Route::get('/articles/{article}/modifier', [ArticleController::class, 'edit'])->name('articles.edit');
    Route::put('/articles/{article}', [ArticleController::class, 'update'])->name('articles.update');
    Route::delete('/articles/{article}', [ArticleController::class, 'destroy'])->name('articles.destroy');
});
// Decommente ce groupe pour exiger une connexion avant d'acceder au CRUD Base.
Route::middleware('auth')->group(function () {
    Route::get('/commandes', [CommandeController::class, 'index'])->name('commandes.index');
    Route::get('/commandes/creer', [CommandeController::class, 'create'])->name('commandes.create');
    Route::post('/commandes', [CommandeController::class, 'store'])->name('commandes.store');
    Route::get('/commandes/{commande}', [CommandeController::class, 'show'])->name('commandes.show');
    Route::get('/commandes/{commande}/modifier', [CommandeController::class, 'edit'])->name('commandes.edit');
    Route::put('/commandes/{commande}', [CommandeController::class, 'update'])->name('commandes.update');
    Route::delete('/commandes/{commande}', [CommandeController::class, 'destroy'])->name('commandes.destroy');
});
