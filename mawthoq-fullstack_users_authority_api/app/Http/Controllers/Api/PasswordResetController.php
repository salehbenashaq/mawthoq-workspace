<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Mail\VerificationCodeMail;
use App\Models\User;
use App\Models\VerificationCode;
use App\Services\VerificationCodeService;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password as PasswordRule;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpFoundation\Response;
use Throwable;

/**
 * Chapter 15.1: the mobile app requests a six-digit code and submits the code
 * with the new password. No token or reset link is ever returned to the app.
 */
final class PasswordResetController extends Controller
{
    public function send(Request $request, VerificationCodeService $codes): JsonResponse
    {
        $data = $request->validate([
            'email' => ['required', 'string', 'email'],
        ], [
            'email.required' => 'أدخل البريد الإلكتروني المرتبط بحسابك.',
            'email.email' => 'صيغة البريد الإلكتروني غير صحيحة.',
        ]);

        $email = mb_strtolower(trim($data['email']));
        $user = User::query()->where('email', $email)->first();

        if ($user !== null) {
            try {
                $issued = $codes->issue($user, VerificationCode::PURPOSE_PASSWORD_RESET);

                Mail::to($user->email)->send(new VerificationCodeMail(
                    $issued['code'],
                    VerificationCode::PURPOSE_PASSWORD_RESET,
                    $user->full_name,
                ));
            } catch (Throwable $exception) {
                // Keep the response identical for known and unknown addresses.
                report($exception);
            }
        }

        return response()->json([
            'message' => 'إذا كان البريد مسجلاً في موثوق، فسيصلك رمز تحقق مكوّن من 6 أرقام خلال دقائق.',
        ]);
    }

    public function reset(Request $request, VerificationCodeService $codes): JsonResponse
    {
        $data = $request->validate([
            'email' => ['required', 'string', 'email'],
            'code' => ['required', 'digits:6'],
            'password' => ['required', 'string', 'confirmed', PasswordRule::min(8)],
        ], [
            'email.required' => 'البريد الإلكتروني مطلوب.',
            'email.email' => 'صيغة البريد الإلكتروني غير صحيحة.',
            'code.required' => 'أدخل رمز التحقق المرسل إلى بريدك.',
            'code.digits' => 'رمز التحقق يجب أن يكون 6 أرقام.',
            'password.required' => 'أدخل كلمة المرور الجديدة.',
            'password.confirmed' => 'كلمتا المرور غير متطابقتين.',
            'password.min' => 'كلمة المرور 8 أحرف على الأقل.',
        ]);

        $email = mb_strtolower(trim($data['email']));
        $user = User::query()->where('email', $email)->first();

        if ($user === null) {
            throw ValidationException::withMessages([
                'code' => 'الرمز غير صالح أو انتهت صلاحيته. اطلب رمزاً جديداً.',
            ]);
        }

        $codes->verify($user, VerificationCode::PURPOSE_PASSWORD_RESET, (string) $data['code']);

        $user->forceFill([
            'password' => $data['password'],
            'remember_token' => Str::random(60),
        ])->save();

        // A reset ends every API session, including the current phone.
        $user->tokens()->delete();

        event(new PasswordReset($user));

        return response()->json([
            'message' => 'تم تغيير كلمة المرور بنجاح. سجّل الدخول بكلمة المرور الجديدة.',
        ]);
    }
}
