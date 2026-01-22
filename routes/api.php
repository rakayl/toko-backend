<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\{
    AuthController,
    StoreController,
    ProductController,
    SaleController,
    SaleItemController
};
use App\Models\User;
Route::get('/test-token', function () {
    $user = User::with('role')->find(1); // user super_admin

    if (!$user) {
        return response()->json(['message' => 'User not found'], 404);
    }

    // Gunakan if/elseif untuk scope (tidak menggunakan match)
    if ($user->role->name === 'super_admin') {
        $scopes = [
            'manage-store',
            'manage-user',
            'manage-product',
            'view-product',
            'sell-product',
            'view-report',
        ];
    } elseif ($user->role->name === 'admin') {
        $scopes = [
            'manage-user',
            'manage-product',
            'view-report'
        ];
    } else {
        $scopes = [
            'view-product',
            'sell-product',
            'view-report'
        ];
    }

    /** @var PersonalAccessTokenResult $tokenResult */
    $tokenResult = $user->createToken('test-token', $scopes);

    return response()->json([
        'user' => $user->only('id','name','email','role_id'),
        'access_token' => $tokenResult->accessToken,
        'token_type' => 'Bearer',
        'scopes' => $scopes,
    ]);
});
Route::post('/login', [AuthController::class,'login']);

Route::middleware('auth:api')->group(function () {

    Route::get('/me', [AuthController::class,'me']);
    Route::post('/logout', [AuthController::class,'logout']);

    Route::middleware('scope:manage-store')
        ->apiResource('stores', StoreController::class);

    Route::middleware('scope:manage-product')
        ->apiResource('products', ProductController::class);

    Route::middleware('scope:sell-product')
        ->post('/sales', [SaleController::class,'store']);

    Route::middleware('scope:view-report')
        ->get('/sales', [SaleController::class,'index']);

    Route::middleware('scope:view-report')->group(function () {
        Route::get('/sale-items', [SaleItemController::class,'index']);
        Route::get('/sale-items/{saleItem}', [SaleItemController::class,'show']);
    });
});
