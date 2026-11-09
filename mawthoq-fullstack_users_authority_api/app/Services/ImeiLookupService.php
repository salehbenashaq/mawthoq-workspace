<?php

declare(strict_types=1);

namespace App\Services;

use App\Enums\DeviceStatus;
use App\Models\Device;
use App\Models\DeviceIdentifier;
use App\Support\Imei;
use App\Support\NameMasker;

/**
 * Chapter 6: public, unauthenticated device lookup. The result never exposes
 * identity numbers, contact details or the full owner name.
 */
final class ImeiLookupService
{
    public const STATUS_UNREGISTERED = 'unregistered';

    public const STATUS_CLEAN = 'clean';

    public const STATUS_STOLEN = 'stolen';

    public const STATUS_PENDING_TRANSFER = 'pending_transfer';

    /**
     * @return array<string, mixed>
     */
    public function lookup(string $imei): array
    {
        $normalized = Imei::normalize($imei);

        $identifier = DeviceIdentifier::query()
            ->with([
                'device.owner',
                'device.activeTheftReport',
                'device.activeTransaction',
            ])
            ->where('identifier_value', $normalized)
            ->first();

        $device = $identifier?->device;

        if ($device === null) {
            return $this->result(
                $normalized,
                self::STATUS_UNREGISTERED,
                'هذا الجهاز غير مسجل في قاعدة بيانات موثوق، ولا تتوفر معلومات كافية للتحقق من سجل ملكيته.'
            );
        }

        // A stolen status and an open report are both authoritative: either one
        // blocks the device.
        if ($device->status === DeviceStatus::Stolen || $device->activeTheftReport !== null) {
            return $this->result(
                $normalized,
                self::STATUS_STOLEN,
                'تحذير: هذا الجهاز مسجل عليه بلاغ سرقة نشط. يُنصح بالامتناع عن شرائه وإبلاغ الجهات المختصة.',
                $device
            );
        }

        if ($device->status === DeviceStatus::PendingTransfer || $device->activeTransaction !== null) {
            return $this->result(
                $normalized,
                self::STATUS_PENDING_TRANSFER,
                'تنبيه: هذا الجهاز يخضع حالياً لمعاملة نقل ملكية معلقة.',
                $device
            );
        }

        return $this->result(
            $normalized,
            self::STATUS_CLEAN,
            'الجهاز مسجل في منصة موثوق، ولا يوجد عليه بلاغ سرقة نشط.',
            $device
        );
    }

    /**
     * @return array<string, mixed>
     */
    private function result(string $imei, string $status, string $message, ?Device $device = null): array
    {
        return [
            'imei' => $imei,
            'status' => $status,
            'message' => $message,
            'device' => $device === null ? null : [
                'brand' => $device->brand,
                'model' => $device->model,
                'registered_at' => $device->created_at?->toIso8601String(),
            ],
            // Chapter 6.3: a clean device may show a partially masked owner
            // name; stolen and pending devices reveal no owner data at all.
            'owner_name' => $status === self::STATUS_CLEAN
                ? NameMasker::mask($device?->owner?->full_name)
                : null,
        ];
    }
}
