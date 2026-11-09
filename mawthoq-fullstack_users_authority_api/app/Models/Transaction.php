<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\TransactionStatus;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Chapter 7 + 13.4: seller-initiated ownership transfer. The buyer's identity
 * is captured on the transaction, so no buyer account is required.
 */
final class Transaction extends Model
{
    use HasFactory;

    /**
     * @var array<int, string>
     */
    protected $fillable = [
        'device_id',
        'seller_id',
        'buyer_id',
        'buyer_full_name',
        'buyer_national_id_or_passport',
        'buyer_phone',
        'sale_price',
        'status',
        'holding_hours',
        'holding_expires_at',
        'contract_pdf_path',
        'completed_at',
        'cancelled_at',
        'cancellation_reason',
        'disputed_at',
        'initiated_by',
    ];

    /**
     * @var array<string, string>
     */
    protected $casts = [
        'status' => TransactionStatus::class,
        'sale_price' => 'decimal:2',
        'holding_expires_at' => 'datetime',
        'completed_at' => 'datetime',
        'cancelled_at' => 'datetime',
        'disputed_at' => 'datetime',
    ];

    public function device(): BelongsTo
    {
        return $this->belongsTo(Device::class);
    }

    public function seller(): BelongsTo
    {
        return $this->belongsTo(User::class, 'seller_id');
    }

    public function buyer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'buyer_id');
    }

    public function initiatedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'initiated_by');
    }

    public function ownershipHistory(): HasMany
    {
        return $this->hasMany(DeviceOwnershipHistory::class);
    }

    public function isExpired(): bool
    {
        return $this->holding_expires_at->isPast();
    }

    public function isFinal(): bool
    {
        return in_array(
            $this->status,
            [TransactionStatus::Completed, TransactionStatus::Cancelled],
            true
        );
    }

    /**
     * Transactions the scheduler must consider for automatic completion.
     */
    public function scopeDueForCompletion(Builder $query): Builder
    {
        return $query
            ->where('status', TransactionStatus::Pending->value)
            ->where('holding_expires_at', '<=', now());
    }
}
