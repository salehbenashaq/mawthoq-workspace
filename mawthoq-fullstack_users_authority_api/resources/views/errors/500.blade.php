@extends('layouts.app')

@section('title', 'خطأ غير متوقع')

@section('content')
    <div class="error-shell">
        <span class="error-code" aria-hidden="true">500</span>
        <h1>حدث خطأ غير متوقع</h1>
        <p class="lead" style="margin:0 auto">
            لم نتمكن من إكمال الطلب. جرّب التحديث بعد لحظات، وإن استمرت المشكلة تواصل مع
            إدارة المنصة.
        </p>
        <div class="error-actions">
            <button class="btn" type="button" onclick="window.location.reload()">إعادة المحاولة</button>
            <a class="btn ghost" href="{{ route('home') }}">الصفحة الرئيسية</a>
        </div>
    </div>
@endsection
