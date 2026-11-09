<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Enums\ShopVerificationStatus;
use App\Models\Shop;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Shop>
 */
final class ShopFactory extends Factory
{
    protected $model = Shop::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory()->shopOwner(),
            'shop_name' => fake()->company(),
            'owner_name' => fake()->name(),
            'commercial_register_number' => fake()->unique()->numerify('CR-########'),
            'phone' => fake()->phoneNumber(),
            'email' => fake()->companyEmail(),
            'verification_status' => ShopVerificationStatus::Pending,
        ];
    }

    public function approved(): static
    {
        return $this->state(fn (): array => [
            'verification_status' => ShopVerificationStatus::Approved,
            'reviewed_at' => now(),
        ]);
    }
}
