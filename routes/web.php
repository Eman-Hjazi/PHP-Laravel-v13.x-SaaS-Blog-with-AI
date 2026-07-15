<?php

use App\Http\Controllers\Dashboard\NotificationController;
use App\Http\Controllers\Dashboard\PostController;
use App\Http\Controllers\FollowController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PostController as PublicPostController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');
Route::get('/posts/{slug}', [PublicPostController::class, 'show'])->name('posts.show');

Route::group([
    'prefix' => 'dashboard',
    'as' => 'dashboard.',
    'middleware' => ['auth:web', 'verified']
], function () {
    Route::put('posts/{post}/restore', [PostController::class, 'restore'])->name('posts.restore');

    Route::delete('posts/{post}/force', [PostController::class, 'forceDelete'])->name('posts.force-delete');

    Route::resource('/posts', PostController::class);


    Route::controller(NotificationController::class)
        ->prefix('notifications')
        ->name('notifications.')
        ->group(function () {

            Route::get('/', 'index')->name('index');


            Route::patch('{id}/read', 'read')->name('read');
            Route::patch('{id}/unread', 'unread')->name('unread');

            Route::delete('{id}', 'destroy')->name('destroy');
        });
});


Route::get('u/username', function () {})->name('users.profile');

Route::post('users/{user}/follow', [FollowController::class, 'store'])
    ->name('users.follow')
    ->middleware(['auth:web']);

Route::delete('users/{user}/unfollow', [FollowController::class, 'destroy'])
    ->name('users.unfollow')
    ->middleware(['auth:web']);
