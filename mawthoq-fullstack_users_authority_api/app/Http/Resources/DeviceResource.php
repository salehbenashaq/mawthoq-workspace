<?php

declare(strict_types=1);

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin \App\Models\Device
 */
final class DeviceResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'brand' => $this->brand,
            'model' => $this->model,
            'color' => $this->color,
            'status' => $this->status->value,
            'imeis' => $this->whenLoaded('identifiers', fn (): array => $this->identifiers
                ->map(fn ($identifier): array => [
                    'type' => $identifier->identifier_type->value,
                    'value' => $identifier->identifier_value,
                ])
                ->all()),
            'registered_at' => $this->created_at?->toIso8601String(),
        ];
    }
}
