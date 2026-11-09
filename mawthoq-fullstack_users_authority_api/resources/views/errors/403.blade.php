@extends('layouts.app')

@section('title', 'لا تملك صلاحية الوصول')

@section('content')
    <div class="error-shell">
        <span class="error-code" aria-hidden="true">403</span>
        <h1>لا تملك صلاحية الوصول</h1>
        <p class="lead" style="margin:0 auto">
            هذه الصفحة مخصصة لحساب آخر. إن كنت تعتقد أن هذا خطأ، سجّل الخروج ثم ادخل
            بالحساب الصحيح.
        </p>
        <div class="error-actions">
            @auth
                <a class="btn" href="{{ auth()->user()->isAuthorityAdmin() ? route('authority') : route('dashboard') }}">العودة إلى لوحتي</a>
                <form class="inline" method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="btn ghost" type="submit">تسجيل الخروج</button>
                </form>
            @else
                <a class="btn" href="{{ route('login') }}">تسجيل الدخول</a>
                <a class="btn ghost" href="{{ route('home') }}">الصفحة الرئيسية</a>
            @endauth
        </div>
    </div>
@endsection
