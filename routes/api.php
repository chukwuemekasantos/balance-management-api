<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BalanceController;
use App\Models\User;

Route::get('/user', function (Request $request): User {
    return $request->user();
})->middleware('auth:sanctum');

Route::post('/generate-token', [AuthController::class, 'generateAccessToken']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);

    // Balance routes
    Route::get('/balance', [BalanceController::class, 'getBalance']);
    Route::post('/transactions', [BalanceController::class, 'createTransaction']);
    Route::get('/transactions', [BalanceController::class, 'getTransactionHistory']);
});
