<?php

declare(strict_types=1);

namespace App\Support;

/**
 * Chapter 6.3: the public lookup may reveal the owner's name only in a
 * partially masked form.
 */
final class NameMasker
{
    public static function mask(?string $name): ?string
    {
        if ($name === null || trim($name) === '') {
            return null;
        }

        $words = preg_split('/\s+/u', trim($name)) ?: [];
        $words = array_slice($words, 0, 2);

        $masked = array_map(static function (string $word): string {
            $characters = preg_split('//u', $word, -1, PREG_SPLIT_NO_EMPTY) ?: [];

            if ($characters === []) {
                return '';
            }

            return $characters[0].str_repeat('*', max(1, count($characters) - 1));
        }, $words);

        return implode(' ', array_filter($masked, static fn (string $part): bool => $part !== ''));
    }
}
