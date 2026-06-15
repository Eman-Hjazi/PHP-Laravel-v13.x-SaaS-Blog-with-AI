<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\Dashboard\PostController;
use App\Http\Controllers\PostController as PublicPostController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');
Route::get('/posts/{slug}', [PublicPostController::class, 'show'])->name('posts.show');
Route::group([
    'prefix' => 'dashboard',
     'as' => 'dashboard.',
     'middleware' => ['auth:web','verified']
    ], function () {
    Route::resource('/posts', PostController::class);
});



