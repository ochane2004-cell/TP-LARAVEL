<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::view('/', 'home')->name('home');
Route::view('/about', 'about')->name('about');
Route::view('/contact', 'contact')->name('contact');

/////important
use App\Http\Controllers\ProductController;
Route::get('/produits', [ProductController::class, 'index'])->name('products.index');
Route::get('/produit/{id}', [ProductController::class, 'show'])->name('products.show');




use App\Http\Controllers\FormulaireController;
Route::get('/formulaire/create', [FormulaireController::class, 'create'])->name('Formulaire.create');
Route::post('/formulaire', [FormulaireController::class, 'store'])->name('Formulaire.store');

Route::get('/products/create', [ProductController::class, 'create'])
    ->name('products.create');
Route::post('/products/store', [ProductController::class, 'store'])
    ->name('products.store');
