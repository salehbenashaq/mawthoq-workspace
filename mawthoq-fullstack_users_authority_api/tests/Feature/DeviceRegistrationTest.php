<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Enums\DeviceStatus;
use App\Models\Device;
use App\Models\User;
use App\Services\DeviceRegistrationService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\Concerns\GeneratesImeis;
use Tests\TestCase;

final class DeviceRegistrationTest extends TestCase
{
    use GeneratesImeis;
    use RefreshDatabase;

    public function test_authenticated_user_registers_an_unregistered_device(): void
    {
        $user = User::factory()->create(['full_name' => 'صالح أحمد']);
        $imei = $this->imeiFor('49015420323751');

        Sanctum::actingAs($user);

        $response = $this->postJson('/api/devices', [
            'imei' => $imei,
            'brand' => 'Apple',
            'model' => 'iPhone 15',
            'color' => 'أسود',
        ]);

        $response->assertCreated()
            ->assertJsonPath('data.status', DeviceStatus::Clean->value)
            ->assertJsonPath('data.imeis.0.value', $imei);

        $device = Device::query()->firstOrFail();

        $this->assertSame($user->id, $device->current_owner_id);
        $this->assertSame(DeviceStatus::Clean, $device->status);
        $this->assertDatabaseHas('device_identifiers', [
            'device_id' => $device->id,
            'identifier_value' => $imei,
        ]);

        $history = $device->ownershipHistory()->firstOrFail();
        $this->assertSame('صالح أحمد', $history->owner_full_name);
        $this->assertNull($history->ended_at);
    }

    public function test_the_same_imei_cannot_be_registered_twice(): void
    {
        $imei = $this->imeiFor('35567890123456');
        $first = User::factory()->create();
        $second = User::factory()->create();

        app(DeviceRegistrationService::class)->register($first, $imei, 'Samsung', 'Galaxy S24');
        app(DeviceRegistrationService::class)->register($first, $this->imeiFor('35567890123457'), 'Samsung', 'Galaxy S23');

        Sanctum::actingAs($second);

        $this->postJson('/api/devices', [
            'imei' => $imei,
            'brand' => 'Samsung',
            'model' => 'Galaxy S24',
        ])->assertStatus(422)->assertJsonValidationErrors('imei');

        $this->assertDatabaseCount('devices', 2);
    }

    public function test_an_imei_with_a_bad_check_digit_is_rejected(): void
    {
        Sanctum::actingAs(User::factory()->create());

        $this->postJson('/api/devices', [
            'imei' => '490154203237519',
            'brand' => 'Apple',
            'model' => 'iPhone 15',
        ])->assertStatus(422)->assertJsonValidationErrors('imei');

        $this->assertDatabaseCount('devices', 0);
    }

    public function test_guests_cannot_register_devices(): void
    {
        $this->postJson('/api/devices', [
            'imei' => $this->imeiFor('49015420323751'),
            'brand' => 'Apple',
            'model' => 'iPhone 15',
        ])->assertUnauthorized();
    }

    public function test_a_user_cannot_view_another_users_device(): void
    {
        $owner = User::factory()->create();
        $intruder = User::factory()->create();

        $device = app(DeviceRegistrationService::class)->register(
            $owner,
            $this->imeiFor('35987654321098'),
            'Xiaomi',
            'Redmi Note 13'
        );

        Sanctum::actingAs($intruder);

        $this->getJson("/api/devices/{$device->id}")->assertForbidden();
        $this->getJson("/api/devices/{$device->id}/history")->assertForbidden();
    }

    public function test_the_owner_can_read_the_device_history(): void
    {
        $owner = User::factory()->create(['full_name' => 'صالح أحمد']);

        $device = app(DeviceRegistrationService::class)->register(
            $owner,
            $this->imeiFor('35123456789012'),
            'Huawei',
            'Nova 12'
        );

        Sanctum::actingAs($owner);

        $this->getJson("/api/devices/{$device->id}/history")
            ->assertOk()
            ->assertJsonPath('data.0.owner_full_name', 'صالح أحمد')
            ->assertJsonPath('data.0.ended_at', null);
    }
}
