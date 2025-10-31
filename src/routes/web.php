<?php

use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Auth\UserAuthController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'home'])->name('home');

Route::middleware('guest')->group(function () {
    Route::get('/register', [RegisterController::class, 'create'])->name('register');
    Route::post('/register', [RegisterController::class, 'store'])->name('register.store');

    Route::get('/login', [UserAuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [UserAuthController::class, 'store'])->name('login.store');
});

// Authenticated routes - All users
Route::middleware(['auth'])->group(function () {
    Route::post('/logout', [UserAuthController::class, 'destroy'])->name('logout');

    // Products
    Route::get('/products', [ProductController::class, 'index'])->name('products');
    Route::get('/products/{id}', [ProductController::class, 'show'])->name('products.show');

    //Orders
    Route::get('/orders', [OrderController::class, 'index'])->name('orders');

    // User Profile Routes
    Route::get('/user/profile', [UserController::class, 'profile'])->name('user.profile');
    Route::post('/user/profile/update-password', [UserController::class, 'updatePassword'])->name('user.updatePassword');

    Route::post('/user/profile/update-name/{id}', [UserController::class, 'updateName'])->name('user.updateName');
    Route::post('/user/profile/update-email/{id}', [UserController::class, 'updateEmailByUserId'])->name('user.updateEmail');
    Route::post('/user/profile/update-phone/{id}', [UserController::class, 'updatePhoneByUserId'])->name('user.updatePhone');
    Route::post('/user/profile/add-phone/{id}', [UserController::class, 'addPhoneByUserId'])->name('user.addPhone');


    Route::post('/address/add', [UserController::class, 'addAddress'])->name('address.add');
    Route::post('/address/delete/{id}', [UserController::class, 'deleteById'])->name('address.delete');
    Route::put('/address/{id}', [UserController::class, 'updateAddressById'])->name('address.update');


    // Cart Routes
    Route::get('/cart', [CartController::class, 'index'])->name('cart');
    Route::post('/cart/add/{productId}', [CartController::class, 'addToCart'])->name('cart.add');
    Route::put('/cart/qtyAdd/{itemId}', [CartController::class, 'qtyAdd'])->name('cart.qtyAdd');
    Route::put('/cart/qtyMinus/{itemId}', [CartController::class, 'qtyMinus'])->name('cart.qtyMinus');
    Route::get('/cart/remove/{itemId}', [CartController::class, 'removeFromCart'])->name('cart.remove');
    Route::get('/cart/checkout', [CartController::class, 'checkout'])->name('cart.checkout');
});

// User Only
Route::middleware(['auth', 'role:user'])->group(function () {
    // Route::get('/user/profile', [UserController::class, 'profile'])->name('user.profile');
    Route::get('/test', function () {
        return redirect()->back()->with('success', 'you are user');
    });
});

// Admin routes (admin and superadmin can access)
Route::middleware(['auth', 'role:admin,superadmin'])->prefix('admin')->name('admin.')->group(function () {
    // Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    // Route::resource('users', AdminUserController::class);
    // Route::get('/reports', [AdminController::class, 'reports'])->name('reports');
    Route::get('/test', function () {
        return redirect()->back()->with('success', 'you are admin and superadmin');
    });
});

// Alternative: Using 'admin' middleware (admin and superadmin)
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    // Route::get('/settings', [AdminController::class, 'settings'])->name('settings');
});

// SuperAdmin only routes
Route::middleware(['auth', 'role:superadmin'])->prefix('superadmin')->name('superadmin.')->group(function () {
    // Route::get('/dashboard', [SuperAdminController::class, 'dashboard'])->name('dashboard');
    // Route::resource('admins', SuperAdminController::class);
    // Route::get('/system-settings', [SuperAdminController::class, 'systemSettings'])->name('system.settings');
    // Route::get('/logs', [SuperAdminController::class, 'logs'])->name('logs');
});

// Alternative: Using 'superadmin' middleware
Route::middleware(['auth', 'superadmin'])->group(function () {
    // Route::get('/superadmin/backups', [SuperAdminController::class, 'backups'])->name('superadmin.backups');
});
