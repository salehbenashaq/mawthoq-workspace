<?php

declare(strict_types=1);

namespace App\Services;

use App\Enums\DeviceIdentifierType;
use App\Enums\DeviceStatus;
use App\Models\AppNotification;
use App\Models\Device;
use App\Models\DeviceIdentifier;
use App\Models\User;
use App\Support\Imei;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

/**
 * Chapter 5: direct registration of a previously unregistered device, without
 * any administrative approval. The first successful registration becomes the
 * recorded owner.
 */
final class DeviceRegistrationService
{
    public function __construct(private readonly AuditLogger $auditLogger)
    {
    }

    public function register(
        User $owner,
        string $imei,
        string $brand,
        string $model,
        ?string $color = null
    ): Device {
        $normalized = Imei::normalize($imei);

        if (! Imei::isValid($normalized)) {
            throw ValidationException::withMessages([
                'imei' => 'رقم IMEI غير صالح، تحقق من الرقم المدخل.',
            ]);
        }

        return DB::transaction(function () use ($owner, $normalized, $brand, $model, $color): Device {
            // Chapter 16.2: the unique index is the final guard; locking the
            // lookup keeps concurrent registrations from racing past it.
            $existing = DeviceIdentifier::query()
                ->where('identifier_value', $normalized)
                ->lockForUpdate()
                ->first();

            if ($existing !== null) {
                $device = $existing->device;

                // Chapter 5.3: a device with an active theft report must not be
                // re-registered to anybody.
                if ($device !== null && ($device->status === DeviceStatus::Stolen || $device->hasActiveTheftReport())) {
                    throw ValidationException::withMessages([
                        'imei' => 'هذا الجهاز مسجل عليه بلاغ سرقة نشط ولا يمكن تسجيله.',
                    ]);
                }

                throw ValidationException::withMessages([
                    'imei' => 'رقم IMEI مسجل مسبقاً في منصة موثوق.',
                ]);
            }

            $device = Device::query()->create([
                'brand' => $brand,
                'model' => $model,
                'color' => $color,
                'current_owner_id' => $owner->getKey(),
                'status' => DeviceStatus::Clean,
            ]);

            $device->identifiers()->create([
                'identifier_type' => DeviceIdentifierType::Imei1,
                'identifier_value' => $normalized,
            ]);

            // Chapter 13.5: the first ownership period opens immediately and is
            // kept for the device's whole history.
            $device->ownershipHistory()->create([
                'owner_id' => $owner->getKey(),
                'owner_full_name' => $owner->full_name,
                'owner_national_id_or_passport' => $owner->national_id_or_passport,
                'transaction_id' => null,
                'started_at' => now(),
            ]);

            $this->auditLogger->log(
                $owner,
                'device.registered',
                $device,
                [],
                ['imei' => $normalized, 'brand' => $brand, 'model' => $model]
            );

            AppNotification::send(
                $owner,
                'device',
                'تم تسجيل الجهاز',
                sprintf('تم تسجيل جهاز %s %s برقم IMEI %s باسمك.', $brand, $model, $normalized)
            );

            return $device->load('identifiers');
        });
    }
}
