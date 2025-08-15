<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\PackageController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\DeliveryController;

Route::prefix('v1')->group(function () {
    
    Route::post('auth/register', [AuthController::class, 'register']);
    Route::post('auth/login', [AuthController::class, 'login']);

    Route::middleware('auth:api')->group(function () {

        Route::apiResource('packages', PackageController::class);
        Route::apiResource('orders', OrderController::class);
        Route::apiResource('deliveries', DeliveryController::class);

    });

});
