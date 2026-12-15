<?php

declare(strict_types=1);

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin \App\Models\DeviceOwnershipHistory
 */
final class OwnershipHistoryResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $viewer = $request->user();
        $maySeeIdentity = $viewer !== null
            && ($viewer->isAuthorityAdmin() || $viewer->getKey() === $this->owner_id);

        return [
            'id' => $this->id,
            'owner_full_name' => $this->owner_full_name,
            // A current owner must not learn a previous owner's identity number.
            'owner_national_id_or_passport' => $this->when(
                $maySeeIdentity,
                $this->owner_national_id_or_passport
            ),
            'transaction_id' => $this->transaction_id,
            'started_at' => $this->started_at?->toIso8601String(),
            'ended_at' => $this->ended_at?->toIso8601String(),
        ];
    }
}
