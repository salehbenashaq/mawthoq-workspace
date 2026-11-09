<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;

/**
 * Chapter 13.7 + 16.5: central place to record security-relevant actions so
 * every module writes the same shape of audit entry.
 */
final class AuditLogger
{
    /**
     * @param  array<string, mixed>  $oldValues
     * @param  array<string, mixed>  $newValues
     */
    public function log(
        ?User $actor,
        string $action,
        ?Model $entity = null,
        array $oldValues = [],
        array $newValues = [],
        ?string $ipAddress = null
    ): AuditLog {
        return AuditLog::query()->create([
            'user_id' => $actor?->getKey(),
            'action' => $action,
            'entity_type' => $entity === null ? null : $entity::class,
            'entity_id' => $entity?->getKey(),
            'old_values' => $oldValues === [] ? null : $oldValues,
            'new_values' => $newValues === [] ? null : $newValues,
            'ip_address' => $ipAddress ?? $this->currentIp(),
        ]);
    }

    private function currentIp(): ?string
    {
        if (app()->runningInConsole()) {
            return null;
        }

        return request()->ip();
    }
}
