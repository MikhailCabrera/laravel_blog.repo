<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BlogController;

Route::get('/', [BlogController::class, 'index']);
Route::resource('blogs', BlogController::class);
// Remove this duplicate line: Route::get('/blogs/create', [BlogController::class, 'create'])->name('blogs.create');
