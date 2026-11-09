<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\Admin;

use App\Enums\ShopVerificationStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Admin\ReviewShopRequest;
use App\Http\Resources\ShopResource;
use App\Models\Shop;
use App\Services\AuditLogger;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

/**
 * Chapter 4.3 + 12: a shop keeps working as a normal account but only a
 * reviewed (approved) shop is treated as a verified commercial seller.
 */
final class ShopAdminController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $query = Shop::query()->with('user');

        $status = $request->query('status');

        if ($status && in_array($status, ShopVerificationStatus::values(), true)) {
            $query->where('verification_status', $status);
        }

        return ShopResource::collection($query->latest()->paginate(25));
    }

    public function review(
        ReviewShopRequest $request,
        Shop $shop,
        AuditLogger $auditLogger
    ): ShopResource {
        $data = $request->validated();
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

        return new ShopResource($shop->load('user'));
    }
}
