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

final class PasswordResetTest extends TestCase
{
    use RefreshDatabase;

    public function test_forgot_password_page_is_available(): void
    {
        $this->get(route('password.request'))
            ->assertOk()
            ->assertSee('نسيت كلمة المرور');
    }

    public function test_reset_code_is_sent_to_a_known_account(): void
    {
        Mail::fake();

        $user = User::factory()->create([
            'email' => 'reset@example.com',
        ]);

        $this->post(route('password.email'), ['email' => $user->email])
            ->assertRedirect(route('password.reset', ['email' => $user->email]))
            ->assertSessionHas('status');

        Mail::assertSent(VerificationCodeMail::class, function (VerificationCodeMail $mail): bool {
            return $mail->purpose === VerificationCode::PURPOSE_PASSWORD_RESET;
        });
    }

    public function test_unknown_email_gets_the_same_public_response(): void
    {
        Mail::fake();

        $this->post(route('password.email'), ['email' => 'missing@example.com'])
            ->assertRedirect(route('password.reset', ['email' => 'missing@example.com']))
            ->assertSessionHas('status');

        Mail::assertNothingSent();
    }

    public function test_reset_page_renders_the_email_and_code_fields(): void
    {
        $user = User::factory()->create([
            'email' => 'reset@example.com',
        ]);

        $this->get(route('password.reset', ['email' => $user->email]))
            ->assertOk()
            ->assertSee('أدخل رمز التحقق')
            ->assertSee($user->email)
            ->assertSee('name="code"', false);
    }

    public function test_a_valid_code_changes_the_password_and_clears_api_tokens(): void
    {
        Mail::fake();

        $user = User::factory()->create([
            'email' => 'reset@example.com',
            'password' => 'OldPass!12345',
        ]);

        $user->createToken('test-device');

        $this->post(route('password.email'), ['email' => $user->email]);

        $code = '';
        Mail::assertSent(VerificationCodeMail::class, function (VerificationCodeMail $mail) use (&$code): bool {
            $code = $mail->code;

            return true;
        });

        $this->post(route('password.update'), [
            'email' => $user->email,
            'code' => $code,
            'password' => 'NewPass!12345',
            'password_confirmation' => 'NewPass!12345',
        ])
            ->assertRedirect(route('login'))
            ->assertSessionHas('status');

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

    public function test_an_invalid_code_is_rejected(): void
    {
        Mail::fake();

        $user = User::factory()->create([
            'email' => 'reset@example.com',
            'password' => 'OldPass!12345',
        ]);

        $this->post(route('password.email'), ['email' => $user->email]);

        $this->post(route('password.update'), [
            'email' => $user->email,
            'code' => '000000',
            'password' => 'NewPass!12345',
            'password_confirmation' => 'NewPass!12345',
        ])->assertSessionHasErrors('code');

        $this->assertTrue(Hash::check('OldPass!12345', $user->fresh()->password));
    }
}
