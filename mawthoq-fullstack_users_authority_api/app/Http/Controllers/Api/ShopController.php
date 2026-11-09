<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\DeviceResource;
use App\Http\Resources\ShopResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

/**
 * Chapter 15.6: the shop owner's commercial profile and inventory. The
 * commercial profile is created during registration (Chapter 4.3) and only the
 * authority can change its verification state.
 */
final class ShopController extends Controller
{
    public function profile(Request $request): JsonResponse
    {
        $shop = $request->user()->shop;

        abort_if($shop === null, 404, 'لا يوجد ملف تجاري مرتبط بهذا الحساب.');

        return response()->json(['data' => new ShopResource($shop)]);
    }

    public function devices(Request $request): AnonymousResourceCollection
    {
        return DeviceResource::collection(
            $request->user()
                ->devices()
                ->with('identifiers')
                ->latest()
                ->paginate(20)
        );
    }
}
