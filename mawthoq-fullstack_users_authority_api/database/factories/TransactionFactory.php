<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Enums\TransactionStatus;
use App\Models\Device;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Transaction>
 */
final class TransactionFactory extends Factory
{
    protected $model = Transaction::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'device_id' => Device::factory(),
            'seller_id' => User::factory(),
            'buyer_id' => null,
            'buyer_full_name' => fake()->name(),
            'buyer_national_id_or_passport' => fake()->numerify('##########'),
            'buyer_phone' => fake()->optional()->phoneNumber(),
            'sale_price' => fake()->optional()->randomFloat(2, 100, 5000),
            'status' => TransactionStatus::Pending,
            'holding_hours' => 72,
            'holding_expires_at' => now()->addHours(72),
            'initiated_by' => fn (array $attributes): int => $attributes['seller_id'],
        ];
    }

    public function expired(): static
    {
        return $this->state(fn (): array => [
            'holding_expires_at' => now()->subMinute(),
        ]);
    }

    public function disputed(): static
    {
        return $this->state(fn (): array => [
            'status' => TransactionStatus::Disputed,
            'disputed_at' => now(),
        ]);
    }

    public function completed(): static
    {
        return $this->state(fn (): array => [
            'status' => TransactionStatus::Completed,
            'completed_at' => now(),
        ]);
    }
}
