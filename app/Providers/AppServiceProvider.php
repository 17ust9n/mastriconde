<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;

class AppServiceProvider extends ServiceProvider
{
    public function boot()
    {
        View::composer('*', function ($view) {
            $shopcart = session()->get('shopcart', []);
            $totalCarrito = 0;
            foreach ($shopcart as $item) {
                $totalCarrito += $item['cantidad'];
            }
            $view->with('totalCarrito', $totalCarrito);
        });
    }
    
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
}
