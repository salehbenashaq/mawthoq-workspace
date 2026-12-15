@extends('layouts.app')

@section('title', 'تعيين كلمة مرور جديدة')

@section('content')
    <div class="auth-stage auth-single">
        <div class="auth-form">
            <span class="eyebrow">كلمة مرور جديدة</span>
            <h1 style="margin-top:10px">أدخل رمز التحقق</h1>
            <p class="muted" style="margin:0">
                أدخل الرمز المكوّن من 6 أرقام المرسل إلى بريدك، ثم اختر كلمة مرور قوية لا تستخدمها في موقع آخر.
                سيتم إبطال جلسات التطبيق المرتبطة بالحساب بعد الحفظ.
            </p>

            <form method="POST" action="{{ route('password.update') }}">
                @csrf

                <div>
                    <label class="field" for="email">البريد الإلكتروني</label>
                    <input id="email" name="email" type="email"
                           value="{{ old('email', $email) }}" autocomplete="email"
                           @if ($email !== '') readonly @endif required>
                </div>

                <div>
                    <label class="field" for="code">رمز التحقق</label>
                    <input id="code" name="code" type="text" value="{{ old('code') }}"
                           inputmode="numeric" pattern="[0-9]{6}" maxlength="6"
                           placeholder="000000" autocomplete="one-time-code"
                           style="text-align:center;letter-spacing:8px;font-size:22px;font-weight:700"
                           required>
                </div>

                <div>
                    <label class="field" for="password">كلمة المرور الجديدة</label>
                    <input id="password" name="password" type="password"
                           placeholder="8 أحرف على الأقل" autocomplete="new-password" required>
                </div>

                <div>
                    <label class="field" for="password_confirmation">تأكيد كلمة المرور</label>
                    <input id="password_confirmation" name="password_confirmation" type="password"
                           placeholder="أعد كتابة كلمة المرور" autocomplete="new-password" required>
                </div>

                <button class="btn" type="submit">
                    حفظ كلمة المرور الجديدة
                    <svg class="arrow" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M19 12H5"/><path d="m11 18-6-6 6-6"/></svg>
                </button>
            </form>

            <p class="notice" style="margin:18px 0 0">
                لم يصلك الرمز أو انتهت صلاحيته؟
                <a href="{{ route('password.request') }}"><strong>اطلب رمزاً جديداً</strong></a>
            </p>
        </div>
    </div>
@endsection
