<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\Admin;

use App\Enums\IdentityStatus;
use App\Http\Controllers\Controller;
use App\Http\Resources\AdminUserResource;
use App\Models\User;
use App\Services\IdentityVerificationService;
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

        // The identity decision is the only source of truth for verification;
        // the is_verified column is a denormalised copy that may lag behind.
        if ($request->has('verified')) {
            $request->boolean('verified')
                ? $query->where('identity_status', IdentityStatus::Verified->value)
                : $query->where(fn ($builder) => $builder
                    ->whereNull('identity_status')
                    ->orWhere('identity_status', '!=', IdentityStatus::Verified->value));
        }

        if ($search = trim((string) $request->query('q'))) {
            $query->where(fn ($builder) => $builder
                ->where('full_name', 'like', "%{$search}%")
                ->orWhere('email', 'like', "%{$search}%")
                ->orWhere('national_id_or_passport', 'like', "%{$search}%"));
        }

        return AdminUserResource::collection($query->latest()->paginate(25));
    }

    /**
     * Chapter 4.1: an account is only verified by approving its identity.
     * There is no path that flips the flag on its own.
     */
    public function verify(
        Request $request,
        User $user,
        IdentityVerificationService $identityVerification
    ): AdminUserResource {
        $data = $request->validate([
            'decision' => ['required', 'in:approved,rejected'],
            'number_matches' => ['sometimes', 'boolean'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $identityVerification->review(
            $user,
            $request->user(),
            $data['decision'],
            (bool) ($data['number_matches'] ?? false),
            $data['notes'] ?? null
        );

        return new AdminUserResource($user->fresh()->load('shop'));
    }
}
