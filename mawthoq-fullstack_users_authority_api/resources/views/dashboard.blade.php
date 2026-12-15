@extends('layouts.app')

@section('title', 'لوحة حسابي')

@section('content')
<div class="container dashboard-wrap">
    <div class="account-banner">
    <div class="page-head">
        <div class="identity-card">
            <span class="avatar" aria-hidden="true">{{ mb_substr($user->full_name, 0, 1) }}</span>
            <div>
                <span class="eyebrow" style="margin-bottom:6px">لوحة الحساب</span>
                <h1 style="margin-bottom:4px">مرحباً، {{ $user->full_name }}</h1>
                <div class="meta">
                    <span class="muted">{{ \App\Support\Labels::userType($user->user_type->value) }}</span>
                    <span class="badge {{ $user->isIdentityVerified() ? 'approved' : 'pending' }}">
                        {{ $user->isIdentityVerified() ? 'حساب موثّق' : 'قيد التوثيق' }}
                    </span>
                </div>
            </div>
        </div>

        <a class="btn ghost small" href="{{ route('home') }}#check">فحص IMEI</a>
    </div>
    </div>

    @php
        $identityStatus = ($user->identity_status ?? \App\Enums\IdentityStatus::Unsubmitted)->value;
        $identityTone = match ($identityStatus) {
            'verified' => 'approved',
            'pending' => 'pending',
            'rejected' => 'rejected',
            default => 'unregistered',
        };
        $identityStrip = match ($identityStatus) {
            'pending' => 'pending',
            'rejected' => 'rejected',
            default => '',
        };
    @endphp

    <div class="card flat identity-strip {{ $identityStrip }}" style="margin-bottom:16px">
        <span class="strip-icon" aria-hidden="true">
            <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="3" y="5" width="18" height="14" rx="2.5"/><circle cx="9" cy="11" r="2"/><path d="M6 16c.6-1.6 1.7-2.3 3-2.3s2.4.7 3 2.3"/><path d="M15 10h3M15 13h3"/></svg>
        </span>
        <div style="flex:1;min-width:220px">
            <div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap">
                <strong style="color:var(--deep);font-size:14px">توثيق الهوية</strong>
                <span class="badge {{ $identityTone }}">{{ \App\Support\Labels::identity($identityStatus) }}</span>
            </div>
            <p class="notice" style="margin:4px 0 0">
                @switch($identityStatus)
                    @case('verified')
                        رقمك مطابق للوثيقة المرفقة، وحسابك موثّق بالكامل.
                        @break
                    @case('pending')
                        وثيقتك ورقمك في قائمة المراجعة. سنطابق الرقم مع الصورة ثم يصلك تنبيه بالنتيجة.
                        @break
                    @case('rejected')
                        لم تُعتمد الوثيقة: {{ $user->identity_review_notes ?? 'يرجى رفع صورة واضحة ومطابقة للرقم.' }}
                        @break
                    @default
                        لم تُرفع وثيقة الهوية بعد، ولا يمكن اعتماد الحساب قبلها.
                @endswitch
            </p>
            @if ($user->identity_reviewed_at)
                <div class="strip-meta">
                    <span>آخر مراجعة: {{ $user->identity_reviewed_at->format('Y-m-d H:i') }}</span>
                    @if ($user->identityReviewer)
                        <span class="dot" aria-hidden="true"></span>
                        <span>راجعها: {{ $user->identityReviewer->full_name }}</span>
                    @endif
                    @if ($identityStatus === 'verified' && filled($user->identity_review_notes))
                        <span class="dot" aria-hidden="true"></span>
                        <span>ملاحظة المراجع: {{ $user->identity_review_notes }}</span>
                    @endif
                </div>
            @endif
        </div>
        @if ($user->id_document_path)
            <a class="btn ghost small" href="{{ route('identity.document', $user) }}" target="_blank" rel="noopener">عرض وثيقتي</a>
        @endif
        @unless ($user->isIdentityVerified())
            <a class="btn small" href="{{ route('identity.edit') }}">
                {{ $identityStatus === 'rejected' ? 'إعادة رفع الوثيقة' : 'رفع وثيقة الهوية' }}
            </a>
        @endunless
    </div>

    @php
        $arrow = '<svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M19 12H5"/><path d="m11 18-6-6 6-6"/></svg>';
    @endphp

    <div class="grid" style="grid-template-columns:repeat(auto-fit,minmax(150px,1fr));gap:12px">
        <a class="stat" href="#devices" title="الانتقال إلى أجهزتي">
            <span class="stat-icon">
                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><rect x="7" y="2" width="10" height="20" rx="2.5"/><path d="M11 18h2"/></svg>
            </span>
            <b>{{ $devices->total() }}</b>
            <span class="stat-label">أجهزة مسجلة</span>
            <span class="stat-cta">أجهزتي {!! $arrow !!}</span>
        </a>
        <a class="stat warn" href="#transactions" title="الانتقال إلى المعاملات">
            <span class="stat-icon">
                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>
            </span>
            <b>{{ $pendingCount }}</b>
            <span class="stat-label">معاملات قيد التعليق</span>
            <span class="stat-cta">آخر المعاملات {!! $arrow !!}</span>
        </a>
        <a class="stat blue" href="#notifications" title="الانتقال إلى التنبيهات">
            <span class="stat-icon">
                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M18 8a6 6 0 1 0-12 0c0 7-3 8-3 8h18s-3-1-3-8"/><path d="M10 20a2 2 0 0 0 4 0"/></svg>
            </span>
            <b>{{ $unreadCount }}</b>
            <span class="stat-label">تنبيهات غير مقروءة</span>
            <span class="stat-cta">التنبيهات {!! $arrow !!}</span>
        </a>
    </div>

    @if ($user->shop)
        <div class="card" style="margin-top:18px">
            <div class="shop-banner">
                <div>
                    <h3 style="margin-bottom:4px">{{ $user->shop->shop_name }}</h3>
                    <p class="muted" style="margin:0">
                        السجل التجاري: {{ $user->shop->commercial_register_number }} · {{ $user->shop->phone }}
                    </p>
                </div>
                <span class="badge {{ $user->shop->verification_status->value }}">
                    {{ \App\Support\Labels::status($user->shop->verification_status->value) }}
                </span>
            </div>
            @if ($user->shop->review_notes)
                <p class="notice" style="margin:12px 0 0">ملاحظات المراجعة: {{ $user->shop->review_notes }}</p>
            @endif
        </div>
    @endif

    <div class="grid two" style="margin-top:18px;align-items:start">
        <div class="card anchor-target" id="devices">
            <div style="display:flex;align-items:center;justify-content:space-between;gap:12px;margin-bottom:6px">
                <h2 style="font-size:19px;margin:0">أجهزتي</h2>
                <span class="badge plain">{{ $devices->total() }} جهاز</span>
            </div>

            <details class="inline-form">
                <summary>تسجيل جهاز جديد</summary>
                <form method="POST" action="{{ route('dashboard.devices.store') }}">
                    @csrf
                    <div class="form-grid">
                        <div>
                            <label class="field" for="imei">رقم IMEI</label>
                            <input id="imei" name="imei" type="text" inputmode="numeric"
                                   value="{{ old('imei') }}" placeholder="15 رقماً" required>
                        </div>
                        <div>
                            <label class="field" for="brand">الماركة</label>
                            <input id="brand" name="brand" type="text" value="{{ old('brand') }}"
                                   placeholder="Samsung" required>
                        </div>
                        <div>
                            <label class="field" for="model">الطراز</label>
                            <input id="model" name="model" type="text" value="{{ old('model') }}"
                                   placeholder="Galaxy A55" required>
                        </div>
                        <div>
                            <label class="field" for="color">اللون (اختياري)</label>
                            <input id="color" name="color" type="text" value="{{ old('color') }}"
                                   placeholder="أسود">
                        </div>
                    </div>
                    <div style="margin-top:12px;display:flex;align-items:center;gap:12px;flex-wrap:wrap">
                        <button class="btn small" type="submit">تسجيل الجهاز</button>
                        <span class="muted small">اكتب <span dir="ltr">*#06#</span> في هاتفك لنسخ IMEI الصحيح.</span>
                    </div>
                </form>
            </details>

            @if ($devices->isEmpty())
                <div class="empty">
                    <span class="empty-icon">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><rect x="7" y="2" width="10" height="20" rx="2.5"/><path d="M11 18h2"/></svg>
                    </span>
                    <b>لا توجد أجهزة مسجلة بعد</b>
                    <span>سجّل جهازك الأول من تطبيق موثوق ليظهر هنا مع سجل ملكيته.</span>
                </div>
            @else
                <div class="table-wrap">
                    <table>
                        <thead>
                        <tr><th>الجهاز</th><th>IMEI</th><th>الحالة</th><th>التسجيل</th></tr>
                        </thead>
                        <tbody>
                        @foreach ($devices as $device)
                            <tr>
                                <td data-label="الجهاز">
                                    <a href="{{ route('dashboard.devices.show', $device) }}"><strong>{{ $device->brand }} {{ $device->model }}</strong></a>
                                    <div class="muted small">عرض السجل الكامل</div>
                                </td>
                                <td class="mono" data-label="IMEI">{{ $device->identifiers->first()?->identifier_value }}</td>
                                <td data-label="الحالة"><span class="badge {{ $device->status->value }}">{{ \App\Support\Labels::status($device->status->value) }}</span></td>
                                <td class="muted" data-label="التسجيل">{{ $device->created_at?->format('Y-m-d') }}</td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            @endif

            @include('partials.pagination', ['paginator' => $devices])
        </div>

        <div class="card anchor-target" id="transactions">
            <div style="display:flex;align-items:center;justify-content:space-between;gap:12px;margin-bottom:6px">
                <h2 style="font-size:19px;margin:0">آخر المعاملات</h2>
                <span class="badge plain">{{ $transactions->total() }}</span>
            </div>

            @if ($transactions->isEmpty())
                <div class="empty">
                    <span class="empty-icon">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M4 8h13l-3-3"/><path d="M20 16H7l3 3"/></svg>
                    </span>
                    <b>لا توجد معاملات بيع</b>
                    <span>عند بيع أحد أجهزتك ستظهر هنا حالة فترة التعليق ووقت الإتمام.</span>
                </div>
            @else
                <div class="table-wrap">
                    <table>
                        <thead>
                        <tr><th>الجهاز</th><th>المشتري</th><th>الحالة</th><th>نهاية التعليق</th></tr>
                        </thead>
                        <tbody>
                        @foreach ($transactions as $transaction)
                            <tr>
                                <td data-label="الجهاز"><strong>{{ $transaction->device?->brand }} {{ $transaction->device?->model }}</strong></td>
                                <td data-label="المشتري">{{ $transaction->buyer_full_name }}</td>
                                <td data-label="الحالة"><span class="badge {{ $transaction->status->value }}">{{ \App\Support\Labels::status($transaction->status->value) }}</span></td>
                                <td class="muted" data-label="نهاية التعليق">{{ $transaction->holding_expires_at?->format('Y-m-d H:i') }}</td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            @endif

            @include('partials.pagination', ['paginator' => $transactions])
        </div>
    </div>

    <div class="card anchor-target" style="margin-top:18px" id="notifications">
        <div style="display:flex;align-items:center;justify-content:space-between;gap:12px;margin-bottom:14px">
            <h2 style="font-size:19px;margin:0">أحدث التنبيهات</h2>
            @if ($unreadCount > 0)
                <div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap">
                    <span class="badge pending">{{ $unreadCount }} جديد</span>
                    <form class="inline" method="POST" action="{{ route('dashboard.notifications.read') }}">
                        @csrf
                        <button class="btn small ghost" type="submit">تعليم الكل كمقروء</button>
                    </form>
                </div>
            @endif
        </div>

        @if ($notifications->isEmpty())
            <div class="empty">
                <span class="empty-icon">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M18 8a6 6 0 1 0-12 0c0 7-3 8-3 8h18s-3-1-3-8"/><path d="M10 20a2 2 0 0 0 4 0"/></svg>
                </span>
                <b>لا توجد تنبيهات بعد</b>
                <span>ستصلك هنا تنبيهات تسجيل الأجهزة، معاملات البيع، وبلاغات السرقة.</span>
            </div>
        @else
            <div class="notice-list">
                @foreach ($notifications as $notification)
                    <div class="notice-item {{ $notification->read_at === null ? 'unread' : '' }}">
                        <div class="head">
                            <div class="head-left">
                                <span class="notice-type">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 8v5M12 16h.01"/></svg>
                                </span>
                                <strong>{{ $notification->title }}</strong>
                            </div>
                            <span class="muted small">{{ $notification->created_at?->format('Y-m-d') }}</span>
                        </div>
                        <p>{{ $notification->body }}</p>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</div>
@endsection
