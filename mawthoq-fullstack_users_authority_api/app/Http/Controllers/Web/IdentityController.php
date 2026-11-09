<?php

declare(strict_types=1);

namespace App\Http\Controllers\Web;

use App\Enums\IdentityStatus;
use App\Http\Controllers\Controller;
use App\Services\IdentityVerificationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/**
 * Chapter 4.1: a rejected identity must be fixable without creating a second
 * account. The same account re-uploads a clearer document and returns to the
 * review queue.
 */
final class IdentityController extends Controller
{
    public function edit(Request $request): View|RedirectResponse
    {
        $user = $request->user();

        if ($user->isIdentityVerified()) {
            return redirect()
                ->route('dashboard')
                ->with('status', 'هويتك موثّقة بالفعل، لا حاجة لإعادة الرفع.');
        }

        return view('identity.resubmit', ['user' => $user]);
    }

    public function store(Request $request, IdentityVerificationService $identities): RedirectResponse
    {
        $user = $request->user();

        if ($user->isIdentityVerified()) {
            return redirect()
                ->route('dashboard')
                ->with('status', 'هويتك موثّقة بالفعل، لا حاجة لإعادة الرفع.');
        }

        $data = $request->validate([
            'identity_document_type' => ['required', Rule::in(['national_id', 'iqama', 'passport'])],
            'national_id_or_passport' => [
                'required',
                'string',
                'max:32',
                Rule::unique('users', 'national_id_or_passport')->ignore($user->getKey()),
                function (string $attribute, mixed $value, \Closure $fail) use ($request): void {
                    $type = (string) $request->input('identity_document_type');
                    $value = (string) $value;

                    if ($type === 'passport') {
                        if (preg_match('/^[A-Za-z0-9]{6,20}$/', $value) !== 1) {
                            $fail('رقم الجواز يجب أن يتكون من 6 إلى 20 حرفاً أو رقماً.');
                        }

                        return;
                    }

                    if (preg_match('/^[0-9]{10}$/', $value) !== 1) {
                        $fail('رقم الهوية أو الإقامة يجب أن يكون 10 أرقام كما هو مطبوع على الوثيقة.');
                    }
                },
            ],
            'id_document' => ['required', 'file', 'mimes:jpg,jpeg,png,webp,pdf', 'max:5120'],
        ], [
            'national_id_or_passport.unique' => 'هذا الرقم مسجل في حساب آخر.',
            'national_id_or_passport.required' => 'أدخل رقم الوثيقة.',
            'id_document.required' => 'أرفق صورة واضحة للوثيقة.',
            'id_document.mimes' => 'صيغة الوثيقة يجب أن تكون JPG أو PNG أو WEBP أو PDF.',
            'id_document.max' => 'حجم الوثيقة يجب ألا يتجاوز 5 ميجابايت.',
        ]);

        $identities->submit($user, $data + ['channel' => 'web'], $request->file('id_document'));

        return redirect()
            ->route('dashboard')
            ->with('status', 'تم استلام الوثيقة الجديدة، وهي الآن قيد المراجعة من الجهة المختصة.');
    }
}
