<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Enums\ShopVerificationStatus;
use App\Enums\TransactionStatus;
use App\Models\Shop;
use App\Models\User;
use App\Services\DeviceRegistrationService;
use App\Services\TransactionService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\Concerns\GeneratesImeis;
use Tests\TestCase;

final class AdminManagementTest extends TestCase
{
    use GeneratesImeis;
    use RefreshDatabase;

    public function test_authority_lists_transactions_and_opens_a_dispute(): void
    {
        $seller = User::factory()->create();
        $device = app(DeviceRegistrationService::class)->register(
            $seller,
            $this->imeiFor('49333333333333'),
            'Oppo',
            'Reno 10'
        );

        $transaction = app(TransactionService::class)->initiate($seller, $device, [
            'buyer_full_name' => 'أحمد المشتري',
            'buyer_national_id_or_passport' => '1088888888',
        ]);

        Sanctum::actingAs(User::factory()->authorityAdmin()->create());

        $this->getJson('/api/admin/transactions')
            ->assertOk()
            ->assertJsonPath('data.0.id', $transaction->id);

        $this->postJson("/api/admin/transactions/{$transaction->id}/dispute")
            ->assertOk()
            ->assertJsonPath('data.status', TransactionStatus::Disputed->value);

        $this->postJson("/api/admin/transactions/{$transaction->id}/resolve-dispute", [
            'outcome' => 'cancelled',
            'notes' => 'بيانات المشتري غير صحيحة.',
        ])->assertOk()->assertJsonPath('data.status', TransactionStatus::Cancelled->value);

        $this->assertSame('clean', $device->fresh()->status->value);
    }

    public function test_authority_verifies_a_user_account(): void
    {
        $user = User::factory()->create(['is_verified' => false]);

        Sanctum::actingAs(User::factory()->authorityAdmin()->create());

        $this->getJson('/api/admin/users?q='.urlencode($user->email))
            ->assertOk()
            ->assertJsonPath('data.0.email', $user->email)
            ->assertJsonPath('data.0.is_verified', false);

        $this->patchJson("/api/admin/users/{$user->id}/verify")
            ->assertOk()
            ->assertJsonPath('data.is_verified', true);

        $this->assertTrue($user->fresh()->is_verified);
    }

    public function test_authority_approves_a_pending_shop(): void
    {
        $shop = Shop::factory()->create([
            'verification_status' => ShopVerificationStatus::Pending,
        ]);

        Sanctum::actingAs(User::factory()->authorityAdmin()->create());

        $this->getJson('/api/admin/shops?status=pending')
            ->assertOk()
            ->assertJsonPath('data.0.id', $shop->id);

        $this->patchJson("/api/admin/shops/{$shop->id}/review", [
            'decision' => 'approved',
            'notes' => 'السجل التجاري صحيح.',
        ])->assertOk()->assertJsonPath('data.verification_status', 'approved');

        $this->assertNotNull($shop->fresh()->reviewed_at);
        $this->assertDatabaseHas('audit_logs', ['action' => 'shop.approved']);
    }

    public function test_authority_reads_full_device_history_by_imei(): void
    {
        $owner = User::factory()->create([
            'full_name' => 'صالح المالك',
            'national_id_or_passport' => '1099999999',
        ]);

        $imei = $this->imeiFor('49444444444444');
        $device = app(DeviceRegistrationService::class)->register($owner, $imei, 'Xiaomi', 'Poco X6');

        Sanctum::actingAs(User::factory()->authorityAdmin()->create());

        $this->getJson("/api/admin/devices/{$imei}/history")
            ->assertOk()
            ->assertJsonPath('data.device.id', $device->id)
            ->assertJsonPath('data.current_owner.national_id_or_passport', '1099999999')
            ->assertJsonPath('data.history.0.owner_full_name', 'صالح المالك');

        $this->getJson('/api/admin/devices/'.$this->imeiFor('49555555555555').'/history')
            ->assertNotFound();

        $this->getJson('/api/admin/devices/123/history')->assertStatus(422);
    }

    public function test_shop_endpoints_expose_only_the_owners_profile(): void
    {
        $shop = Shop::factory()->approved()->create();

        Sanctum::actingAs($shop->user);

        $this->getJson('/api/shops/profile')
            ->assertOk()
            ->assertJsonPath('data.id', $shop->id)
            ->assertJsonPath('data.verification_status', 'approved');

        $this->getJson('/api/shops/devices')->assertOk();

        Sanctum::actingAs(User::factory()->create());

        $this->getJson('/api/shops/profile')->assertNotFound();
    }
}
