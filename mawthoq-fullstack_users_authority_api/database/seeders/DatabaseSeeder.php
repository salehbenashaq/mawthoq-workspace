<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Enums\UserType;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seeds only what the platform needs to be operable: the holding-window
     * policy and one authority account for local administration.
     */
    public function run(): void
    {
        Setting::put(
            Setting::HOLDING_HOURS,
            (string) config('mawthoq.holding.default_hours')
        );

        $email = (string) env('MAWTHOQ_ADMIN_EMAIL', 'admin@mawthoq.local');

        User::query()->updateOrCreate(
            ['email' => $email],
            [
                'full_name' => 'مسؤول الجهات المختصة',
                'password' => (string) env('MAWTHOQ_ADMIN_PASSWORD', 'ChangeMe!12345'),
                'user_type' => UserType::AuthorityAdmin,
                'is_verified' => true,
            ]
        );
    }
}
