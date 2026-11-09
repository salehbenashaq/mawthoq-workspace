<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\DeviceIdentifierType;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Chapter 13.3: IMEI1 / IMEI2 values. identifier_value is globally unique.
 */
final class DeviceIdentifier extends Model
{
    use HasFactory;

    /**
     * @var array<int, string>
     */
    protected $fillable = [
        'device_id',
        'identifier_type',
        'identifier_value',
    ];

    /**
     * @var array<string, string>
     */
    protected $casts = [
        'identifier_type' => DeviceIdentifierType::class,
    ];

    public function device(): BelongsTo
    {
        return $this->belongsTo(Device::class);
    }
}
