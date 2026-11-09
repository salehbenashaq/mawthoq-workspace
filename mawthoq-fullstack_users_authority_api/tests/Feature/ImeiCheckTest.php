<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Enums\DeviceStatus;
use App\Models\Device;
use App\Models\Transaction;
use App\Models\User;
use App\Services\DeviceRegistrationService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\GeneratesImeis;
use Tests\TestCase;

final class ImeiCheckTest extends TestCase
{
    use GeneratesImeis;
    use RefreshDatabase;

    public function test_an_unregistered_imei_returns_the_neutral_state(): void
    {
        $this->postJson('/api/check-imei', ['imei' => $this->imeiFor('86000000000001')])
            ->assertOk()
            ->assertJsonPath('data.status', 'unregistered')
            ->assertJsonPath('data.device', null)
            ->assertJsonPath('data.owner_name', null);
    }

    public function test_the_lookup_needs_no_account_and_masks_the_owner_name(): void
    {
        $owner = User::factory()->create([
            'full_name' => 'صالح أحمد',
            'national_id_or_passport' => '1077777777',
            'phone_number' => '0500000000',
        ]);

        $imei = $this->imeiFor('49015420323751');
        app(DeviceRegistrationService::class)->register($owner, $imei, 'Apple', 'iPhone 15');

        $response = $this->postJson('/api/check-imei', ['imei' => $imei]);

        $response->assertOk()->assertJsonPath('data.status', 'clean');

        $payload = $response->json('data');

        $this->assertStringContainsString('*', (string) $payload['owner_name']);
        $this->assertArrayNotHasKey('owner_national_id_or_passport', $payload);
        $this->assertArrayNotHasKey('owner_national_id_or_passport', $payload['device'] ?? []);
        $this->assertArrayNotHasKey('phone_number', $payload);
        $this->assertStringNotContainsString('1077777777', $response->getContent());
    }

    public function test_a_device_with_an_open_theft_report_is_reported_as_stolen(): void
    {
        $owner = User::factory()->create();
        $imei = $this->imeiFor('35111111111111');

        $device = app(DeviceRegistrationService::class)->register($owner, $imei, 'Samsung', 'Galaxy S23');
        $device->update(['status' => DeviceStatus::Stolen]);

        $this->postJson('/api/check-imei', ['imei' => $imei])
            ->assertOk()
            ->assertJsonPath('data.status', 'stolen')
            ->assertJsonPath('data.owner_name', null);
    }

    public function test_a_device_in_a_pending_transfer_is_reported_as_pending(): void
    {
        $owner = User::factory()->create();
        $imei = $this->imeiFor('35222222222222');

        $device = app(DeviceRegistrationService::class)->register($owner, $imei, 'Oppo', 'Reno 11');
        $device->update(['status' => DeviceStatus::PendingTransfer]);

        Transaction::factory()->create([
            'device_id' => $device->id,
            'seller_id' => $owner->id,
            'initiated_by' => $owner->id,
            'holding_expires_at' => now()->addHours(48),
        ]);

        $this->postJson('/api/check-imei', ['imei' => $imei])
            ->assertOk()
            ->assertJsonPath('data.status', 'pending_transfer');
    }

    public function test_an_imei_with_a_bad_check_digit_is_rejected(): void
    {
        $this->postJson('/api/check-imei', ['imei' => '123456789012345'])
            ->assertStatus(422)
            ->assertJsonValidationErrors('imei');
    }
}
