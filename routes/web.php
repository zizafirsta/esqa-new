<?php
use App\Http\Controllers\{AdminController, CartController, CheckoutController, PageController, ShadeController, ShopController};
use Illuminate\Support\Facades\Route;

Route::get('/', [ShopController::class, 'home'])->name('home');
Route::get('/shop', [ShopController::class, 'index'])->name('shop');
Route::get('/product/{product}', [ShopController::class, 'show'])->name('product');
Route::post('/product/{product}/review', [ShopController::class, 'review'])->name('review.store');
Route::get('/api/suggest', [ShopController::class, 'suggest'])->name('suggest');

Route::get('/shade-finder', [ShadeController::class, 'index'])->name('shade');
Route::post('/shade-finder/save', [ShadeController::class, 'save'])->name('shade.save');

Route::get('/cart', [CartController::class, 'index'])->name('cart');
Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add');
Route::post('/cart/update', [CartController::class, 'update'])->name('cart.update');
Route::post('/cart/remove', [CartController::class, 'remove'])->name('cart.remove');
Route::get('/wishlist', [CartController::class, 'wishlist'])->name('wish');
Route::post('/wishlist/{product}', [CartController::class, 'toggleWish'])->name('wish.toggle');

Route::get('/checkout', [CheckoutController::class, 'show'])->name('checkout');
Route::get('/checkout/quote', [CheckoutController::class, 'quote'])->name('quote');
Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');
Route::get('/orders', [CheckoutController::class, 'orders'])->name('orders');
Route::get('/order/{number}', [CheckoutController::class, 'order'])->name('order.show');
Route::post('/order/{number}/pay', [CheckoutController::class, 'pay'])->name('order.pay');
Route::post('/order/{number}/cancel', [CheckoutController::class, 'cancel'])->name('order.cancel');

Route::get('/faq', [PageController::class, 'faq'])->name('faq');
Route::get('/about', [PageController::class, 'about'])->name('about');
Route::get('/gift-card', [PageController::class, 'gift'])->name('gift');
Route::post('/contact', [PageController::class, 'contact'])->name('contact');

Route::get('/admin/login', [AdminController::class, 'login'])->name('admin.login');
Route::post('/admin/login', [AdminController::class, 'auth'])->name('admin.auth');
Route::middleware('admin')->prefix('admin')->group(function () {
    Route::get('/', [AdminController::class, 'index'])->name('admin.index');
    Route::post('/logout', [AdminController::class, 'logout'])->name('admin.logout');
    Route::post('/orders/{order}', [AdminController::class, 'order'])->name('admin.order');
    Route::post('/reviews/{review}/approve', [AdminController::class, 'approve'])->name('admin.approve');
    Route::delete('/reviews/{review}', [AdminController::class, 'destroyReview'])->name('admin.review.delete');
    Route::post('/shades/{shade}', [AdminController::class, 'shade'])->name('admin.shade');
    Route::post('/products/{product}', [AdminController::class, 'product'])->name('admin.product');
});
