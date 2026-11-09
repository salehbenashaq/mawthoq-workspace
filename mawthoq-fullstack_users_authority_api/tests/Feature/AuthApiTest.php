<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Enums\UserType;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

final class AuthApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_individual_can_register_and_receives_a_token(): void
    {
        Storage::fake('local');

        $response = $this->post('/api/register', [
            'full_name' => 'صالح أحمد',
            'email' => 'saleh@example.com',
            'password' => 'Secret1234',
            'password_confirmation' => 'Secret1234',
            'phone_number' => '0500000000',
            'user_type' => UserType::Individual->value,
            'identity_document_type' => 'national_id',
            'national_id_or_passport' => '1077777777',
            'id_document' => UploadedFile::fake()->create('id.jpg', 120, 'image/jpeg'),
        ], ['Accept' => 'application/json']);

        $response->assertCreated()
            ->assertJsonPath('data.user.user_type', UserType::Individual->value)
            ->assertJsonStructure(['data' => ['user' => ['id', 'full_name', 'email'], 'token']]);

        $this->assertDatabaseHas('users', [
            'email' => 'saleh@example.com',
            'user_type' => UserType::Individual->value,
        ]);
        $this->assertNotEmpty($response->json('data.token'));
    }

    public function test_shop_owner_registration_creates_a_pending_shop_profile(): void
    {
        Storage::fake('local');

        $response = $this->post('/api/register', [
            'full_name' => 'محمد التميمي',
            'email' => 'shop@example.com',
            'password' => 'Secret1234',
            'password_confirmation' => 'Secret1234',
            'user_type' => UserType::ShopOwner->value,
            'identity_document_type' => 'iqama',
            'national_id_or_passport' => '2012345678',
            'id_document' => UploadedFile::fake()->create('iqama.jpg', 120, 'image/jpeg'),
            'shop' => [
                'shop_name' => 'محل التميمي',
                'owner_name' => 'محمد التميمي',
                'commercial_register_number' => 'CR-100200',
                'phone' => '0501111111',
                'email' => 'shop-contact@example.com',
                'commercial_register_document' => UploadedFile::fake()->create('register.pdf', 120, 'application/pdf'),
            ],
        ], ['Accept' => 'application/json']);

        $response->assertCreated()
            ->assertJsonPath('data.user.user_type', UserType::ShopOwner->value)
            ->assertJsonPath('data.user.shop.verification_status', 'pending');

        $this->assertDatabaseHas('shops', [
            'commercial_register_number' => 'CR-100200',
            'verification_status' => 'pending',
        ]);
    }

    public function test_registration_without_an_identity_document_is_rejected(): void
    {
        $this->postJson('/api/register', [
            'full_name' => 'صالح أحمد',
            'email' => 'saleh@example.com',
            'password' => 'Secret1234',
            'password_confirmation' => 'Secret1234',
            'user_type' => UserType::Individual->value,
        ])->assertStatus(422)->assertJsonValidationErrors(['national_id_or_passport', 'id_document']);
    }

    public function test_shop_registration_without_commercial_details_is_rejected(): void
    {
        $this->postJson('/api/register', [
            'full_name' => 'محمد التميمي',
            'email' => 'shop@example.com',
            'password' => 'Secret1234',
            'password_confirmation' => 'Secret1234',
            'user_type' => UserType::ShopOwner->value,
        ])->assertStatus(422)->assertJsonValidationErrors('shop');
    }

    public function test_authority_accounts_cannot_self_register(): void
    {
        $this->postJson('/api/register', [
            'full_name' => 'مسؤول',
            'email' => 'admin@example.com',
            'password' => 'Secret1234',
            'password_confirmation' => 'Secret1234',
            'user_type' => UserType::AuthorityAdmin->value,
        ])->assertStatus(422)->assertJsonValidationErrors('user_type');
    }

    public function test_login_rejects_a_wrong_password(): void
    {
        User::factory()->create([
            'email' => 'saleh@example.com',
            'password' => 'Secret1234',
        ]);

        $this->postJson('/api/login', [
            'email' => 'saleh@example.com',
            'password' => 'wrong-password',
        ])->assertStatus(401);
    }

    public function test_login_returns_a_token_for_valid_credentials(): void
    {
        User::factory()->create([
            'email' => 'saleh@example.com',
            'password' => 'Secret1234',
        ]);

        $this->postJson('/api/login', [
            'email' => 'saleh@example.com',
            'password' => 'Secret1234',
            'device_name' => 'flutter-tests',
        ])->assertOk()
            ->assertJsonPath('data.user.email', 'saleh@example.com')
            ->assertJsonStructure(['data' => ['token']]);
    }

    public function test_logout_revokes_the_current_token(): void
    {
        $user = User::factory()->create();
        $token = $user->createToken('test')->plainTextToken;

        $this->withHeader('Authorization', 'Bearer '.$token)
            ->postJson('/api/logout')
            ->assertOk();

        $this->assertDatabaseCount('personal_access_tokens', 0);

        // Every real HTTP request boots a fresh auth guard; the test client
        // reuses one application instance, so forget the resolved guard to
        // exercise the revoked token the way production would.
        $this->app['auth']->forgetGuards();

        $this->withHeader('Authorization', 'Bearer '.$token)
            ->getJson('/api/profile')
            ->assertUnauthorized();
    }

    public function test_profile_requires_authentication(): void
    {
        $this->getJson('/api/profile')->assertUnauthorized();
    }
}
