<?php

use App\Http\Controllers\NewProductController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Route::get('/products', [ProductController::class, 'index']); --> yang lama kalian comment

Route::resource('products', NewProductController::class);
// get / show data --> /product/
// add product --> /product/add
// edit product --> /product/edit
// delete product --> /product/delete
