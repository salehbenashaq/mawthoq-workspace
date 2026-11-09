@extends('layouts.app')

@section('title', 'انتهت صلاحية الجلسة')
@section('content')
    <div class="error-shell">
        <span class="error-code" aria-hidden="true">419</span>
        <h1>انتهت صلاحية الجلسة</h1>
        <p class="lead" style="margin:0 auto">
            مرّ وقت طويل دون نشاط، أو أعدت تحميل الصفحة بعد انتهاء الجلسة. سجّل الدخول مرة أخرى
            ثم أكمل ما كنت تفعله.
        </p>
        <div class="error-actions">
            <a class="btn" href="{{ route('login') }}">تسجيل الدخول</a>
            <a class="btn ghost" href="{{ route('home') }}">الصفحة الرئيسية</a>
        </div>
    </div>
@endsection
