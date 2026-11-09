<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\StoreTheftReportRequest;
use App\Http\Resources\TheftReportResource;
use App\Models\Device;
use App\Models\TheftReport;
use App\Services\TheftReportService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Symfony\Component\HttpFoundation\Response;

/**
 * Chapter 15.5: a theft report is raised by the device's current owner and
 * blocks every transfer until the authority closes it.
 */
final class TheftReportController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        return TheftReportResource::collection(
            $request->user()
                ->theftReports()
                ->with('device')
                ->latest()
                ->paginate(20)
        );
    }

    public function store(StoreTheftReportRequest $request, TheftReportService $reports): JsonResponse
    {
        $data = $request->validated();

        $report = $reports->file(
            $request->user(),
            Device::query()->findOrFail($data['device_id']),
            $data,
            $request->file('evidence')
        );

        return (new TheftReportResource($report->load('device')))
            ->response()
            ->setStatusCode(Response::HTTP_CREATED);
    }

    public function show(TheftReport $theftReport): TheftReportResource
    {
        $this->authorize('view', $theftReport);

        return new TheftReportResource($theftReport->load('device'));
    }
}
