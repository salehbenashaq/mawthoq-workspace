<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Resources\OwnershipHistoryResource;
use App\Models\DeviceIdentifier;
use App\Models\User;
use App\Support\Imei;
use Illuminate\Http\JsonResponse;

/**
 * Chapter 12.1 + 15.8: full ownership history for any device, identified by its
 * IMEI. Only the authority can reach this; identity numbers are included.
 */
final class DeviceAdminController extends Controller
{
    public function history(string $imei): JsonResponse
    {
        $normalized = Imei::normalize($imei);

        abort_unless(Imei::isValid($normalized), 422, 'رقم IMEI غير صالح.');

        $identifier = DeviceIdentifier::query()
            ->with(['device.owner', 'device.activeTheftReport'])
            ->where('identifier_value', $normalized)
            ->first();

        abort_if($identifier?->device === null, 404, 'الجهاز غير مسجل في المنصة.');

        $device = $identifier->device;

        return response()->json([
            'data' => [
                'device' => [
                    'id' => $device->id,
                    'brand' => $device->brand,
                    'model' => $device->model,
                    'color' => $device->color,
                    'status' => $device->status->value,
                    'imeis' => $device->identifiers()->get()->map(fn ($item): array => [
                        'type' => $item->identifier_type->value,
                        'value' => $item->identifier_value,
                    ])->all(),
                    'registered_at' => $device->created_at?->toIso8601String(),
                ],
                'current_owner' => $device->owner === null ? null : [
                    'id' => $device->owner->id,
                    'full_name' => $device->owner->full_name,
                    'national_id_or_passport' => $device->owner->national_id_or_passport,
                    'phone_number' => $device->owner->phone_number,
                ],
                'history' => OwnershipHistoryResource::collection(
                    $device->ownershipHistory()->with('transaction')->get()
                ),
                'active_theft_report' => $device->activeTheftReport === null ? null : [
                    'id' => $device->activeTheftReport->id,
                    'police_report_number' => $device->activeTheftReport->police_report_number,
                    'created_at' => $device->activeTheftReport->created_at?->toIso8601String(),
                ],
                'transactions' => $device->transactions()->latest()->get()->map(fn ($transaction): array => [
                    'id' => $transaction->id,
                    'status' => $transaction->status->value,
                    'buyer_full_name' => $transaction->buyer_full_name,
                    'holding_expires_at' => $transaction->holding_expires_at?->toIso8601String(),
                    'completed_at' => $transaction->completed_at?->toIso8601String(),
                ])->all(),
            ],
        ]);
    }
}
