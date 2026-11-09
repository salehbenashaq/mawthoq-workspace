<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\Admin;

use App\Enums\DeviceStatus;
use App\Enums\TheftReportStatus;
use App\Enums\TransactionStatus;
use App\Http\Controllers\Controller;
use App\Models\Device;
use App\Models\Setting;
use App\Models\Shop;
use App\Models\TheftReport;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Http\JsonResponse;

/**
 * Chapter 12.3 + 15.8: the numbers shown on the authority dashboard.
 */
final class DashboardController extends Controller
{
    public function __invoke(): JsonResponse
    {
        return response()->json([
            'data' => [
                'users' => User::query()->count(),
                'shops' => Shop::query()->count(),
                'pending_shops' => Shop::query()->where('verification_status', 'pending')->count(),
                'devices' => Device::query()->count(),
                'clean_devices' => Device::query()->where('status', DeviceStatus::Clean->value)->count(),
                'stolen_devices' => Device::query()->where('status', DeviceStatus::Stolen->value)->count(),
                'pending_transactions' => Transaction::query()
                    ->where('status', TransactionStatus::Pending->value)
                    ->count(),
                'completed_transactions' => Transaction::query()
                    ->where('status', TransactionStatus::Completed->value)
                    ->count(),
                'disputed_transactions' => Transaction::query()
                    ->where('status', TransactionStatus::Disputed->value)
                    ->count(),
                'active_theft_reports' => TheftReport::query()
                    ->where('status', TheftReportStatus::Active->value)
                    ->count(),
                'holding_hours' => Setting::holdingHours(),
            ],
        ]);
    }
}
