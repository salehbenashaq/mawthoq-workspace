<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Device;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

final class DashboardPaginationTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_paginates_devices_and_transactions_without_losing_totals(): void
    {
        $user = User::factory()->create();

        Device::factory()->count(13)->create(['current_owner_id' => $user->getKey()]);
        Transaction::factory()->count(9)->create(['seller_id' => $user->getKey()]);

        $this->actingAs($user)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertViewHas('devices', fn ($devices): bool => $devices->total() === 13
                && $devices->perPage() === 8
                && $devices->count() === 8)
            ->assertViewHas('transactions', fn ($transactions): bool => $transactions->total() === 9
                && $transactions->perPage() === 8
                && $transactions->count() === 8)
            ->assertViewHas('pendingCount', 9)
            ->assertSee('صفحة 1 من 2');
    }

    public function test_dashboard_uses_independent_page_parameters_for_both_lists(): void
    {
        $user = User::factory()->create();

        Device::factory()->count(13)->create(['current_owner_id' => $user->getKey()]);
        Transaction::factory()->count(9)->create(['seller_id' => $user->getKey()]);

        $this->actingAs($user)
            ->get(route('dashboard', [
                'devices_page' => 2,
                'transactions_page' => 2,
            ]))
            ->assertOk()
            ->assertViewHas('devices', fn ($devices): bool => $devices->currentPage() === 2
                && $devices->count() === 5)
            ->assertViewHas('transactions', fn ($transactions): bool => $transactions->currentPage() === 2
                && $transactions->count() === 1);
    }
}
