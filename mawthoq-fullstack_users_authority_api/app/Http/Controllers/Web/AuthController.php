<?php

declare(strict_types=1);

namespace App\Http\Controllers\Web;

use App\Enums\UserType;
use App\Http\Controllers\Controller;
use App\Services\RegistrationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

final class AuthController extends Controller
{
    public function showLogin(): View
    {
        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            throw ValidationException::withMessages([
                'email' => 'بيانات الدخول غير صحيحة.',
            ]);
        }

        $request->session()->regenerate();

        return redirect()->intended(
            $request->user()->isAuthorityAdmin()
                ? route('authority')
                : route('dashboard')
        );
    }

    public function showRegister(): View
    {
        return view('auth.register');
    }

    /**
     * Chapter 4.1: a new account is created together with the identity
     * document. The account works immediately but stays "pending identity"
     * until the authority confirms the number matches the uploaded image.
     */
    public function register(Request $request, RegistrationService $registrations): RedirectResponse
    {
        $data = $request->validate($this->rules($request), $this->messages());

        $user = $registrations->register(
            $data,
            $request->file('id_document'),
            $request->file('shop.commercial_register_document')
        );

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()
            ->route('dashboard')
            ->with('status', 'تم إنشاء حسابك. وثيقة الهوية قيد المراجعة، وسنطابق الرقم المدخل مع الصورة قبل اعتماد التوثيق.');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')->with('status', 'تم تسجيل الخروج.');
    }

    /**
     * @return array<string, mixed>
     */
    private function rules(Request $request): array
    {
        $shopRequired = 'required_if:user_type,'.UserType::ShopOwner->value;

        return [
            'user_type' => ['required', Rule::in(UserType::valuesOf(UserType::selfRegistrable()))],
            'full_name' => ['required', 'string', 'max:150'],
            'email' => ['required', 'string', 'email', 'max:190', 'unique:users,email'],
            'phone_number' => ['required', 'string', 'max:32'],
            'password' => ['required', 'string', 'confirmed', Password::min(8)],

            'identity_document_type' => ['required', Rule::in(['national_id', 'iqama', 'passport'])],
            'national_id_or_passport' => [
                'required',
                'string',
                'max:32',
                'unique:users,national_id_or_passport',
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

            'shop' => [$shopRequired, 'array'],
            'shop.shop_name' => [$shopRequired, 'string', 'max:150'],
            'shop.owner_name' => [$shopRequired, 'string', 'max:150'],
            'shop.commercial_register_number' => [
                $shopRequired,
                'string',
                'max:64',
                'unique:shops,commercial_register_number',
            ],
            'shop.phone' => [$shopRequired, 'string', 'max:32'],
            'shop.email' => [$shopRequired, 'string', 'email', 'max:190'],
            'shop.commercial_register_document' => [$shopRequired, 'file', 'mimes:jpg,jpeg,png,webp,pdf', 'max:5120'],

            'terms' => ['accepted'],
        ];
    }

    /**
     * @return array<string, string>
     */
    private function messages(): array
    {
        return [
            'user_type.required' => 'اختر نوع الحساب: فرد أو محل.',
            'phone_number.required' => 'رقم الجوال مطلوب للتواصل عند المراجعة.',
            'password.confirmed' => 'كلمتا المرور غير متطابقتين.',
            'password.min' => 'كلمة المرور 8 أحرف على الأقل.',
            'identity_document_type.required' => 'حدد نوع الوثيقة: هوية وطنية أو إقامة أو جواز سفر.',
            'national_id_or_passport.required' => 'أدخل رقم الهوية أو الإقامة أو الجواز.',
            'national_id_or_passport.unique' => 'هذا الرقم مسجل في حساب آخر.',
            'id_document.required' => 'صورة الهوية أو الإقامة أو الجواز مطلوبة لإتمام التسجيل.',
            'id_document.mimes' => 'صيغة الوثيقة يجب أن تكون JPG أو PNG أو WEBP أو PDF.',
            'id_document.max' => 'حجم الوثيقة يجب ألا يتجاوز 5 ميجابايت.',
            'shop.required_if' => 'بيانات المحل مطلوبة عند اختيار حساب محل.',
            'shop.commercial_register_document.required_if' => 'أرفق صورة السجل التجاري لحساب المحل.',
            'shop.commercial_register_number.unique' => 'رقم السجل التجاري مسجل مسبقاً.',
            'terms.accepted' => 'يجب الإقرار بصحة البيانات ومطابقة الرقم للصورة.',
        ];
    }
}
