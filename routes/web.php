<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\GameController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ShopController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\OrderController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Dashboard with role-based redirect
Route::get('/dashboard', function () {
    if (auth()->user()->isAdmin()) {
        return redirect()->route('admin.dashboard');
    }
    return redirect()->route('shop.index');
})->middleware(['auth', 'verified'])->name('dashboard');

// Admin routes
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');
    
    // Games management
    Route::resource('games', GameController::class);
    
    // Categories management
    Route::resource('categories', CategoryController::class);
    
    // Users management
    Route::get('users', [AdminController::class, 'users'])->name('users');
    Route::get('users/{user}/edit', [AdminController::class, 'editUser'])->name('users.edit');
    Route::put('users/{user}', [AdminController::class, 'updateUser'])->name('users.update');
    Route::delete('users/{user}', [AdminController::class, 'destroyUser'])->name('users.destroy');
    
    // Orders management
    Route::get('orders', [OrderController::class, 'adminIndex'])->name('orders');
    Route::get('orders/{order}', [OrderController::class, 'adminShow'])->name('orders.show');
});

// Customer routes
Route::middleware(['auth', 'customer'])->prefix('customer')->name('customer.')->group(function () {
    // Shop
    Route::get('shop', [ShopController::class, 'index'])->name('shop');
    Route::get('shop/{game}', [ShopController::class, 'show'])->name('game.show');
    Route::get('category/{category}', [ShopController::class, 'byCategory'])->name('category.games');
    
    // Cart
    Route::get('cart', [CartController::class, 'index'])->name('cart');
    Route::post('cart', [CartController::class, 'store'])->name('cart.store');
    Route::put('cart/{cart}', [CartController::class, 'update'])->name('cart.update');
    Route::delete('cart/{cart}', [CartController::class, 'destroy'])->name('cart.destroy');
    
    // Orders
    Route::get('orders', [OrderController::class, 'index'])->name('orders');
    Route::get('orders/{order}', [OrderController::class, 'show'])->name('order.show');
    Route::post('checkout', [OrderController::class, 'checkout'])->name('checkout');
});

// Shop public routes (no middleware needed for browsing)
Route::get('/shop', [ShopController::class, 'index'])->name('shop.index');
Route::get('/shop/{game}', [ShopController::class, 'show'])->name('shop.show');
Route::get('/category/{category}', [ShopController::class, 'byCategory'])->name('shop.category');

// Profile routes
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
