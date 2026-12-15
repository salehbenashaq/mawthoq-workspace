<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Enums\IdentityStatus;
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

    public function test_authority_verifies_a_user_account_only_through_identity_approval(): void
    {
        $user = User::factory()->create([
            'is_verified' => false,
            'national_id_or_passport' => '1077777777',
            'id_document_path' => 'identity-documents/review.jpg',
            'identity_status' => IdentityStatus::Pending,
        ]);

        Sanctum::actingAs(User::factory()->authorityAdmin()->create());

        $this->getJson('/api/admin/users?q='.urlencode($user->email))
            ->assertOk()
            ->assertJsonPath('data.0.email', $user->email)
            ->assertJsonPath('data.0.is_verified', false);

        // A bare flag is no longer accepted: the identity decision is required.
        $this->patchJson("/api/admin/users/{$user->id}/verify", ['is_verified' => true])
            ->assertStatus(422);

        // Approving without confirming the number against the document fails too.
        $this->patchJson("/api/admin/users/{$user->id}/verify", [
            'decision' => 'approved',
        ])->assertStatus(422);

        $this->assertFalse($user->fresh()->is_verified);
        $this->assertSame(IdentityStatus::Pending, $user->fresh()->identity_status);

        $this->patchJson("/api/admin/users/{$user->id}/verify", [
            'decision' => 'approved',
            'number_matches' => true,
            'notes' => 'الرقم مطابق لصورة الهوية.',
        ])
            ->assertOk()
            ->assertJsonPath('data.is_verified', true);

        $fresh = $user->fresh();
        $this->assertTrue($fresh->is_verified);
        $this->assertSame(IdentityStatus::Verified, $fresh->identity_status);
        $this->assertNotNull($fresh->identity_reviewed_at);
        $this->assertDatabaseHas('audit_logs', ['action' => 'identity.verified']);
    }

    public function test_authority_cannot_approve_an_identity_without_a_document(): void
    {
        $user = User::factory()->create([
            'is_verified' => false,
            'identity_status' => IdentityStatus::Unsubmitted,
        ]);

        Sanctum::actingAs(User::factory()->authorityAdmin()->create());

        $this->patchJson("/api/admin/users/{$user->id}/verify", [
            'decision' => 'approved',
            'number_matches' => true,
        ])->assertStatus(422);

        $this->assertFalse($user->fresh()->is_verified);
    }

    public function test_the_verified_filter_follows_the_identity_decision_not_the_legacy_flag(): void
    {
        // A row flipped by the removed manual endpoint: the flag says verified
        // while the identity was never approved.
        $stale = User::factory()->create([
            'email' => 'stale-flag@mawthoq.test',
            'is_verified' => true,
            'identity_status' => IdentityStatus::Pending,
        ]);

        // The opposite drift: the identity was approved but the flag was not written.
        $approved = User::factory()->create([
            'email' => 'approved-identity@mawthoq.test',
            'is_verified' => false,
            'identity_status' => IdentityStatus::Verified,
        ]);

        Sanctum::actingAs(User::factory()->authorityAdmin()->create());

        $verified = collect($this->getJson('/api/admin/users?verified=1')->assertOk()->json('data'))
            ->pluck('email')
            ->all();
        $this->assertContains($approved->email, $verified);
        $this->assertNotContains($stale->email, $verified);

        $unverified = collect($this->getJson('/api/admin/users?verified=0')->assertOk()->json('data'))
            ->pluck('email')
            ->all();
        $this->assertContains($stale->email, $unverified);
        $this->assertNotContains($approved->email, $unverified);

        $this->getJson('/api/admin/users?q='.urlencode($stale->email))
            ->assertOk()
            ->assertJsonPath('data.0.is_verified', false);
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
