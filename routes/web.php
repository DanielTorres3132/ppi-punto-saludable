<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\OrderController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.store');
    Route::get('/registro', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/registro', [AuthController::class, 'register'])->name('register.store');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [CatalogController::class, 'dashboard'])->name('dashboard');

    Route::get('/catalogo', [CatalogController::class, 'index'])->name('catalog.index');
    Route::get('/catalogo/{product}', [CatalogController::class, 'show'])->name('catalog.show');

    Route::get('/carrito', [CartController::class, 'index'])->name('cart.index');
    Route::post('/carrito/{product}', [CartController::class, 'add'])->name('cart.add');
    Route::patch('/carrito', [CartController::class, 'update'])->name('cart.update');
    Route::delete('/carrito/{product}', [CartController::class, 'remove'])->name('cart.remove');
    Route::get('/finalizar', [CartController::class, 'checkout'])->name('cart.checkout');
    Route::post('/pedidos', [CartController::class, 'store'])->name('orders.store');

    Route::get('/pedidos', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/pedidos/{order}', [OrderController::class, 'show'])->name('orders.show');
    Route::patch('/pedidos/{order}/estado', [OrderController::class, 'updateStatus'])->name('orders.status');
    Route::patch('/pedidos/{order}/pago', [OrderController::class, 'updatePayment'])->name('orders.payment');

    Route::get('/admin', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    Route::post('/admin/productos', [AdminController::class, 'storeProduct'])->name('admin.products.store');
    Route::patch('/admin/productos/{product}', [AdminController::class, 'updateProduct'])->name('admin.products.update');
    Route::delete('/admin/productos/{product}', [AdminController::class, 'destroyProduct'])->name('admin.products.destroy');
    Route::get('/admin/reportes', [AdminController::class, 'reports'])->name('admin.reports');
});
