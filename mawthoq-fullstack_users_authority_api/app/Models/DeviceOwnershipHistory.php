<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Chapter 13.5 + 14: the ownership timeline. Rows are append-only; closing an
 * ownership period sets ended_at and never deletes history.
 */
final class DeviceOwnershipHistory extends Model
{
    use HasFactory;

    protected $table = 'device_ownership_history';

    /**
     * @var array<int, string>
     */
    protected $fillable = [
        'device_id',
        'owner_id',
        'owner_full_name',
        'owner_national_id_or_passport',
        'transaction_id',
        'started_at',
        'ended_at',
    ];

    /**
     * @var array<string, string>
     */
    protected $casts = [
        'started_at' => 'datetime',
        'ended_at' => 'datetime',
    ];

    public function device(): BelongsTo
    {
        return $this->belongsTo(Device::class);
    }

    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    public function transaction(): BelongsTo
    {
        return $this->belongsTo(Transaction::class);
    }

    public function scopeOpen(Builder $query): Builder
    {
        return $query->whereNull('ended_at');
    }
}
