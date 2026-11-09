<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\StoreTransactionRequest;
use App\Http\Resources\TransactionResource;
use App\Models\Device;
use App\Models\Transaction;
use App\Services\TransactionService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Symfony\Component\HttpFoundation\Response;

/**
 * Chapter 15.4: seller-initiated sale with a mandatory holding window.
 */
final class TransactionController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $user = $request->user();

        $query = Transaction::query()->with('device');

        // Chapter 7: the seller's sale history and the buyer's purchases are
        // separate lists; both include sales where the account is the buyer.
        $role = $request->query('role');

        if ($role === 'purchases') {
            $query->where('buyer_id', $user->getKey());
        } elseif ($role === 'all') {
            $query->where(fn ($builder) => $builder
                ->where('seller_id', $user->getKey())
                ->orWhere('buyer_id', $user->getKey()));
        } else {
            $query->where('seller_id', $user->getKey());
        }

        return TransactionResource::collection(
            $query->when(
                $request->query('status'),
                fn ($builder, $status) => $builder->where('status', $status)
            )->latest()->paginate(20)
        );
    }

    public function store(StoreTransactionRequest $request, TransactionService $transactions): JsonResponse
    {
        $data = $request->validated();

        $transaction = $transactions->initiate(
            $request->user(),
            Device::query()->findOrFail($data['device_id']),
            $data
        );

        return (new TransactionResource($transaction))
            ->response()
            ->setStatusCode(Response::HTTP_CREATED);
    }

    public function show(Transaction $transaction): TransactionResource
    {
        $this->authorize('view', $transaction);

        return new TransactionResource($transaction->load('device'));
    }

    public function cancel(Request $request, Transaction $transaction, TransactionService $transactions): TransactionResource
    {
        $this->authorize('cancel', $transaction);

        $data = $request->validate([
            'reason' => ['nullable', 'string', 'max:500'],
        ]);

        return new TransactionResource(
            $transactions->cancel($transaction, $request->user(), $data['reason'] ?? null)
        );
    }
}
