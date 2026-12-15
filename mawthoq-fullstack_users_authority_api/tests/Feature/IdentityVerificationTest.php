<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Enums\IdentityStatus;
use App\Enums\UserType;
use App\Mail\VerificationCodeMail;
use App\Models\User;
use App\Models\VerificationCode;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Mail;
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

    public function test_web_registration_requires_an_email_code_before_the_dashboard(): void
    {
        Storage::fake('local');
        Mail::fake();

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

        $response->assertRedirect(route('login.verify'))->assertSessionHas('status');
        $this->assertGuest();

        $user = User::query()->where('email', 'saleh@example.com')->firstOrFail();

        $this->assertSame(IdentityStatus::Pending, $user->identity_status);
        $this->assertFalse($user->is_verified);
        $this->assertSame('1077777777', $user->national_id_or_passport);
        $this->assertNotNull($user->id_document_path);
        Storage::disk('local')->assertExists($user->id_document_path);

        $code = '';
        Mail::assertSent(VerificationCodeMail::class, function (VerificationCodeMail $mail) use (&$code): bool {
            $code = $mail->code;

            return $mail->purpose === 'registration';
        });

        $this->post(route('login.verify.store'), ['code' => $code])
            ->assertRedirect(route('dashboard'))
            ->assertSessionHas('welcome', true);

        $this->assertAuthenticatedAs($user);
        $this->get('/dashboard')->assertOk()->assertSee('هوية قيد المراجعة');
    }

    public function test_a_code_from_an_earlier_registration_email_still_works_after_a_resend(): void
    {
        Storage::fake('local');
        Mail::fake();

        $this->post('/register', [
            'user_type' => UserType::Individual->value,
            'full_name' => 'نورة العتيبي',
            'email' => 'resend@example.com',
            'phone_number' => '0555444555',
            'password' => 'Secret1234',
            'password_confirmation' => 'Secret1234',
            'identity_document_type' => 'national_id',
            'national_id_or_passport' => '1099999999',
            'id_document' => UploadedFile::fake()->create('id.jpg', 120, 'image/jpeg'),
            'terms' => '1',
        ])->assertRedirect(route('login.verify'));

        $this->post(route('login.verify.resend'))->assertRedirect();

        $codes = collect(Mail::sent(VerificationCodeMail::class))->pluck('code')->all();
        $this->assertCount(2, $codes);

        $this->post(route('login.verify.store'), ['code' => $codes[0]])
            ->assertRedirect(route('dashboard'));

        $this->assertAuthenticated();
    }

    public function test_registration_code_email_is_branded_for_account_activation(): void
    {
        $mail = new VerificationCodeMail('123456', VerificationCode::PURPOSE_REGISTRATION, 'نورة');

        $mail->assertHasSubject('رمز تفعيل حسابك — موثوق');
        $mail->assertSeeInHtml('رمز تفعيل حسابك');
        $mail->assertDontSeeInHtml('استعادة كلمة المرور');
    }

    public function test_individual_registration_ignores_the_hidden_empty_shop_fields(): void
    {
        Storage::fake('local');
        Mail::fake();

        $this->post('/register', [
            'user_type' => UserType::Individual->value,
            'full_name' => 'نورة العتيبي',
            'email' => 'individual@example.com',
            'phone_number' => '0555222333',
            'password' => 'Secret1234',
            'password_confirmation' => 'Secret1234',
            'identity_document_type' => 'national_id',
            'national_id_or_passport' => '1088888888',
            'id_document' => UploadedFile::fake()->create('id.jpg', 120, 'image/jpeg'),
            'shop' => [
                'shop_name' => '',
                'owner_name' => '',
                'commercial_register_number' => '',
                'phone' => '',
                'email' => '',
            ],
            'terms' => '1',
        ])->assertRedirect(route('login.verify'));

        $this->assertDatabaseHas('users', [
            'email' => 'individual@example.com',
            'user_type' => UserType::Individual->value,
        ]);
        $this->assertDatabaseCount('shops', 0);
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

    public function test_the_authority_dashboard_shows_the_saved_decision_and_its_reason(): void
    {
        $user = $this->pendingIdentity();
        $admin = User::factory()->authorityAdmin()->create();

        $this->actingAs($admin)
            ->patch(route('authority.identities.review', $user), [
                'decision' => 'rejected',
                'notes' => 'الصورة غير واضحة والرقم غير مقروء.',
            ])
            ->assertRedirect();

        $this->actingAs($admin)
            ->get(route('authority'))
            ->assertOk()
            ->assertSee('قرارات التوثيق الأخيرة')
            ->assertSee('مرفوض')
            ->assertSee('الصورة غير واضحة والرقم غير مقروء.')
            ->assertSee($admin->full_name);

        $this->actingAs($user->fresh())
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('الصورة غير واضحة والرقم غير مقروء.')
            ->assertSee($admin->full_name);
    }

    public function test_each_account_row_states_whether_it_is_verified(): void
    {
        $user = $this->pendingIdentity();
        $admin = User::factory()->authorityAdmin()->create();

        // Only an approved identity review may mark an account as verified.
        $this->assertFalse($user->fresh()->is_verified);

        $html = $this->actingAs($admin)
            ->get(route('authority'))
            ->assertOk()
            ->getContent();

        $row = $this->accountRow($html, $user->email);
        $this->assertStringContainsString('badge unregistered">غير معتمد</span>', $row);
        $this->assertStringContainsString('مراجعة الطلب', $row);
        $this->assertStringNotContainsString('badge approved">معتمد</span>', $row);

        $this->actingAs($admin)
            ->patch(route('authority.identities.review', $user), [
                'decision' => 'approved',
                'number_matches' => 1,
            ])
            ->assertRedirect();

        $this->assertTrue($user->fresh()->is_verified);

        $html = $this->actingAs($admin)
            ->get(route('authority'))
            ->assertOk()
            ->getContent();

        $row = $this->accountRow($html, $user->email);
        $this->assertStringContainsString('badge approved">معتمد</span>', $row);
        $this->assertStringContainsString('لا إجراء مطلوب', $row);
    }

    /**
     * The row of one account, so a badge elsewhere on the page cannot satisfy
     * the assertion and the check follows the reviewed account only.
     */
    private function accountRow(string $html, string $email): string
    {
        preg_match_all('/<tr\b.*?<\/tr>/su', $html, $rows);

        foreach ($rows[0] as $row) {
            if (str_contains($row, $email) && str_contains($row, 'data-label="التوثيق"')) {
                return $row;
            }
        }

        $this->fail('Account row not found for '.$email);
    }

    public function test_a_rejected_identity_needs_a_reason_for_the_account_holder(): void
    {
        $user = $this->pendingIdentity();

        $this->actingAs(User::factory()->authorityAdmin()->create())
            ->patch(route('authority.identities.review', $user), [
                'decision' => 'rejected',
            ])
            ->assertSessionHasErrors('notes');

        $this->assertSame(IdentityStatus::Pending, $user->fresh()->identity_status);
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
