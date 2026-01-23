<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\{
    AuthController,
    StoreController,
    ProductController,
    SaleController,
    LevelController,
    SaleItemController,
    UserController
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

    Route::middleware('role_or_permission:super_admin|level-store')
        ->apiResource('levels', LevelController::class);
    
    Route::middleware('role_or_permission:super_admin|manage-store')
        ->apiResource('stores', StoreController::class);
    Route::get('/level/list', [LevelController::class,'index'])
        ->middleware('role_or_permission:super_admin|manage-store');
    
    Route::middleware('role_or_permission:super_admin|manage-product')
        ->apiResource('products', ProductController::class);

    Route::middleware('role_or_permission:super_admin|sell-product')
        ->post('/sales', [SaleController::class,'store']);

    Route::middleware('role_or_permission:super_admin|view-report')
        ->get('/sales', [SaleController::class,'index']);

    Route::middleware('role_or_permission:super_admin|view-report')->group(function () {
        Route::get('/sale-items', [SaleItemController::class,'index']);
        Route::get('/sale-items/{saleItem}', [SaleItemController::class,'show']);
    });
});
