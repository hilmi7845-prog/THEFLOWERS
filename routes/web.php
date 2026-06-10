<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\CategoriBungaController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\JenisBungaController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\User\HomeController;
use App\Http\Controllers\User\OrderController;
use App\Http\Controllers\User\ProfileController;
use Illuminate\Support\Facades\Route;

// Auth
Route::middleware('guest')->group(function () {
    Route::get('/login',     [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login',    [AuthController::class, 'login']);
    Route::get('/register',  [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// Admin
Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::resource('kategori', CategoriBungaController::class)->parameters(['kategori' => 'kategori']);
    Route::resource('bunga', JenisBungaController::class)->parameters(['bunga' => 'bunga']);
    Route::get('/orders',                      [AdminOrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{order}',              [AdminOrderController::class, 'show'])->name('orders.show');
    Route::patch('/orders/{order}/status',     [AdminOrderController::class, 'updateStatus'])->name('orders.updateStatus');
    Route::patch('/orders/{order}/pembayaran', [AdminOrderController::class, 'updatePembayaran'])->name('orders.updatePembayaran');
    Route::get('/users',           [AdminUserController::class, 'index'])->name('users.index');
    Route::get('/users/{user}',    [AdminUserController::class, 'show'])->name('users.show');
    Route::delete('/users/{user}', [AdminUserController::class, 'destroy'])->name('users.destroy');
});

// User / Guest
Route::get('/', [HomeController::class, 'index'])->name('user.home');
Route::get('/bunga/{bunga}', [HomeController::class, 'detail'])->name('user.bunga.detail');

Route::middleware('auth')->group(function () {
    Route::get('/profile',          [ProfileController::class, 'index'])->name('user.profile');
    Route::put('/profile',          [ProfileController::class, 'update'])->name('user.profile.update');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('user.profile.password');

    Route::get('/orders',                      [OrderController::class, 'index'])->name('user.orders.index');
    Route::get('/orders/create',               [OrderController::class, 'create'])->name('user.orders.create');
    Route::post('/orders',                     [OrderController::class, 'store'])->name('user.orders.store');
    Route::get('/orders/{order}',              [OrderController::class, 'show'])->name('user.orders.show');
    Route::patch('/orders/{order}/cancel',     [OrderController::class, 'cancel'])->name('user.orders.cancel');
});