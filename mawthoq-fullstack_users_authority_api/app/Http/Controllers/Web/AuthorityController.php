<?php

declare(strict_types=1);

namespace App\Http\Controllers\Web;

use App\Enums\DeviceStatus;
use App\Enums\IdentityStatus;
use App\Enums\ShopVerificationStatus;
use App\Enums\TheftReportStatus;
use App\Enums\TransactionStatus;
use App\Exceptions\DomainRuleException;
use App\Http\Controllers\Controller;
use App\Models\Device;
use App\Models\DeviceIdentifier;
use App\Models\Setting;
use App\Models\Shop;
use App\Models\TheftReport;
use App\Models\Transaction;
use App\Models\User;
use App\Services\AuditLogger;
use App\Services\IdentityVerificationService;
use App\Services\TheftReportService;
use App\Services\TransactionService;
use App\Support\Imei;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

/**
 * Chapter 12: one operational screen for the authority — shops awaiting
 * review, theft reports, disputed sales, accounts and platform counters.
 */
final class AuthorityController extends Controller
{
    /**
     * Chapter 12.1 + 15.8: the authority can pull any device record by IMEI
     * from the web instead of calling the API by hand.
     */
    public function device(Request $request): View
    {
        $raw = trim((string) $request->query('imei', ''));
        $normalized = Imei::normalize($raw);
        $searched = $raw !== '';
        $error = null;
        $device = null;

        if ($searched) {
            if (! Imei::isValid($normalized)) {
                $error = 'رقم IMEI غير صالح. أدخل 15 رقماً.';
            } else {
                $identifier = DeviceIdentifier::query()
                    ->with(['device.owner', 'device.activeTheftReport'])
                    ->where('identifier_value', $normalized)
                    ->first();

                if ($identifier?->device === null) {
                    $error = 'الجهاز غير مسجل في المنصة.';
                } else {
                    $device = $identifier->device;
                    $device->load([
                        'identifiers',
                        'ownershipHistory.transaction',
                        'transactions',
                        'theftReports',
                    ]);
                }
            }
        }

        return view('authority-device', [
            'raw' => $raw,
            'normalized' => $normalized,
            'searched' => $searched,
            'error' => $error,
            'device' => $device,
        ]);
    }

    public function index(): View
    {
        return view('authority', [
            'stats' => [
                'users' => User::query()->count(),
                // Verification is granted only by an approved identity review,
                // so the count follows the identity decision itself.
                'users_verified' => User::query()
                    ->where('identity_status', IdentityStatus::Verified->value)
                    ->count(),
                'users_identity_pending' => User::query()
                    ->where('identity_status', IdentityStatus::Pending->value)
                    ->count(),
                'devices' => Device::query()->count(),
                'stolen' => Device::query()->where('status', DeviceStatus::Stolen->value)->count(),
                'pending' => Transaction::query()->where('status', TransactionStatus::Pending->value)->count(),
                'disputed' => Transaction::query()->where('status', TransactionStatus::Disputed->value)->count(),
                'identity_pending' => User::query()
                    ->where('identity_status', IdentityStatus::Pending->value)
                    ->count(),
                'holding_hours' => Setting::holdingHours(),
            ],
            'identities' => User::query()
                ->where('identity_status', IdentityStatus::Pending->value)
                ->whereNotNull('id_document_path')
                ->latest('identity_submitted_at')
                ->limit(10)
                ->get(),
            // Chapter 4.1: the reviewer must be able to see what was already
            // decided, by whom, and the reason written for the account holder.
            'identityDecisions' => User::query()
                ->with('identityReviewer')
                ->whereNotNull('identity_reviewed_at')
                ->latest('identity_reviewed_at')
                ->limit(6)
                ->get(),
            'shops' => Shop::query()
                ->with('user')
                ->where('verification_status', ShopVerificationStatus::Pending->value)
                ->latest()
                ->limit(10)
                ->get(),
            'reports' => TheftReport::query()
                ->with('device')
                ->where('status', TheftReportStatus::Active->value)
                ->latest()
                ->limit(10)
                ->get(),
            'transactions' => Transaction::query()
                ->with('device')
                ->whereIn('status', [
                    TransactionStatus::Pending->value,
                    TransactionStatus::Disputed->value,
                ])
                ->latest()
                ->limit(10)
                ->get(),
            'accounts' => User::query()->latest()->limit(10)->get(),
        ]);
    }

    public function reviewShop(Request $request, Shop $shop, AuditLogger $auditLogger): RedirectResponse
    {
        $data = $request->validate([
            'decision' => ['required', Rule::in(['approved', 'rejected'])],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        $decision = $data['decision'] === 'approved'
            ? ShopVerificationStatus::Approved
            : ShopVerificationStatus::Rejected;

        $previous = $shop->verification_status;

        $shop->update([
            'verification_status' => $decision,
            'reviewed_by' => $request->user()->getKey(),
            'reviewed_at' => now(),
            'review_notes' => $data['notes'] ?? null,
        ]);

        $auditLogger->log(
            $request->user(),
            'shop.'.$data['decision'],
            $shop,
            ['verification_status' => $previous->value],
            ['verification_status' => $decision->value, 'notes' => $data['notes'] ?? null]
        );

        return back()->with('status', 'تم تحديث حالة ملف المحل.');
    }

    public function resolveTheft(
        Request $request,
        TheftReport $theftReport,
        TheftReportService $reports
    ): RedirectResponse {
        $data = $request->validate([
            'decision' => ['required', Rule::in(['resolved', 'rejected'])],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        try {
            $reports->resolve($request->user(), $theftReport, $data['decision'], $data['notes'] ?? null);
        } catch (ValidationException|DomainRuleException $exception) {
            return back()->withErrors(['decision' => $exception->getMessage()]);
        }

        return back()->with('status', 'تم تحديث بلاغ السرقة.');
    }

    public function openDispute(
        Request $request,
        Transaction $transaction,
        TransactionService $transactions
    ): RedirectResponse {
        try {
            $transactions->dispute($transaction, $request->user());
        } catch (ValidationException|DomainRuleException $exception) {
            return back()->withErrors(['transaction' => $exception->getMessage()]);
        }

        return back()->with('status', 'تم فتح نزاع على المعاملة.');
    }

    public function resolveDispute(
        Request $request,
        Transaction $transaction,
        TransactionService $transactions
    ): RedirectResponse {
        $data = $request->validate([
            'outcome' => ['required', Rule::in(['completed', 'cancelled'])],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        try {
            $transactions->resolveDispute(
                $transaction,
                $request->user(),
                $data['outcome'],
                $data['notes'] ?? null
            );
        } catch (ValidationException|DomainRuleException $exception) {
            return back()->withErrors(['transaction' => $exception->getMessage()]);
        }

        return back()->with('status', 'تمت معالجة النزاع.');
    }

    /**
     * Chapter 4.1: the reviewer compares the typed number with the uploaded
     * document. Approval is impossible without explicitly confirming the
     * match, so a mismatched document cannot slip through.
     */
    public function reviewIdentity(
        Request $request,
        User $user,
        IdentityVerificationService $identities
    ): RedirectResponse {
        $data = $request->validate([
            'decision' => ['required', Rule::in(['approved', 'rejected'])],
            'number_matches' => ['nullable', 'boolean'],
            'notes' => ['required_if:decision,rejected', 'nullable', 'string', 'max:300'],
        ], [
            'notes.required_if' => 'اكتب سبب الرفض ليصل إلى صاحب الحساب في مكان التوثيق.',
        ]);

        try {
            $identities->review(
                $user,
                $request->user(),
                (string) $data['decision'],
                $request->boolean('number_matches'),
                $data['notes'] ?? null
            );
        } catch (ValidationException $exception) {
            return back()->withErrors($exception->errors());
        }

        return back()->with('status', 'تم تحديث حالة توثيق الهوية.');
    }
}
