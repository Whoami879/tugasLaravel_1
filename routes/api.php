<?php
namespace App\Http\Controllers\Api;

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ProductController;

Route::name('api.')->group(function () {
    Route::apiResource('products', ProductController::class);
});