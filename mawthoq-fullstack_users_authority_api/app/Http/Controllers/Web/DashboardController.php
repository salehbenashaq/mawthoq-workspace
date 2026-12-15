<?php

declare(strict_types=1);

namespace App\Http\Controllers\Web;

use App\Enums\TransactionStatus;
use App\Http\Controllers\Controller;
use App\Models\Device;
use App\Models\Transaction;
use App\Rules\ValidImei;
use App\Services\DeviceRegistrationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

final class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        return view('dashboard', [
            'user' => $user->load(['shop', 'identityReviewer']),
            'devices' => $user->devices()
                ->with('identifiers')
                ->latest()
                ->paginate(8, ['*'], 'devices_page')
                ->withQueryString(),
            'transactions' => Transaction::query()
                ->where('seller_id', $user->getKey())
                ->with('device')
                ->latest()
                ->paginate(8, ['*'], 'transactions_page')
                ->withQueryString(),
            'notifications' => $user->notifications()->latest('id')->limit(6)->get(),
            'pendingCount' => Transaction::query()
                ->where('seller_id', $user->getKey())
                ->where('status', TransactionStatus::Pending->value)
                ->count(),
            'unreadCount' => $user->notifications()->whereNull('read_at')->count(),
        ]);
    }

    /**
     * The account holder's own device record: the same ownership timeline the
     * app shows, so the registry is usable without the mobile app.
     */
    public function showDevice(Request $request, Device $device): View
    {
        abort_unless($device->current_owner_id === $request->user()->getKey(), 403);

        $device->load(['identifiers', 'ownershipHistory', 'transactions', 'activeTheftReport']);

        return view('device', [
            'device' => $device,
            'history' => $device->ownershipHistory,
        ]);
    }

    /**
     * Chapter 5: the same registration rule as the app, so a user without the
     * mobile app is not locked out of the registry.
     */
    public function storeDevice(Request $request, DeviceRegistrationService $devices): RedirectResponse
    {
        $data = $request->validate([
            'imei' => ['required', new ValidImei()],
            'brand' => ['required', 'string', 'max:100'],
            'model' => ['required', 'string', 'max:100'],
            'color' => ['nullable', 'string', 'max:50'],
        ], [
            'imei.required' => 'رقم IMEI مطلوب.',
            'brand.required' => 'ماركة الجهاز مطلوبة.',
            'model.required' => 'طراز الجهاز مطلوب.',
        ]);

        try {
            $devices->register(
                $request->user(),
                (string) $data['imei'],
                (string) $data['brand'],
                (string) $data['model'],
                isset($data['color']) ? (string) $data['color'] : null
            );
        } catch (ValidationException $exception) {
            return back()->withErrors($exception->errors())->withInput();
        }

        return back()->with('status', 'تم تسجيل الجهاز بنجاح وأُضيف إلى سجل ملكيتك.');
    }

    public function readAllNotifications(Request $request): RedirectResponse
    {
        $request->user()->notifications()->whereNull('read_at')->update(['read_at' => now()]);

        return back()->with('status', 'تم تعليم كل التنبيهات كمقروءة.');
    }
}
