<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])
    ->name('home');

Route::get('/produtos', [ProductController::class, 'index'])
    ->name('products.index');

Route::get('/produtos/{slug}', [ProductController::class, 'show'])
    ->name('products.show');
