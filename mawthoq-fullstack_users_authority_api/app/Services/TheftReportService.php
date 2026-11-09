<?php

declare(strict_types=1);

namespace App\Services;

use App\Enums\DeviceStatus;
use App\Enums\TheftReportStatus;
use App\Exceptions\DomainRuleException;
use App\Models\AppNotification;
use App\Models\Device;
use App\Models\TheftReport;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

/**
 * Chapter 9: theft reports are raised by the current owner, block every sale
 * immediately, and are only closed by the authority.
 */
final class TheftReportService
{
    public function __construct(private readonly AuditLogger $auditLogger)
    {
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function file(User $reporter, Device $device, array $data, ?UploadedFile $evidence = null): TheftReport
    {
        return DB::transaction(function () use ($reporter, $device, $data, $evidence): TheftReport {
            $locked = Device::query()->lockForUpdate()->findOrFail($device->getKey());

            if ($locked->current_owner_id !== $reporter->getKey()) {
                throw ValidationException::withMessages([
                    'device_id' => 'لا يمكنك الإبلاغ عن جهاز لا تملكه.',
                ]);
            }

            if ($locked->hasActiveTheftReport()) {
                throw ValidationException::withMessages([
                    'device_id' => 'يوجد بلاغ سرقة نشط على هذا الجهاز بالفعل.',
                ]);
            }

            $evidencePath = $evidence?->store(
                (string) config('mawthoq.documents.theft_evidence'),
                'local'
            );

            $report = TheftReport::query()->create([
                'device_id' => $locked->getKey(),
                'reporter_id' => $reporter->getKey(),
                'incident_details' => (string) $data['incident_details'],
                'police_report_number' => $data['police_report_number'] ?? null,
                'evidence_path' => $evidencePath,
                'status' => TheftReportStatus::Active,
            ]);

            $locked->update(['status' => DeviceStatus::Stolen]);

            $this->auditLogger->log(
                $reporter,
                'theft.reported',
                $report,
                [],
                ['device_id' => $locked->getKey(), 'police_report_number' => $report->police_report_number]
            );

            AppNotification::send(
                $reporter,
                'theft',
                'تم تسجيل بلاغ السرقة',
                'تم تسجيل بلاغ سرقة على جهازك، وسيظهر الجهاز كمسروق في الاستعلام العام حتى تُغلقه الجهة المختصة.'
            );

            return $report;
        });
    }

    /**
     * The authority accepts or rejects the report. Rejecting returns the device
     * to normal circulation; accepting keeps the stolen record and the device
     * blocked until recovery is handled separately.
     */
    public function resolve(User $admin, TheftReport $report, string $decision, ?string $notes = null): TheftReport
    {
        if (! in_array($decision, ['resolved', 'rejected'], true)) {
            throw ValidationException::withMessages([
                'decision' => 'قرار غير معروف.',
            ]);
        }

        return DB::transaction(function () use ($admin, $report, $decision, $notes): TheftReport {
            $locked = TheftReport::query()->lockForUpdate()->findOrFail($report->getKey());

            if (! $locked->status->isOpen()) {
                throw DomainRuleException::because('هذا البلاغ مغلق مسبقاً.');
            }

            $locked->update([
                'status' => $decision === 'resolved' ? TheftReportStatus::Resolved : TheftReportStatus::Rejected,
                'resolved_by' => $admin->getKey(),
                'resolved_at' => now(),
                'resolution_notes' => $notes,
            ]);

            $device = Device::query()->lockForUpdate()->find($locked->device_id);

            // Only a rejected report returns the device to circulation; a
            // resolved (confirmed) theft keeps the stolen record.
            if ($device !== null && $decision === 'rejected' && ! $device->hasActiveTheftReport()) {
                $device->update(['status' => DeviceStatus::Clean]);
            }

            $this->auditLogger->log(
                $admin,
                'theft.'.$decision,
                $locked,
                ['status' => TheftReportStatus::Active->value],
                ['status' => $locked->status->value, 'notes' => $notes]
            );

            AppNotification::send(
                User::query()->findOrFail($locked->reporter_id),
                'theft',
                $decision === 'rejected' ? 'تم رفض بلاغ السرقة' : 'تم تأكيد بلاغ السرقة',
                $decision === 'rejected'
                    ? 'راجعت الجهة المختصة البلاغ ورفضته، وأُعيد الجهاز إلى حالته الطبيعية.'
                    : 'راجعت الجهة المختصة البلاغ وثبّتته، ويبقى الجهاز موثقاً كمسروق.'
            );

            return $locked;
        });
    }
}
