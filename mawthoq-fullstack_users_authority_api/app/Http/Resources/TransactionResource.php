<?php

declare(strict_types=1);

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin \App\Models\Transaction
 */
final class TransactionResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $viewer = $request->user();
        $maySeeIdentity = $viewer !== null
            && ($viewer->isAuthorityAdmin() || $viewer->getKey() === $this->seller_id);

        return [
            'id' => $this->id,
            'status' => $this->status->value,
            'device' => new DeviceResource($this->whenLoaded('device')),
            'buyer_full_name' => $this->buyer_full_name,
            'buyer_phone' => $this->buyer_phone,
            // Chapter 16.4: the buyer's identity number is only visible to the
            // seller and the authority.
            'buyer_national_id_or_passport' => $this->when($maySeeIdentity, $this->buyer_national_id_or_passport),
            'sale_price' => $this->sale_price,
            'holding_hours' => $this->holding_hours,
            'holding_expires_at' => $this->holding_expires_at?->toIso8601String(),
            'completed_at' => $this->completed_at?->toIso8601String(),
            'cancelled_at' => $this->cancelled_at?->toIso8601String(),
            'cancellation_reason' => $this->cancellation_reason,
            'disputed_at' => $this->disputed_at?->toIso8601String(),
            'created_at' => $this->created_at?->toIso8601String(),
        ];
    }
}
