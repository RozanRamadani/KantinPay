<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\KitchenController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\SseController;
use App\Http\Controllers\VendorAuthController;
use App\Http\Controllers\VendorDashboardController;
use App\Http\Controllers\VendorMenuController;
use App\Http\Controllers\VendorOrderController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/vendors/{vendor}/menus', [HomeController::class, 'menus'])->name('vendors.menus');

Route::post('/orders', [OrderController::class, 'store'])->name('orders.store');
Route::get('/orders/history', [OrderController::class, 'history'])->name('orders.history');
Route::get('/orders/{order}', [OrderController::class, 'show'])->name('orders.show');
Route::get('/orders/{order}/track', [OrderController::class, 'track'])->name('orders.track');
Route::get('/orders/{order}/payment', [OrderController::class, 'payment'])->name('orders.payment');
Route::post('/orders/{order}/payment', [OrderController::class, 'pay'])->name('orders.pay');

// SSE Streams (realtime)
Route::get('/sse/orders', [SseController::class, 'stream'])->name('sse.orders');
Route::get('/sse/orders/customer', [SseController::class, 'customerStream'])->name('sse.orders.customer');
Route::get('/sse/orders/{order}', [SseController::class, 'orderStream'])->name('sse.orders.single');

// Dapur (Kitchen)
Route::get('/dapur', [KitchenController::class, 'index'])->name('kitchen.index');
Route::post('/dapur/orders/{order}/status', [KitchenController::class, 'updateStatus'])->name('kitchen.update-status');

// Display Kantin
Route::get('/display', [KitchenController::class, 'display'])->name('display.index');

Route::prefix('vendor')->name('vendor.')->group(function () {
    Route::get('/login', [VendorAuthController::class, 'create'])->name('login');
    Route::post('/login', [VendorAuthController::class, 'store'])->name('login.store');
    Route::post('/logout', [VendorAuthController::class, 'destroy'])->name('logout');

    Route::middleware('vendor.auth')->group(function () {
        Route::get('/', [VendorDashboardController::class, 'index'])->name('dashboard');
        Route::get('/menus', [VendorMenuController::class, 'index'])->name('menus.index');
        Route::get('/menus/create', [VendorMenuController::class, 'create'])->name('menus.create');
        Route::post('/menus', [VendorMenuController::class, 'store'])->name('menus.store');
        Route::get('/orders', [VendorOrderController::class, 'index'])->name('orders.index');
        Route::get('/orders/history', [VendorOrderController::class, 'history'])->name('orders.history');
        Route::get('/orders/scanner', [VendorOrderController::class, 'scanner'])->name('orders.scanner');
        Route::post('/orders/scan', [VendorOrderController::class, 'scan'])->name('orders.scan');
        Route::post('/orders/{order}/verify', [VendorOrderController::class, 'verifyPayment'])->name('orders.verify');
        Route::post('/orders/{order}/send-kitchen', [VendorOrderController::class, 'sendToKitchen'])->name('orders.send-kitchen');
    });
});

Route::get('/customers', [CustomerController::class, 'index'])->name('customers.index');
Route::get('/customers/create-blob', [CustomerController::class, 'createBlob'])->name('customers.create.blob');
Route::post('/customers/store-blob', [CustomerController::class, 'storeBlob'])->name('customers.store.blob');
Route::get('/customers/create-file', [CustomerController::class, 'createFile'])->name('customers.create.file');
Route::post('/customers/store-file', [CustomerController::class, 'storeFile'])->name('customers.store.file');
