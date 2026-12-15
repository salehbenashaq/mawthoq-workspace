<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Mail\VerificationCodeMail;
use App\Models\User;
use App\Models\VerificationCode;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

final class ApiPasswordResetTest extends TestCase
{
    use RefreshDatabase;

    public function test_reset_code_is_sent_to_a_known_mobile_account(): void
    {
        Mail::fake();

        $user = User::factory()->create([
            'email' => 'mobile-reset@example.com',
        ]);

        $this->postJson('/api/forgot-password', ['email' => $user->email])
            ->assertOk()
            ->assertJsonStructure(['message']);

        Mail::assertSent(VerificationCodeMail::class, function (VerificationCodeMail $mail): bool {
            return $mail->purpose === VerificationCode::PURPOSE_PASSWORD_RESET;
        });
    }

    public function test_unknown_email_gets_the_same_response_without_disclosing_accounts(): void
    {
        Mail::fake();

        $this->postJson('/api/forgot-password', ['email' => 'missing@example.com'])
            ->assertOk()
            ->assertJsonStructure(['message']);

        Mail::assertNothingSent();
    }

    public function test_valid_code_changes_password_and_revokes_existing_api_tokens(): void
    {
        Mail::fake();

        $user = User::factory()->create([
            'email' => 'mobile-reset@example.com',
            'password' => 'OldPass!12345',
        ]);

        $user->createToken('phone');

        $this->postJson('/api/forgot-password', ['email' => $user->email])->assertOk();

        $code = '';
        Mail::assertSent(VerificationCodeMail::class, function (VerificationCodeMail $mail) use (&$code): bool {
            $code = $mail->code;

            return true;
        });

        $this->postJson('/api/reset-password', [
            'email' => $user->email,
            'code' => $code,
            'password' => 'NewPass!12345',
            'password_confirmation' => 'NewPass!12345',
        ])
            ->assertOk()
            ->assertJsonStructure(['message']);

        $this->assertTrue(Hash::check('NewPass!12345', $user->fresh()->password));
        $this->assertDatabaseCount('personal_access_tokens', 0);
        $this->assertNotNull(
            VerificationCode::query()
                ->where('user_id', $user->id)
                ->where('purpose', VerificationCode::PURPOSE_PASSWORD_RESET)
                ->latest('id')
                ->first()
                ?->consumed_at
        );
    }

    public function test_invalid_code_is_rejected(): void
    {
        Mail::fake();

        $user = User::factory()->create([
            'email' => 'mobile-reset@example.com',
            'password' => 'OldPass!12345',
        ]);

        $this->postJson('/api/forgot-password', ['email' => $user->email])->assertOk();

        $this->postJson('/api/reset-password', [
            'email' => $user->email,
            'code' => '000000',
            'password' => 'NewPass!12345',
            'password_confirmation' => 'NewPass!12345',
        ])->assertStatus(422)->assertJsonValidationErrors('code');

        $this->assertTrue(Hash::check('OldPass!12345', $user->fresh()->password));
    }
}
