<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\Api\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Api\BookingSlotController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\OrderController;
use App\Http\Controllers\Api\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Api\Admin\BookingSlotController as AdminBookingSlotController;
use App\Http\Controllers\Api\Admin\DashboardController;
use App\Http\Controllers\Api\OrderTrackingController;

Route::post('/admin/login', [AuthController::class, 'login'])
->middleware('throttle:5,1');

Route::get('/booking-slots', [BookingSlotController::class, 'index']);
Route::post('/orders', [OrderController::class, 'store']);
Route::get('/products', [ProductController::class, 'index']);

//tracking pesanan pelanggan
Route::post('/orders/track', [OrderTrackingController::class, 'show'])
        ->middleware('throttle:5,1');


Route::middleware('auth:sanctum')->group(function () {
    Route::get('/admin/me', [AuthController::class, 'me']);
    Route::post('/admin/logout', [AuthController::class, 'logout']);
});

Route::middleware(['auth:sanctum', 'admin'])
    ->prefix('admin')
    ->group(function () {

        Route::get('/me', [AuthController::class, 'me']);
        Route::post('/logout', [AuthController::class, 'logout']);

        Route::get('/orders', [AdminOrderController::class, 'index']);
        Route::patch('/orders/{id}/status', [AdminOrderController::class, 'updateStatus']);
        Route::get('/orders/{id}', [AdminOrderController::class, 'show']);
        Route::patch('/orders/{id}/payment-status',[AdminOrderController::class, 'updatePaymentStatus']);

        // Route admin produk.
        Route::get('/products', [AdminProductController::class, 'index']);
        Route::post('/products', [AdminProductController::class, 'store']);
        Route::get('/products/{id}', [AdminProductController::class, 'show']);
        Route::put('/products/{id}', [AdminProductController::class, 'update']);
        Route::delete('/products/{id}', [AdminProductController::class, 'destroy']);

        // Route admin slot booking.
        Route::get('/booking-slots', [AdminBookingSlotController::class, 'index']);
        Route::post('/booking-slots', [AdminBookingSlotController::class, 'store']);
        Route::get('/booking-slots/{id}', [AdminBookingSlotController::class, 'show']);
        Route::put('/booking-slots/{id}', [AdminBookingSlotController::class, 'update']);
        Route::delete('/booking-slots/{id}', [AdminBookingSlotController::class, 'destroy']);

        // filtering
        Route::get('/dashboard/summary', [DashboardController::class, 'index']);
    });

    \Illuminate\Support\Facades\Route::get('/setup-db', function () {
    \Illuminate\Support\Facades\Artisan::call('migrate', ['--force' => true]);
    return response()->json([
        'status' => 'ok',
        'output' => \Illuminate\Support\Facades\Artisan::output(),
        ]);
    });

       


