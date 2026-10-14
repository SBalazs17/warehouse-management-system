<?php

use App\Http\Controllers\ActivityLogController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\LocationController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\OrderItemController;
use App\Http\Controllers\PartnerController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ShippingDetailController;
use App\Http\Controllers\StockAlertController;
use App\Http\Controllers\StockMovementController;
use App\Http\Controllers\StockMovementItemController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\WarehouseController;
use Illuminate\Support\Facades\Route;

Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:10,1');;

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/me', [AuthController::class, 'me']);

    Route::apiResource('/products', ProductController::class)->whereNumber('product')->only(['index', 'show']);
    Route::apiResource('/categories', CategoryController::class)->whereNumber('category')->only(['index', 'show']);
    Route::apiResource('/inventories', InventoryController::class)->whereNumber('inventory')->only(['index', 'show']);
    Route::apiResource('/warehouses', WarehouseController::class)->whereNumber('warehouse')->only(['index', 'show']);
    Route::get('/warehouses/{warehouse}/capacity', [WarehouseController::class, 'capacity'])->whereNumber('warehouse');
    Route::get('/dashboard', [DashboardController::class, 'index']);
    Route::put('/orders/{order}/status', [OrderController::class, 'updateOrderStatus']);
    Route::get('/partners/countries', [PartnerController::class, 'countries']);
    Route::get('/partners/customers', [PartnerController::class, 'customers']);
    Route::apiResource('/partners', PartnerController::class)->whereNumber('partner')->only(['index', 'show']);
    Route::apiResource('/locations', LocationController::class)->whereNumber('location')->only(['index', 'show']);
    Route::apiResource('/stock-movements', StockMovementController::class)->whereNumber('stock_movement')->only(['index', 'show']);
    Route::apiResource('/stock-movement-items', StockMovementItemController::class)->whereNumber('stock_movement_item')->only(['index', 'show']);
    Route::get('/orders/{order}/shipping-details', [ShippingDetailController::class, 'show'])->whereNumber('order');
    Route::apiResource('/orders', OrderController::class)->whereNumber('order')->only(['index', 'show']);
    Route::apiResource('/order-items', OrderItemController::class)->whereNumber('order_item')->only(['index', 'show']);

    Route::middleware('role:admin,warehouse_manager,worker')->group(function () {
        Route::apiResource('/stock-movements', StockMovementController::class)->whereNumber('stock_movement')->only('store');
        Route::apiResource('/stock-movement-items', StockMovementItemController::class)->whereNumber('stock_movement_item')->only(['store']);
        Route::patch('/orders/{order}/status', [OrderController::class, 'updateStatus'])->whereNumber('order');
    });

    Route::middleware('role:admin,warehouse_manager,manager')->group(function () {
        Route::apiResource('/stock_alerts', StockAlertController::class)->whereNumber('stock_alert')->only(['index', 'show']);
        Route::apiResource('/inventories', InventoryController::class)->whereNumber('inventory')->only(['store', 'update']);
        Route::get('/activity-logs', [ActivityLogController::class, 'index']);
        Route::get('/users', [UserController::class, 'index']);
        Route::apiResource('/orders', OrderController::class)->whereNumber('order')->only(['update']);
        Route::apiResource('/order-items', OrderItemController::class)->whereNumber('order_item')->only(['update']);
        Route::post('/orders/{order}/shipping-details', [ShippingDetailController::class, 'store'])->whereNumber('order');
        Route::put('/orders/{order}/shipping-details', [ShippingDetailController::class, 'update'])->whereNumber('order');
    });

    Route::middleware('role:admin,warehouse_manager')->group(function () {
        Route::apiResource('/warehouses', WarehouseController::class)->whereNumber('warehouse')->only(['store', 'update']);
        Route::apiResource('/categories', CategoryController::class)->whereNumber('category')->only(['store', 'update']);
        Route::apiResource('/products', ProductController::class)->whereNumber('product')->only(['store', 'update']);
        Route::apiResource('/stock_alerts', StockAlertController::class)->whereNumber('stock_alert')->only(['store', 'update']);
        Route::apiResource('/locations', LocationController::class)->whereNumber('location')->except(['index', 'show']);
        Route::apiResource('/stock-movement-items', StockMovementItemController::class)->whereNumber('stock_movement_item')->only(['update']);
    });

    Route::middleware('role:admin,manager')->group(function () {
        Route::apiResource('/partners', PartnerController::class)->whereNumber('partner')->only(['store', 'update']);
        Route::apiResource('/orders', OrderController::class)->whereNumber('order')->only(['store']);
        Route::apiResource('/order-items', OrderItemController::class)->whereNumber('order_item')->only(['store']);
    });

    Route::middleware('role:admin')->group(function () {
        Route::apiResource('/warehouses', WarehouseController::class)->whereNumber('warehouse')->only(['destroy']);
        Route::apiResource('/categories', CategoryController::class)->whereNumber('category')->only(['destroy']);
        Route::apiResource('/products', ProductController::class)->whereNumber('product')->only(['destroy']);
        Route::apiResource('/stock_alerts', StockAlertController::class)->whereNumber('stock_alert')->only(['destroy']);
        Route::apiResource('/inventories', InventoryController::class)->whereNumber('inventory')->only(['destroy']);
        Route::apiResource('/partners', PartnerController::class)->whereNumber('partner')->only(['destroy']);
        Route::apiResource('/stock-movements', StockMovementController::class)->whereNumber('stock_movement')->only(['update', 'destroy']);
        Route::apiResource('/stock-movement-items', StockMovementItemController::class)->whereNumber('stock_movement_item')->only(['destroy']);
        Route::delete('/orders/{order}/shipping-details', [ShippingDetailController::class, 'destroy'])->whereNumber('order');
        Route::apiResource('/orders', OrderController::class)->whereNumber('order')->only(['destroy']);
        Route::apiResource('/order-items', OrderItemController::class)->whereNumber('order_item')->only(['destroy']);
    });
});
