<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\CheckImeiRequest;
use App\Services\AuditLogger;
use App\Services\ImeiLookupService;
use App\Support\Imei;
use Illuminate\Http\JsonResponse;

/**
 * Chapter 6 + 15.3: the public lookup needs no account and exposes no private
 * data. Every lookup is audited so guessing attempts are traceable.
 */
final class ImeiCheckController extends Controller
{
    public function check(
        CheckImeiRequest $request,
        ImeiLookupService $lookup,
        AuditLogger $auditLogger
    ): JsonResponse {
        $imei = Imei::normalize((string) $request->validated('imei'));
        $result = $lookup->lookup($imei);

        $auditLogger->log(
            $request->user(),
            'imei.checked',
            null,
            [],
            ['imei' => $imei, 'result' => $result['status']]
        );

        return response()->json(['data' => $result]);
    }
}
