<?php

declare(strict_types=1);

namespace App\Enums;

use App\Enums\Concerns\HasValues;

enum TheftReportStatus: string
{
    use HasValues;

    case Active = 'active';

    case Resolved = 'resolved';

    case Rejected = 'rejected';

    public function isOpen(): bool
    {
        return $this === self::Active;
    }
}
