@extends('layouts.app')

@section('title', 'طلبات كثيرة')
@section('content')
    <div class="error-shell">
        <span class="error-code" aria-hidden="true">429</span>
        <h1>طلبات كثيرة في وقت قصير</h1>
        <p class="lead" style="margin:0 auto">
            أوقفنا الطلبات مؤقتاً لحماية المنصة من التخمين. انتظر دقيقة ثم أعد المحاولة.
        </p>
        <div class="error-actions">
            <a class="btn" href="{{ route('home') }}">الصفحة الرئيسية</a>
            <a class="btn ghost" href="{{ url()->previous() }}">رجوع</a>
        </div>
    </div>
@endsection
