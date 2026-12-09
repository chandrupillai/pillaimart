<?php

use App\Http\Controllers\Api\AuthController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    // Public auth endpoints (Web & Mobile)
    Route::post('/auth/register', [AuthController::class, 'register']);
    Route::post('/auth/login', [AuthController::class, 'login']);
Route::post('/auth/otp/send', [AuthController::class, 'sendOtp'])->middleware('throttle:6,1');
    Route::post('/auth/otp/verify', [AuthController::class, 'verifyOtp'])->middleware('throttle:10,1');
    // Authenticated endpoints (all roles)
    Route::middleware('auth:sanctum')->group(function () {
        Route::get('/auth/me', [AuthController::class, 'me']);
        Route::post('/auth/logout', [AuthController::class, 'logout']);
        Route::post('/auth/logout-all', [AuthController::class, 'logoutAll']);
        Route::put('/auth/fcm-token', [AuthController::class, 'updateFcmToken']);
        Route::put('/auth/profile', [AuthController::class, 'updateProfile']);

        // Customer endpoints
        Route::middleware('role:customer')->prefix('customer')->group(function () {
            Route::get('/ping', fn (Request $request) => response()->json([
                'role' => $request->user()->role,
                'area' => 'customer',
            ]));
        });

        // Rider endpoints
        Route::middleware('role:rider')->prefix('rider')->group(function () {
            Route::get('/ping', fn (Request $request) => response()->json([
                'role' => $request->user()->role,
                'area' => 'rider',
            ]));
        });

        // Staff, Manager, and Admin operational endpoints
        Route::middleware('role:staff,manager,admin')->prefix('ops')->group(function () {
            Route::get('/ping', fn (Request $request) => response()->json([
                'role' => $request->user()->role,
                'area' => 'ops',
            ]));
        });

        // Manager and Admin endpoints
        Route::middleware('role:manager,admin')->prefix('management')->group(function () {
            Route::get('/ping', fn (Request $request) => response()->json([
                'role' => $request->user()->role,
                'area' => 'management',
            ]));
        });

        // Admin-only endpoints
        Route::middleware('role:admin')->prefix('admin')->group(function () {
            Route::get('/ping', fn (Request $request) => response()->json([
                'role' => $request->user()->role,
                'area' => 'admin',
            ]));
        });
    });
});