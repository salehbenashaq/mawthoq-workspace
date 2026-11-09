@extends('layouts.app')

@section('title', 'الصفحة غير موجودة')

@section('content')
    <div class="error-shell">
        <span class="error-code" aria-hidden="true">404</span>
        <h1>هذه الصفحة غير موجودة</h1>
        <p class="lead" style="margin:0 auto">
            قد يكون الرابط قديماً أو مكتوباً بشكل خاطئ. يمكنك العودة إلى الصفحة الرئيسية،
            أو فحص جهاز مباشرة بلا حساب.
        </p>
        <div class="error-actions">
            <a class="btn" href="{{ route('home') }}">الصفحة الرئيسية</a>
            <a class="btn ghost" href="{{ route('home') }}#check">فحص IMEI</a>
        </div>
    </div>
@endsection
