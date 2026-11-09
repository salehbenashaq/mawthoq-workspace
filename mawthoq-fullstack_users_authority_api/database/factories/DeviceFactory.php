<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Enums\DeviceStatus;
use App\Models\Device;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Device>
 */
final class DeviceFactory extends Factory
{
    protected $model = Device::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'brand' => fake()->randomElement(['Apple', 'Samsung', 'Huawei', 'Xiaomi', 'Oppo']),
            'model' => fake()->bothify('Model-??##'),
            'color' => fake()->optional()->safeColorName(),
            'current_owner_id' => User::factory(),
            'status' => DeviceStatus::Clean,
        ];
    }

    public function stolen(): static
    {
        return $this->state(fn (): array => ['status' => DeviceStatus::Stolen]);
    }

    public function pendingTransfer(): static
    {
        return $this->state(fn (): array => ['status' => DeviceStatus::PendingTransfer]);
    }
}
