<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Enums\DeviceStatus;
use App\Enums\TransactionStatus;
use App\Models\Device;
use App\Models\Transaction;
use App\Models\User;
use App\Services\DeviceRegistrationService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\Concerns\GeneratesImeis;
use Tests\TestCase;

final class TransactionFlowTest extends TestCase
{
    use GeneratesImeis;
    use RefreshDatabase;

    private function deviceFor(User $owner, string $base = '49111111111111'): Device
    {
        return app(DeviceRegistrationService::class)->register(
            $owner,
            $this->imeiFor($base),
            'Apple',
            'iPhone 14'
        );
    }

    public function test_seller_starts_a_sale_and_the_device_is_blocked(): void
    {
        $seller = User::factory()->create();
        $device = $this->deviceFor($seller);

        Sanctum::actingAs($seller);

        $response = $this->postJson('/api/transactions', [
            'device_id' => $device->id,
            'buyer_full_name' => 'أحمد علي',
            'buyer_national_id_or_passport' => '1088888888',
            'buyer_phone' => '0501234567',
            'sale_price' => 2500,
            'holding_hours' => 48,
        ]);

        $response->assertCreated()
            ->assertJsonPath('data.status', TransactionStatus::Pending->value)
            ->assertJsonPath('data.holding_hours', 48);

        $this->assertSame(DeviceStatus::PendingTransfer, $device->fresh()->status);
        $this->assertDatabaseHas('notifications', ['user_id' => $seller->id, 'type' => 'transaction']);
    }

    public function test_a_non_owner_cannot_sell_the_device(): void
    {
        $owner = User::factory()->create();
        $intruder = User::factory()->create();
        $device = $this->deviceFor($owner);

        Sanctum::actingAs($intruder);

        $this->postJson('/api/transactions', [
            'device_id' => $device->id,
            'buyer_full_name' => 'أحمد علي',
            'buyer_national_id_or_passport' => '1088888888',
        ])->assertStatus(422)->assertJsonValidationErrors('device_id');

        $this->assertDatabaseCount('transactions', 0);
    }

    public function test_a_device_with_an_active_theft_report_cannot_be_sold(): void
    {
        $owner = User::factory()->create();
        $device = $this->deviceFor($owner);
        $device->update(['status' => DeviceStatus::Stolen]);

        Sanctum::actingAs($owner);

        $this->postJson('/api/transactions', [
            'device_id' => $device->id,
            'buyer_full_name' => 'أحمد علي',
            'buyer_national_id_or_passport' => '1088888888',
        ])->assertStatus(422)->assertJsonValidationErrors('device_id');
    }

    public function test_a_second_sale_cannot_start_while_one_is_pending(): void
    {
        $seller = User::factory()->create();
        $device = $this->deviceFor($seller);
        $payload = [
            'device_id' => $device->id,
            'buyer_full_name' => 'أحمد علي',
            'buyer_national_id_or_passport' => '1088888888',
        ];

        Sanctum::actingAs($seller);

        $this->postJson('/api/transactions', $payload)->assertCreated();
        $this->postJson('/api/transactions', $payload)->assertStatus(422)->assertJsonValidationErrors('device_id');

        $this->assertDatabaseCount('transactions', 1);
    }

    public function test_holding_window_is_clamped_to_the_approved_range(): void
    {
        $seller = User::factory()->create();
        $device = $this->deviceFor($seller);

        Sanctum::actingAs($seller);

        // 12 is rejected by validation; the service itself also clamps.
        $this->postJson('/api/transactions', [
            'device_id' => $device->id,
            'buyer_full_name' => 'أحمد علي',
            'buyer_national_id_or_passport' => '1088888888',
            'holding_hours' => 12,
        ])->assertStatus(422)->assertJsonValidationErrors('holding_hours');

        $transaction = app(\App\Services\TransactionService::class)->initiate(
            $seller,
            $device->fresh(),
            [
                'buyer_full_name' => 'أحمد علي',
                'buyer_national_id_or_passport' => '1088888888',
                'holding_hours' => 5,
            ]
        );

        $this->assertSame(24, $transaction->holding_hours);
    }

    public function test_expired_sales_complete_automatically_and_keep_the_history(): void
    {
        $seller = User::factory()->create(['full_name' => 'صالح البائع']);
        $device = $this->deviceFor($seller);

        $transaction = app(\App\Services\TransactionService::class)->initiate(
            $seller,
            $device,
            [
                'buyer_full_name' => 'أحمد المشتري',
                'buyer_national_id_or_passport' => '1088888888',
            ]
        );

        $this->travel(73)->hours();

        $this->artisan('transactions:complete-expired')
            ->expectsOutputToContain('Completed 1 transfer(s)')
            ->assertSuccessful();

        $transaction->refresh();
        $device->refresh();

        $this->assertSame(TransactionStatus::Completed, $transaction->status);
        $this->assertNotNull($transaction->completed_at);
        $this->assertSame(DeviceStatus::Clean, $device->status);
        $this->assertNull($device->current_owner_id);

        $history = $device->ownershipHistory()->orderBy('started_at')->get();

        $this->assertCount(2, $history);
        $this->assertNotNull($history[0]->ended_at);
        $this->assertSame('صالح البائع', $history[0]->owner_full_name);
        $this->assertNull($history[1]->ended_at);
        $this->assertSame('أحمد المشتري', $history[1]->owner_full_name);
        $this->assertSame($transaction->id, $history[1]->transaction_id);
    }

    public function test_a_transfer_is_not_completed_while_a_theft_report_is_active(): void
    {
        $seller = User::factory()->create();
        $device = $this->deviceFor($seller);

        app(\App\Services\TransactionService::class)->initiate($seller, $device, [
            'buyer_full_name' => 'أحمد المشتري',
            'buyer_national_id_or_passport' => '1088888888',
        ]);

        app(\App\Services\TheftReportService::class)->file($seller, $device->fresh(), [
            'incident_details' => 'سُرق الجهاز من السيارة ليلاً.',
            'police_report_number' => 'PR-9911',
        ]);

        $this->travel(73)->hours();

        $this->artisan('transactions:complete-expired')->assertSuccessful();

        $this->assertDatabaseHas('transactions', [
            'id' => $device->fresh()->activeTransaction?->id ?? 0,
            'status' => TransactionStatus::Pending->value,
        ]);
        $this->assertSame(DeviceStatus::Stolen, $device->fresh()->status);
    }

    public function test_seller_can_cancel_a_pending_sale_and_the_device_is_released(): void
    {
        $seller = User::factory()->create();
        $device = $this->deviceFor($seller);

        $transaction = app(\App\Services\TransactionService::class)->initiate($seller, $device, [
            'buyer_full_name' => 'أحمد المشتري',
            'buyer_national_id_or_passport' => '1088888888',
        ]);

        Sanctum::actingAs($seller);

        $this->postJson("/api/transactions/{$transaction->id}/cancel", ['reason' => 'تراجع المشتري'])
            ->assertOk()
            ->assertJsonPath('data.status', TransactionStatus::Cancelled->value);

        $this->assertSame(DeviceStatus::Clean, $device->fresh()->status);
    }

    public function test_a_transaction_cannot_be_completed_twice(): void
    {
        $seller = User::factory()->create();
        $device = $this->deviceFor($seller);
        $service = app(\App\Services\TransactionService::class);

        $transaction = $service->initiate($seller, $device, [
            'buyer_full_name' => 'أحمد المشتري',
            'buyer_national_id_or_passport' => '1088888888',
        ]);

        $this->travel(73)->hours();

        $service->complete($transaction);
        $service->complete($transaction->fresh());

        $device->refresh();

        $this->assertCount(2, $device->ownershipHistory()->get());
        $this->assertSame(1, Transaction::query()->where('status', TransactionStatus::Completed->value)->count());
    }
}
