<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PasswordController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

Route::prefix('login')->group(function () {

    /**
     * User Registration
     * POST /api/login/register
     */
    Route::post('/register', [AuthController::class, 'register']);

    /**
     * Generate OTP Again
     * POST /api/login/generateOTP
     */
    Route::post('/generateOTP', [AuthController::class, 'generateOTPAgain']);

    /**
     * Verify OTP + Login
     * POST /api/login/verifyOTP
     */
    Route::post('/verifyOTP', [AuthController::class, 'verifyOTP']);
});

Route::prefix('password')->group(function () {

    /**
     * Verify Password
     * POST /api/password/verify-password
     */
    Route::post('/verify-password', [PasswordController::class, 'verifyPassword']);

    /**
     * Change Password (JWT Protected)
     * POST /api/password/change-password
     */
    Route::middleware('auth:api')->post('/change-password', [PasswordController::class, 'changePassword']);
});