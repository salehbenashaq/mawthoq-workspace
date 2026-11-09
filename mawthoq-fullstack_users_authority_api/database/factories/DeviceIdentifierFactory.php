<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Enums\DeviceIdentifierType;
use App\Models\Device;
use App\Models\DeviceIdentifier;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<DeviceIdentifier>
 */
final class DeviceIdentifierFactory extends Factory
{
    protected $model = DeviceIdentifier::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'device_id' => Device::factory(),
            'identifier_type' => DeviceIdentifierType::Imei1,
            'identifier_value' => fake()->unique()->numerify('###############'),
        ];
    }
}
