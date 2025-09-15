<?php

namespace App\Providers;

use App\Models\Meta;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\ServiceProvider;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;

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
        Schema::defaultStringLength(191);
        Paginator::useBootstrap();
        view()->composer('*',function($view) {
            $meta = Meta::first();
            $lang = LaravelLocalization::getCurrentLocale() ;
            $view->with('meta', $meta)->with('lang', $lang);

        });
    }
}
