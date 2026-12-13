<?php

namespace App\Providers;

use App\Support\Cart;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Data global untuk header: badge keranjang, wishlist, dan saran pencarian.
        View::composer('layouts.app', function ($view) {
            $view->with([
                'cartCount' => Cart::count(),
                'wishlistCount' => count(session('wishlist', [])),
                'searchHistory' => session('search_history', []),
                'shadeProfile' => session('shade_profile'),
            ]);
        });
    }
}
