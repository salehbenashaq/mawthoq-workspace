<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use App\Enums\UserType;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Chapter 3 + 12.2 + 23 (rule 15): protects routes by account type. Used to
 * keep the authority area unreachable for normal users.
 */
final class EnsureUserType
{
    public function handle(Request $request, Closure $next, string ...$types): Response
    {
        $user = $request->user();

        if ($user === null) {
            return response()->json(['message' => 'يجب تسجيل الدخول للمتابعة.'], 401);
        }

        $allowed = array_map(
            static fn (string $type): string => UserType::from($type)->value,
            $types
        );

        if ($allowed !== [] && ! in_array($user->user_type->value, $allowed, true)) {
            return response()->json(['message' => 'هذا الإجراء غير مصرح به لحسابك.'], 403);
        }

        return $next($request);
    }
}
