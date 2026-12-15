@extends('layouts.app')

@section('title', 'استعادة كلمة المرور')

@section('content')
    <div class="auth-stage auth-single">
        <div class="auth-form">
            <span class="eyebrow">استعادة الوصول</span>
            <h1 style="margin-top:10px">نسيت كلمة المرور؟</h1>
            <p class="muted" style="margin:0">
                أدخل البريد الإلكتروني المرتبط بحسابك، وسنرسل لك رمز تحقق مكوّناً من 6 أرقام لإعادة تعيين كلمة المرور.
            </p>

            <form method="POST" action="{{ route('password.email') }}">
                @csrf

                <div>
                    <label class="field" for="email">البريد الإلكتروني</label>
                    <input id="email" name="email" type="email" value="{{ old('email') }}"
                           placeholder="name@example.com" autocomplete="email" required autofocus>
                </div>

                <button class="btn" type="submit">
                    إرسال رمز الاستعادة
                    <svg class="arrow" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M19 12H5"/><path d="m11 18-6-6 6-6"/></svg>
                </button>
            </form>

            <p class="notice" style="margin:18px 0 0">
                لأسباب أمنية لا نؤكد ما إذا كان البريد مسجلاً؛ ستظهر نفس الرسالة في كل الحالات.
            </p>

            <p class="notice" style="margin:10px 0 0">
                تذكرت كلمة المرور؟
                <a href="{{ route('login') }}"><strong>العودة لتسجيل الدخول</strong></a>
            </p>
        </div>
    </div>
@endsection
