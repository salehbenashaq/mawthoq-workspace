<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\Transaction;
use App\Models\User;

final class TransactionPolicy
{
    public function view(User $user, Transaction $transaction): bool
    {
        return $user->isAuthorityAdmin()
            || $transaction->seller_id === $user->getKey()
            || $transaction->buyer_id === $user->getKey();
    }

    public function cancel(User $user, Transaction $transaction): bool
    {
        return $transaction->status->value === 'pending'
            && $transaction->seller_id === $user->getKey();
    }
}
