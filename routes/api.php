<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\{
    AuthController,
    UserController,
    LocationController,
    SecurityCardController,
    FormRequestController,
    HistoryLogController
};

// Always return JSON
Route::middleware(['Json'])->group(function () {

    // Public Login Route
    Route::post('login', [AuthController::class, 'login']);

    // Authenticated routes (Sanctum)
    Route::middleware('auth:sanctum')->group(function () {

        // Logout & Password
        Route::post('logout', [AuthController::class, 'logout']);
        Route::post('change-password', [AuthController::class, 'changePassword']);

        // Users Management (admin only)
        Route::prefix('users')->middleware('Role:admin')->group(function () {
            Route::get('/', [UserController::class, 'index']);
            Route::post('/', [UserController::class, 'store']);
            Route::get('{id}', [UserController::class, 'show']);
            Route::put('{id}', [UserController::class, 'update']);
            Route::delete('{id}', [UserController::class, 'destroy']);
            Route::post('reset/{id}', [UserController::class, 'resetPassword']);
        });

        // Locations (admin only)
        Route::apiResource('locations', LocationController::class)->middleware('Role:admin');

        // Security Cards (all users)
        Route::apiResource('security-cards', SecurityCardController::class);

        // Form Requests (all users)
        Route::get('form-requests/incoming', [FormRequestController::class, 'incoming']);
        Route::get('form-requests/outgoing', [FormRequestController::class, 'outgoing']);
        Route::apiResource('form-requests', FormRequestController::class);

        // History Logs (admin only)
        Route::get('history-logs', [HistoryLogController::class, 'index'])->middleware('Role:admin');
    });
});
