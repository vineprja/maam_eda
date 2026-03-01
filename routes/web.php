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

// ⭐ Add this line - Delete Route
Route::delete('/products/{id}', [ProductController::class, 'destroy'])->name('products.destroy');