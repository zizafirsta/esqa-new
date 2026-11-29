<?php
namespace App\Providers;
use App\Support\Cart;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;

class AppServiceProvider extends ServiceProvider {
    public function register(): void {}
    public function boot(): void {
        View::composer('layouts.app', fn($v) => $v->with(['cartCount' => Cart::count(), 'wishCount' => count(session('wish', []))]));
    }
}
