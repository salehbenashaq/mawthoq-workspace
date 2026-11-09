<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\LoginRequest;
use App\Http\Requests\Api\RegisterRequest;
use App\Http\Resources\UserResource;
use App\Models\User;
use App\Services\RegistrationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Hash;
use Symfony\Component\HttpFoundation\Response as HttpResponse;

/**
 * Chapter 15.1: authentication endpoints shared by the Flutter app and the
 * website.
 */
final class AuthController extends Controller
{
    public function register(RegisterRequest $request, RegistrationService $registrations): JsonResponse
    {
        $data = $request->validated();
        $shopFiles = $request->file('shop');

        $user = $registrations->register(
            $data,
            $request->file('id_document'),
            is_array($shopFiles) ? ($shopFiles['commercial_register_document'] ?? null) : null
        );

        $token = $user->createToken($this->deviceName($request))->plainTextToken;

        return response()->json([
            'data' => [
                'user' => new UserResource($user),
                'token' => $token,
            ],
        ], HttpResponse::HTTP_CREATED);
    }

    public function login(LoginRequest $request): JsonResponse
    {
        $credentials = $request->validated();

        $user = User::query()->where('email', $credentials['email'])->first();

        if ($user === null || ! Hash::check($credentials['password'], $user->password)) {
            return response()->json([
                'message' => 'بيانات الدخول غير صحيحة.',
            ], HttpResponse::HTTP_UNAUTHORIZED);
        }

        $token = $user->createToken($this->deviceName($request))->plainTextToken;

        return response()->json([
            'data' => [
                'user' => new UserResource($user->load('shop')),
                'token' => $token,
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
