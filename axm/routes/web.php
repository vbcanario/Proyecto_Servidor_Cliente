<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\PartnerController;
use App\Http\Controllers\ShopController;
use App\Http\Controllers\Staff\StaffController;
use Illuminate\Support\Facades\Route;

// ---------- Tienda pública ----------
Route::get('/', [ShopController::class, 'home'])->name('home');
Route::get('/catalogo', [ShopController::class, 'catalog'])->name('catalog');            // filtros por GET
Route::get('/producto/{product}', [ShopController::class, 'show'])->name('product');
Route::get('/guia-tallas', [ShopController::class, 'sizeGuide'])->name('size-guide');   // ventana emergente

// ---------- Carrito y checkout (también para invitados) ----------
Route::get('/carrito', [CartController::class, 'index'])->name('cart');
Route::post('/carrito/anadir', [CartController::class, 'add'])->name('cart.add');
Route::post('/carrito/actualizar', [CartController::class, 'update'])->name('cart.update');
Route::post('/carrito/quitar', [CartController::class, 'remove'])->name('cart.remove');
Route::post('/carrito/cupon', [CartController::class, 'coupon'])->name('cart.coupon');
Route::post('/carrito/cupon/quitar', [CartController::class, 'removeCoupon'])->name('cart.coupon.remove');
Route::get('/checkout', [CheckoutController::class, 'show'])->name('checkout');
Route::post('/checkout/totales', [CheckoutController::class, 'totals'])->name('checkout.totals');
Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');
Route::get('/pedido/{order}', [AccountController::class, 'showOrder'])->name('orders.show');

// ---------- Autenticación ----------
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/registro', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/registro', [AuthController::class, 'register']);
});
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// ---------- Cliente ----------
Route::middleware('auth')->group(function () {
    Route::get('/mis-pedidos', [AccountController::class, 'orders'])->name('account.orders');
    Route::get('/reventa', [AccountController::class, 'resaleIndex'])->name('resale.index');
    Route::post('/reventa/estimar', [AccountController::class, 'resaleEstimate'])->name('resale.estimate');
    Route::post('/reventa', [AccountController::class, 'resaleStore'])->name('resale.store');
});

// ---------- Empleado (y administrador) ----------
Route::middleware(['auth', 'role:empleado,administrador'])->prefix('personal')->name('staff.')->group(function () {
    Route::get('/pedidos', [StaffController::class, 'orders'])->name('orders');
    Route::post('/pedidos/{order}', [StaffController::class, 'updateOrder'])->name('orders.update');
    Route::get('/inventario', [StaffController::class, 'inventory'])->name('inventory');
    Route::post('/inventario/{variant}', [StaffController::class, 'updateStock'])->name('inventory.update');
    Route::get('/tasaciones', [StaffController::class, 'resale'])->name('resale');
    Route::post('/tasaciones/{resale}', [StaffController::class, 'decideResale'])->name('resale.decide');
});

// ---------- Administrador ----------
Route::middleware(['auth', 'role:administrador'])->prefix('admin')->name('admin.')->group(function () {
    Route::resource('productos', ProductController::class)
        ->parameters(['productos' => 'product'])
        ->names('products')
        ->except(['show']);
    Route::get('/usuarios', [AdminController::class, 'users'])->name('users');
    Route::post('/usuarios/{user}', [AdminController::class, 'updateRole'])->name('users.role');
    Route::get('/cupones', [AdminController::class, 'coupons'])->name('coupons');
    Route::post('/cupones', [AdminController::class, 'storeCoupon'])->name('coupons.store');
    Route::post('/cupones/{coupon}', [AdminController::class, 'toggleCoupon'])->name('coupons.toggle');
    Route::get('/sistema', [AdminController::class, 'system'])->name('system');
});

// ---------- Socio (solo lectura) ----------
Route::middleware(['auth', 'role:socio,administrador'])->prefix('socios')->name('partners.')->group(function () {
    Route::get('/', [PartnerController::class, 'dashboard'])->name('dashboard');
    Route::get('/datos', [PartnerController::class, 'data'])->name('data');
});
