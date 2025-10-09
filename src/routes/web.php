<?php

use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Auth\UserAuthController;
use Illuminate\Support\Facades\Route;



// Route::get('/welcome', function () {
//     return view('index');
// });

Route::get('/login', [UserAuthController::class, 'showLogin'])->name('login');
Route::post('/login', [UserAuthController::class, 'store'])->name('login.store');
Route::post('/logout', [UserAuthController::class, 'destroy'])->name('logout');

Route::get('/products', function () {
    return view('pages.products');
})->middleware('auth')->name('products');

Route::get('/', [HomeController::class, 'home'])->name('home');

Route::get('/register', [RegisterController::class, 'create'])->name('register');
Route::post('/register', [RegisterController::class, 'store'])->name('register.store');
