<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\Dashboard\PostController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');
Route::group(['prefix' => 'dashboard', 'as' => 'dashboard.'], function () {
    Route::resource('/posts', PostController::class);
});


