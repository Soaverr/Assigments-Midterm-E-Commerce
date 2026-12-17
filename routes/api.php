<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CartController;
use App\Http\Controllers\Api\CheckoutController;
use App\Http\Controllers\Api\OrderController;
use App\Http\Controllers\Api\PaymentController;
use App\Http\Controllers\Api\ProductController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function (): void {
	Route::post('/auth/register', [AuthController::class, 'register']);
	Route::post('/auth/login', [AuthController::class, 'login']);
	Route::get('/products', [ProductController::class, 'index']);
	Route::get('/products/{product}', [ProductController::class, 'show']);
	Route::get('/categories', [ProductController::class, 'categories']);

	Route::middleware(['auth:sanctum', 'api.not.blocked'])->group(function (): void {
		Route::post('/auth/logout', [AuthController::class, 'logout']);
		Route::get('/user', [AuthController::class, 'user']);
		Route::get('/cart', [CartController::class, 'show']);
		Route::post('/cart/items', [CartController::class, 'store']);
		Route::patch('/cart/items/{cartItem}', [CartController::class, 'update']);
		Route::delete('/cart/items/{cartItem}', [CartController::class, 'destroy']);
		Route::post('/checkout', [CheckoutController::class, 'store']);
		Route::get('/orders', [OrderController::class, 'index']);
		Route::get('/orders/{order}', [OrderController::class, 'show']);
		Route::get('/orders/{order}/payment/khqr', [PaymentController::class, 'khqr']);
		Route::get('/orders/{order}/payment/payway', [PaymentController::class, 'payway']);
		Route::get('/orders/{order}/payment/status', [PaymentController::class, 'status']);
	});
});
