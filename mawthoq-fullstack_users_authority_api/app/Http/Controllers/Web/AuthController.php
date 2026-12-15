<?php

declare(strict_types=1);

namespace App\Http\Controllers\Web;

use App\Enums\UserType;
use App\Http\Controllers\Controller;
use App\Mail\VerificationCodeMail;
use App\Models\User;
use App\Models\VerificationCode;
use App\Services\RegistrationService;
use App\Services\VerificationCodeService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Throwable;

final class AuthController extends Controller
{
    private const PENDING_USER = 'auth.pending_user_id';

    private const PENDING_REMEMBER = 'auth.pending_remember';

    private const PENDING_PURPOSE = 'auth.pending_purpose';

    public function showLogin(): View
    {
        return view('auth.login');
    }

    /**
     * An existing verified account signs in directly. A newly registered
     * account cannot bypass its email code by using this form.
     */
    public function login(Request $request, VerificationCodeService $codes): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ], [
            'email.required' => 'أدخل البريد الإلكتروني.',
            'email.email' => 'صيغة البريد الإلكتروني غير صحيحة.',
            'password.required' => 'أدخل كلمة المرور.',
        ]);

        $email = mb_strtolower(trim($credentials['email']));

        if (! Auth::attempt(['email' => $email, 'password' => $credentials['password']], $request->boolean('remember'))) {
            throw ValidationException::withMessages([
                'email' => 'بيانات الدخول غير صحيحة.',
            ]);
        }

        $user = $request->user();

        if ($user->email_verified_at === null) {
            Auth::guard('web')->logout();

            $issued = $codes->issue($user, VerificationCode::PURPOSE_REGISTRATION);
            $this->sendCode($user, $issued['code'], VerificationCode::PURPOSE_REGISTRATION);

            $request->session()->put([
                self::PENDING_USER => $user->getKey(),
                self::PENDING_REMEMBER => $request->boolean('remember'),
                self::PENDING_PURPOSE => VerificationCode::PURPOSE_REGISTRATION,
            ]);
            $request->session()->regenerate();

            return redirect()
                ->route('login.verify')
                ->with('status', 'حسابك جديد ولم يُفعّل بعد. أدخل رمز التحقق المرسل إلى بريدك لإكمال الدخول.');
        }

        $user->forceFill(['last_login_at' => now()])->save();
        $request->session()->regenerate();

        return redirect()->intended(
            $user->isAuthorityAdmin() ? route('authority') : route('dashboard')
        )->with('status', 'تم تسجيل الدخول بنجاح.');
    }

    public function showLoginVerify(Request $request): View|RedirectResponse
    {
        $user = $this->pendingUser($request);

        if ($user === null) {
            return redirect()
                ->route('login')
                ->withErrors(['email' => 'انتهت جلسة التحقق. أدخل بيانات الدخول مرة أخرى.']);
        }

        return view('auth.login-verify', [
            'email' => $user->email,
            'name' => $user->full_name,
        ]);
    }

    public function verifyLogin(Request $request, VerificationCodeService $codes): RedirectResponse
    {
        $data = $request->validate([
            'code' => ['required', 'digits:6'],
        ], [
            'code.required' => 'أدخل رمز التحقق المرسل إلى بريدك.',
            'code.digits' => 'رمز التحقق يجب أن يكون 6 أرقام.',
        ]);

        $user = $this->pendingUser($request);

        if ($user === null) {
            return redirect()
                ->route('login')
                ->withErrors(['email' => 'انتهت جلسة التحقق. أدخل بيانات الدخول مرة أخرى.']);
        }

        $purpose = (string) $request->session()->get(self::PENDING_PURPOSE, VerificationCode::PURPOSE_LOGIN);
        $codes->verify($user, $purpose, (string) $data['code']);

        $firstLogin = $purpose === VerificationCode::PURPOSE_REGISTRATION;
        $user->forceFill(['last_login_at' => now()])->save();

        Auth::login($user, (bool) $request->session()->get(self::PENDING_REMEMBER, false));
        $request->session()->regenerate();
        $request->session()->forget([self::PENDING_USER, self::PENDING_REMEMBER, self::PENDING_PURPOSE]);

        $destination = $user->isAuthorityAdmin() ? route('authority') : route('dashboard');

        return redirect()
            ->intended($destination)
            ->with(
                'status',
                $firstLogin
                    ? 'مرحباً بك في موثوق، '.$user->full_name.'! تم التحقق من بريدك بنجاح. هذه أول مرة تسجّل فيها الدخول.'
                    : 'تم تسجيل الدخول بنجاح.'
            )
            ->with('welcome', $firstLogin);
    }

    public function resendLoginCode(Request $request, VerificationCodeService $codes): RedirectResponse
    {
        $user = $this->pendingUser($request);

        if ($user === null) {
            return redirect()
                ->route('login')
                ->withErrors(['email' => 'انتهت جلسة التحقق. أدخل بيانات الدخول مرة أخرى.']);
        }

        $purpose = (string) $request->session()->get(self::PENDING_PURPOSE, VerificationCode::PURPOSE_LOGIN);
        $issued = $codes->issue($user, $purpose);
        $this->sendCode($user, $issued['code'], $purpose);

        return back()->with('status', 'أرسلنا رمزاً جديداً إلى بريدك الإلكتروني. الرموز السابقة ما زالت صالحة حتى انتهاء صلاحيتها.');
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
    public function register(
        Request $request,
        RegistrationService $registrations,
        VerificationCodeService $codes
    ): RedirectResponse {
        $data = $request->validate($this->rules($request), $this->messages());

        $user = $registrations->register(
            $data,
            $request->file('id_document'),
            $request->file('shop.commercial_register_document')
        );

        $issued = $codes->issue($user, VerificationCode::PURPOSE_REGISTRATION);
        $this->sendCode($user, $issued['code'], VerificationCode::PURPOSE_REGISTRATION);

        $request->session()->put([
            self::PENDING_USER => $user->getKey(),
            self::PENDING_REMEMBER => false,
            self::PENDING_PURPOSE => VerificationCode::PURPOSE_REGISTRATION,
        ]);
        $request->session()->regenerate();

        return redirect()
            ->route('login.verify')
            ->with('status', 'تم إنشاء حسابك. أرسلنا رمز تحقق إلى بريدك؛ أدخله لتفعيل الحساب والدخول.');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')->with('status', 'تم تسجيل الخروج.');
    }

    private function pendingUser(Request $request): ?User
    {
        $id = $request->session()->get(self::PENDING_USER);

        return is_scalar($id) ? User::query()->find($id) : null;
    }

    private function sendCode(User $user, string $code, string $purpose): void
    {
        try {
            Mail::to($user->email)->send(new VerificationCodeMail(
                $code,
                $purpose,
                $user->full_name,
            ));
        } catch (Throwable $exception) {
            report($exception);

            throw ValidationException::withMessages([
                'email' => 'تعذر إرسال رمز التحقق الآن. تحقق من اتصال البريد وحاول مرة أخرى.',
            ]);
        }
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
            'shop.shop_name' => [$shopRequired, 'nullable', 'string', 'max:150'],
            'shop.owner_name' => [$shopRequired, 'nullable', 'string', 'max:150'],
            'shop.commercial_register_number' => [
                $shopRequired,
                'nullable',
                'string',
                'max:64',
                'unique:shops,commercial_register_number',
            ],
            'shop.phone' => [$shopRequired, 'nullable', 'string', 'max:32'],
            'shop.email' => [$shopRequired, 'nullable', 'string', 'email', 'max:190'],
            'shop.commercial_register_document' => [$shopRequired, 'nullable', 'file', 'mimes:jpg,jpeg,png,webp,pdf', 'max:5120'],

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
