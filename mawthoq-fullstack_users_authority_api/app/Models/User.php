<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\IdentityStatus;
use App\Enums\UserType;
use App\Notifications\ResetPasswordNotification;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Sanctum\HasApiTokens;

/**
 * Chapter 3 + 13.1: one account table for individuals, shop owners and
 * authority users. The account type drives every authorisation decision.
 */
final class User extends Authenticatable
{
    use HasApiTokens;
    use HasFactory;
    use Notifiable;

    /**
     * @var array<int, string>
     */
    protected $fillable = [
        'full_name',
        'national_id_or_passport',
        'email',
        'password',
        'secondary_password',
        'phone_number',
        'user_type',
        'id_document_path',
        'identity_status',
        'identity_document_type',
        'identity_submitted_at',
        'identity_reviewed_by',
        'identity_reviewed_at',
        'identity_review_notes',
        'is_verified',
    ];

    /**
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'secondary_password',
        'remember_token',
    ];

    /**
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'last_login_at' => 'datetime',
        'password' => 'hashed',
        'secondary_password' => 'hashed',
        'user_type' => UserType::class,
        'identity_status' => IdentityStatus::class,
        'identity_submitted_at' => 'datetime',
        'identity_reviewed_at' => 'datetime',
        'is_verified' => 'boolean',
    ];

    /**
     * Devices currently owned by the user.
     */
    public function devices(): HasMany
    {
        return $this->hasMany(Device::class, 'current_owner_id');
    }

    /**
     * Commercial profile, only present for shop_owner accounts.
     */
    public function shop(): HasOne
    {
        return $this->hasOne(Shop::class);
    }

    /**
     * The authority account that approved or rejected the identity document.
     */
    public function identityReviewer(): BelongsTo
    {
        return $this->belongsTo(self::class, 'identity_reviewed_by');
    }

    public function sales(): HasMany
    {
        return $this->hasMany(Transaction::class, 'seller_id');
    }

    public function purchases(): HasMany
    {
        return $this->hasMany(Transaction::class, 'buyer_id');
    }

    public function initiatedTransactions(): HasMany
    {
        return $this->hasMany(Transaction::class, 'initiated_by');
    }

    public function theftReports(): HasMany
    {
        return $this->hasMany(TheftReport::class, 'reporter_id');
    }

    /**
     * Historical ownership entries (including entries for devices the user no
     * longer owns).
     */
    public function ownershipEntries(): HasMany
    {
        return $this->hasMany(DeviceOwnershipHistory::class, 'owner_id');
    }

    public function notifications(): HasMany
    {
        return $this->hasMany(AppNotification::class);
    }

    /**
     * Send the Arabic reset link instead of Laravel's default English email.
     */
    public function sendPasswordResetNotification($token)
    {
        $this->notify(new ResetPasswordNotification((string) $token));
    }

    public function isAuthorityAdmin(): bool
    {
        return $this->user_type->isAuthorityAdmin();
    }

    public function isIdentityVerified(): bool
    {
        return $this->identity_status === IdentityStatus::Verified;
    }

    public function isIdentityPending(): bool
    {
        return $this->identity_status === IdentityStatus::Pending;
    }

    public function isShopOwner(): bool
    {
        return $this->user_type === UserType::ShopOwner;
    }

    public function isIndividual(): bool
    {
        return $this->user_type === UserType::Individual;
    }

    /**
     * A shop account is only treated as verified once the authority has
     * approved its commercial profile.
     */
    public function hasVerifiedShop(): bool
    {
        return $this->shop?->isApproved() ?? false;
    }
}
