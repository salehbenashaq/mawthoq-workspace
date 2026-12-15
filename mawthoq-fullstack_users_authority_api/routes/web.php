<?php

declare(strict_types=1);

use App\Http\Controllers\Web\ApiDocsController;
use App\Http\Controllers\Web\AuthController;
use App\Http\Controllers\Web\AuthorityController;
use App\Http\Controllers\Web\DashboardController;
use App\Http\Controllers\Web\HomeController;
use App\Http\Controllers\Web\IdentityController;
use App\Http\Controllers\Web\IdentityDocumentController;
use App\Http\Controllers\Web\PasswordResetController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Mawthoq web portal (Chapters 10 - 12)
|--------------------------------------------------------------------------
|
| The public page exposes the IMEI check that needs no account, the user
| dashboard is session based, and the authority area is guarded by the same
| user.type middleware as the API.
|
*/

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/docs/api', [ApiDocsController::class, 'index'])->name('docs.api');
Route::get('/docs/openapi.json', [ApiDocsController::class, 'spec'])->name('docs.openapi');
Route::post('/check-imei', [HomeController::class, 'checkImei'])
    ->middleware('throttle:imei-check')
    ->name('check-imei');

Route::middleware('guest')->group(function (): void {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:auth');
    Route::get('/login/verify', [AuthController::class, 'showLoginVerify'])->name('login.verify');
    Route::post('/login/verify', [AuthController::class, 'verifyLogin'])->middleware('throttle:auth')->name('login.verify.store');
    Route::post('/login/resend', [AuthController::class, 'resendLoginCode'])->middleware('throttle:3,1')->name('login.verify.resend');

    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:register');

    Route::get('/forgot-password', [PasswordResetController::class, 'create'])
        ->name('password.request');
    Route::post('/forgot-password', [PasswordResetController::class, 'store'])
        ->middleware('throttle:6,1')
        ->name('password.email');
    Route::get('/reset-password', [PasswordResetController::class, 'edit'])
        ->name('password.reset');
    Route::get('/reset-password/{token}', [PasswordResetController::class, 'legacy'])
        ->name('password.reset.legacy');
    Route::post('/reset-password', [PasswordResetController::class, 'update'])
        ->middleware('throttle:6,1')
        ->name('password.update');
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::middleware('auth')->group(function (): void {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard/devices/{device}', [DashboardController::class, 'showDevice'])
        ->name('dashboard.devices.show');

    Route::post('/devices', [DashboardController::class, 'storeDevice'])
        ->name('dashboard.devices.store');
    Route::post('/notifications/read-all', [DashboardController::class, 'readAllNotifications'])
        ->name('dashboard.notifications.read');

    // Chapter 4.1: a rejected identity is fixable without a second account.
    Route::get('/identity/resubmit', [IdentityController::class, 'edit'])->name('identity.edit');
    Route::post('/identity/resubmit', [IdentityController::class, 'store'])
        ->middleware('throttle:register')
        ->name('identity.store');

    // Chapter 16.4: private identity images, streamed to the owner or reviewer.
    Route::get('/identity/{user}/document', [IdentityDocumentController::class, 'show'])
        ->name('identity.document');
});

Route::middleware(['auth', 'user.type:authority_admin'])->prefix('authority')->group(function (): void {
    Route::get('/', [AuthorityController::class, 'index'])->name('authority');
    Route::get('/devices', [AuthorityController::class, 'device'])->name('authority.devices');

    Route::patch('/shops/{shop}/review', [AuthorityController::class, 'reviewShop'])
        ->name('authority.shops.review');
    Route::patch('/theft-reports/{theftReport}/resolve', [AuthorityController::class, 'resolveTheft'])
        ->name('authority.theft.resolve');
    Route::post('/transactions/{transaction}/dispute', [AuthorityController::class, 'openDispute'])
        ->name('authority.transactions.dispute');
    Route::post('/transactions/{transaction}/resolve-dispute', [AuthorityController::class, 'resolveDispute'])
        ->name('authority.transactions.resolve');
    Route::patch('/identities/{user}/review', [AuthorityController::class, 'reviewIdentity'])
        ->name('authority.identities.review');
});
