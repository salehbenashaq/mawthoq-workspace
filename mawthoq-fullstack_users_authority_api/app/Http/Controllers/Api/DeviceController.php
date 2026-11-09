<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\StoreDeviceRequest;
use App\Http\Resources\DeviceResource;
use App\Http\Resources\OwnershipHistoryResource;
use App\Models\Device;
use App\Services\DeviceRegistrationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Symfony\Component\HttpFoundation\Response;

/**
 * Chapter 15.2: the authenticated user's own devices.
 */
final class DeviceController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $devices = $request->user()
            ->devices()
            ->with('identifiers')
            ->latest()
            ->paginate(20);

        return DeviceResource::collection($devices);
    }

    public function store(StoreDeviceRequest $request, DeviceRegistrationService $devices): JsonResponse
    {
        $data = $request->validated();

        $device = $devices->register(
            $request->user(),
            (string) $data['imei'],
            (string) $data['brand'],
            (string) $data['model'],
            isset($data['color']) ? (string) $data['color'] : null
        );

        return (new DeviceResource($device))
            ->response()
            ->setStatusCode(Response::HTTP_CREATED);
    }

    public function show(Device $device): DeviceResource
    {
        $this->authorize('view', $device);

        return new DeviceResource($device->load('identifiers'));
    }

    public function history(Device $device): AnonymousResourceCollection
    {
        $this->authorize('viewHistory', $device);

        return OwnershipHistoryResource::collection(
            $device->ownershipHistory()->with('transaction')->get()
        );
    }
}
