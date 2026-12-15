<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Enums\ShopVerificationStatus;
use App\Enums\TheftReportStatus;
use App\Enums\TransactionStatus;
use App\Mail\VerificationCodeMail;
use App\Models\Shop;
use App\Models\User;
use App\Services\DeviceRegistrationService;
use App\Services\TheftReportService;
use App\Services\TransactionService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\Concerns\GeneratesImeis;
use Tests\TestCase;

final class WebPortalTest extends TestCase
{
    use GeneratesImeis;
    use RefreshDatabase;

    public function test_home_page_offers_the_public_check(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('فحص IMEI')
            ->assertSee('موثوق');
    }

    public function test_public_check_reports_a_clean_device_without_exposing_identity(): void
    {
        $owner = User::factory()->create([
            'full_name' => 'صالح أحمد',
            'national_id_or_passport' => '1077777777',
        ]);

        $imei = $this->imeiFor('49666666666666');
        app(DeviceRegistrationService::class)->register($owner, $imei, 'Apple', 'iPhone 13');

        $this->post('/check-imei', ['imei' => $imei])->assertRedirect();

        $this->assertSame('clean', session('lookup_result')['status']);

        $this->get('/')
            ->assertOk()
            ->assertSee('سجل نظيف')
            ->assertDontSee('1077777777')
            ->assertDontSee('صالح أحمد');
    }

    public function test_public_check_warns_about_a_stolen_device(): void
    {
        $owner = User::factory()->create();
        $imei = $this->imeiFor('49777777777777');
        $device = app(DeviceRegistrationService::class)->register($owner, $imei, 'Samsung', 'A55');

        app(TheftReportService::class)->file($owner, $device, [
            'incident_details' => 'سرقة موثقة في محضر رسمي.',
        ]);

        $this->post('/check-imei', ['imei' => $imei])->assertRedirect();

        $this->assertSame('stolen', session('lookup_result')['status']);

        $this->get('/')->assertOk()->assertSee('مسروق');
    }

    public function test_invalid_imei_is_rejected_on_the_website(): void
    {
        $this->post('/check-imei', ['imei' => '123'])
            ->assertSessionHasErrors('imei');

        $this->assertNull(session('lookup_result'));
    }

    public function test_existing_user_login_opens_the_dashboard_directly(): void
    {
        $user = User::factory()->create([
            'email' => 'saleh@example.com',
            'password' => 'Secret1234',
        ]);

        $this->post('/login', [
            'email' => 'saleh@example.com',
            'password' => 'Secret1234',
        ])->assertRedirect(route('dashboard'));

        $this->assertAuthenticatedAs($user);
        $this->assertNotNull($user->fresh()->last_login_at);

        $this->get('/dashboard')->assertOk()->assertSee($user->full_name);
    }

    public function test_unverified_account_cannot_bypass_the_email_code_by_logging_in(): void
    {
        Mail::fake();

        $user = User::factory()->create([
            'email' => 'new@example.com',
            'password' => 'Secret1234',
            'email_verified_at' => null,
        ]);

        $this->post('/login', [
            'email' => 'new@example.com',
            'password' => 'Secret1234',
        ])->assertRedirect(route('login.verify'));

        $this->assertGuest();
        $this->get('/dashboard')->assertRedirect(route('login'));

        $this->assertDatabaseHas('verification_codes', [
            'user_id' => $user->getKey(),
            'purpose' => 'registration',
        ]);

        $code = '';
        Mail::assertSent(VerificationCodeMail::class, function (VerificationCodeMail $mail) use (&$code): bool {
            $code = $mail->code;

            return $mail->purpose === 'registration';
        });

        $this->post(route('login.verify.store'), ['code' => $code])
            ->assertRedirect(route('dashboard'))
            ->assertSessionHas('welcome', true);

        $this->assertAuthenticatedAs($user);
        $this->assertNotNull($user->fresh()->email_verified_at);
    }

    public function test_dashboard_requires_a_session(): void
    {
        $this->get('/dashboard')->assertRedirect(route('login'));
    }

    public function test_an_individual_cannot_open_the_authority_area(): void
    {
        $this->actingAs(User::factory()->create())
            ->get('/authority')
            ->assertForbidden();
    }

    public function test_authority_can_approve_a_shop_from_the_dashboard(): void
    {
        $shop = Shop::factory()->create(['verification_status' => ShopVerificationStatus::Pending]);
        $admin = User::factory()->authorityAdmin()->create();

        $this->actingAs($admin)
            ->get('/authority')
            ->assertOk()
            ->assertSee($shop->shop_name);

        $this->actingAs($admin)
            ->patch(route('authority.shops.review', $shop), ['decision' => 'approved'])
            ->assertRedirect();

        $this->assertSame(ShopVerificationStatus::Approved, $shop->fresh()->verification_status);
    }

    public function test_authority_can_reject_a_theft_report_and_release_the_device(): void
    {
        $owner = User::factory()->create();
        $device = app(DeviceRegistrationService::class)->register(
            $owner,
            $this->imeiFor('49888888888888'),
            'Oppo',
            'A78'
        );

        $report = app(TheftReportService::class)->file($owner, $device, [
            'incident_details' => 'بلاغ غير دقيق.',
        ]);

        $this->actingAs(User::factory()->authorityAdmin()->create())
            ->patch(route('authority.theft.resolve', $report), ['decision' => 'rejected'])
            ->assertRedirect();

        $this->assertSame(TheftReportStatus::Rejected, $report->fresh()->status);
        $this->assertSame('clean', $device->fresh()->status->value);
    }

    public function test_owner_can_open_the_device_record_from_the_web(): void
    {
        $owner = User::factory()->create(['full_name' => 'صالح المطيري']);
        $imei = $this->imeiFor('49555555555555');
        $device = app(DeviceRegistrationService::class)->register($owner, $imei, 'Apple', 'iPhone 12');

        $this->actingAs($owner)
            ->get(route('dashboard.devices.show', $device))
            ->assertOk()
            ->assertSee($imei)
            ->assertSee('سجل الملكية')
            ->assertSee('صالح المطيري');
    }

    public function test_a_stranger_cannot_open_someone_elses_device_record(): void
    {
        $owner = User::factory()->create();
        $device = app(DeviceRegistrationService::class)->register(
            $owner,
            $this->imeiFor('49444444444444'),
            'Samsung',
            'A34'
        );

        $this->actingAs(User::factory()->create())
            ->get(route('dashboard.devices.show', $device))
            ->assertForbidden();
    }

    public function test_authority_can_look_up_a_device_record_by_imei(): void
    {
        $owner = User::factory()->create([
            'full_name' => 'نورة العتيبي',
            'national_id_or_passport' => '1099999999',
        ]);
        $imei = $this->imeiFor('49333333333333');
        app(DeviceRegistrationService::class)->register($owner, $imei, 'Honor', 'X8');

        $this->actingAs(User::factory()->authorityAdmin()->create())
            ->get(route('authority.devices', ['imei' => $imei]))
            ->assertOk()
            ->assertSee($imei)
            ->assertSee('نورة العتيبي')
            ->assertSee('1099999999')
            ->assertSee('سجل الملكية');
    }

    public function test_authority_device_lookup_rejects_an_invalid_imei(): void
    {
        $this->actingAs(User::factory()->authorityAdmin()->create())
            ->get(route('authority.devices', ['imei' => '123']))
            ->assertOk()
            ->assertSee('رقم IMEI غير صالح');
    }

    public function test_authority_can_open_and_resolve_a_dispute(): void
    {
        $seller = User::factory()->create();
        $device = app(DeviceRegistrationService::class)->register(
            $seller,
            $this->imeiFor('49999999999999'),
            'Xiaomi',
            'Poco X6'
        );

        $transaction = app(TransactionService::class)->initiate($seller, $device, [
            'buyer_full_name' => 'أحمد المشتري',
            'buyer_national_id_or_passport' => '1088888888',
        ]);

        $admin = User::factory()->authorityAdmin()->create();

        $this->actingAs($admin)
            ->post(route('authority.transactions.dispute', $transaction))
            ->assertRedirect();

        $this->assertSame(TransactionStatus::Disputed, $transaction->fresh()->status);

        $this->actingAs($admin)
            ->post(route('authority.transactions.resolve', $transaction), [
                'outcome' => 'cancelled',
                'notes' => 'بيانات المشتري غير مكتملة.',
            ])
            ->assertRedirect();

        $this->assertSame(TransactionStatus::Cancelled, $transaction->fresh()->status);
        $this->assertSame('clean', $device->fresh()->status->value);
    }
}
