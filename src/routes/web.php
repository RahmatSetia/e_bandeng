<?php

use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Auth\UserAuthController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// ============================
// Public Routes
// ============================
Route::get('/', [HomeController::class, 'home'])->name('home');
Route::get('/about', fn() => view('pages.about'))->name('about');
Route::get('/contact', fn() => view('pages.contact'))->name('contact');

// ========== PAYMENTS ==========
// for webhook/payment gateway callback
Route::post('/payment/callback', [OrderController::class, 'paymentCallback'])->name('payment.callback');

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
    Route::get('/order/{order}', [OrderController::class, 'show'])->name('orders.show');
    Route::get('/orders/{orderId}/payment-status', [OrderController::class, 'checkPaymentStatus'])->name('orders.payment.status');

    // ========== USER PROFILE ==========
    Route::prefix('user/profile')->name('user.')->controller(UserController::class)->group(function () {
        Route::get('/', 'profile')->name('profile');

        // Update user info
        Route::post('/update-password', 'updatePassword')->name('updatePassword');
        Route::post('/update-name/{id}', 'updateName')->name('updateName');
        Route::post('/update-email/{id}', 'updateEmailByUserId')->name('updateEmail');
        Route::post('/update-phone/{id}', 'updatePhoneByUserId')->name('updatePhone');
        Route::post('/add-phone/{id}', 'addPhoneByUserId')->name('addPhone');
        Route::post('/set-default-address/{address_id}', 'setDefaultAddress')->name('setDefaultAddress');
    });

    // fetch address
    Route::get('/api/provinces', [UserController::class, 'getProvinces']);
    Route::get('/api/cities/{provinceId}', [UserController::class, 'getCities']);
    Route::get('/api/districts/{cityId}', [UserController::class, 'getDistricts']);
    Route::get('/api/subdistricts/{districtId}', [UserController::class, 'getSubdistricts']);
    Route::get('/api/postal-code/{subdistrictId}', [UserController::class, 'getPostalCode']);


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

    Route::prefix('checkout')->name('checkout.')->controller(CheckoutController::class)->group(function () {
        Route::post('/', 'checkout')->name('cart');
        Route::get('/show',  'show')->name('show');
        Route::post('/buyNow',  'buyNow')->name('buyNow');
        Route::post('/confirm',  'confirm')->name('confirm');
        Route::post('/shipping-cost', 'getShippingCost')->name('shippingCost');
    });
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
    ->controller(ProductController::class)
    ->group(function () {
        Route::post('/add', 'addProduct')->name('addProduct');
        Route::delete('remove/{itemId}', 'removeProduct')->name('removeProduct');
        Route::get('/test', fn() => redirect()->back()->with('success', 'You are admin'));
    });

Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->controller(DashboardController::class)
    ->group(function () {
        Route::get('/all-orders', 'allOrders')->name('allOrders');
        Route::get('/dashboard', 'index')->name('dashboard');
        Route::post('/add-category', 'addCategory')->name('addCategory');
        Route::post('/add-product-stock', 'addProductStock')->name('addProductStock');
        Route::get('/delete-category/{id}', 'deleteCategory')->name('deleteCategory');
        Route::get('/delete-product/{id}', 'deleteProduct')->name('deleteProduct');
        Route::post('/products/toggle-home', 'toggleHomeProduct')->name('toggleHomeProduct');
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
