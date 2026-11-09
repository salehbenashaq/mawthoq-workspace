<?php

declare(strict_types=1);

namespace Tests\Concerns;

/**
 * Builds checksum-correct 15 digit IMEIs for tests, so fixtures are never
 * numbers that only "look like" an IMEI.
 */
trait GeneratesImeis
{
    protected function imeiFor(string $base14): string
    {
        if (strlen($base14) !== 14 || ! ctype_digit($base14)) {
            throw new \InvalidArgumentException('The IMEI base must be exactly 14 digits.');
        }

        $sum = 0;
        $double = true;

        for ($i = 13; $i >= 0; $i--) {
            $digit = (int) $base14[$i];

            if ($double) {
                $digit *= 2;

                if ($digit > 9) {
                    $digit -= 9;
                }
            }

            $sum += $digit;
            $double = ! $double;
        }

        return $base14.((10 - ($sum % 10)) % 10);
    }
}
