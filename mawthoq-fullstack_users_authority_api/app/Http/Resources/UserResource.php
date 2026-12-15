<?php

declare(strict_types=1);

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin \App\Models\User
 */
final class UserResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'full_name' => $this->full_name,
            'email' => $this->email,
            'phone_number' => $this->phone_number,
            'user_type' => $this->user_type->value,
            // Verification is the identity decision, not the copied flag.
            'is_verified' => $this->isIdentityVerified(),
            'identity_status' => $this->identity_status?->value ?? 'unsubmitted',
            'identity_document_type' => $this->identity_document_type,
            // The full number never leaves the server through the API.
            'national_id_masked' => $this->national_id_or_passport === null
                ? null
                : str_repeat('*', max(0, strlen($this->national_id_or_passport) - 4))
                    .substr($this->national_id_or_passport, -4),
            'shop' => new ShopResource($this->whenLoaded('shop')),
            'created_at' => $this->created_at?->toIso8601String(),
        ];
    }
}
