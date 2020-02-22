<?php

namespace App\Providers;

use App\Page;
use App\Post;
use App\Category;
use Illuminate\Support\Facades\URL;
use App\Observers\GenerateSeoObserver;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        Page::observe(GenerateSeoObserver::class);
        Post::observe(GenerateSeoObserver::class);
        Category::observe(GenerateSeoObserver::class);

        Schema::defaultStringLength(191);

        if (preg_match('/^https/i', config('app.url'))) {
            URL::forceScheme('https');
        }
    }
}
