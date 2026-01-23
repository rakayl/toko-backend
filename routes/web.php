<?php

use Illuminate\Support\Facades\Route;

Route::get('/login', function () {
    return response()->json([
        'message' => 'Unauthenticated. Please login.'
    ], 401);
})->name('login');
