<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\DeviceIdentifierType;
use App\Enums\DeviceStatus;
use App\Enums\TheftReportStatus;
use App\Enums\TransactionStatus;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

/**
 * Chapter 13.2 + 18: a registered device and its lifecycle state.
 */
final class Device extends Model
{
    use HasFactory;

    /**
     * @var array<int, string>
     */
    protected $fillable = [
        'brand',
        'model',
        'color',
        'current_owner_id',
        'status',
    ];

    /**
     * @var array<string, string>
     */
    protected $casts = [
        'status' => DeviceStatus::class,
    ];

    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'current_owner_id');
    }

    public function identifiers(): HasMany
    {
        return $this->hasMany(DeviceIdentifier::class);
    }

    /**
     * The IMEI1 identifier, used as the device's primary lookup value.
     */
    public function primaryIdentifier(): HasOne
    {
        return $this->hasOne(DeviceIdentifier::class)
            ->where('identifier_type', DeviceIdentifierType::Imei1->value);
    }

    public function transactions(): HasMany
    {
        return $this->hasMany(Transaction::class);
    }

    public function ownershipHistory(): HasMany
    {
        return $this->hasMany(DeviceOwnershipHistory::class)->orderBy('started_at');
    }

    /**
     * The ownership entry that is still open (no ended_at).
     */
    public function currentOwnership(): HasOne
    {
        return $this->hasOne(DeviceOwnershipHistory::class)
            ->whereNull('ended_at')
            ->latestOfMany();
    }

    public function theftReports(): HasMany
    {
        return $this->hasMany(TheftReport::class);
    }

    public function activeTheftReport(): HasOne
    {
        return $this->hasOne(TheftReport::class)
            ->where('status', TheftReportStatus::Active->value)
            ->latestOfMany();
    }

    /**
     * A pending or disputed transaction; either one blocks a new sale.
     */
    public function activeTransaction(): HasOne
    {
        return $this->hasOne(Transaction::class)
            ->whereIn('status', TransactionStatus::valuesOf(TransactionStatus::blocking()))
            ->latestOfMany();
    }

    public function hasActiveTheftReport(): bool
    {
        return $this->theftReports()
            ->where('status', TheftReportStatus::Active->value)
            ->exists();
    }

    public function hasBlockingTransaction(): bool
    {
        return $this->transactions()
            ->whereIn('status', TransactionStatus::valuesOf(TransactionStatus::blocking()))
            ->exists();
    }

    public function scopeClean(Builder $query): Builder
    {
        return $query->where('status', DeviceStatus::Clean->value);
    }

    public function scopeStolen(Builder $query): Builder
    {
        return $query->where('status', DeviceStatus::Stolen->value);
    }
}
