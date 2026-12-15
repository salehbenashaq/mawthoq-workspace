@extends('layouts.app')

@section('title', 'تأكيد الحساب الجديد')

@section('content')
    <div class="auth-stage auth-single">
        <div class="auth-form">
            <span class="eyebrow">خطوة أخيرة</span>
            <h1 style="margin-top:10px">أكمل تفعيل حسابك</h1>
            <p class="muted" style="margin:0">
                أرسلنا رمزاً مكوّناً من 6 أرقام إلى
                <strong dir="ltr">{{ $email }}</strong>.
                أدخل الرمز للتأكد من أن البريد يخصك، ثم تظهر رسالة الترحيب.
                إن وصلتك أكثر من رسالة، فأي رمز منها صالح خلال مدة صلاحيته.
            </p>

            <form method="POST" action="{{ route('login.verify.store') }}">
                @csrf

                <div>
                    <label class="field" for="code">رمز التحقق</label>
                    <input id="code" name="code" type="text" value="{{ old('code') }}"
                           inputmode="numeric" pattern="[0-9]{6}" maxlength="6"
                           placeholder="000000" autocomplete="one-time-code"
                           style="text-align:center;letter-spacing:8px;font-size:22px;font-weight:700"
                           required autofocus>
                </div>

                <button class="btn" type="submit">
                    تفعيل الحساب والدخول
                    <svg class="arrow" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M19 12H5"/><path d="m11 18-6-6 6-6"/></svg>
                </button>
            </form>

            <form method="POST" action="{{ route('login.verify.resend') }}" style="margin-top:14px">
                @csrf
                <button class="btn ghost" type="submit">إرسال رمز جديد</button>
            </form>

            <p class="notice" style="margin:18px 0 0">
                البريد غير صحيح؟
                <a href="{{ route('login') }}"><strong>العودة لتسجيل الدخول</strong></a>
            </p>
        </div>
    </div>
@endsection
