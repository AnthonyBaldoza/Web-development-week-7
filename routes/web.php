<?php

use App\Http\Controllers\ProductController;
use App\Http\Middleware\CheckProductAccess;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::resource('products', ProductController::class)
    ->middleware(CheckProductAccess::class);