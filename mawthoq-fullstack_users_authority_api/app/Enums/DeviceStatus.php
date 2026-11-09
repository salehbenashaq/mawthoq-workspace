<?php

declare(strict_types=1);

namespace App\Enums;

use App\Enums\Concerns\HasValues;

enum DeviceStatus: string
{
    use HasValues;

    case Clean = 'clean';

    case Stolen = 'stolen';

    case PendingTransfer = 'pending_transfer';
}
