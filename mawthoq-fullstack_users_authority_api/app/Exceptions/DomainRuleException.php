<?php

declare(strict_types=1);

namespace App\Exceptions;

use RuntimeException;

/**
 * A business rule that the user cannot satisfy by changing input alone
 * (e.g. completing a transfer for a device under an active theft report).
 * Rendered as a 422 with an Arabic message, never as a 500.
 */
final class DomainRuleException extends RuntimeException
{
    public static function because(string $message): self
    {
        return new self($message);
    }
}
