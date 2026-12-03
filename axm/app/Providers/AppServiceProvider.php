<?php

namespace App\Providers;

use App\Services\Cart;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // El carrito se construye con la sesión de la petición actual.
        $this->app->bind(Cart::class, fn ($app) => new Cart($app['session.store']));
    }

    public function boot(): void
    {
        Paginator::defaultView('pagination.axm');
        Paginator::defaultSimpleView('pagination.axm');

        View::composer('layouts.app', function ($view) {
            $view->with('cartCount', app(Cart::class)->count());
        });
    }
}
