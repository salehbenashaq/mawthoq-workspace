<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Exceptions\DomainRuleException;
use App\Models\Transaction;
use App\Services\TransactionService;
use Illuminate\Console\Command;
use Throwable;

/**
 * Chapter 17.1: the scheduler that finalises every holding window that has
 * expired. Safe to run concurrently: each transaction is locked and the
 * service refuses to complete a sale twice.
 */
final class CompleteExpiredTransactions extends Command
{
    protected $signature = 'transactions:complete-expired {--limit=200 : Maximum sales per run}';

    protected $description = 'Complete ownership transfers whose holding window has expired';

    public function handle(TransactionService $transactions): int
    {
        $limit = max(1, (int) $this->option('limit'));

        $completed = 0;
        $skipped = 0;

        Transaction::query()
            ->dueForCompletion()
            ->orderBy('holding_expires_at')
            ->limit($limit)
            ->get()
            ->each(function (Transaction $transaction) use ($transactions, &$completed, &$skipped): void {
                try {
                    $before = $transaction->status;
                    $after = $transactions->complete($transaction, automatic: true);

                    if ($before !== $after->status) {
                        $completed++;
                    }
                } catch (DomainRuleException $exception) {
                    // A theft report landed during the window: the sale must
                    // stay pending and the authority must step in.
                    $skipped++;
                    $this->warn("Transaction #{$transaction->getKey()} blocked: {$exception->getMessage()}");
                } catch (Throwable $exception) {
                    $skipped++;
                    report($exception);
                    $this->error("Transaction #{$transaction->getKey()} failed: {$exception->getMessage()}");
                }
            });

        $this->info("Completed {$completed} transfer(s), skipped {$skipped}.");

        return self::SUCCESS;
    }
}
