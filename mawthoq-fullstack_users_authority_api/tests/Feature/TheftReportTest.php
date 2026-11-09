<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Enums\DeviceStatus;
use App\Enums\TheftReportStatus;
use App\Models\Device;
use App\Models\TheftReport;
use App\Models\User;
use App\Services\DeviceRegistrationService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\Concerns\GeneratesImeis;
use Tests\TestCase;

final class TheftReportTest extends TestCase
{
    use GeneratesImeis;
    use RefreshDatabase;

    private function deviceFor(User $owner, string $base = '49222222222222'): Device
    {
        return app(DeviceRegistrationService::class)->register(
            $owner,
            $this->imeiFor($base),
            'Samsung',
            'Galaxy S23'
        );
    }

    public function test_owner_files_a_report_and_the_device_becomes_stolen(): void
    {
        $owner = User::factory()->create();
        $device = $this->deviceFor($owner);

        Sanctum::actingAs($owner);

        $this->postJson('/api/theft-reports', [
            'device_id' => $device->id,
            'incident_details' => 'سُرق الجهاز من المحل بعد إغلاقه.',
            'police_report_number' => 'PR-1001',
        ])->assertCreated()
            ->assertJsonPath('data.status', TheftReportStatus::Active->value)
            ->assertJsonPath('data.police_report_number', 'PR-1001');

        $this->assertSame(DeviceStatus::Stolen, $device->fresh()->status);
    }

    public function test_a_user_cannot_report_someone_elses_device(): void
    {
        $owner = User::factory()->create();
        $intruder = User::factory()->create();
        $device = $this->deviceFor($owner);

        Sanctum::actingAs($intruder);

        $this->postJson('/api/theft-reports', [
            'device_id' => $device->id,
            'incident_details' => 'محاولة بلاغ على جهاز لا أملكه.',
        ])->assertStatus(422)->assertJsonValidationErrors('device_id');

        $this->assertDatabaseCount('theft_reports', 0);
        $this->assertSame(DeviceStatus::Clean, $device->fresh()->status);
    }

    public function test_a_second_active_report_cannot_be_filed(): void
    {
        $owner = User::factory()->create();
        $device = $this->deviceFor($owner);

        Sanctum::actingAs($owner);

        $payload = [
            'device_id' => $device->id,
            'incident_details' => 'سُرق الجهاز أثناء السفر.',
        ];

        $this->postJson('/api/theft-reports', $payload)->assertCreated();
        $this->postJson('/api/theft-reports', $payload)->assertStatus(422)->assertJsonValidationErrors('device_id');

        $this->assertDatabaseCount('theft_reports', 1);
    }

    public function test_stolen_devices_are_reported_as_stolen_publicly(): void
    {
        $owner = User::factory()->create();
        $device = $this->deviceFor($owner);

        app(\App\Services\TheftReportService::class)->file($owner, $device, [
            'incident_details' => 'سُرق الجهاز من الحقيبة.',
        ]);

        $imei = $device->identifiers()->firstOrFail()->identifier_value;

        $this->postJson('/api/check-imei', ['imei' => $imei])
            ->assertOk()
            ->assertJsonPath('data.status', 'stolen')
            ->assertJsonPath('data.owner_name', null);
    }

    public function test_authority_rejecting_a_report_returns_the_device_to_normal(): void
    {
        $owner = User::factory()->create();
        $device = $this->deviceFor($owner);

        $report = app(\App\Services\TheftReportService::class)->file($owner, $device, [
            'incident_details' => 'بلاغ غير دقيق عن سرقة.',
        ]);

        Sanctum::actingAs(User::factory()->authorityAdmin()->create());

        $this->patchJson("/api/admin/theft-reports/{$report->id}/resolve", [
            'decision' => 'rejected',
            'notes' => 'لم تُثبت الواقعة.',
        ])->assertOk()->assertJsonPath('data.status', TheftReportStatus::Rejected->value);

        $this->assertSame(DeviceStatus::Clean, $device->fresh()->status);
    }

    public function test_authority_confirming_a_report_keeps_the_device_stolen(): void
    {
        $owner = User::factory()->create();
        $device = $this->deviceFor($owner);

        $report = app(\App\Services\TheftReportService::class)->file($owner, $device, [
            'incident_details' => 'سرقة موثقة بمحضر رسمي.',
        ]);

        Sanctum::actingAs(User::factory()->authorityAdmin()->create());

        $this->patchJson("/api/admin/theft-reports/{$report->id}/resolve", [
            'decision' => 'resolved',
        ])->assertOk();

        $this->assertSame(DeviceStatus::Stolen, $device->fresh()->status);
        $this->assertSame(TheftReportStatus::Resolved, $report->fresh()->status);
    }

    public function test_an_individual_cannot_resolve_reports(): void
    {
        $owner = User::factory()->create();
        $device = $this->deviceFor($owner);
        $report = app(\App\Services\TheftReportService::class)->file($owner, $device, [
            'incident_details' => 'بلاغ للاختبار.',
        ]);

        Sanctum::actingAs($owner);

        $this->patchJson("/api/admin/theft-reports/{$report->id}/resolve", [
            'decision' => 'rejected',
        ])->assertForbidden();

        $this->assertSame(TheftReportStatus::Active, $report->fresh()->status);
    }
}
