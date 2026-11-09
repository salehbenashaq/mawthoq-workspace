<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Admin\ResolveTheftReportRequest;
use App\Http\Resources\TheftReportResource;
use App\Models\TheftReport;
use App\Services\TheftReportService;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

/**
 * Chapter 12.2 + 15.8: confirm or reject a theft report.
 */
final class TheftReportAdminController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $query = TheftReport::query()->with('device');

        if ($status = $request->query('status')) {
            $query->where('status', $status);
        }

        return TheftReportResource::collection($query->latest()->paginate(25));
    }

    public function resolve(
        ResolveTheftReportRequest $request,
        TheftReport $theftReport,
        TheftReportService $reports
    ) {
        $data = $request->validated();

        return new TheftReportResource(
            $reports->resolve($request->user(), $theftReport, $data['decision'], $data['notes'] ?? null)
        );
    }
}
