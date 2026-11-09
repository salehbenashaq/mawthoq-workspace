<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Resources\AdminUserResource;
use App\Models\User;
use App\Services\AuditLogger;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

/**
 * Chapter 12.1 + 15.8: user administration. Identity numbers are visible here
 * only because the authority must verify accounts; this resource is never used
 * on public or user-facing endpoints.
 */
final class UserAdminController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $query = User::query()->with('shop');

        if ($type = $request->query('user_type')) {
            $query->where('user_type', $type);
        }

        if ($request->has('verified')) {
            $query->where('is_verified', $request->boolean('verified'));
        }

        if ($search = trim((string) $request->query('q'))) {
            $query->where(fn ($builder) => $builder
                ->where('full_name', 'like', "%{$search}%")
                ->orWhere('email', 'like', "%{$search}%")
                ->orWhere('national_id_or_passport', 'like', "%{$search}%"));
        }

        return AdminUserResource::collection($query->latest()->paginate(25));
    }

    public function verify(Request $request, User $user, AuditLogger $auditLogger): AdminUserResource
    {
        $data = $request->validate([
            'is_verified' => ['sometimes', 'boolean'],
        ]);

        $verified = $data['is_verified'] ?? true;

        $user->update(['is_verified' => (bool) $verified]);

        $auditLogger->log(
            $request->user(),
            'user.verified',
            $user,
            [],
            ['is_verified' => (bool) $verified]
        );

        return new AdminUserResource($user->load('shop'));
    }
}
