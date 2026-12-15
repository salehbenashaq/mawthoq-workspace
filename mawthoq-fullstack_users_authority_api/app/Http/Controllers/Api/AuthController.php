<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\LoginRequest;
use App\Http\Requests\Api\RegisterRequest;
use App\Http\Resources\UserResource;
use App\Mail\VerificationCodeMail;
use App\Models\User;
use App\Models\VerificationCode;
use App\Services\RegistrationService;
use App\Services\VerificationCodeService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpFoundation\Response as HttpResponse;
use Throwable;

/**
 * Chapter 15.1: authentication endpoints shared by the Flutter app and the
 * website.
 */
final class AuthController extends Controller
{
    public function register(
        RegisterRequest $request,
        RegistrationService $registrations,
        VerificationCodeService $codes
    ): JsonResponse {
        $data = $request->validated();
        $shopFiles = $request->file('shop');

        $user = $registrations->register(
            $data,
            $request->file('id_document'),
            is_array($shopFiles) ? ($shopFiles['commercial_register_document'] ?? null) : null
        );

        $issued = $codes->issue($user, VerificationCode::PURPOSE_REGISTRATION);

        try {
            Mail::to($user->email)->send(new VerificationCodeMail(
                $issued['code'],
                VerificationCode::PURPOSE_REGISTRATION,
                $user->full_name,
            ));
        } catch (Throwable $exception) {
            report($exception);

            return response()->json([
                'message' => 'تم إنشاء الحساب لكن تعذر إرسال رمز التحقق. استخدم إعادة الإرسال من صفحة التحقق.',
            ], HttpResponse::HTTP_SERVICE_UNAVAILABLE);
        }

        return response()->json([
            'data' => [
                'challenge_id' => $issued['challenge']->getKey(),
                'email' => $user->email,
                'expires_in' => VerificationCodeService::CODE_TTL_MINUTES * 60,
                'message' => 'تم إنشاء الحساب. أدخل رمز التحقق المرسل إلى بريدك.',
            ],
        ], HttpResponse::HTTP_CREATED);
    }

    public function verifyRegistration(Request $request, VerificationCodeService $codes): JsonResponse
    {
        $data = $request->validate([
            'challenge_id' => ['required', 'integer'],
            'code' => ['required', 'digits:6'],
            'device_name' => ['nullable', 'string', 'max:100'],
        ], [
            'challenge_id.required' => 'معرّف جلسة التحقق مطلوب.',
            'code.required' => 'أدخل رمز التحقق المرسل إلى بريدك.',
            'code.digits' => 'رمز التحقق يجب أن يكون 6 أرقام.',
        ]);

        $challenge = VerificationCode::query()
            ->whereKey($data['challenge_id'])
            ->where('purpose', VerificationCode::PURPOSE_REGISTRATION)
            ->first();

        if ($challenge === null || $challenge->isConsumed()) {
            throw ValidationException::withMessages([
                'challenge_id' => 'انتهت جلسة التحقق. أعد التسجيل أو اطلب رمزاً جديداً.',
            ]);
        }

        $user = $challenge->user;

        if ($user === null) {
            throw ValidationException::withMessages([
                'challenge_id' => 'انتهت جلسة التحقق. أعد التسجيل أو اطلب رمزاً جديداً.',
            ]);
        }

        $codes->verify($user, VerificationCode::PURPOSE_REGISTRATION, (string) $data['code']);

        $user->forceFill(['last_login_at' => now()])->save();
        $token = $user->createToken($this->deviceName($request))->plainTextToken;

        return response()->json([
            'data' => [
                'user' => new UserResource($user->load('shop')),
                'token' => $token,
                'first_login' => true,
            ],
        ]);
    }

    /**
     * A verified account signs in directly. An unverified new account gets a
     * registration challenge and never receives a token from this endpoint.
     */
    public function login(LoginRequest $request, VerificationCodeService $codes): JsonResponse
    {
        $credentials = $request->validated();
        $email = mb_strtolower(trim((string) $credentials['email']));

        $user = User::query()->where('email', $email)->first();

        if ($user === null || ! Hash::check($credentials['password'], $user->password)) {
            return response()->json([
                'message' => 'بيانات الدخول غير صحيحة.',
            ], HttpResponse::HTTP_UNAUTHORIZED);
        }

        if ($user->email_verified_at === null) {
            $issued = $codes->issue($user, VerificationCode::PURPOSE_REGISTRATION);

            try {
                Mail::to($user->email)->send(new VerificationCodeMail(
                    $issued['code'],
                    VerificationCode::PURPOSE_REGISTRATION,
                    $user->full_name,
                ));
            } catch (Throwable $exception) {
                report($exception);

                return response()->json([
                    'message' => 'تعذر إرسال رمز التحقق الآن. حاول مرة أخرى.',
                ], HttpResponse::HTTP_SERVICE_UNAVAILABLE);
            }

            return response()->json([
                'data' => [
                    'challenge_id' => $issued['challenge']->getKey(),
                    'email' => $user->email,
                    'expires_in' => VerificationCodeService::CODE_TTL_MINUTES * 60,
                    'requires_verification' => true,
                    'message' => 'هذا الحساب جديد. أدخل رمز التحقق المرسل إلى بريدك قبل الدخول.',
                ],
            ], HttpResponse::HTTP_ACCEPTED);
        }

        $user->forceFill(['last_login_at' => now()])->save();
        $token = $user->createToken($this->deviceName($request))->plainTextToken;

        return response()->json([
            'data' => [
                'user' => new UserResource($user->load('shop')),
                'token' => $token,
            ],
        ]);
    }

    public function resendRegistration(Request $request, VerificationCodeService $codes): JsonResponse
    {
        $data = $request->validate([
            'challenge_id' => ['required', 'integer'],
        ]);

        $challenge = VerificationCode::query()
            ->whereKey($data['challenge_id'])
            ->where('purpose', VerificationCode::PURPOSE_REGISTRATION)
            ->first();

        if ($challenge === null || $challenge->isConsumed() || $challenge->user === null) {
            throw ValidationException::withMessages([
                'challenge_id' => 'انتهت جلسة التحقق. أعد التسجيل من جديد.',
            ]);
        }

        $issued = $codes->issue($challenge->user, VerificationCode::PURPOSE_REGISTRATION);

        try {
            Mail::to($challenge->user->email)->send(new VerificationCodeMail(
                $issued['code'],
                VerificationCode::PURPOSE_REGISTRATION,
                $challenge->user->full_name,
            ));
        } catch (Throwable $exception) {
            report($exception);

            return response()->json([
                'message' => 'تعذر إرسال الرمز الآن. حاول بعد قليل.',
            ], HttpResponse::HTTP_SERVICE_UNAVAILABLE);
        }

        return response()->json([
            'data' => [
                'challenge_id' => $issued['challenge']->getKey(),
                'email' => $challenge->user->email,
                'expires_in' => VerificationCodeService::CODE_TTL_MINUTES * 60,
                'message' => 'أرسلنا رمزاً جديداً إلى بريدك.',
            ],
        ]);
    }

    public function logout(Request $request): JsonResponse
    {
        $token = $request->user()?->currentAccessToken();

        if ($token !== null && method_exists($token, 'delete')) {
            $token->delete();
        }

        return response()->json(['message' => 'تم تسجيل الخروج بنجاح.']);
    }

    public function profile(Request $request): JsonResponse
    {
        return response()->json([
            'data' => new UserResource($request->user()->load('shop')),
        ]);
    }

    private function deviceName(Request $request): string
    {
        $name = $request->input('device_name');

        return is_string($name) && $name !== '' ? $name : 'mawthoq-client';
    }
}
