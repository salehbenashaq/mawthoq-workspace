<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Enums\IdentityStatus;
use App\Enums\UserType;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

final class IdentityVerificationTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_registration_page_is_public(): void
    {
        $this->get('/register')
            ->assertOk()
            ->assertSee('إنشاء حساب')
            ->assertSee('توثيق الهوية');
    }

    public function test_a_new_account_cannot_be_created_without_an_identity_document(): void
    {
        $this->post('/register', [
            'user_type' => UserType::Individual->value,
            'full_name' => 'صالح أحمد',
            'email' => 'saleh@example.com',
            'phone_number' => '0555000111',
            'password' => 'Secret1234',
            'password_confirmation' => 'Secret1234',
            'identity_document_type' => 'national_id',
            'national_id_or_passport' => '1077777777',
            'terms' => '1',
        ])->assertSessionHasErrors('id_document');

        $this->assertDatabaseMissing('users', ['email' => 'saleh@example.com']);
    }

    public function test_a_national_id_must_be_ten_digits(): void
    {
        $this->post('/register', [
            'user_type' => UserType::Individual->value,
            'full_name' => 'صالح أحمد',
            'email' => 'saleh@example.com',
            'phone_number' => '0555000111',
            'password' => 'Secret1234',
            'password_confirmation' => 'Secret1234',
            'identity_document_type' => 'national_id',
            'national_id_or_passport' => '12345',
            'id_document' => UploadedFile::fake()->create('id.jpg', 120, 'image/jpeg'),
            'terms' => '1',
        ])->assertSessionHasErrors('national_id_or_passport');
    }

    public function test_web_registration_stores_the_document_privately_and_opens_the_dashboard(): void
    {
        Storage::fake('local');

        $response = $this->post('/register', [
            'user_type' => UserType::Individual->value,
            'full_name' => 'صالح أحمد المطيري',
            'email' => 'saleh@example.com',
            'phone_number' => '0555000111',
            'password' => 'Secret1234',
            'password_confirmation' => 'Secret1234',
            'identity_document_type' => 'national_id',
            'national_id_or_passport' => '1077777777',
            'id_document' => UploadedFile::fake()->create('id.jpg', 120, 'image/jpeg'),
            'terms' => '1',
        ]);

        $response->assertRedirect(route('dashboard'));

        $user = User::query()->where('email', 'saleh@example.com')->firstOrFail();

        $this->assertSame(IdentityStatus::Pending, $user->identity_status);
        $this->assertFalse($user->is_verified);
        $this->assertSame('1077777777', $user->national_id_or_passport);
        $this->assertNotNull($user->id_document_path);
        Storage::disk('local')->assertExists($user->id_document_path);

        $this->actingAs($user)->get('/dashboard')
            ->assertOk()
            ->assertSee('هوية قيد المراجعة');
    }

    public function test_a_shop_registration_keeps_the_commercial_profile_pending(): void
    {
        Storage::fake('local');

        $this->post('/register', [
            'user_type' => UserType::ShopOwner->value,
            'full_name' => 'محمد التميمي',
            'email' => 'shop@example.com',
            'phone_number' => '0501111111',
            'password' => 'Secret1234',
            'password_confirmation' => 'Secret1234',
            'identity_document_type' => 'iqama',
            'national_id_or_passport' => '2012345678',
            'id_document' => UploadedFile::fake()->create('iqama.jpg', 120, 'image/jpeg'),
            'shop' => [
                'shop_name' => 'محل التميمي',
                'owner_name' => 'محمد التميمي',
                'commercial_register_number' => 'CR-100200',
                'phone' => '0501111111',
                'email' => 'shop-contact@example.com',
                'commercial_register_document' => UploadedFile::fake()->create('cr.pdf', 120, 'application/pdf'),
            ],
            'terms' => '1',
        ]);

        $this->assertDatabaseHas('users', [
            'email' => 'shop@example.com',
            'identity_status' => IdentityStatus::Pending->value,
        ]);

        $this->assertDatabaseHas('shops', [
            'commercial_register_number' => 'CR-100200',
            'verification_status' => 'pending',
        ]);
    }

    public function test_identity_cannot_be_approved_without_confirming_the_number_matches(): void
    {
        $user = $this->pendingIdentity();

        $this->actingAs(User::factory()->authorityAdmin()->create())
            ->patch(route('authority.identities.review', $user), [
                'decision' => 'approved',
                'number_matches' => '0',
            ])
            ->assertSessionHasErrors('number_matches');

        $this->assertSame(IdentityStatus::Pending, $user->fresh()->identity_status);
        $this->assertFalse($user->fresh()->is_verified);
    }

    public function test_the_authority_can_approve_a_matching_identity(): void
    {
        $user = $this->pendingIdentity();

        $this->actingAs(User::factory()->authorityAdmin()->create())
            ->patch(route('authority.identities.review', $user), [
                'decision' => 'approved',
                'number_matches' => '1',
            ])
            ->assertRedirect();

        $user->refresh();

        $this->assertSame(IdentityStatus::Verified, $user->identity_status);
        $this->assertTrue($user->is_verified);
        $this->assertNotNull($user->identity_reviewed_at);

        $this->assertDatabaseHas('audit_logs', [
            'action' => 'identity.verified',
            'entity_type' => User::class,
            'entity_id' => $user->getKey(),
        ]);
    }

    public function test_the_authority_can_reject_a_mismatched_identity(): void
    {
        $user = $this->pendingIdentity();

        $this->actingAs(User::factory()->authorityAdmin()->create())
            ->patch(route('authority.identities.review', $user), [
                'decision' => 'rejected',
                'notes' => 'الرقم لا يطابق الصورة.',
            ])
            ->assertRedirect();

        $user->refresh();

        $this->assertSame(IdentityStatus::Rejected, $user->identity_status);
        $this->assertFalse($user->is_verified);
        $this->assertSame('الرقم لا يطابق الصورة.', $user->identity_review_notes);
    }

    public function test_the_identity_document_is_private_to_the_owner_and_the_authority(): void
    {
        Storage::fake('local');

        $owner = $this->pendingIdentity();
        Storage::disk('local')->put($owner->id_document_path, 'private-image-bytes');

        $this->actingAs($owner)
            ->get(route('identity.document', $owner))
            ->assertOk();

        $this->actingAs(User::factory()->create())
            ->get(route('identity.document', $owner))
            ->assertForbidden();

        $this->actingAs(User::factory()->authorityAdmin()->create())
            ->get(route('identity.document', $owner))
            ->assertOk();
    }

    private function pendingIdentity(): User
    {
        $user = User::factory()->create([
            'national_id_or_passport' => '1077777777',
            'is_verified' => false,
        ]);

        $user->forceFill([
            'identity_status' => IdentityStatus::Pending,
            'identity_document_type' => 'national_id',
            'identity_submitted_at' => now(),
            'id_document_path' => 'identity-documents/sample-id.jpg',
        ])->save();

        return $user->refresh();
    }
}
