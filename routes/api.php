<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\PaymentController;
use App\Http\Controllers\Api\ReconciliationController;
use App\Http\Controllers\Api\ReportController;
use Illuminate\Support\Facades\Route;

// Public
Route::post('register', [AuthController::class, 'register']);
Route::post('login', [AuthController::class, 'login']);

// Any signed-in user
Route::middleware('auth:sanctum')->group(function () {

    Route::get('me', [AuthController::class, 'me']);
    Route::post('logout', [AuthController::class, 'logout']);

    Route::get('payments', [PaymentController::class, 'index']);
    Route::post('payments', [PaymentController::class, 'store']);
    Route::get('payments/{id}', [PaymentController::class, 'show']);

    Route::get('reports/daily', [ReportController::class, 'daily']);
    Route::get('reports/monthly', [ReportController::class, 'monthly']);

    // Admins only: changing payment status and reconciling
    Route::middleware('admin')->group(function () {
        Route::put('payments/{id}', [PaymentController::class, 'update']);
        Route::post('payments/{id}/reconcile', [ReconciliationController::class, 'reconcile']);
    });
});
