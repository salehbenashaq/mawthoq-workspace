<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\ShopVerificationStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Chapter 4.3: commercial profile that stays pending until reviewed by the
 * authority.
 */
final class Shop extends Model
{
    use HasFactory;

    /**
     * @var array<int, string>
     */
    protected $fillable = [
        'user_id',
        'shop_name',
        'owner_name',
        'commercial_register_number',
        'phone',
        'email',
        'commercial_register_path',
        'verification_status',
        'reviewed_by',
        'reviewed_at',
        'review_notes',
    ];

    /**
     * @var array<string, string>
     */
    protected $casts = [
        'verification_status' => ShopVerificationStatus::class,
        'reviewed_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    public function isApproved(): bool
    {
        return $this->verification_status === ShopVerificationStatus::Approved;
    }
}
