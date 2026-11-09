<?php

declare(strict_types=1);

use App\Http\Controllers\Web\AuthController;
use App\Http\Controllers\Web\AuthorityController;
use App\Http\Controllers\Web\DashboardController;
use App\Http\Controllers\Web\HomeController;
use App\Http\Controllers\Web\IdentityController;
use App\Http\Controllers\Web\IdentityDocumentController;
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
Route::post('/check-imei', [HomeController::class, 'checkImei'])
    ->middleware('throttle:imei-check')
    ->name('check-imei');

Route::middleware('guest')->group(function (): void {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:auth');

    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:register');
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
    Route::patch('/users/{user}/verify', [AuthorityController::class, 'verifyUser'])
        ->name('authority.users.verify');

    Route::patch('/identities/{user}/review', [AuthorityController::class, 'reviewIdentity'])
        ->name('authority.identities.review');
});
