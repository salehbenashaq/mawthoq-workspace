<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Device;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

final class OwnershipHistoryPrivacyTest extends TestCase
{
    use RefreshDatabase;

    public function test_an_owner_cannot_read_a_previous_owners_identity_number(): void
    {
        $previousOwner = User::factory()->create([
            'full_name' => 'مالك سابق',
            'national_id_or_passport' => '1077777777',
        ]);
        $currentOwner = User::factory()->create([
            'full_name' => 'مالك حالي',
            'national_id_or_passport' => '1088888888',
        ]);

        $device = Device::factory()->create(['current_owner_id' => $currentOwner->id]);

        $device->ownershipHistory()->create([
            'owner_id' => $previousOwner->id,
            'owner_full_name' => $previousOwner->full_name,
            'owner_national_id_or_passport' => $previousOwner->national_id_or_passport,
            'started_at' => now()->subDays(2),
            'ended_at' => now()->subDay(),
        ]);

        $device->ownershipHistory()->create([
            'owner_id' => $currentOwner->id,
            'owner_full_name' => $currentOwner->full_name,
            'owner_national_id_or_passport' => $currentOwner->national_id_or_passport,
            'started_at' => now()->subDay(),
        ]);

        Sanctum::actingAs($currentOwner);

        $history = $this->getJson("/api/devices/{$device->id}/history")
            ->assertOk()
            ->json('data');

        $this->assertArrayNotHasKey('owner_national_id_or_passport', $history[0]);
        $this->assertSame('1088888888', $history[1]['owner_national_id_or_passport']);
    }

    public function test_the_authority_can_read_the_full_ownership_identity_history(): void
    {
        $previousOwner = User::factory()->create([
            'national_id_or_passport' => '1077777777',
        ]);
        $currentOwner = User::factory()->create([
            'national_id_or_passport' => '1088888888',
        ]);

        $device = Device::factory()->create(['current_owner_id' => $currentOwner->id]);

        $device->ownershipHistory()->create([
            'owner_id' => $previousOwner->id,
            'owner_full_name' => $previousOwner->full_name,
            'owner_national_id_or_passport' => $previousOwner->national_id_or_passport,
            'started_at' => now()->subDays(2),
            'ended_at' => now()->subDay(),
        ]);

        Sanctum::actingAs(User::factory()->authorityAdmin()->create());

        $this->getJson("/api/devices/{$device->id}/history")
            ->assertOk()
            ->assertJsonPath('data.0.owner_national_id_or_passport', '1077777777');
    }
}
