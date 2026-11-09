<?php

declare(strict_types=1);

namespace App\Enums;

use App\Enums\Concerns\HasValues;

enum DeviceIdentifierType: string
{
    use HasValues;

    case Imei1 = 'imei1';

    case Imei2 = 'imei2';
}
