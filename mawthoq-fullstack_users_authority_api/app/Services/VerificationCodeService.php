<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\User;
use App\Models\VerificationCode;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

/**
 * One service for both login verification and password-reset verification.
 * Codes are six digits, expire after ten minutes, are stored hashed, and allow
 * only five failed attempts before a new code must be requested.
 */
final class VerificationCodeService
{
    public const CODE_TTL_MINUTES = 10;

    public const MAX_ATTEMPTS = 5;

    /**
     * Invalidate older unconsumed codes and issue a new one.
     *
     * @return array{code: string, challenge: VerificationCode}
     */
    public function issue(User $user, string $purpose): array
    {
        $code = (string) random_int(100000, 999999);

        $challenge = DB::transaction(function () use ($user, $purpose, $code): VerificationCode {
            // Registration codes stay valid until they expire, so a code from
            // an earlier email still works after the user requests a resend.
            if ($purpose !== VerificationCode::PURPOSE_REGISTRATION) {
                VerificationCode::query()
                    ->where('user_id', $user->getKey())
                    ->where('purpose', $purpose)
                    ->whereNull('consumed_at')
                    ->update(['consumed_at' => now()]);
            }

            return VerificationCode::query()->create([
                'user_id' => $user->getKey(),
                'email' => $user->email,
                'purpose' => $purpose,
                'code_hash' => Hash::make($code),
                'expires_at' => now()->addMinutes(self::CODE_TTL_MINUTES),
            ]);
        });

        return ['code' => $code, 'challenge' => $challenge];
    }

    /**
     * Verify the newest active code for this address and purpose.
     */
    public function verify(User $user, string $purpose, string $code): VerificationCode
    {
        $challenges = VerificationCode::query()
            ->where('user_id', $user->getKey())
            ->where('purpose', $purpose)
            ->whereNull('consumed_at')
            ->latest('id')
            ->get();

        if ($challenges->isEmpty()) {
            throw ValidationException::withMessages([
                'code' => 'الرمز غير صالح أو انتهت صلاحيته. اطلب رمزاً جديداً.',
            ]);
        }

        foreach ($challenges as $challenge) {
            if ($challenge->isExpired()) {
                $challenge->forceFill(['consumed_at' => now()])->save();
            }
        }

        $active = $challenges->filter(
            static fn (VerificationCode $challenge): bool => $challenge->consumed_at === null
                && ! $challenge->isExpired()
        );

        if ($active->isEmpty()) {
            throw ValidationException::withMessages([
                'code' => 'انتهت صلاحية الرمز. اطلب رمزاً جديداً.',
            ]);
        }

        $usable = $active->filter(
            static fn (VerificationCode $challenge): bool => $challenge->attempts < self::MAX_ATTEMPTS
        );

        if ($usable->isEmpty()) {
            throw ValidationException::withMessages([
                'code' => 'تجاوزت عدد المحاولات. اطلب رمزاً جديداً.',
            ]);
        }

        $challenge = $usable->first(
            static fn (VerificationCode $candidate): bool => Hash::check($code, $candidate->code_hash)
        );

        if ($challenge === null) {
            foreach ($active as $candidate) {
                $candidate->increment('attempts');
            }

            throw ValidationException::withMessages([
                'code' => 'رمز التحقق غير صحيح.',
            ]);
        }

        foreach ($active as $candidate) {
            $candidate->forceFill(['consumed_at' => now()])->save();
        }

        if ($user->email_verified_at === null) {
            $user->forceFill(['email_verified_at' => now()])->save();
        }

        return $challenge;
    }
}
