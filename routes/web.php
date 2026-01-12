<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;

Route::get('/products', [ProductController::class, 'index'])->name('home');
Route::get('/shop', [ProductController::class, 'shop'])->name('shop');
Route::get('/', [ProductController::class, 'index']);

// Auth Routes
Route::get('login', [App\Http\Controllers\AuthController::class, 'showLoginForm'])->name('login');
Route::post('login', [App\Http\Controllers\AuthController::class, 'login']);
Route::get('register', [App\Http\Controllers\AuthController::class, 'showRegistrationForm'])->name('register');
Route::post('register', [App\Http\Controllers\AuthController::class, 'register']);
Route::post('logout', [App\Http\Controllers\AuthController::class, 'logout'])->name('logout')->middleware('auth');

// Cart Routes
Route::get('cart', [App\Http\Controllers\CartController::class, 'index'])->name('cart.index')->middleware('auth');
Route::post('cart/add', [App\Http\Controllers\CartController::class, 'addToCart'])->name('cart.add')->middleware('auth');
Route::post('cart/update/{id}', [App\Http\Controllers\CartController::class, 'update'])->name('cart.update')->middleware('auth');
Route::post('cart/remove/{id}', [App\Http\Controllers\CartController::class, 'destroy'])->name('cart.destroy')->middleware('auth');

// Order & Checkout Routes
Route::post('checkout', [App\Http\Controllers\OrderController::class, 'checkout'])->name('checkout')->middleware('auth');
Route::get('my-orders', [App\Http\Controllers\OrderController::class, 'myOrders'])->name('orders.my')->middleware('auth');
Route::post('order/return/{id}', [App\Http\Controllers\OrderController::class, 'returnOrder'])->name('order.return')->middleware('auth');

// Admin Routes
Route::get('admin/orders', [App\Http\Controllers\OrderController::class, 'index'])->name('admin.orders');
Route::post('admin/orders/ship/{id}', [App\Http\Controllers\OrderController::class, 'ship'])->name('admin.orders.ship');
Route::get('admin/activity-logs', [App\Http\Controllers\ActivityLogController::class, 'index'])->name('admin.logs');
Route::post('admin/reset', [App\Http\Controllers\OrderController::class, 'resetSystem'])->name('admin.reset');
