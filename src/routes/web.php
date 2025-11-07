<?php

use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Auth\UserAuthController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// ============================
// Public Routes
// ============================
Route::get('/', [HomeController::class, 'home'])->name('home');

// ============================
// Guest Routes (Belum Login)
// ============================
Route::middleware('guest')->group(function () {
    // Register
    Route::controller(RegisterController::class)->group(function () {
        Route::get('/register', 'create')->name('register');
        Route::post('/register', 'store')->name('register.store');
    });

    // Login
    Route::controller(UserAuthController::class)->group(function () {
        Route::get('/login', 'showLogin')->name('login');
        Route::post('/login', 'store')->name('login.store');
    });
});

// ============================
// Authenticated Routes (Semua User Login)
// ============================
Route::middleware(['auth'])->group(function () {

    // Logout
    Route::post('/logout', [UserAuthController::class, 'destroy'])->name('logout');

    // ========== PRODUCTS ==========
    Route::prefix('products')->name('products.')->controller(ProductController::class)->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('/{id}', 'show')->name('show');
    });

    // ========== ORDERS ==========
    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/success/{order}', [OrderController::class, 'success'])->name('orders.success');


    // ========== USER PROFILE ==========
    Route::prefix('user/profile')->name('user.')->controller(UserController::class)->group(function () {
        Route::get('/', 'profile')->name('profile');

        // Update user info
        Route::post('/update-password', 'updatePassword')->name('updatePassword');
        Route::post('/update-name/{id}', 'updateName')->name('updateName');
        Route::post('/update-email/{id}', 'updateEmailByUserId')->name('updateEmail');
        Route::post('/update-phone/{id}', 'updatePhoneByUserId')->name('updatePhone');
        Route::post('/add-phone/{id}', 'addPhoneByUserId')->name('addPhone');
    });

    // ========== ADDRESS ==========
    Route::prefix('address')->name('address.')->controller(UserController::class)->group(function () {
        Route::post('/add', 'addAddress')->name('add');
        Route::delete('/{id}', 'deleteById')->name('delete'); // pakai DELETE
        Route::put('/{id}', 'updateAddressById')->name('update');
    });

    // ========== CART ==========
    Route::prefix('cart')->name('cart.')->controller(CartController::class)->group(function () {
        Route::get('/', 'index')->name('index');
        Route::post('/add/{productId}', 'addToCart')->name('add');
        Route::put('/qty/add/{itemId}', 'qtyAdd')->name('qtyAdd');
        Route::put('/qty/minus/{itemId}', 'qtyMinus')->name('qtyMinus');
        Route::delete('/remove/{itemId}', 'removeFromCart')->name('remove');
        // Route::get('/checkout', 'checkout')->name('checkout');
    });

    Route::post('/checkout', [CheckoutController::class, 'checkout'])->name('cart.checkout');
    Route::get('/checkout/show', [CheckoutController::class, 'show'])->name('checkout.show');
    Route::post('/checkout/confirm', [CheckoutController::class, 'confirm'])->name('checkout.confirm');

});

// ============================
// Role-Based Routes
// ============================

// ---- User Only ----
Route::middleware(['auth', 'role:user'])->group(function () {
    Route::get('/test', fn() => redirect()->back()->with('success', 'You are user'));
});

// ---- Admin + Superadmin ----
Route::middleware(['auth', 'role:admin,superadmin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/test', fn() => redirect()->back()->with('success', 'You are admin/superadmin'));
    });

// ---- Admin Middleware Alternative ----
Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        // Route tambahan khusus admin di sini
    });

// ---- Superadmin Only ----
Route::middleware(['auth', 'role:superadmin'])
    ->prefix('superadmin')
    ->name('superadmin.')
    ->group(function () {
        // Route khusus superadmin di sini
    });

// ---- Superadmin Middleware Alternative ----
Route::middleware(['auth', 'superadmin'])->group(function () {
    // Route tambahan superadmin lain
});
