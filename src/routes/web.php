<?php

use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Auth\UserAuthController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/register', [RegisterController::class, 'create'])->name('register');
Route::post('/register', [RegisterController::class, 'store'])->name('register.store');

Route::get('/login', [UserAuthController::class, 'showLogin'])->name('login');
Route::post('/login', [UserAuthController::class, 'store'])->name('login.store');
Route::post('/logout', [UserAuthController::class, 'destroy'])->name('logout');

Route::get('/', [HomeController::class, 'home'])->name('home');

Route::get('/products', [ProductController::class, 'index'])->middleware('auth')->name('products');
Route::get('/products/{id}', [ProductController::class, 'show'])->middleware('auth')->name('products.show');

Route::get('/orders', [OrderController::class, 'index'])->middleware('auth')->name('orders');

// User Profile Routes
Route::get('/user/profile', [UserController::class, 'profile'])->middleware('auth')->name('user.profile');
Route::post('/user/profile/update-password', [UserController::class, 'updatePassword'])->middleware('auth')->name('user.updatePassword');

// Cart Routes
Route::get('/cart', [CartController::class, 'index'])->middleware('auth')->name('cart');
Route::post('/cart/add/{productId}', [CartController::class, 'addToCart'])->middleware('auth')->name('cart.add');
Route::put('/cart/qtyAdd/{itemId}', [CartController::class, 'qtyAdd'])->middleware('auth')->name('cart.qtyAdd');
Route::put('/cart/qtyMinus/{itemId}', [CartController::class, 'qtyMinus'])->middleware('auth')->name('cart.qtyMinus');
Route::get('/cart/remove/{itemId}', [CartController::class, 'removeFromCart'])->middleware('auth')->name('cart.remove');
Route::get('/cart/checkout', [CartController::class, 'checkout'])->middleware('auth')->name('cart.checkout');

Route::get('/test', function () {
    return redirect()->back()->with('error', 'Flash message berhasil ditampilkan!');
});