<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

final class AuthorizationTest extends TestCase
{
    use RefreshDatabase;

    public function test_authority_admin_can_open_the_authority_dashboard(): void
    {
        Sanctum::actingAs(User::factory()->authorityAdmin()->create());

        $this->getJson('/api/admin/dashboard')
            ->assertOk()
            ->assertJsonStructure([
                'data' => [
                    'users',
                    'shops',
                    'devices',
                    'clean_devices',
                    'stolen_devices',
                    'pending_transactions',
                    'completed_transactions',
                    'active_theft_reports',
                    'holding_hours',
                ],
            ]);
    }

    public function test_an_individual_account_cannot_reach_the_authority_area(): void
    {
        Sanctum::actingAs(User::factory()->create());

        $this->getJson('/api/admin/dashboard')->assertForbidden();
    }

    public function test_a_shop_account_cannot_reach_the_authority_area(): void
    {
        Sanctum::actingAs(User::factory()->shopOwner()->create());

        $this->getJson('/api/admin/dashboard')->assertForbidden();
    }

    public function test_guests_cannot_reach_the_authority_area(): void
    {
        $this->getJson('/api/admin/dashboard')->assertUnauthorized();
    }
}
