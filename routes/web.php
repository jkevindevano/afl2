<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DataController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\TestimonialController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::redirect('/home', '/');

Route::get('/product', [ProductController::class, 'index'])->name('product');
Route::get('/testimoni', [TestimonialController::class, 'index'])->name('testimoni');

// Hanya untuk user yang belum login.
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.store');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.store');
});

// Hanya untuk user yang sudah login.
Route::middleware('auth')->group(function () {
    Route::get('/account', [AccountController::class, 'edit'])->name('account.edit');
    Route::put('/account', [AccountController::class, 'update'])->name('account.update');
    Route::delete('/account', [AccountController::class, 'destroy'])->name('account.destroy');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Hanya admin yang bisa membuka halaman Data.
    Route::get('/data', [DataController::class, 'index'])->name('data.index');
    Route::delete('/data/{user}', [DataController::class, 'destroy'])->name('data.destroy');

    // Hanya admin yang bisa mengelola produk.
    Route::middleware('admin')->prefix('admin')->name('admin.')->group(function () {
        Route::resource('products', AdminProductController::class)->except('show');
    });
});
