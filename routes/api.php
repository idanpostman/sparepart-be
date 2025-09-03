<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\UserController;
use App\Http\Controllers\Api\SparepartController;
use App\Http\Controllers\Api\TransactionController;

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/user', function (Request $request) {
        return $request->user();
    });

    Route::apiResource('users', UserController::class)->middleware('role:admin');

    Route::middleware('role:admin,staff')->group(function () {
        Route::apiResource('spareparts', SparepartController::class);
        Route::apiResource('transactions', TransactionController::class)->only([
            'index', 'store', 'show', 'destroy'
        ]);
    });
});