<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Enums\IdentityStatus;
use App\Enums\UserType;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends Factory<User>
 */
final class UserFactory extends Factory
{
    protected $model = User::class;

    protected static ?string $password = null;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'full_name' => fake()->name(),
            'national_id_or_passport' => null,
            'email' => fake()->unique()->safeEmail(),
            'email_verified_at' => now(),
            'password' => static::$password ??= Hash::make('password'),
            'phone_number' => fake()->optional()->phoneNumber(),
            'user_type' => UserType::Individual,
            'is_verified' => false,
            'remember_token' => Str::random(10),
        ];
    }

    public function authorityAdmin(): static
    {
        return $this->state(fn (): array => [
            'user_type' => UserType::AuthorityAdmin,
            'is_verified' => true,
            'identity_status' => IdentityStatus::Verified,
        ]);
    }

    public function shopOwner(): static
    {
        return $this->state(fn (): array => [
            'user_type' => UserType::ShopOwner,
        ]);
    }
}
