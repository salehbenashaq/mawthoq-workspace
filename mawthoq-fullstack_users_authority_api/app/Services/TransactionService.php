<?php

declare(strict_types=1);

namespace App\Services;

use App\Enums\DeviceStatus;
use App\Enums\TransactionStatus;
use App\Exceptions\DomainRuleException;
use App\Models\AppNotification;
use App\Models\Device;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

/**
 * Chapter 7 + 8: ownership transfer is seller-initiated, runs against a fixed
 * holding window, and only the automatic scheduler (or the authority, for a
 * disputed sale) may finalise it.
 */
final class TransactionService
{
    public function __construct(private readonly AuditLogger $auditLogger)
    {
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function initiate(User $seller, Device $device, array $data): Transaction
    {
        return DB::transaction(function () use ($seller, $device, $data): Transaction {
            $locked = Device::query()->lockForUpdate()->findOrFail($device->getKey());

            if ($locked->current_owner_id !== $seller->getKey()) {
                throw ValidationException::withMessages([
                    'device_id' => 'لا يمكنك بيع جهاز لا تملكه.',
                ]);
            }

            if ($locked->status === DeviceStatus::Stolen || $locked->hasActiveTheftReport()) {
                throw ValidationException::withMessages([
                    'device_id' => 'هذا الجهاز مسجل عليه بلاغ سرقة نشط ولا يمكن بيعه.',
                ]);
            }

            // Chapter 7.4: one active sale per device, and a disputed sale also
            // blocks any new attempt.
            if ($locked->hasBlockingTransaction()) {
                throw ValidationException::withMessages([
                    'device_id' => 'يوجد على هذا الجهاز معاملة بيع جارية أو نزاع قائم.',
                ]);
            }

            $hours = $this->holdingHours($data['holding_hours'] ?? null);

            $transaction = Transaction::query()->create([
                'device_id' => $locked->getKey(),
                'seller_id' => $seller->getKey(),
                'buyer_id' => null,
                'buyer_full_name' => (string) $data['buyer_full_name'],
                'buyer_national_id_or_passport' => (string) $data['buyer_national_id_or_passport'],
                'buyer_phone' => $data['buyer_phone'] ?? null,
                'sale_price' => $data['sale_price'] ?? null,
                'status' => TransactionStatus::Pending,
                'holding_hours' => $hours,
                'holding_expires_at' => now()->addHours($hours),
                'initiated_by' => $seller->getKey(),
            ]);

            $locked->update(['status' => DeviceStatus::PendingTransfer]);

            $this->auditLogger->log(
                $seller,
                'transaction.created',
                $transaction,
                [],
                [
                    'device_id' => $locked->getKey(),
                    'buyer_full_name' => $transaction->buyer_full_name,
                    'holding_hours' => $hours,
                ]
            );

            AppNotification::send(
                $seller,
                'transaction',
                'بدأت فترة التعليق',
                sprintf(
                    'تم تسجيل بيع جهازك لـ %s. سيُكتمل نقل الملكية تلقائياً بعد %d ساعة إذا لم يُسجَّل نزاع.',
                    $transaction->buyer_full_name,
                    $hours
                )
            );

            return $transaction->load('device');
        });
    }

    /**
     * Finalises the transfer: closes the seller's ownership period, opens the
     * buyer's, and marks the sale completed. Safe to call twice.
     */
    public function complete(Transaction $transaction, bool $automatic = false): Transaction
    {
        return DB::transaction(function () use ($transaction, $automatic): Transaction {
            $locked = Transaction::query()->lockForUpdate()->findOrFail($transaction->getKey());

            if (! in_array($locked->status, [TransactionStatus::Pending, TransactionStatus::Disputed], true)) {
                return $locked;
            }

            $device = Device::query()->lockForUpdate()->findOrFail($locked->device_id);

            // Chapter 9.3: a theft report raised during the holding window
            // stops the transfer instead of handing the device to a buyer.
            if ($device->hasActiveTheftReport()) {
                throw DomainRuleException::because(
                    'لا يمكن إتمام نقل الملكية لوجود بلاغ سرقة نشط على الجهاز.'
                );
            }

            $device->ownershipHistory()->whereNull('ended_at')->update(['ended_at' => now()]);

            $device->ownershipHistory()->create([
                'owner_id' => $locked->buyer_id,
                'owner_full_name' => $locked->buyer_full_name,
                'owner_national_id_or_passport' => $locked->buyer_national_id_or_passport,
                'transaction_id' => $locked->getKey(),
                'started_at' => now(),
            ]);

            $device->update([
                'current_owner_id' => $locked->buyer_id,
                'status' => DeviceStatus::Clean,
            ]);

            $locked->update([
                'status' => TransactionStatus::Completed,
                'completed_at' => now(),
            ]);

            $this->auditLogger->log(
                null,
                $automatic ? 'transaction.completed_automatically' : 'transaction.completed',
                $locked,
                ['status' => TransactionStatus::Pending->value],
                [
                    'status' => TransactionStatus::Completed->value,
                    'device_id' => $device->getKey(),
                    'buyer_full_name' => $locked->buyer_full_name,
                ]
            );

            AppNotification::send(
                $device->owner ?? User::query()->findOrFail($locked->seller_id),
                'transaction',
                'اكتمل نقل الملكية',
                sprintf(
                    'تم نقل ملكية الجهاز %s %s إلى %s بنجاح.',
                    $device->brand,
                    $device->model,
                    $locked->buyer_full_name
                )
            );

            return $locked;
        });
    }

    public function cancel(Transaction $transaction, User $actor, ?string $reason = null): Transaction
    {
        return DB::transaction(function () use ($transaction, $actor, $reason): Transaction {
            $locked = Transaction::query()->lockForUpdate()->findOrFail($transaction->getKey());

            if ($locked->status !== TransactionStatus::Pending) {
                throw ValidationException::withMessages([
                    'transaction' => 'لا يمكن إلغاء معاملة غير معلقة.',
                ]);
            }

            $locked->update([
                'status' => TransactionStatus::Cancelled,
                'cancelled_at' => now(),
                'cancellation_reason' => $reason,
            ]);

            $this->releaseDevice($locked);

            $this->auditLogger->log(
                $actor,
                'transaction.cancelled',
                $locked,
                ['status' => TransactionStatus::Pending->value],
                ['status' => TransactionStatus::Cancelled->value, 'reason' => $reason]
            );

            return $locked;
        });
    }

    /**
     * The authority opens a dispute during the holding window. The device stays
     * blocked (device status pending_transfer) until it is resolved.
     */
    public function dispute(Transaction $transaction, User $admin): Transaction
    {
        return DB::transaction(function () use ($transaction, $admin): Transaction {
            $locked = Transaction::query()->lockForUpdate()->findOrFail($transaction->getKey());

            if ($locked->status !== TransactionStatus::Pending) {
                throw ValidationException::withMessages([
                    'transaction' => 'لا يمكن فتح نزاع إلا على معاملة معلقة.',
                ]);
            }

            $locked->update([
                'status' => TransactionStatus::Disputed,
                'disputed_at' => now(),
            ]);

            $this->auditLogger->log(
                $admin,
                'transaction.disputed',
                $locked,
                ['status' => TransactionStatus::Pending->value],
                ['status' => TransactionStatus::Disputed->value]
            );

            AppNotification::send(
                User::query()->findOrFail($locked->seller_id),
                'transaction',
                'تم فتح نزاع على معاملة',
                'تم إيقاف معاملة بيع جهازك مؤقتاً بسبب نزاع، وستُراجع من الجهة المختصة.'
            );

            return $locked;
        });
    }

    public function resolveDispute(
        Transaction $transaction,
        User $admin,
        string $outcome,
        ?string $notes = null
    ): Transaction {
        return DB::transaction(function () use ($transaction, $admin, $outcome, $notes): Transaction {
            $locked = Transaction::query()->lockForUpdate()->findOrFail($transaction->getKey());

            if ($locked->status !== TransactionStatus::Disputed) {
                throw ValidationException::withMessages([
                    'transaction' => 'هذه المعاملة ليست قيد نزاع.',
                ]);
            }

            if ($outcome === 'completed') {
                return $this->complete($locked);
            }

            $locked->update([
                'status' => TransactionStatus::Cancelled,
                'cancelled_at' => now(),
                'cancellation_reason' => $notes ?? 'أُلغيت المعاملة بعد مراجعة النزاع.',
            ]);

            $this->releaseDevice($locked);

            $this->auditLogger->log(
                $admin,
                'transaction.dispute_resolved',
                $locked,
                ['status' => TransactionStatus::Disputed->value],
                ['status' => TransactionStatus::Cancelled->value, 'notes' => $notes]
            );

            return $locked;
        });
    }

    private function releaseDevice(Transaction $transaction): void
    {
        $device = Device::query()->find($transaction->device_id);

        if ($device === null) {
            return;
        }

        $device->update([
            'status' => $device->hasActiveTheftReport() ? DeviceStatus::Stolen : DeviceStatus::Clean,
        ]);
    }

    private function holdingHours(?int $requested): int
    {
        $min = (int) config('mawthoq.holding.min_hours');
        $max = (int) config('mawthoq.holding.max_hours');
        $default = \App\Models\Setting::holdingHours();

        if ($requested === null) {
            return $default;
        }

        return max($min, min($max, $requested));
    }
}
