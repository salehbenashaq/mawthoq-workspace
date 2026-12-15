<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Mail\WelcomeMail;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

final class WelcomeMailTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_sends_a_welcome_email_to_the_new_account(): void
    {
        Mail::fake();
        Storage::fake('local');

        $response = $this->post('/api/register', [
            'full_name' => 'نورة العتيبي',
            'email' => 'noura@example.com',
            'password' => 'Secret1234',
            'password_confirmation' => 'Secret1234',
            'phone_number' => '0555000111',
            'user_type' => 'individual',
            'identity_document_type' => 'national_id',
            'national_id_or_passport' => '1077777777',
            'id_document' => UploadedFile::fake()->create('id.jpg', 120, 'image/jpeg'),
        ], ['Accept' => 'application/json']);

        $response->assertCreated();

        Mail::assertSent(WelcomeMail::class, function (WelcomeMail $mail): bool {
            return $mail->hasTo('noura@example.com')
                && $mail->user->email === 'noura@example.com'
                && $mail->user->full_name === 'نورة العتيبي';
        });
    }

    public function test_welcome_email_renders_arabic_branding_and_login_action(): void
    {
        $user = User::factory()->create([
            'full_name' => 'نورة العتيبي',
            'email' => 'noura@example.com',
        ]);

        $html = (new WelcomeMail($user))->render();

        $this->assertStringContainsString('مرحباً بك في موثوق', $html);
        $this->assertStringContainsString('نورة العتيبي', $html);
        $this->assertStringContainsString(route('login'), $html);
    }
}
