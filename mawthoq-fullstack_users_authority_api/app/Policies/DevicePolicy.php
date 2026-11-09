<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\Device;
use App\Models\User;

/**
 * Chapter 23 (rules 12 and 14): a user only ever reaches their own devices;
 * authority users may review any device.
 */
final class DevicePolicy
{
    public function view(User $user, Device $device): bool
    {
        return $user->isAuthorityAdmin() || $device->current_owner_id === $user->id;
    }

    public function viewHistory(User $user, Device $device): bool
    {
        return $this->view($user, $device);
    }
}
