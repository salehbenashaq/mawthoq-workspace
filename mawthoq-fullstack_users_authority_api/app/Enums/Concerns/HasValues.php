<?php

declare(strict_types=1);

namespace App\Enums\Concerns;

trait HasValues
{
    /**
     * All enum values as a plain array, ready for validation rules, migrations
     * and query builders.
     *
     * @return array<int, string>
     */
    public static function values(): array
    {
        return array_map(
            static fn ($case): string => $case->value,
            self::cases()
        );
    }

    /**
     * Values of a specific subset of cases, e.g. every status that blocks a
     * new sale.
     *
     * @param  array<int, self>  $cases
     * @return array<int, string>
     */
    public static function valuesOf(array $cases): array
    {
        return array_map(
            static fn ($case): string => $case->value,
            $cases
        );
    }
}
