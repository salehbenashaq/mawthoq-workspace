<?php

declare(strict_types=1);

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\CheckImeiRequest;
use App\Services\AuditLogger;
use App\Services\ImeiLookupService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

final class HomeController extends Controller
{
    public function index(): View
    {
        return view('home', [
            'result' => session('lookup_result'),
        ]);
    }

    /**
     * The same lookup used by the app: no account, no identity data, and a
     * result designed to be read by a buyer standing next to the seller.
     */
    public function checkImei(
        CheckImeiRequest $request,
        ImeiLookupService $lookup,
        AuditLogger $auditLogger
    ): RedirectResponse {
        $imei = (string) $request->validated('imei');
        $result = $lookup->lookup($imei);

        $auditLogger->log(
            $request->user(),
            'imei.checked',
            null,
            [],
            ['imei' => $result['imei'], 'result' => $result['status'], 'channel' => 'web']
        );

        return back()
            ->withInput()
            ->with('lookup_result', $result);
    }
}
