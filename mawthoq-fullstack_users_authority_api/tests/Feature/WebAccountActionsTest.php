<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Enums\IdentityStatus;
use App\Models\Device;
use App\Models\User;
use App\Services\DeviceRegistrationService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\Concerns\GeneratesImeis;
use Tests\TestCase;

/**
 * Actions a signed-in user performs on the website dashboard: registering a
 * device, clearing notifications, and re-uploading a rejected identity.
 */
final class WebAccountActionsTest extends TestCase
{
    use GeneratesImeis;
    use RefreshDatabase;

    public function test_a_user_can_register_a_device_from_the_website(): void
    {
        $user = User::factory()->create();
        $imei = $this->imeiFor('35211111111111');

        $this->actingAs($user)
            ->post(route('dashboard.devices.store'), [
                'imei' => $imei,
                'brand' => 'Samsung',
                'model' => 'Galaxy A55',
                'color' => 'أزرق',
            ])
            ->assertRedirect();

        $device = Device::query()->where('current_owner_id', $user->getKey())->firstOrFail();

        $this->assertSame('Samsung', $device->brand);
        $this->assertDatabaseHas('device_identifiers', ['identifier_value' => $imei]);
        $this->assertDatabaseHas('device_ownership_history', [
            'device_id' => $device->getKey(),
            'owner_id' => $user->getKey(),
        ]);
    }

    public function test_an_invalid_imei_is_rejected_on_the_website(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post(route('dashboard.devices.store'), [
                'imei' => '123',
                'brand' => 'Samsung',
                'model' => 'Galaxy A55',
            ])
            ->assertSessionHasErrors('imei');

        $this->assertSame(0, Device::query()->count());
    }

    public function test_a_user_can_mark_every_notification_as_read(): void
    {
        $user = User::factory()->create();
        $user->notifications()->createMany([
            ['type' => 'account', 'title' => 'تنبيه أول', 'body' => 'نص'],
            ['type' => 'device', 'title' => 'تنبيه ثانٍ', 'body' => 'نص'],
        ]);

        $this->actingAs($user)
            ->post(route('dashboard.notifications.read'))
            ->assertRedirect();

        $this->assertSame(0, $user->notifications()->whereNull('read_at')->count());
    }

    public function test_a_rejected_identity_can_be_uploaded_again(): void
    {
        Storage::fake('local');

        $user = User::factory()->create([
            'national_id_or_passport' => '1077777777',
            'is_verified' => false,
        ]);

        $user->forceFill([
            'identity_status' => IdentityStatus::Rejected,
            'identity_document_type' => 'national_id',
            'identity_review_notes' => 'الصورة غير واضحة.',
            'id_document_path' => 'identity-documents/old-id.jpg',
        ])->save();

        Storage::disk('local')->put('identity-documents/old-id.jpg', 'old');

        $this->actingAs($user)
            ->post(route('identity.store'), [
                'identity_document_type' => 'national_id',
                'national_id_or_passport' => '1077777777',
                'id_document' => UploadedFile::fake()->create('new-id.jpg', 120, 'image/jpeg'),
            ])
            ->assertRedirect(route('dashboard'));

        $user->refresh();

        $this->assertSame(IdentityStatus::Pending, $user->identity_status);
        $this->assertNull($user->identity_review_notes);
        $this->assertNotSame('identity-documents/old-id.jpg', $user->id_document_path);
        Storage::disk('local')->assertExists($user->id_document_path);
        Storage::disk('local')->assertMissing('identity-documents/old-id.jpg');
    }

    public function test_a_pending_user_sees_the_resubmit_page(): void
    {
        $user = User::factory()->create(['national_id_or_passport' => '1077777777']);
        $user->forceFill([
            'identity_status' => IdentityStatus::Pending,
            'identity_document_type' => 'national_id',
        ])->save();

        $this->actingAs($user)
            ->get(route('identity.edit'))
            ->assertOk()
            ->assertSee('إعادة رفع وثيقة الهوية');
    }

    public function test_a_verified_user_cannot_resubmit_an_identity(): void
    {
        $user = User::factory()->create(['is_verified' => true]);
        $user->forceFill(['identity_status' => IdentityStatus::Verified])->save();

        $this->actingAs($user)
            ->get(route('identity.edit'))
            ->assertRedirect(route('dashboard'));
    }

    public function test_the_identity_page_requires_a_session(): void
    {
        $this->get(route('identity.edit'))->assertRedirect(route('login'));
    }
}
