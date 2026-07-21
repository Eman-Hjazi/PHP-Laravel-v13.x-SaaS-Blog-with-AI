<?php

namespace App\Providers;

use App\Listeners\IncrementPostViews;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        if(request()->is('dashboard/*')) {
            Paginator::useTailwind();
        }else{
            Paginator::useBootstrap();
        }
        // Event::listen('post.viewed', IncrementPostViews::class);

        JsonResource::withoutWrapping();
    }
}
