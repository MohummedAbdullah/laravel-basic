<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;

Route::get('/', function () {
    return view('welcome');
});
Route::get('/product', [App\Http\Controllers\ProductController::class, 'index']) -> name('product.index');
Route::get('/product/create', [App\Http\Controllers\ProductController::class, 'create']) -> name('product.create');
Route::get('/product/{product}/edit', [App\Http\Controllers\ProductController::class, 'edit']) -> name('product.edit');

Route::put('/product/{product}/update', [App\Http\Controllers\ProductController::class, 'update']) -> name('product.update');
Route::post('/product', [App\Http\Controllers\ProductController::class, 'store']) -> name('product.store');
