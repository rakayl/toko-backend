<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\{
    AuthController,
    StoreController,
    ProductController,
    SaleController,
    LevelController,
    SaleItemController,
    UserController,
    CashierController,
    CartController
};
Route::post('/login', [AuthController::class,'login']);

Route::middleware('auth:api')->group(function () {
    Route::get('/me', [AuthController::class,'me']);
    Route::post('/logout', [AuthController::class,'logout']);
    Route::post('/update', [AuthController::class,'update']);
    
    Route::prefix('user')->middleware('role:super_admin')->group(function () {
        Route::get('/', [UserController::class,'index']);
        Route::get('/{user}', [UserController::class,'show']);
        Route::put('/{user}', [UserController::class,'update']);
        Route::delete('/{user}', [UserController::class,'destroy']);
    });
    Route::prefix('cashier')->middleware('permission:manage-user')->group(function () {
        Route::get('/', [CashierController::class,'index']);
        Route::post('/', [CashierController::class,'store']);
        Route::get('/{id}', [CashierController::class,'show']);
        Route::put('/{id}', [CashierController::class,'update']);
        Route::delete('/{id}', [CashierController::class,'destroy']);
    });
    Route::middleware('role_or_permission:super_admin|level-store')
        ->apiResource('levels', LevelController::class);
    
    Route::middleware('role_or_permission:super_admin')
        ->apiResource('stores', StoreController::class);
    
    Route::middleware('permission:manage-product')
        ->apiResource('products', ProductController::class);
    Route::middleware('permission:sell-product')
        ->post('/sales', [SaleController::class,'checkout']);
    
    Route::prefix('cart')->middleware('permission:sell-product')->group(function () {
        Route::get('/', [CartController::class, 'index']);
        Route::post('/', [CartController::class, 'upsertItem']);
        Route::delete('/{id}', [CartController::class, 'removeItem']);
        Route::delete('/', [CartController::class, 'clear']);
    });
    Route::middleware('permission:view-product')
        ->get('/view-product', [ProductController::class,'index']);
    
    Route::middleware('permission:view-report')
        ->get('/sales', [SaleController::class,'index']);

    Route::middleware('permission:view-report')->group(function () {
        Route::get('/sale-items', [SaleItemController::class,'index']);
        Route::get('/sale-items/{id}', [SaleItemController::class,'show']);
    });
});
