<?php

use App\Http\Controllers\Admin\AdminAuthController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ShadeFinderController;
use App\Http\Controllers\ShopController;
use App\Http\Controllers\WishlistController;
use Illuminate\Support\Facades\Route;

// Pembeli
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/shop', [ShopController::class, 'index'])->name('shop');
Route::post('/shop/history/clear', [ShopController::class, 'clearHistory'])->name('shop.history.clear');
Route::get('/product/{product}', [ProductController::class, 'show'])->name('product.show');
Route::post('/product/{product}/reviews', [ProductController::class, 'storeReview'])->name('product.review');

Route::get('/shade-finder', [ShadeFinderController::class, 'index'])->name('shade-finder');
Route::post('/shade-finder/save', [ShadeFinderController::class, 'save'])->name('shade-finder.save');
Route::post('/shade-finder/reset', [ShadeFinderController::class, 'reset'])->name('shade-finder.reset');

Route::get('/cart', [CartController::class, 'index'])->name('cart');
Route::post('/cart', [CartController::class, 'add'])->name('cart.add');
Route::patch('/cart/{shadeId}', [CartController::class, 'update'])->name('cart.update');
Route::delete('/cart/{shadeId}', [CartController::class, 'remove'])->name('cart.remove');

Route::get('/wishlist', [WishlistController::class, 'index'])->name('wishlist');
Route::post('/wishlist/{product}', [WishlistController::class, 'toggle'])->name('wishlist.toggle');

Route::get('/checkout', [CheckoutController::class, 'show'])->name('checkout');
Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');

Route::get('/orders', [OrderController::class, 'index'])->name('orders');
Route::get('/order/{order}', [OrderController::class, 'show'])->name('order.show');
Route::post('/order/{order}/pay', [OrderController::class, 'pay'])->name('order.pay');
Route::post('/order/{order}/cancel', [OrderController::class, 'cancel'])->name('order.cancel');

Route::get('/faq', [PageController::class, 'faq'])->name('faq');
Route::get('/about', [PageController::class, 'about'])->name('about');
Route::get('/gift-card', [PageController::class, 'giftCard'])->name('gift-card');
Route::post('/contact', [PageController::class, 'contact'])->name('contact');
Route::post('/newsletter', [PageController::class, 'newsletter'])->name('newsletter');

// Admin
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [AdminAuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AdminAuthController::class, 'login'])->middleware('throttle:5,1')->name('login.post');
    Route::post('/logout', [AdminAuthController::class, 'logout'])->name('logout');

    Route::middleware('admin')->group(function () {
        Route::get('/', [AdminController::class, 'index'])->name('dashboard');
        Route::patch('/orders/{order}', [AdminController::class, 'updateOrder'])->name('orders.update');
        Route::post('/reviews/{review}/approve', [AdminController::class, 'approveReview'])->name('reviews.approve');
        Route::delete('/reviews/{review}', [AdminController::class, 'deleteReview'])->name('reviews.delete');
        Route::patch('/products/{product}/price', [AdminController::class, 'updatePrice'])->name('products.price');
        Route::patch('/shades/{shade}/stock', [AdminController::class, 'updateStock'])->name('shades.stock');
    });
});
