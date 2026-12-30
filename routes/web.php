<?php

use App\Http\Controllers\PaymentController;
use App\Http\Controllers\StorefrontController;
use Illuminate\Support\Facades\Route;

Route::get('/', [StorefrontController::class, 'home'])->name('home');
Route::get('/shop', [StorefrontController::class, 'shop'])->name('shop');
Route::get('/product/{slug}', [StorefrontController::class, 'product'])->name('product');
Route::post('/product/{slug}/review', [StorefrontController::class, 'submitReview'])->middleware('throttle:5,1')->name('product.review');
Route::get('/cart', [StorefrontController::class, 'cart'])->name('cart');
Route::get('/cart/drawer', [StorefrontController::class, 'cartDrawer'])->name('cart.drawer');
Route::post('/cart/add', [StorefrontController::class, 'addToCart'])->name('cart.add');
Route::post('/cart/coupon', [StorefrontController::class, 'applyCoupon'])->middleware('throttle:20,1')->name('cart.coupon');
Route::post('/cart/coupon/remove', [StorefrontController::class, 'removeCoupon'])->name('cart.coupon.remove');
Route::post('/cart/update', [StorefrontController::class, 'updateCart'])->name('cart.update');
Route::post('/cart/remove/{id}', [StorefrontController::class, 'removeFromCart'])->name('cart.remove');
Route::get('/checkout', [StorefrontController::class, 'checkout'])->name('checkout');
Route::post('/checkout', [StorefrontController::class, 'placeOrder'])->middleware('throttle:10,1')->name('checkout.place');
Route::get('/pay/{orderNumber}', [PaymentController::class, 'start'])->name('payment.start');
Route::match(['get', 'post'], '/payment/{gateway}/return', [PaymentController::class, 'handleReturn'])->name('payment.return');
Route::get('/payment/failed/{orderNumber}', [PaymentController::class, 'failed'])->name('payment.failed');
Route::post('/payment/switch-cod/{orderNumber}', [PaymentController::class, 'switchCod'])->middleware('throttle:10,1')->name('payment.cod');
Route::get('/payment/test/{method}', [PaymentController::class, 'testStart'])->name('payment.test');
Route::get('/order-success/{orderNumber}', [StorefrontController::class, 'orderSuccess'])->name('order.success');
Route::get('/track-order', [StorefrontController::class, 'trackOrder'])->middleware('throttle:20,1')->name('track.order');
Route::get('/bundles', [StorefrontController::class, 'bundles'])->name('bundles');
Route::get('/contact', [StorefrontController::class, 'contact'])->name('contact');
Route::post('/contact', [StorefrontController::class, 'contactSubmit'])->middleware('throttle:10,1')->name('contact.submit');
Route::get('/blog', [StorefrontController::class, 'blogIndex'])->name('blog');
Route::get('/blog/{slug}', [StorefrontController::class, 'blogShow'])->name('blog.show');
Route::post('/newsletter', [StorefrontController::class, 'newsletterSubscribe'])->middleware('throttle:10,1')->name('newsletter.subscribe');
Route::get('/page/{slug}', [StorefrontController::class, 'page'])->name('page');

// Legacy static template: admin-only and redirected to the real admin panel
Route::get('/dashboard', fn () => redirect('/admin'))->name('dashboard');
