<?php

declare(strict_types=1);

use App\Enums\UserType;
use App\Http\Controllers\Api\Admin\DashboardController;
use App\Http\Controllers\Api\Admin\DeviceAdminController;
use App\Http\Controllers\Api\Admin\ShopAdminController;
use App\Http\Controllers\Api\Admin\TheftReportAdminController;
use App\Http\Controllers\Api\Admin\TransactionAdminController;
use App\Http\Controllers\Api\Admin\UserAdminController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\DeviceController;
use App\Http\Controllers\Api\ImeiCheckController;
use App\Http\Controllers\Api\NotificationController;
use App\Http\Controllers\Api\PasswordResetController;
use App\Http\Controllers\Api\ShopController;
use App\Http\Controllers\Api\TheftReportController;
use App\Http\Controllers\Api\TransactionController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Mawthoq API (Chapter 15)
|--------------------------------------------------------------------------
|
| Shared by the Flutter application and the website. Authentication uses
| Sanctum personal access tokens (Chapter 16.1).
|
*/

// Public area: no account required (Chapter 6).

Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:register');
Route::post('/register/verify', [AuthController::class, 'verifyRegistration'])->middleware('throttle:auth');
Route::post('/register/resend', [AuthController::class, 'resendRegistration'])->middleware('throttle:3,1');
Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:auth');
Route::post('/check-imei', [ImeiCheckController::class, 'check'])->middleware('throttle:imei-check');

// Password reset for the mobile app; the emailed link opens the website form.
Route::post('/forgot-password', [PasswordResetController::class, 'send'])
    ->middleware('throttle:6,1');
Route::post('/reset-password', [PasswordResetController::class, 'reset'])
    ->middleware('throttle:6,1');

// Individual and shop accounts.

Route::middleware('auth:sanctum')->group(function (): void {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/profile', [AuthController::class, 'profile']);

    Route::get('/devices', [DeviceController::class, 'index']);
    Route::post('/devices', [DeviceController::class, 'store']);
    Route::get('/devices/{device}', [DeviceController::class, 'show']);
    Route::get('/devices/{device}/history', [DeviceController::class, 'history']);

    Route::get('/transactions', [TransactionController::class, 'index']);
    Route::post('/transactions', [TransactionController::class, 'store']);
    Route::get('/transactions/{transaction}', [TransactionController::class, 'show']);
    Route::post('/transactions/{transaction}/cancel', [TransactionController::class, 'cancel']);

    Route::get('/theft-reports', [TheftReportController::class, 'index']);
    Route::post('/theft-reports', [TheftReportController::class, 'store']);
    Route::get('/theft-reports/{theftReport}', [TheftReportController::class, 'show']);

    Route::get('/shops/profile', [ShopController::class, 'profile']);
    Route::get('/shops/devices', [ShopController::class, 'devices']);

    Route::get('/notifications', [NotificationController::class, 'index']);
    Route::post('/notifications/read-all', [NotificationController::class, 'markAllAsRead']);
    Route::patch('/notifications/{notification}/read', [NotificationController::class, 'markAsRead']);
});

// Authority area (Chapter 12). Only authority accounts may enter.

Route::middleware(['auth:sanctum', 'user.type:'.UserType::AuthorityAdmin->value])
    ->prefix('admin')
    ->group(function (): void {
        Route::get('/dashboard', DashboardController::class);

        Route::get('/transactions', [TransactionAdminController::class, 'index']);
        Route::post('/transactions/{transaction}/dispute', [TransactionAdminController::class, 'dispute']);
        Route::post('/transactions/{transaction}/resolve-dispute', [TransactionAdminController::class, 'resolveDispute']);

        Route::get('/theft-reports', [TheftReportAdminController::class, 'index']);
        Route::patch('/theft-reports/{theftReport}/resolve', [TheftReportAdminController::class, 'resolve']);

        Route::get('/users', [UserAdminController::class, 'index']);
        Route::patch('/users/{user}/verify', [UserAdminController::class, 'verify']);

        Route::get('/shops', [ShopAdminController::class, 'index']);
        Route::patch('/shops/{shop}/review', [ShopAdminController::class, 'review']);

        Route::get('/devices/{imei}/history', [DeviceAdminController::class, 'history']);
    });
