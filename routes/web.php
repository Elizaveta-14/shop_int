<?php

use App\Http\Controllers\MainController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

$roleMiddleware = \App\Http\Middleware\CheckRole::class;

// --- МАГАЗИН ---
Route::get('/', [MainController::class, 'index'])->name('home');
Route::post('/cart/add/{id}', [MainController::class, 'addToCart'])->name('cart.add');
Route::get('/cart', [MainController::class, 'showCart'])->name('cart.show');
Route::get('/checkout', [MainController::class, 'showCheckout'])->name('checkout.show');
Route::post('/checkout', [MainController::class, 'storeOrder'])->name('checkout.store');
Route::get('/thanks', function () { return view('shop.thanks'); })->name('thanks');

// --- АВТОРИЗАЦИЯ ---
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// --- АДМИНКА ---
Route::middleware(['auth'])->prefix('admin')->group(function () use ($roleMiddleware) {
    Route::get('/', [AdminController::class, 'index'])->name('admin.index');
    Route::get('/profile', [AdminController::class, 'profile'])->name('admin.profile');
    Route::post('/profile', [AdminController::class, 'updateProfile'])->name('admin.profile.update');

    // Доступ только Владельцу
    Route::middleware($roleMiddleware . ':owner')->group(function() {
        Route::get('/users', [AdminController::class, 'users'])->name('admin.users');
        Route::post('/users', [AdminController::class, 'storeUser'])->name('admin.users.store');
    });

    // Доступ Владельцу и Менеджеру склада
    Route::middleware($roleMiddleware . ':owner,warehouse_manager')->group(function() {
        Route::get('/products', [AdminController::class, 'products'])->name('admin.products');
        Route::post('/products', [AdminController::class, 'storeProduct']); // СОХРАНЕНИЕ ТОВАРА
        Route::post('/products/{id}/delete', [AdminController::class, 'deleteProduct']);
    });

    // Доступ Владельцу и Менеджеру заказов
    Route::middleware($roleMiddleware . ':owner,order_manager')->group(function() {
        Route::get('/orders', [AdminController::class, 'orders'])->name('admin.orders');
        Route::post('/orders/{id}/status', [AdminController::class, 'updateOrderStatus']);
    });
});
