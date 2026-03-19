<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminProductController;
use App\Http\Controllers\Admin\AdminOrderController;
use App\Http\Controllers\Admin\AdminCategoryController;

// ─── PUBLIC ROUTES (Anyone can visit) ──────────────────────────────────────

// Homepage
Route::get('/', [HomeController::class, 'index'])->name('home');

// Product pages
Route::get('/products',              [ProductController::class, 'index'])->name('products.index');
Route::get('/products/{slug}',       [ProductController::class, 'show'])->name('products.show');
Route::get('/category/{slug}',       [ProductController::class, 'byCategory'])->name('category.show');
Route::get('/search',                [ProductController::class, 'search'])->name('products.search');

// ─── AUTHENTICATION ROUTES ──────────────────────────────────────────────────

Route::get('/register',  [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);

Route::get('/login',     [AuthController::class, 'showLogin'])->name('login');
Route::post('/login',    [AuthController::class, 'login']);

Route::post('/logout',   [AuthController::class, 'logout'])->name('logout');

// ─── CUSTOMER ROUTES (Must be logged in) ───────────────────────────────────

Route::middleware('auth')->group(function () {

    // Profile
    Route::get('/profile',          [AuthController::class, 'profile'])->name('profile');
    Route::post('/profile/update',  [AuthController::class, 'updateProfile'])->name('profile.update');

    // Cart
    Route::get('/cart',                   [CartController::class, 'index'])->name('cart.index');
    Route::post('/cart/add',              [CartController::class, 'add'])->name('cart.add');
    Route::post('/cart/update/{id}',      [CartController::class, 'update'])->name('cart.update');
    Route::delete('/cart/remove/{id}',    [CartController::class, 'remove'])->name('cart.remove');
    Route::delete('/cart/clear',          [CartController::class, 'clear'])->name('cart.clear');

    // Checkout
    Route::get('/checkout',   [CheckoutController::class, 'index'])->name('checkout.index');
    Route::post('/checkout',  [CheckoutController::class, 'placeOrder'])->name('checkout.place');

    // Orders
    Route::get('/orders',            [OrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{orderNum}', [OrderController::class, 'show'])->name('orders.show');
});

// ─── ADMIN ROUTES (Must be logged in AND have admin role) ──────────────────

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {

    // Dashboard
    Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');

    // Manage Products
    Route::get('/products',               [AdminProductController::class, 'index'])->name('products.index');
    Route::get('/products/create',        [AdminProductController::class, 'create'])->name('products.create');
    Route::post('/products',              [AdminProductController::class, 'store'])->name('products.store');
    Route::get('/products/{id}/edit',     [AdminProductController::class, 'edit'])->name('products.edit');
    Route::put('/products/{id}',          [AdminProductController::class, 'update'])->name('products.update');
    Route::delete('/products/{id}',       [AdminProductController::class, 'destroy'])->name('products.destroy');

    // Manage Categories
    Route::get('/categories',             [AdminCategoryController::class, 'index'])->name('categories.index');
    Route::post('/categories',            [AdminCategoryController::class, 'store'])->name('categories.store');
    Route::put('/categories/{id}',        [AdminCategoryController::class, 'update'])->name('categories.update');
    Route::delete('/categories/{id}',     [AdminCategoryController::class, 'destroy'])->name('categories.destroy');

    // Manage Orders
    Route::get('/orders',                        [AdminOrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{id}',                   [AdminOrderController::class, 'show'])->name('orders.show');
    Route::post('/orders/{id}/status',           [AdminOrderController::class, 'updateStatus'])->name('orders.status');
});