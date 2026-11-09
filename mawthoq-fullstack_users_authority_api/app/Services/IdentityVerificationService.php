<?php

declare(strict_types=1);

namespace App\Services;

use App\Enums\IdentityStatus;
use App\Models\AppNotification;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

/**
 * Chapter 4.1: the identity number is only trusted after a human compares it
 * with the uploaded document. Nothing here guesses: the reviewer either
 * confirms the match or the request is rejected with a reason.
 */
final class IdentityVerificationService
{
    public function __construct(private readonly AuditLogger $auditLogger)
    {
    }

    /**
     * Stores a (new) identity document and puts the account back in the queue.
     *
     * @param  array<string, mixed>  $data
     */
    public function submit(User $user, array $data, ?UploadedFile $document = null): User
    {
        if ($document === null) {
            return $user;
        }

        $previousPath = $user->id_document_path;

        $path = $document->store(
            (string) config('mawthoq.documents.identity'),
            'local'
        );

        $user->forceFill([
            'national_id_or_passport' => $data['national_id_or_passport'] ?? $user->national_id_or_passport,
            'identity_document_type' => $data['identity_document_type'] ?? 'national_id',
            'id_document_path' => $path,
            'identity_status' => IdentityStatus::Pending,
            'identity_submitted_at' => now(),
            'identity_reviewed_by' => null,
            'identity_reviewed_at' => null,
            'identity_review_notes' => null,
        ])->save();

        if ($previousPath !== null && $previousPath !== $path) {
            Storage::disk('local')->delete($previousPath);
        }

        $this->auditLogger->log(
            $user,
            'identity.submitted',
            $user,
            ['identity_status' => IdentityStatus::Unsubmitted->value],
            [
                'identity_status' => IdentityStatus::Pending->value,
                'identity_document_type' => $user->identity_document_type,
                'channel' => $data['channel'] ?? 'web',
            ]
        );

        AppNotification::send(
            $user,
            'account',
            'وصلت وثيقة الهوية',
            'تم استلام وثيقة الهوية، وسيتم مطابقة الرقم المدخل مع الصورة قبل اعتماد التوثيق.'
        );

        return $user;
    }

    /**
     * @param  'approved'|'rejected'  $decision
     */
    public function review(
        User $user,
        User $reviewer,
        string $decision,
        bool $numberMatches,
        ?string $notes = null
    ): User {
        if ($user->id_document_path === null) {
            throw ValidationException::withMessages([
                'decision' => 'لا توجد وثيقة هوية مرفقة لهذا الحساب.',
            ]);
        }

        if ($decision === 'approved' && ! $numberMatches) {
            throw ValidationException::withMessages([
                'number_matches' => 'لا يمكن اعتماد الهوية قبل التأكد من مطابقة الرقم المدخل لصورة الوثيقة.',
            ]);
        }

        $approved = $decision === 'approved' && $numberMatches;
        $status = $approved ? IdentityStatus::Verified : IdentityStatus::Rejected;
        $previous = $user->identity_status;

        $user->forceFill([
            'identity_status' => $status,
            'is_verified' => $approved,
            'identity_reviewed_by' => $reviewer->getKey(),
            'identity_reviewed_at' => now(),
            'identity_review_notes' => $notes,
        ])->save();

        $this->auditLogger->log(
            $reviewer,
            'identity.'.$status->value,
            $user,
            ['identity_status' => $previous->value],
            [
                'identity_status' => $status->value,
                'number_matches' => $numberMatches,
                'notes' => $notes,
            ]
        );

        AppNotification::send(
            $user,
            'account',
            $approved ? 'تم توثيق هويتك' : 'لم تُعتمد وثيقة الهوية',
            $approved
                ? 'أصبح حسابك موثّقاً ويمكنك الاستفادة من كل خدمات موثوق.'
                : 'لم تُعتمد الوثيقة: '.($notes ?? 'يرجى إعادة رفع صورة واضحة ومطابقة للرقم المدخل.')
        );

        return $user;
    }
}
