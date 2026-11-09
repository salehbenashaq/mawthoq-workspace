<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Chapter 8.2: policy values controlled from the authority dashboard.
 */
final class Setting extends Model
{
    /**
     * Key holding the currently applied ownership holding window.
     */
    public const HOLDING_HOURS = 'holding_hours';

    /**
     * @var array<int, string>
     */
    protected $fillable = [
        'key',
        'value',
    ];

    public static function get(string $key, ?string $default = null): ?string
    {
        $value = self::query()->where('key', $key)->value('value');

        return $value === null ? $default : (string) $value;
    }

    public static function put(string $key, string $value): void
    {
        self::query()->updateOrCreate(['key' => $key], ['value' => $value]);
    }

    /**
     * Resolve the holding window from stored policy, clamped to the approved
     * 24..72 hour range so a bad setting can never break the rule.
     */
    public static function holdingHours(): int
    {
        $min = (int) config('mawthoq.holding.min_hours');
        $max = (int) config('mawthoq.holding.max_hours');

        $configured = self::get(
            self::HOLDING_HOURS,
            (string) config('mawthoq.holding.default_hours')
        );

        return max($min, min($max, (int) $configured));
    }
}
