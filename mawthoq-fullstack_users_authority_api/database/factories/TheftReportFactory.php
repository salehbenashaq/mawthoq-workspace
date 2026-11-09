<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Enums\TheftReportStatus;
use App\Models\Device;
use App\Models\TheftReport;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<TheftReport>
 */
final class TheftReportFactory extends Factory
{
    protected $model = TheftReport::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'device_id' => Device::factory(),
            'reporter_id' => User::factory(),
            'incident_details' => fake()->paragraph(),
            'police_report_number' => fake()->optional()->numerify('PR-####'),
            'status' => TheftReportStatus::Active,
        ];
    }

    public function resolved(): static
    {
        return $this->state(fn (): array => [
            'status' => TheftReportStatus::Resolved,
            'resolved_at' => now(),
        ]);
    }
}
