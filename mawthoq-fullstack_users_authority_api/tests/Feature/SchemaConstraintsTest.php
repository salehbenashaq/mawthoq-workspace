<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\DeviceIdentifier;
use App\Models\Setting;
use App\Models\Transaction;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\GeneratesImeis;
use Tests\TestCase;

/**
 * Guards the rules the database itself must never permit (Chapter 16.2/16.3).
 */
final class SchemaConstraintsTest extends TestCase
{
    use GeneratesImeis;
    use RefreshDatabase;

    public function test_an_imei_cannot_belong_to_two_devices(): void
    {
        $imei = $this->imeiFor('35444444444444');

        DeviceIdentifier::factory()->create(['identifier_value' => $imei]);

        $this->expectException(QueryException::class);

        DeviceIdentifier::factory()->create(['identifier_value' => $imei]);
    }

    public function test_the_database_rejects_a_holding_window_outside_24_to_72_hours(): void
    {
        $this->expectException(QueryException::class);

        Transaction::factory()->create(['holding_hours' => 12]);
    }

    public function test_holding_hours_setting_is_clamped_to_the_approved_range(): void
    {
        Setting::put(Setting::HOLDING_HOURS, '200');

        $this->assertSame(72, Setting::holdingHours());

        Setting::put(Setting::HOLDING_HOURS, '4');

        $this->assertSame(24, Setting::holdingHours());
    }
}
