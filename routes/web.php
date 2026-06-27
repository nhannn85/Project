<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// ─── Public Routes ───────────────────────────────────────────────

Route::get('/', [HomeController::class, 'index'])->name('home');

// Auth (custom session-based)
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');

// Cart
Route::middleware(['auth'])->group(function () {
    Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add');
    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
    Route::post('/cart/remove', [CartController::class, 'remove'])->name('cart.remove');
    Route::get('/checkout', [CartController::class, 'checkout'])->name('checkout');
    Route::post('/cart/checkout', [CartController::class, 'checkout'])->name('cart.checkout');
});

// ─── Role-Protected Routes ───────────────────────────────────────

// Dashboard — accessible by both admin AND editor
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->name('dashboard')
    ->middleware('check.role:admin,editor');

// Admin-only: user management
Route::middleware(['check.role:admin'])->group(function () {
    Route::get('/admin/users', [UserController::class, 'index'])->name('admin.users.index');
    Route::get('/admin/users/{user}/edit', [UserController::class, 'edit'])->name('admin.users.edit');
    Route::put('/admin/users/{user}', [UserController::class, 'update'])->name('admin.users.update');
});

// Editor-only: products & orders
Route::middleware(['check.role:editor'])->group(function () {
    Route::resource('editor/products', ProductController::class)->names([
        'index' => 'editor.products.index',
        'create' => 'editor.products.create',
        'store' => 'editor.products.store',
        'edit' => 'editor.products.edit',
        'update' => 'editor.products.update',
        'destroy' => 'editor.products.destroy',
    ]);

    Route::get('/editor/orders', [OrderController::class, 'index'])->name('editor.orders.index');
    Route::get('/editor/orders/{order}', [OrderController::class, 'show'])->name('editor.orders.show');
    Route::put('/editor/orders/{order}/status', [OrderController::class, 'updateStatus'])->name('editor.orders.updateStatus');
});
