<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
use App\Http\Controllers\ProductController;

// Mengelompokkan rute berdasarkan URI /products dan Controller ProductController (Nilai 5 poin)
Route::prefix('products')->controller(ProductController::class)->group(function () {
    
    Route::get('/', 'index')->name('products');          // Rute /products (GET) - 10 poin
    Route::get('/create', 'create')->name('products.create'); // Rute /products/create (GET) - 10 poin
    Route::post('/store', 'store')->name('products.store');  // Rute /products/store (POST) - 10 poin
    
    Route::get('/show/{id}', 'show')->name('products.show'); // Rute /products/show/{id} (GET) - 10 poin
    Route::get('/edit/{id}', 'edit')->name('products.edit'); // Rute /products/edit/{id} (GET) - 10 poin
    Route::post('/update/{id}', 'update')->name('products.update'); // Rute /products/update/{id} (POST) - 10 poin
});