<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Enums\IdentityStatus;
use App\Enums\UserType;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Database\Seeder;
use RuntimeException;

class DatabaseSeeder extends Seeder
{
    /**
     * Seeds only what the platform needs to be operable: the holding-window
     * policy and one authority account for local administration.
     */
    public function run(): void
    {
        $email = (string) config('mawthoq.authority.email', 'admin@mawthoq.local');
        $password = (string) config('mawthoq.authority.password', '');
        $minLength = (int) config('mawthoq.authority.password_min_length', 12);

        // Fail before writing anything so an unconfigured deployment never
        // ends up with a well-known administrator password.
        if (mb_strlen($password) < $minLength || $password === 'ChangeMe!12345') {
            throw new RuntimeException(sprintf(
                'MAWTHOQ_ADMIN_PASSWORD must be set in .env to a strong value of at least %d characters (the previous default is rejected). Add it, then run the seeder again.',
                $minLength
            ));
        }

        Setting::put(
            Setting::HOLDING_HOURS,
            (string) config('mawthoq.holding.default_hours')
        );

        User::query()->updateOrCreate(
            ['email' => $email],
            [
                'full_name' => 'مسؤول الجهات المختصة',
                'password' => $password,
                'user_type' => UserType::AuthorityAdmin,
                'is_verified' => true,
                'identity_status' => IdentityStatus::Verified,
            ]
        );
    }
}
