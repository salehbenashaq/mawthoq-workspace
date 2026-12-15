@extends('layouts.app')

@section('title', 'تسجيل الدخول')

@section('content')
    <div class="auth-stage">
        <aside class="auth-aside">
            <a class="brand" href="{{ route('home') }}" aria-label="موثوق — الصفحة الرئيسية">
                <span class="brand-mark" aria-hidden="true">
                    <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M12 2.5 4.5 6v5.5c0 4.8 3.2 8.3 7.5 9.9 4.3-1.6 7.5-5.1 7.5-9.9V6z"/><path d="m9 11.8 2.1 2.1 4-4.2"/></svg>
                </span>
                <span class="brand-text"><b>موثوق</b><span>سجل ملكية الأجهزة</span></span>
            </a>

            <div>
                <p class="aside-title">سجل ملكية<br>لا يُنسى.</p>
                <p style="margin-top:10px">
                    كل جهاز يُسجَّل مرة واحدة، وكل نقل ملكية يُحفظ بترتيبه الزمني حتى تصبح
                    الحقيقة واضحة للجميع.
                </p>
            </div>

            <ul>
                <li>
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg>
                    فترة تعليق 24–72 ساعة قابلة للإلغاء
                </li>
                <li>
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg>
                    بلاغ سرقة يوقف البيع فوراً
                </li>
                <li>
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg>
                    فحص عام بلا حساب لأي مشترٍ
                </li>
                <li>
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg>
                    هوية موثّقة بمطابقة الرقم مع الصورة
                </li>
            </ul>
        </aside>

        <div class="auth-form">
            <span class="eyebrow">دخول الحساب</span>
            <h1 style="margin-top:10px">مرحباً بعودتك</h1>
            <p class="muted" style="margin:0">
                لإدارة أجهزتك ومعاملاتك، أو للدخول إلى لوحة الجهات المختصة.
            </p>

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <div>
                    <label class="field" for="email">البريد الإلكتروني</label>
                    <input id="email" name="email" type="email" value="{{ old('email') }}"
                           placeholder="name@example.com" autocomplete="email" required autofocus>
                </div>

                <div>
                    <label class="field" for="password">كلمة المرور</label>
                    <div class="password-field">
                        <input id="password" name="password" type="password"
                               placeholder="••••••••" autocomplete="current-password" required>
                        <button class="password-toggle" type="button" id="password-toggle"
                                aria-label="إظهار كلمة المرور" aria-pressed="false">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/></svg>
                        </button>
                    </div>
                </div>

                <label class="checkline">
                    <input type="checkbox" name="remember" value="1">
                    تذكرني على هذا الجهاز
                </label>

                <button class="btn" type="submit">
                    دخول
                    <svg class="arrow" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M19 12H5"/><path d="m11 18-6-6 6-6"/></svg>
                </button>
            </form>

            <p class="notice" style="margin:18px 0 0">
                <a href="{{ route('password.request') }}"><strong>نسيت كلمة المرور؟</strong></a>
                — سنرسل رمز تحقق إلى بريدك الإلكتروني.
            </p>

            <p class="notice" style="margin:10px 0 0">
                ليس لديك حساب؟
                <a href="{{ route('register') }}"><strong>أنشئ حساباً موثّقاً</strong></a>
                — يحتاج التسجيل صورة الهوية أو الإقامة أو الجواز مع رقمها.
            </p>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        (function () {
            const input = document.getElementById('password');
            const toggle = document.getElementById('password-toggle');

            if (!input || !toggle) return;

            toggle.addEventListener('click', function () {
                const reveal = input.type === 'password';
                input.type = reveal ? 'text' : 'password';
                toggle.setAttribute('aria-pressed', reveal ? 'true' : 'false');
                toggle.setAttribute('aria-label', reveal ? 'إخفاء كلمة المرور' : 'إظهار كلمة المرور');
            });
        })();
    </script>
@endpush
