<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\TheftReport;
use App\Models\User;

final class TheftReportPolicy
{
    public function view(User $user, TheftReport $report): bool
    {
        return $user->isAuthorityAdmin() || $report->reporter_id === $user->getKey();
    }
}
