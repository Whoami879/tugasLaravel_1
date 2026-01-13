<?php

use Illuminate\Support\Facades\Route;
use App\http\Controllers\ProductController;
use App\Models\Product;

// Route::resource('/products', function (){
//     return Product::all();
// });

Route::resource('/products', ProductController::class);

// Route::get('/', function () {
//     return view('welcome');
// });
