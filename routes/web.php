<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ShopController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\AdminController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return redirect('/shop');
});

Route::get('/shop', [ShopController::class, 'index']);
Route::get('/product/{id}', [ShopController::class, 'show']);

Route::post('/cart/add/{id}', [CartController::class, 'add']);
Route::get('/cart', [CartController::class, 'index']);
Route::post('/cart/update', [CartController::class, 'update']);
Route::post('/cart/remove/{id}', [CartController::class, 'remove']);
Route::post('/cart/clear', [CartController::class, 'clear']);
Route::get('/cart/remove/{id}', function($id) {
    return redirect('/cart')->with('error', 'Invalid request. Please use the remove button in your cart.');
});
Route::get('/cart/remove', function() {
    return redirect('/cart')->with('error', 'Invalid request. Please use the remove button in your cart.');
});

Route::get('/checkout', [OrderController::class, 'checkout']);
Route::post('/checkout', [OrderController::class, 'placeOrder']);
Route::get('/order-confirmation/{id}', [OrderController::class, 'confirmation']);

// Admin Routes
Route::prefix('admin')->group(function () {
    Route::get('/', [AdminController::class, 'login'])->name('admin.login');
    Route::post('/login', [AdminController::class, 'authenticate'])->name('admin.authenticate');
    Route::post('/logout', [AdminController::class, 'logout'])->name('admin.logout');

    // Protected admin routes
    Route::middleware(['auth', 'remember.session'])->group(function () {
        Route::resource('products', ProductController::class)->names('admin.products');
    });
});
