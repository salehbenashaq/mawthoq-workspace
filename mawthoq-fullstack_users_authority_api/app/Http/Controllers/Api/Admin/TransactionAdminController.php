<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Admin\ResolveDisputeRequest;
use App\Http\Resources\TransactionResource;
use App\Models\Transaction;
use App\Services\TransactionService;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

/**
 * Chapter 12.2 + 15.8: the authority reviews sales and resolves disputes.
 */
final class TransactionAdminController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $query = Transaction::query()->with('device');

        if ($status = $request->query('status')) {
            $query->where('status', $status);
        }

        return TransactionResource::collection($query->latest()->paginate(25));
    }

    public function dispute(Transaction $transaction, TransactionService $transactions)
    {
        return new TransactionResource(
            $transactions->dispute($transaction, request()->user())
        );
    }

    public function resolveDispute(
        ResolveDisputeRequest $request,
        Transaction $transaction,
        TransactionService $transactions
    ) {
        $data = $request->validated();

        return new TransactionResource(
            $transactions->resolveDispute(
                $transaction,
                $request->user(),
                $data['outcome'],
                $data['notes'] ?? null
            )
        );
    }
}
