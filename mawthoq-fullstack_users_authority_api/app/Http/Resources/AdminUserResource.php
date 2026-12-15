<?php

declare(strict_types=1);

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Authority-only projection of an account, including the identity number that
 * is required for verification and never exposed anywhere else.
 *
 * @mixin \App\Models\User
 */
final class AdminUserResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'full_name' => $this->full_name,
            'national_id_or_passport' => $this->national_id_or_passport,
            'email' => $this->email,
            'phone_number' => $this->phone_number,
            'user_type' => $this->user_type->value,
            // Derived from the identity decision so a stale flag can never be
            // reported as a verified account here.
            'is_verified' => $this->isIdentityVerified(),
            'shop' => new ShopResource($this->whenLoaded('shop')),
            'created_at' => $this->created_at?->toIso8601String(),
        ];
    }
}
