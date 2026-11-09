<?php

declare(strict_types=1);

namespace App\Support;

/**
 * IMEI rules shared by validation, the registry and the public lookup.
 *
 * Format: exactly 15 digits, where the last digit is a Luhn check digit.
 */
final class Imei
{
    public const LENGTH = 15;

    /**
     * Strip the separators people usually type (spaces, dashes) so that
     * "490154-203237-518" is treated as one identifier.
     */
    public static function normalize(?string $value): string
    {
        if ($value === null) {
            return '';
        }

        return (string) preg_replace('/[\s\-]+/u', '', trim($value));
    }

    public static function isValid(?string $value): bool
    {
        $imei = self::normalize($value);

        if (! preg_match('/^\d{15}$/', $imei)) {
            return false;
        }

        return self::passesLuhn($imei);
    }

    public static function passesLuhn(string $digits): bool
    {
        $length = strlen($digits);

        if ($length === 0) {
            return false;
        }

        $sum = 0;
        $double = false;

        for ($i = $length - 1; $i >= 0; $i--) {
            $digit = (int) $digits[$i];

            if ($double) {
                $digit *= 2;

                if ($digit > 9) {
                    $digit -= 9;
                }
            }

            $sum += $digit;
            $double = ! $double;
        }

        return $sum % 10 === 0;
    }
}
