<?php

declare(strict_types=1);

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Mail\VerificationCodeMail;
use App\Models\User;
use App\Models\VerificationCode;
use App\Services\VerificationCodeService;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password as PasswordRule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Throwable;

final class PasswordResetController extends Controller
{
    public function create(): View
    {
        return view('auth.forgot-password');
    }

    /**
     * Send a six-digit reset code. Existing and unknown addresses receive the
     * same response so this form cannot reveal registered accounts.
     */
    public function store(Request $request, VerificationCodeService $codes): RedirectResponse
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
                report($exception);
            }
        }

        return redirect()
            ->route('password.reset', ['email' => $email])
            ->with('status', 'إذا كان البريد مسجلاً في موثوق، فسيصلك رمز تحقق مكوّن من 6 أرقام خلال دقائق.');
    }

    public function edit(Request $request): View
    {
        return view('auth.reset-password', [
            'email' => (string) $request->query('email', ''),
        ]);
    }

    /**
     * The old link-based route stays harmless: it simply opens the code form.
     */
    public function legacy(Request $request, string $token): RedirectResponse
    {
        return redirect()->route('password.reset', [
            'email' => (string) $request->query('email', ''),
        ]);
    }

    public function update(Request $request, VerificationCodeService $codes): RedirectResponse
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

        // A reset also ends any API sessions that may be active on other devices.
        $user->tokens()->delete();

        event(new PasswordReset($user));

        return redirect()
            ->route('login')
            ->with('status', 'تم تغيير كلمة المرور بنجاح. سجّل الدخول بكلمة المرور الجديدة.');
    }
}
