<?php

declare(strict_types=1);

namespace App\Enums;

use App\Enums\Concerns\HasValues;

enum TransactionStatus: string
{
    use HasValues;

    case Pending = 'pending';

    case Completed = 'completed';

    case Cancelled = 'cancelled';

    case Disputed = 'disputed';

    /**
     * Statuses that keep a device blocked from any new sale.
     *
     * @return array<int, self>
     */
    public static function blocking(): array
    {
        return [self::Pending, self::Disputed];
    }

    public function blocksNewSale(): bool
    {
        return in_array($this, self::blocking(), true);
    }
}
