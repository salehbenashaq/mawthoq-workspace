<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Enums\IdentityStatus;
use App\Enums\UserType;
use App\Models\Device;
use App\Models\DeviceIdentifier;
use App\Models\Shop;
use App\Models\User;
use App\Services\DeviceRegistrationService;
use App\Services\TheftReportService;
use App\Services\TransactionService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

/**
 * Optional demo data for manual testing of the website and the app.
 *
 * Everything is created through the real domain services, so the seeded data
 * obeys the same rules as production traffic: unique IMEIs, ownership history,
 * holding windows, disputes and theft reports. Run it with:
 *
 *     php artisan db:seed --class=DemoSeeder
 */
final class DemoSeeder extends Seeder
{
    private DeviceRegistrationService $devices;

    private TransactionService $transactions;

    private TheftReportService $reports;

    /** @var array<string, string> */
    private array $imeis = [];

    public function run(): void
    {
        $this->devices = app(DeviceRegistrationService::class);
        $this->transactions = app(TransactionService::class);
        $this->reports = app(TheftReportService::class);

        $admin = User::query()
            ->where('user_type', UserType::AuthorityAdmin->value)
            ->firstOrFail();

        $admin->forceFill([
            'is_verified' => true,
            'identity_status' => IdentityStatus::Verified,
            'identity_document_type' => 'national_id',
            'identity_submitted_at' => now()->subMonths(2),
            'identity_reviewed_at' => now()->subMonths(2),
        ])->save();

        $saleh = $this->user([
            'full_name' => 'صالح أحمد المطيري',
            'national_id_or_passport' => '1077777777',
            'email' => 'saleh@mawthoq.local',
            'phone_number' => '0555000111',
            'is_verified' => true,
        ]);

        $noura = $this->user([
            'full_name' => 'نورة عبدالله القحطاني',
            'national_id_or_passport' => '1088888888',
            'email' => 'noura@mawthoq.local',
            'phone_number' => '0555000222',
            'is_verified' => false,
        ]);

        $shopUser = $this->user([
            'full_name' => 'متجر النخبة للاتصالات',
            'national_id_or_passport' => '1099999999',
            'email' => 'shop@mawthoq.local',
            'phone_number' => '0555000333',
            'is_verified' => true,
            'user_type' => UserType::ShopOwner,
        ]);

        Shop::query()->updateOrCreate(
            ['user_id' => $shopUser->getKey()],
            [
                'shop_name' => 'متجر النخبة للاتصالات',
                'owner_name' => 'سعود فهد العنزي',
                'commercial_register_number' => '1010123456',
                'phone' => '0112223344',
                'email' => 'shop@mawthoq.local',
            ]
        );

        $approvedShopUser = $this->user([
            'full_name' => 'متجر الأمانة للأجهزة',
            'national_id_or_passport' => '1100000000',
            'email' => 'store@mawthoq.local',
            'phone_number' => '0555000444',
            'is_verified' => true,
            'user_type' => UserType::ShopOwner,
        ]);

        Shop::query()->updateOrCreate(
            ['user_id' => $approvedShopUser->getKey()],
            [
                'shop_name' => 'متجر الأمانة للأجهزة',
                'owner_name' => 'ماجد سلطان الحربي',
                'commercial_register_number' => '1010987654',
                'phone' => '0113334455',
                'email' => 'store@mawthoq.local',
                'verification_status' => 'approved',
                'reviewed_by' => $admin->getKey(),
                'reviewed_at' => now()->subDays(3),
                'review_notes' => 'السجل التجاري مطابق.',
            ]
        );

        // Devices owned by the individuals.

        $iphone = $this->device($saleh, 'iPhone 15 Pro', 'Apple', 'أسود', '35693803564380');
        $oppo = $this->device($saleh, 'Reno 11', 'Oppo', 'أزرق', '49333333333333');

        $galaxy = $this->device($noura, 'Galaxy S24 Ultra', 'Samsung', 'رمادي', '49015420323751');
        $poco = $this->device($noura, 'Poco X6', 'Xiaomi', 'أبيض', '35987654321098');
        $nova = $this->device($noura, 'Nova 12', 'Huawei', 'أخضر', '35123456789012');

        // Devices owned by the approved shop.

        $this->device($approvedShopUser, 'iPhone 13', 'Apple', 'أزرق فاتح', '49111111111111');

        // A finished sale, so Galaxy has two ownership periods in its history.
        if ($galaxy->transactions()->count() === 0) {
            $sale = $this->transactions->initiate($noura, $galaxy, [
                'buyer_full_name' => $saleh->full_name,
                'buyer_national_id_or_passport' => $saleh->national_id_or_passport,
                'buyer_phone' => $saleh->phone_number,
                'sale_price' => 3200,
                'holding_hours' => 24,
            ]);

            // The buyer already has an account in this scenario, so the transfer
            // lands on that account instead of leaving the device unowned.
            $sale->update(['buyer_id' => $saleh->getKey()]);

            $this->transactions->complete($sale, true);
        }

        // A sale inside its holding window.
        if ($oppo->transactions()->count() === 0) {
            $this->transactions->initiate($saleh, $oppo, [
                'buyer_full_name' => 'خالد سعيد العتيبي',
                'buyer_national_id_or_passport' => '1091234567',
                'buyer_phone' => '0555999888',
                'sale_price' => 1450,
                'holding_hours' => 48,
            ]);
        }

        // A disputed sale, opened by the authority.
        if ($nova->transactions()->count() === 0) {
            $disputed = $this->transactions->initiate($noura, $nova, [
                'buyer_full_name' => 'عبدالرحمن ناصر',
                'buyer_national_id_or_passport' => '1095554444',
                'buyer_phone' => '0555777666',
                'sale_price' => 900,
            ]);

            $this->transactions->dispute($disputed, $admin);
        }

        // An active theft report on a device with no sale.
        if ($poco->theftReports()->count() === 0) {
            $this->reports->file($noura, $poco, [
                'incident_details' => 'سُرق الجهاز من السيارة أمام المركز التجاري مساءً.',
                'police_report_number' => 'PR-2026-4411',
            ]);
        }

        $this->command?->info('Demo accounts (password for all: Demo!12345)');
        $this->command?->info('  saleh@mawthoq.local  - individual seller with two devices');
        $this->command?->info('  noura@mawthoq.local  - individual, unverified, has a stolen device');
        $this->command?->info('  shop@mawthoq.local   - shop waiting for authority approval');
        $this->command?->info('  store@mawthoq.local  - approved shop with inventory');
        $this->command?->info('Demo IMEIs: '.implode(', ', array_values($this->imeis)));
    }

    /**
     * @param  array<string, mixed>  $attributes
     */
    private function user(array $attributes): User
    {
        $verified = (bool) ($attributes['is_verified'] ?? false);

        return User::query()->updateOrCreate(
            ['email' => $attributes['email']],
            $attributes + [
                'password' => Hash::make('Demo!12345'),
                'user_type' => UserType::Individual,
                'identity_status' => $verified ? IdentityStatus::Verified : IdentityStatus::Pending,
                'identity_document_type' => 'national_id',
                'identity_submitted_at' => now()->subDays(6),
                'identity_reviewed_at' => $verified ? now()->subDays(5) : null,
            ]
        );
    }

    private function device(
        User $owner,
        string $model,
        string $brand,
        string $color,
        string $base14
    ): Device {
        $imei = $this->imei($base14);

        $existing = DeviceIdentifier::query()
            ->where('identifier_value', $imei)
            ->first();

        if ($existing !== null) {
            $this->imeis[$model] = $imei;

            return $existing->device;
        }

        $device = $this->devices->register($owner, $imei, $brand, $model, $color);
        $this->imeis[$model] = $imei;

        return $device;
    }

    /**
     * Builds a checksum-correct 15 digit IMEI from a 14 digit base.
     */
    private function imei(string $base14): string
    {
        $sum = 0;
        $double = true;

        for ($i = 13; $i >= 0; $i--) {
            $digit = (int) $base14[$i];

            if ($double) {
                $digit *= 2;

                if ($digit > 9) {
                    $digit -= 9;
                }
            }

            $sum += $digit;
            $double = ! $double;
        }

        return $base14.((10 - ($sum % 10)) % 10);
    }
}
