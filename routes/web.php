<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;

Route::get('/', function () {
    return redirect()->route('products.index');
});

// Category Routes
Route::get('/categories/create', [ProductController::class, 'createCategory'])->name('categories.create');
Route::post('/categories', [ProductController::class, 'storeCategory'])->name('categories.store');

// Product Routes
Route::get('/products', [ProductController::class, 'index'])->name('products.index');
Route::get('/products/create', [ProductController::class, 'createProduct'])->name('products.create');
Route::post('/products', [ProductController::class, 'storeProduct'])->name('products.store');

// Edit, Update, Delete Routes
Route::get('/products/{id}/edit', [ProductController::class, 'edit'])->name('products.edit');
Route::put('/products/{id}', [ProductController::class, 'update'])->name('products.update');
Route::delete('/products/{id}', [ProductController::class, 'destroy'])->name('products.destroy');