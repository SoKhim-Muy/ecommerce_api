<?php

use App\Http\Controllers\Api\AdminDashboardController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CartController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\CouponController;
use App\Http\Controllers\Api\CustomerController;
use App\Http\Controllers\Api\OrderController;
use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\Api\ReviewController;
use App\Http\Controllers\Api\VendorController;
use App\Http\Controllers\Api\WishlistController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    Route::post('/auth/register', [AuthController::class, 'register']);
    Route::post('/auth/login', [AuthController::class, 'login']);

    Route::get('/categories', [CategoryController::class, 'index']);
    Route::get('/categories/{category}', [CategoryController::class, 'show']);
    Route::get('/categories/{category}/products', [CategoryController::class, 'products']);
    Route::get('/products', [ProductController::class, 'index']);
    Route::get('/products/search', [ProductController::class, 'search']);
    Route::get('/products/{product}', [ProductController::class, 'show']);
    Route::get('/products/{product}/related', [ProductController::class, 'related']);
    Route::get('/products/{product}/reviews', [ReviewController::class, 'index']);
    Route::get('/vendors', [VendorController::class, 'index']);
    Route::get('/vendors/{vendor}', [VendorController::class, 'show']);

    Route::middleware('auth:sanctum')->group(function () {
        Route::post('/auth/logout', [AuthController::class, 'logout']);
        Route::get('/auth/me', [AuthController::class, 'me']);

        Route::post('/admin/categories', [CategoryController::class, 'store']);
        Route::put('/admin/categories/{category}', [CategoryController::class, 'update']);
        Route::delete('/admin/categories/{category}', [CategoryController::class, 'destroy']);

        Route::post('/vendor/products', [ProductController::class, 'store']);
        Route::put('/vendor/products/{product}', [ProductController::class, 'update']);
        Route::delete('/vendor/products/{product}', [ProductController::class, 'destroy']);

        Route::get('/vendor/profile', [VendorController::class, 'profile']);
        Route::put('/vendor/profile', [VendorController::class, 'updateProfile']);

        Route::get('/customer/profile', [CustomerController::class, 'profile']);
        Route::put('/customer/profile', [CustomerController::class, 'updateProfile']);
        Route::get('/customer/addresses', [CustomerController::class, 'addresses']);
        Route::post('/customer/addresses', [CustomerController::class, 'storeAddress']);
        Route::get('/customer/addresses/{address}', [CustomerController::class, 'showAddress']);
        Route::put('/customer/addresses/{address}', [CustomerController::class, 'updateAddress']);
        Route::delete('/customer/addresses/{address}', [CustomerController::class, 'destroyAddress']);

        Route::get('/cart', [CartController::class, 'index']);
        Route::post('/cart/items', [CartController::class, 'addItem']);
        Route::put('/cart/items/{item}', [CartController::class, 'updateItem']);
        Route::delete('/cart/items/{item}', [CartController::class, 'removeItem']);
        Route::delete('/cart/clear', [CartController::class, 'clear']);
        Route::post('/cart/apply-coupon', [CouponController::class, 'apply']);
        Route::delete('/cart/coupon', [CouponController::class, 'remove']);

        Route::get('/wishlist', [WishlistController::class, 'index']);
        Route::post('/wishlist/items', [WishlistController::class, 'addItem']);
        Route::delete('/wishlist/items/{product}', [WishlistController::class, 'removeItem']);
        Route::delete('/wishlist/clear', [WishlistController::class, 'clear']);

        Route::get('/customer/orders', [OrderController::class, 'customerOrders']);
        Route::post('/customer/orders', [OrderController::class, 'store']);
        Route::get('/customer/orders/{order}', [OrderController::class, 'showCustomerOrder']);
        Route::post('/customer/orders/{order}/cancel', [OrderController::class, 'cancel']);
        Route::get('/customer/orders/{order}/payment', [OrderController::class, 'showPayment']);
        Route::post('/customer/orders/{order}/payment', [OrderController::class, 'storePayment']);

        Route::get('/admin/orders', [OrderController::class, 'adminOrders']);
        Route::get('/admin/orders/{order}', [OrderController::class, 'showAdminOrder']);
        Route::put('/admin/orders/{order}/status', [OrderController::class, 'updateStatus']);
        Route::get('/vendor/orders/{order}', [OrderController::class, 'vendorOrder']);
        Route::put('/vendor/orders/{order}/status', [OrderController::class, 'updateVendorStatus']);
        Route::get('/vendor/inventory', [ProductController::class, 'inventory']);
        Route::get('/vendor/inventory/transactions', [ProductController::class, 'inventoryTransactions']);
        Route::get('/admin/dashboard', [AdminDashboardController::class, 'index']);

        Route::post('/products/{product}/reviews', [ReviewController::class, 'store']);
        Route::put('/reviews/{review}', [ReviewController::class, 'update']);
        Route::delete('/reviews/{review}', [ReviewController::class, 'destroy']);

        Route::post('/vendor/products/{product}/images', [ProductController::class, 'storeImage']);
        Route::delete('/vendor/products/{product}/images/{image}', [ProductController::class, 'destroyImage']);
    });
});
