<?php

use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Auth\UserAuthController;
use Illuminate\Support\Facades\Route;



// Route::get('/welcome', function () {
//     return view('index');
// });

Route::get('/login', [UserAuthController::class, 'showLogin'])->name('login');

Route::get('/products', function () {
    return view('pages.products');
})->name('products');

Route::get('/', function () {
    return view('pages.home');
})->name('home');

Route::get('/daftar', function () {
    return view('auth.register');
});

Route::get('/register', [RegisterController::class, 'create'])->name('register.store');
